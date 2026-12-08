<?php

namespace App\Services;

use App\Models\EskulPresentase;
use App\Models\LaporanPelanggaran;
use App\Models\SeniBudayaPresentase;
use App\Models\Siswa;
use App\Models\SiswaPresentase;
use App\Models\SystemSetting;
use Carbon\Carbon;

class PerkembanganCalculatorService
{
    public function getWeights(): array
    {
        $disiplin = (float) SystemSetting::getValue('bobot_disiplin', 40);
        $eskul = (float) SystemSetting::getValue('bobot_eskul', 30);
        $seni = (float) SystemSetting::getValue('bobot_seni', 30);
        $total = $disiplin + $eskul + $seni;

        if ($total <= 0) {
            return ['disiplin' => 40.0, 'eskul' => 30.0, 'seni' => 30.0, 'total' => 100.0];
        }

        return [
            'disiplin' => $disiplin,
            'eskul' => $eskul,
            'seni' => $seni,
            'total' => $total,
        ];
    }

    public function recalculateForStudentMonth(int $siswaId, Carbon|string $monthDate): SiswaPresentase
    {
        $date = $monthDate instanceof Carbon ? $monthDate->copy() : Carbon::parse($monthDate);
        $monthStart = $date->copy()->startOfMonth();
        $monthEnd = $date->copy()->endOfMonth();

        $totalPoinPelanggaran = (int) LaporanPelanggaran::query()
            ->where('student_id', $siswaId)
            ->whereBetween('tanggal_waktu', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()])
            ->sum('poin');

        $eskulTotal = EskulPresentase::query()
            ->where('siswa_id', $siswaId)
            ->whereBetween('sesi_tanggal', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->count();

        $eskulHadir = EskulPresentase::query()
            ->where('siswa_id', $siswaId)
            ->whereBetween('sesi_tanggal', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->where('status', 'Hadir')
            ->count();

        $persentaseEskul = $eskulTotal > 0 ? round(($eskulHadir / $eskulTotal) * 100, 2) : 0.0;

        $seniTotal = SeniBudayaPresentase::query()
            ->where('siswa_id', $siswaId)
            ->whereBetween('sesi_tanggal', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->count();

        $seniHadir = SeniBudayaPresentase::query()
            ->where('siswa_id', $siswaId)
            ->whereBetween('sesi_tanggal', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->where('status', 'Hadir')
            ->count();

        $persentaseSeni = $seniTotal > 0 ? round(($seniHadir / $seniTotal) * 100, 2) : 0.0;

        $skorDisiplin = max(0, 100 - $totalPoinPelanggaran);
        $weights = $this->getWeights();

        $totalIndex = round((
            ($skorDisiplin * $weights['disiplin']) +
            ($persentaseEskul * $weights['eskul']) +
            ($persentaseSeni * $weights['seni'])
        ) / $weights['total'], 2);

        $prevMonthStart = $monthStart->copy()->subMonth()->startOfMonth()->toDateString();
        $previous = SiswaPresentase::query()
            ->where('siswa_id', $siswaId)
            ->whereDate('bulan_tahun', $prevMonthStart)
            ->first();

        if ($previous) {
            $diff = $totalIndex - $previous->total_index;
            $tren = match (true) {
                $diff > 0.5 => 'Positif',
                $diff < -0.5 => 'Negatif',
                default => 'Stabil',
            };
        } else {
            $tren = match (true) {
                $totalIndex >= 75 => 'Positif',
                $totalIndex < 50 => 'Negatif',
                default => 'Stabil',
            };
        }

        $record = SiswaPresentase::query()
            ->where('siswa_id', $siswaId)
            ->whereDate('bulan_tahun', $monthStart->toDateString())
            ->first();

        $attributes = [
            'total_poin_pelanggaran' => $totalPoinPelanggaran,
            'persentase_kehadiran_eskul' => $persentaseEskul,
            'persentase_kehadiran_seni' => $persentaseSeni,
            'total_index' => $totalIndex,
            'tren' => $tren,
        ];

        if ($record) {
            $record->update($attributes);

            return $record->fresh();
        }

        return SiswaPresentase::query()->create(array_merge([
            'siswa_id' => $siswaId,
            'bulan_tahun' => $monthStart->toDateString(),
        ], $attributes));
    }

    public function recalculateMonthForAll(Carbon|string $monthDate, ?array $rayonIds = null): void
    {
        $query = Siswa::query();
        if (is_array($rayonIds)) {
            $query->whereIn('rayon_id', $rayonIds);
        }

        foreach ($query->pluck('id') as $siswaId) {
            $this->recalculateForStudentMonth((int) $siswaId, $monthDate);
        }
    }
}
