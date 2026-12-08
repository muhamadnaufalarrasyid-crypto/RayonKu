<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait ResolvesRayonScope
{
    protected function parseMonthOrCurrent(?string $monthStr): Carbon
    {
        $value = trim((string) $monthStr);
        if (preg_match('/^\d{4}-\d{2}$/', $value) === 1) {
            try {
                return Carbon::createFromFormat('Y-m', $value)->startOfMonth();
            } catch (\Throwable) {
                // Fall back to current month below.
            }
        }

        return now()->startOfMonth();
    }
    protected function accessibleRayonIds(): ?array
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user?->accessibleRayonIds();
    }

    protected function scopedRayonsQuery(): Builder
    {
        $query = Rayon::query()->with('pembimbing');
        $rayonIds = $this->accessibleRayonIds();

        if (is_array($rayonIds)) {
            $query->whereIn('id', $rayonIds);
        }

        return $query;
    }

    protected function scopedSiswaQuery(): Builder
    {
        $query = Siswa::query()->with('rayon.pembimbing');
        $rayonIds = $this->accessibleRayonIds();

        if (is_array($rayonIds)) {
            $query->whereIn('rayon_id', $rayonIds);
        }

        return $query;
    }

    protected function authorizeRayonId(int $rayonId): void
    {
        $rayonIds = $this->accessibleRayonIds();
        if (is_array($rayonIds) && ! in_array($rayonId, $rayonIds, true)) {
            abort(403, 'Anda tidak memiliki izin mengakses data rayon ini.');
        }
    }

    protected function authorizeSiswa(Siswa $siswa): void
    {
        $this->authorizeRayonId((int) $siswa->rayon_id);
    }
}
