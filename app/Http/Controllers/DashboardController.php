<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRayonScope;
use App\Models\LaporanPelanggaran;
use App\Models\Siswa;
use App\Models\SiswaPresentase;
use App\Services\PerkembanganCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ResolvesRayonScope;

    public function index(Request $request, PerkembanganCalculatorService $calculator): View
    {
        $selectedMonth = $this->parseMonthOrCurrent($request->string('bulan')->toString());
        $selectedMonthStr = $selectedMonth->format('Y-m');
        $selectedRayonId = $request->integer('rayon_id');

        $rayons = $this->scopedRayonsQuery()->orderBy('nama_rayon')->get();
        $accessibleRayonIds = $this->accessibleRayonIds();

        $siswaQuery = $this->scopedSiswaQuery();
        if ($selectedRayonId) {
            $this->authorizeRayonId($selectedRayonId);
            $siswaQuery->where('rayon_id', $selectedRayonId);
        }

        $siswaIds = $siswaQuery->pluck('id')->all();
        $totalSiswa = count($siswaIds);

        // Ensure current month presentase rows exist
        if ($totalSiswa > 0) {
            $existingCount = SiswaPresentase::query()
                ->whereIn('siswa_id', $siswaIds)
                ->whereDate('bulan_tahun', $selectedMonth->toDateString())
                ->count();

            if ($existingCount < $totalSiswa) {
                foreach ($siswaIds as $sid) {
                    $calculator->recalculateForStudentMonth((int) $sid, $selectedMonth);
                }
            }
        }

        $rekapBulanIni = SiswaPresentase::query()
            ->with('siswa.rayon')
            ->whereIn('siswa_id', $siswaIds)
            ->whereDate('bulan_tahun', $selectedMonth->toDateString())
            ->get();

        $avgIndex = round((float) ($rekapBulanIni->avg('total_index') ?? 0), 1);
        $avgEskul = round((float) ($rekapBulanIni->avg('persentase_kehadiran_eskul') ?? 0), 1);
        $avgSeni = round((float) ($rekapBulanIni->avg('persentase_kehadiran_seni') ?? 0), 1);
        $totalPelanggaranPoin = (int) $rekapBulanIni->sum('total_poin_pelanggaran');

        $countPositif = $rekapBulanIni->where('tren', 'Positif')->count();
        $countNegatif = $rekapBulanIni->where('tren', 'Negatif')->count();
        $countStabil = $rekapBulanIni->where('tren', 'Stabil')->count();

        // 6-month trend chart data
        $trendLabels = [];
        $trendIndexes = [];
        $trendEskul = [];
        $trendSeni = [];
        $trendPelanggaran = [];

        for ($i = 5; $i >= 0; $i--) {
            $m = $selectedMonth->copy()->subMonths($i)->startOfMonth();
            $rows = SiswaPresentase::query()
                ->whereIn('siswa_id', $siswaIds)
                ->whereDate('bulan_tahun', $m->toDateString())
                ->get();

            $trendLabels[] = $m->translatedFormat('M Y');
            $trendIndexes[] = round((float) ($rows->avg('total_index') ?? 0), 1);
            $trendEskul[] = round((float) ($rows->avg('persentase_kehadiran_eskul') ?? 0), 1);
            $trendSeni[] = round((float) ($rows->avg('persentase_kehadiran_seni') ?? 0), 1);
            $trendPelanggaran[] = (int) $rows->sum('total_poin_pelanggaran');
        }

        $perluPerhatian = $rekapBulanIni
            ->sortBy('total_index')
            ->take(5)
            ->values();

        $siswaBerprestasi = $rekapBulanIni
            ->sortByDesc('total_index')
            ->take(5)
            ->values();

        $pelanggaranTerbaru = LaporanPelanggaran::query()
            ->with(['siswa.rayon', 'jenis'])
            ->whereIn('student_id', $siswaIds)
            ->orderByDesc('tanggal_waktu')
            ->limit(6)
            ->get();

        $weights = $calculator->getWeights();

        return view('dashboard', compact(
            'selectedMonth',
            'selectedMonthStr',
            'selectedRayonId',
            'rayons',
            'totalSiswa',
            'avgIndex',
            'avgEskul',
            'avgSeni',
            'totalPelanggaranPoin',
            'countPositif',
            'countNegatif',
            'countStabil',
            'trendLabels',
            'trendIndexes',
            'trendEskul',
            'trendSeni',
            'trendPelanggaran',
            'perluPerhatian',
            'siswaBerprestasi',
            'pelanggaranTerbaru',
            'weights',
        ));
    }
}
