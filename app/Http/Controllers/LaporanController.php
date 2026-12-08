<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRayonScope;
use App\Models\LaporanOrangTua;
use App\Models\Siswa;
use App\Services\ParentReportService;
use App\Services\PerkembanganCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    use ResolvesRayonScope;

    public function index(Request $request, PerkembanganCalculatorService $calculator, ParentReportService $reportService): View
    {
        $selectedMonth = $this->parseMonthOrCurrent($request->string('bulan')->toString());
        $selectedMonthStr = $selectedMonth->format('Y-m');
        $selectedRayonId = $request->integer('rayon_id');

        $rayons = $this->scopedRayonsQuery()->orderBy('nama_rayon')->get();

        $siswas = $this->scopedSiswaQuery()
            ->when($selectedRayonId, function ($q) use ($selectedRayonId) {
                $this->authorizeRayonId($selectedRayonId);
                $q->where('rayon_id', $selectedRayonId);
            })
            ->with([
                'presentases' => fn ($q) => $q->whereDate('bulan_tahun', $selectedMonth->toDateString()),
                'laporanOrangTuas' => fn ($q) => $q->whereDate('bulan_tahun', $selectedMonth->toDateString()),
            ])
            ->orderBy('nama')
            ->get();

        foreach ($siswas as $siswa) {
            if ($siswa->presentases->isEmpty()) {
                $calculator->recalculateForStudentMonth($siswa->id, $selectedMonth);
            }
        }

        // Reload fresh presentases after calculation
        $siswas->load([
            'presentases' => fn ($q) => $q->whereDate('bulan_tahun', $selectedMonth->toDateString()),
            'laporanOrangTuas' => fn ($q) => $q->whereDate('bulan_tahun', $selectedMonth->toDateString()),
        ]);

        return view('laporan.index', compact('siswas', 'rayons', 'selectedMonth', 'selectedMonthStr', 'selectedRayonId'));
    }

    public function generatePdf(Request $request, Siswa $siswa, ParentReportService $reportService): RedirectResponse
    {
        $this->authorizeSiswa($siswa);

        $validated = $request->validate([
            'bulan' => ['required', 'date_format:Y-m'],
            'catatan_pembimbing' => ['nullable', 'string', 'max:2000'],
        ]);

        $monthStart = Carbon::createFromFormat('Y-m', $validated['bulan'])->startOfMonth();
        $catatan = $request->exists('catatan_pembimbing')
            ? ($validated['catatan_pembimbing'] ?? '')
            : null;
        $reportService->generatePdfReport($siswa, $monthStart, $catatan);

        return redirect()->route('laporan.index', ['bulan' => $validated['bulan'], 'rayon_id' => $request->input('rayon_id')])
            ->with('success', "Rapor PDF untuk {$siswa->nama} berhasil dibuat.");
    }

    public function generateBatch(Request $request, ParentReportService $reportService): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', 'date_format:Y-m'],
            'rayon_id' => ['nullable', 'integer'],
        ]);

        $monthStart = Carbon::createFromFormat('Y-m', $validated['bulan'])->startOfMonth();
        $siswas = $this->scopedSiswaQuery()
            ->when($validated['rayon_id'] ?? null, function ($q, $rid) {
                $this->authorizeRayonId((int) $rid);
                $q->where('rayon_id', $rid);
            })
            ->get();

        foreach ($siswas as $siswa) {
            $reportService->generatePdfReport($siswa, $monthStart);
        }

        return redirect()->route('laporan.index', ['bulan' => $validated['bulan'], 'rayon_id' => $validated['rayon_id'] ?? null])
            ->with('success', count($siswas).' berkas rapor PDF berhasil digenerate.');
    }

    public function downloadPdf(LaporanOrangTua $laporan, ParentReportService $reportService): BinaryFileResponse
    {
        $this->authorizeSiswa($laporan->siswa);

        if (! $laporan->file_pdf_path || ! Storage::disk('local')->exists($laporan->file_pdf_path)) {
            $laporan = $reportService->generatePdfReport($laporan->siswa, $laporan->bulan_tahun, $laporan->catatan_pembimbing);
        }

        $filename = "Rapor-{$laporan->siswa->nis}-{$laporan->bulan_tahun->format('Y-m')}.pdf";

        return response()->download(Storage::disk('local')->path($laporan->file_pdf_path), $filename);
    }

    public function send(Request $request, LaporanOrangTua $laporan, ParentReportService $reportService): RedirectResponse
    {
        $this->authorizeSiswa($laporan->siswa);

        $validated = $request->validate([
            'channel' => ['required', 'in:whatsapp,email,both'],
            'catatan_pembimbing' => ['nullable', 'string', 'max:2000'],
        ]);

        if (array_key_exists('catatan_pembimbing', $validated) && ! is_null($validated['catatan_pembimbing'])) {
            $laporan->update(['catatan_pembimbing' => $validated['catatan_pembimbing']]);
            $reportService->generatePdfReport($laporan->siswa, $laporan->bulan_tahun, $validated['catatan_pembimbing']);
        }

        $result = $reportService->sendReport($laporan->fresh(), $validated['channel']);

        $flash = redirect()->route('laporan.index', [
            'bulan' => $laporan->bulan_tahun->format('Y-m'),
            'rayon_id' => $request->input('rayon_id'),
        ])->with('wa_url', $result['wa_url'])
            ->with('wa_student', $laporan->siswa->nama);

        if (count($result['errors']) > 0 && count($result['channels']) === 0) {
            return $flash->with('error', 'Pengiriman gagal: '.implode(' | ', $result['errors']));
        }

        if (count($result['errors']) > 0) {
            return $flash->with('success', 'Laporan diproses via '.implode(' & ', $result['channels']).'. Catatan: '.implode(' | ', $result['errors']));
        }

        return $flash->with('success', "Laporan {$laporan->siswa->nama} berhasil dikirim (".implode(' & ', $result['channels']).').');
    }

    public function publicReport(string $token, ParentReportService $reportService): View
    {
        $laporan = LaporanOrangTua::query()
            ->with('siswa.rayon.pembimbing')
            ->where('public_token', $token)
            ->firstOrFail();

        $summary = $reportService->buildMonthlySummary($laporan->siswa, $laporan->bulan_tahun);

        return view('laporan.public', compact('laporan', 'summary'));
    }

    public function publicDownloadPdf(string $token, ParentReportService $reportService): BinaryFileResponse
    {
        $laporan = LaporanOrangTua::query()
            ->with('siswa')
            ->where('public_token', $token)
            ->firstOrFail();

        if (! $laporan->file_pdf_path || ! Storage::disk('local')->exists($laporan->file_pdf_path)) {
            $laporan = $reportService->generatePdfReport($laporan->siswa, $laporan->bulan_tahun, $laporan->catatan_pembimbing);
        }

        $filename = "Rapor-{$laporan->siswa->nis}-{$laporan->bulan_tahun->format('Y-m')}.pdf";

        return response()->download(Storage::disk('local')->path($laporan->file_pdf_path), $filename);
    }
}
