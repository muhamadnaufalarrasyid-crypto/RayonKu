<?php

namespace App\Services;

use App\Mail\LaporanPerkembanganMail;
use App\Models\EskulPresentase;
use App\Models\LaporanOrangTua;
use App\Models\LaporanPelanggaran;
use App\Models\SeniBudayaPresentase;
use App\Models\Siswa;
use App\Models\SystemSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ParentReportService
{
    public function __construct(
        protected PerkembanganCalculatorService $calculator,
    ) {}

    public function buildMonthlySummary(Siswa $siswa, Carbon $monthStart): array
    {
        $monthEnd = $monthStart->copy()->endOfMonth();
        $rekap = $this->calculator->recalculateForStudentMonth($siswa->id, $monthStart);

        $pelanggarans = LaporanPelanggaran::query()
            ->with('jenis')
            ->where('student_id', $siswa->id)
            ->whereBetween('tanggal_waktu', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()])
            ->orderByDesc('tanggal_waktu')
            ->get();

        $eskuls = EskulPresentase::query()
            ->with('eskul')
            ->where('siswa_id', $siswa->id)
            ->whereBetween('sesi_tanggal', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->orderByDesc('sesi_tanggal')
            ->get();

        $senis = SeniBudayaPresentase::query()
            ->with('seni')
            ->where('siswa_id', $siswa->id)
            ->whereBetween('sesi_tanggal', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->orderByDesc('sesi_tanggal')
            ->get();

        $prevRekap = $siswa->presentases()
            ->whereDate('bulan_tahun', $monthStart->copy()->subMonth()->toDateString())
            ->first();

        return [
            'siswa' => $siswa->loadMissing('rayon.pembimbing'),
            'periode' => $monthStart->copy(),
            'rekap' => $rekap,
            'prev_rekap' => $prevRekap,
            'weights' => $this->calculator->getWeights(),
            'pelanggarans' => $pelanggarans,
            'eskuls' => $eskuls,
            'senis' => $senis,
            'nama_sekolah' => SystemSetting::getValue('nama_sekolah', 'SMK Negeri / Rayon Pembinaan'),
        ];
    }

    public function generatePdfReport(Siswa $siswa, Carbon $monthStart, ?string $catatanPembimbing = null): LaporanOrangTua
    {
        $summary = $this->buildMonthlySummary($siswa, $monthStart);

        $laporan = LaporanOrangTua::query()
            ->where('siswa_id', $siswa->id)
            ->whereDate('bulan_tahun', $monthStart->toDateString())
            ->first() ?? new LaporanOrangTua([
                'siswa_id' => $siswa->id,
                'bulan_tahun' => $monthStart->toDateString(),
            ]);

        if (! $laporan->public_token) {
            $laporan->public_token = Str::random(32);
        }

        if (! is_null($catatanPembimbing)) {
            $laporan->catatan_pembimbing = $catatanPembimbing;
        }

        if (! $laporan->status_dikirim) {
            $laporan->status_dikirim = 'Pending';
        }

        $laporan->save();

        $pdf = Pdf::loadView('reports.pdf', [
            'summary' => $summary,
            'laporan' => $laporan,
        ])->setPaper('a4', 'portrait');

        $relativePath = "reports/rapor_{$siswa->nis}_{$monthStart->format('Y_m')}.pdf";
        Storage::disk('local')->put($relativePath, $pdf->output());

        $laporan->update(['file_pdf_path' => $relativePath]);

        return $laporan->fresh(['siswa.rayon.pembimbing']);
    }

    public function formatWhatsAppNumber(string $rawNumber): string
    {
        $digits = preg_replace('/\D+/', '', $rawNumber) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    public function buildWhatsAppMessage(LaporanOrangTua $laporan, array $summary): string
    {
        $siswa = $laporan->siswa;
        $rekap = $summary['rekap'];
        $periode = $laporan->bulan_tahun->translatedFormat('F Y');
        $publicUrl = route('laporan.publik', ['token' => $laporan->public_token]);

        $lines = [
            "Yth. Bapak/Ibu {$siswa->ortu_nama},",
            "Berikut ringkasan perkembangan putra/putri Anda di {$summary['nama_sekolah']}:",
            "",
            "Nama Siswa: {$siswa->nama} ({$siswa->kelas})",
            "Rayon: ".($siswa->rayon->nama_rayon ?? '-'),
            "Periode: {$periode}",
            "Total Poin Pelanggaran: {$rekap->total_poin_pelanggaran}",
            "Kehadiran Eskul: {$rekap->persentase_kehadiran_eskul}%",
            "Kehadiran Seni Budaya: {$rekap->persentase_kehadiran_seni}%",
            "Indeks Perkembangan: {$rekap->total_index} (Tren: {$rekap->tren})",
        ];

        if ($laporan->catatan_pembimbing) {
            $lines[] = "Catatan Pembimbing: {$laporan->catatan_pembimbing}";
        }

        $lines[] = "";
        $lines[] = "Lihat laporan lengkap & unduh PDF: {$publicUrl}";

        return implode("\n", $lines);
    }

    public function buildWhatsAppWebUrl(LaporanOrangTua $laporan, array $summary): string
    {
        $phone = $this->formatWhatsAppNumber($laporan->siswa->ortu_wa);
        $message = $this->buildWhatsAppMessage($laporan, $summary);

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }

    public function sendReport(LaporanOrangTua $laporan, string $channel = 'both'): array
    {
        $siswa = $laporan->siswa()->with('rayon.pembimbing')->firstOrFail();
        $summary = $this->buildMonthlySummary($siswa, $laporan->bulan_tahun);

        if (! $laporan->file_pdf_path || ! Storage::disk('local')->exists($laporan->file_pdf_path)) {
            $laporan = $this->generatePdfReport($siswa, $laporan->bulan_tahun, $laporan->catatan_pembimbing);
        }

        $channelsSent = [];
        $errors = [];

        if (in_array($channel, ['email', 'both'], true)) {
            if ($siswa->ortu_email) {
                try {
                    Mail::to($siswa->ortu_email)->send(new LaporanPerkembanganMail($laporan, $summary));
                    $channelsSent[] = 'Email';
                } catch (\Throwable $e) {
                    Log::error('Gagal mengirim email laporan orang tua: '.$e->getMessage());
                    $errors[] = 'Email: '.$e->getMessage();
                }
            } elseif ($channel === 'email') {
                $errors[] = 'Email orang tua belum diisi pada data siswa.';
            }
        }

        $waUrl = $this->buildWhatsAppWebUrl($laporan, $summary);

        if (in_array($channel, ['whatsapp', 'both'], true)) {
            $waEndpoint = SystemSetting::getValue('wa_api_url');
            $waToken = SystemSetting::getValue('wa_api_token');

            if ($waEndpoint) {
                try {
                    $response = Http::withHeaders(array_filter([
                        'Authorization' => $waToken ? "Bearer {$waToken}" : null,
                    ]))->timeout(10)->post($waEndpoint, [
                        'target' => $this->formatWhatsAppNumber($siswa->ortu_wa),
                        'message' => $this->buildWhatsAppMessage($laporan, $summary),
                        'report_url' => route('laporan.publik', ['token' => $laporan->public_token]),
                    ]);

                    if ($response->successful()) {
                        $channelsSent[] = 'WhatsApp API';
                    } else {
                        $errors[] = 'WhatsApp API merespons status '.$response->status();
                    }
                } catch (\Throwable $e) {
                    Log::error('Gagal mengirim WhatsApp API: '.$e->getMessage());
                    $errors[] = 'WhatsApp API: '.$e->getMessage();
                }
            } else {
                // Direct WhatsApp link fallback (wa.me) ready to open
                $channelsSent[] = 'WhatsApp Link';
            }
        }

        if (count($channelsSent) > 0 && count($errors) === 0) {
            $laporan->update([
                'status_dikirim' => 'Terkirim',
                'dikirim_via' => implode(' & ', $channelsSent),
                'dikirim_pada' => now(),
            ]);
        } elseif (count($channelsSent) > 0) {
            $laporan->update([
                'status_dikirim' => 'Terkirim',
                'dikirim_via' => implode(' & ', $channelsSent),
                'dikirim_pada' => now(),
            ]);
        } else {
            $laporan->update([
                'status_dikirim' => 'Gagal',
            ]);
        }

        return [
            'laporan' => $laporan->fresh(),
            'channels' => $channelsSent,
            'errors' => $errors,
            'wa_url' => $waUrl,
        ];
    }
}
