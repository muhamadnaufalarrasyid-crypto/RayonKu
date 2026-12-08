<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRayonScope;
use App\Models\JenisPelanggaran;
use App\Models\LaporanPelanggaran;
use App\Models\Siswa;
use App\Services\PerkembanganCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PelanggaranController extends Controller
{
    use ResolvesRayonScope;

    public function index(Request $request): View
    {
        $rayonIds = $this->accessibleRayonIds();
        $search = $request->string('q')->toString();
        $rawBulan = trim($request->string('bulan')->toString());
        $bulan = preg_match('/^\d{4}-\d{2}$/', $rawBulan) === 1 ? $rawBulan : '';

        $siswas = $this->scopedSiswaQuery()->orderBy('nama')->get();
        $jenisPelanggarans = JenisPelanggaran::query()->orderBy('kategori')->orderBy('nama_pelanggaran')->get();

        $laporans = LaporanPelanggaran::query()
            ->with(['siswa.rayon', 'jenis'])
            ->whereHas('siswa', function ($q) use ($rayonIds, $search) {
                if (is_array($rayonIds)) {
                    $q->whereIn('rayon_id', $rayonIds);
                }
                if ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('nama', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    });
                }
            })
            ->when($bulan !== '', function ($q) use ($bulan) {
                $start = $this->parseMonthOrCurrent($bulan);
                $end = $start->copy()->endOfMonth();
                $q->whereBetween('tanggal_waktu', [$start->startOfDay(), $end->endOfDay()]);
            })
            ->orderByDesc('tanggal_waktu')
            ->paginate(12)
            ->withQueryString();

        return view('pelanggaran.index', compact('siswas', 'jenisPelanggarans', 'laporans', 'search', 'bulan'));
    }

    public function store(Request $request, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:tb_siswa,id'],
            'jenis_id' => ['required', 'exists:jenis_pelanggaran,id'],
            'tanggal_waktu' => ['required', 'date'],
            'poin' => ['nullable', 'integer', 'min:1', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'bukti_foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $siswa = Siswa::query()->findOrFail($validated['student_id']);
        $this->authorizeSiswa($siswa);

        $jenis = JenisPelanggaran::query()->findOrFail($validated['jenis_id']);
        $poin = $validated['poin'] ?? $jenis->poin_dasar;

        $buktiPath = null;
        if ($request->hasFile('bukti_foto')) {
            $buktiPath = $request->file('bukti_foto')->store('bukti-pelanggaran', 'local');
        }

        $laporan = LaporanPelanggaran::query()->create([
            'student_id' => $siswa->id,
            'jenis_id' => $jenis->id,
            'tanggal_waktu' => Carbon::parse($validated['tanggal_waktu']),
            'poin' => $poin,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'bukti_foto' => $buktiPath,
        ]);

        $calculator->recalculateForStudentMonth($siswa->id, $laporan->tanggal_waktu);

        return redirect()->route('pelanggaran.index')
            ->with('success', "Pelanggaran untuk {$siswa->nama} (+{$poin} poin) berhasil dicatat.");
    }

    public function bukti(LaporanPelanggaran $laporan): BinaryFileResponse
    {
        $this->authorizeSiswa($laporan->siswa);

        if (! $laporan->bukti_foto || ! Storage::disk('local')->exists($laporan->bukti_foto)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($laporan->bukti_foto));
    }

    public function destroy(LaporanPelanggaran $laporan, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $this->authorizeSiswa($laporan->siswa);

        $siswaId = $laporan->student_id;
        $tanggal = $laporan->tanggal_waktu;

        if ($laporan->bukti_foto && Storage::disk('local')->exists($laporan->bukti_foto)) {
            Storage::disk('local')->delete($laporan->bukti_foto);
        }

        $laporan->delete();
        $calculator->recalculateForStudentMonth($siswaId, $tanggal);

        return redirect()->route('pelanggaran.index')->with('success', 'Catatan pelanggaran berhasil dihapus.');
    }

    public function storeJenis(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggaran' => ['required', 'string', 'max:200'],
            'poin_dasar' => ['required', 'integer', 'min:1', 'max:100'],
            'kategori' => ['required', 'in:Ringan,Sedang,Berat'],
        ]);

        JenisPelanggaran::query()->create($validated);

        return redirect()->route('pelanggaran.index')->with('success', 'Jenis pelanggaran baru berhasil ditambahkan.');
    }
}
