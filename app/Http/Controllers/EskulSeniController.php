<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRayonScope;
use App\Models\Eskul;
use App\Models\EskulPresentase;
use App\Models\SeniBudaya;
use App\Models\SeniBudayaPresentase;
use App\Models\Siswa;
use App\Services\PerkembanganCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EskulSeniController extends Controller
{
    use ResolvesRayonScope;

    public function index(Request $request, PerkembanganCalculatorService $calculator): View
    {
        $tab = $request->string('tab', 'eskul')->toString();
        $rayonIds = $this->accessibleRayonIds();
        $rayons = $this->scopedRayonsQuery()->orderBy('nama_rayon')->get();
        $selectedRayonId = $request->integer('rayon_id') ?: ($rayons->first()?->id ?? 0);
        $weights = $calculator->getWeights();

        $siswas = $this->scopedSiswaQuery()
            ->when($selectedRayonId, fn ($q) => $q->where('rayon_id', $selectedRayonId))
            ->orderBy('nama')
            ->get();

        $eskuls = Eskul::query()->orderBy('nama_eskul')->get();
        $senis = SeniBudaya::query()->orderBy('nama_seni')->get();

        $riwayatEskul = EskulPresentase::query()
            ->with(['siswa.rayon', 'eskul'])
            ->whereHas('siswa', function ($q) use ($rayonIds) {
                if (is_array($rayonIds)) {
                    $q->whereIn('rayon_id', $rayonIds);
                }
            })
            ->orderByDesc('sesi_tanggal')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'eskul_page')
            ->withQueryString();

        $riwayatSeni = SeniBudayaPresentase::query()
            ->with(['siswa.rayon', 'seni'])
            ->whereHas('siswa', function ($q) use ($rayonIds) {
                if (is_array($rayonIds)) {
                    $q->whereIn('rayon_id', $rayonIds);
                }
            })
            ->orderByDesc('sesi_tanggal')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'seni_page')
            ->withQueryString();

        return view('kegiatan.index', compact(
            'tab',
            'rayons',
            'selectedRayonId',
            'weights',
            'siswas',
            'eskuls',
            'senis',
            'riwayatEskul',
            'riwayatSeni',
        ));
    }

    public function storeEskulBatch(Request $request, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'eskul_id' => ['required', 'exists:tb_eskul,id'],
            'sesi_tanggal' => ['required', 'date'],
            'entries' => ['required', 'array', 'min:1'],
            'entries.*.siswa_id' => ['required', 'exists:tb_siswa,id'],
            'entries.*.status' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
            'entries.*.poin_keaktifan' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $tanggal = Carbon::parse($validated['sesi_tanggal'])->toDateString();
        $affectedStudentIds = [];

        DB::transaction(function () use ($validated, $tanggal, &$affectedStudentIds) {
            foreach ($validated['entries'] as $entry) {
                $siswa = Siswa::query()->findOrFail($entry['siswa_id']);
                $this->authorizeSiswa($siswa);

                $existing = EskulPresentase::query()
                    ->where('siswa_id', $siswa->id)
                    ->where('eskul_id', $validated['eskul_id'])
                    ->whereDate('sesi_tanggal', $tanggal)
                    ->first();

                $payload = [
                    'status' => $entry['status'],
                    'poin_keaktifan' => (int) ($entry['poin_keaktifan'] ?? ($entry['status'] === 'Hadir' ? 10 : 0)),
                ];

                if ($existing) {
                    $existing->update($payload);
                } else {
                    EskulPresentase::query()->create(array_merge([
                        'siswa_id' => $siswa->id,
                        'eskul_id' => $validated['eskul_id'],
                        'sesi_tanggal' => $tanggal,
                    ], $payload));
                }

                $affectedStudentIds[] = $siswa->id;
            }
        });

        foreach (array_unique($affectedStudentIds) as $siswaId) {
            $calculator->recalculateForStudentMonth($siswaId, $tanggal);
        }

        return redirect()->route('kegiatan.index', ['tab' => 'eskul', 'rayon_id' => $request->input('rayon_id')])
            ->with('success', 'Presensi ekstrakurikuler massal berhasil disimpan ('.count($affectedStudentIds).' siswa).');
    }

    public function storeSeniBatch(Request $request, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'seni_id' => ['required', 'exists:tb_seni_budaya,id'],
            'sesi_tanggal' => ['required', 'date'],
            'entries' => ['required', 'array', 'min:1'],
            'entries.*.siswa_id' => ['required', 'exists:tb_siswa,id'],
            'entries.*.status' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
            'entries.*.skor_aktivitas' => ['nullable', 'integer', 'min:0', 'max:100'],
            'entries.*.deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $tanggal = Carbon::parse($validated['sesi_tanggal'])->toDateString();
        $affectedStudentIds = [];

        DB::transaction(function () use ($validated, $tanggal, &$affectedStudentIds) {
            foreach ($validated['entries'] as $entry) {
                $siswa = Siswa::query()->findOrFail($entry['siswa_id']);
                $this->authorizeSiswa($siswa);

                $existing = SeniBudayaPresentase::query()
                    ->where('siswa_id', $siswa->id)
                    ->where('seni_id', $validated['seni_id'])
                    ->whereDate('sesi_tanggal', $tanggal)
                    ->first();

                $payload = [
                    'status' => $entry['status'],
                    'skor_aktivitas' => (int) ($entry['skor_aktivitas'] ?? ($entry['status'] === 'Hadir' ? 85 : 0)),
                    'deskripsi' => $entry['deskripsi'] ?? null,
                ];

                if ($existing) {
                    $existing->update($payload);
                } else {
                    SeniBudayaPresentase::query()->create(array_merge([
                        'siswa_id' => $siswa->id,
                        'seni_id' => $validated['seni_id'],
                        'sesi_tanggal' => $tanggal,
                    ], $payload));
                }

                $affectedStudentIds[] = $siswa->id;
            }
        });

        foreach (array_unique($affectedStudentIds) as $siswaId) {
            $calculator->recalculateForStudentMonth($siswaId, $tanggal);
        }

        return redirect()->route('kegiatan.index', ['tab' => 'seni', 'rayon_id' => $request->input('rayon_id')])
            ->with('success', 'Presensi seni budaya massal berhasil disimpan ('.count($affectedStudentIds).' siswa).');
    }

    public function storeEskulMaster(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_eskul' => ['required', 'string', 'max:150'],
            'pembimbing_guru' => ['required', 'string', 'max:150'],
        ]);

        Eskul::query()->create($validated);

        return redirect()->route('kegiatan.index', array_filter([
            'tab' => 'eskul',
            'rayon_id' => $request->input('rayon_id'),
        ]))->with('success', 'Ekstrakurikuler baru berhasil ditambahkan.');
    }

    public function storeSeniMaster(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_seni' => ['required', 'string', 'max:150'],
            'pembimbing_guru' => ['required', 'string', 'max:150'],
        ]);

        SeniBudaya::query()->create($validated);

        return redirect()->route('kegiatan.index', array_filter([
            'tab' => 'seni',
            'rayon_id' => $request->input('rayon_id'),
        ]))->with('success', 'Kegiatan seni budaya baru berhasil ditambahkan.');
    }

    public function destroyEskulPresensi(Request $request, EskulPresentase $presensi, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $this->authorizeSiswa($presensi->siswa);
        $siswaId = $presensi->siswa_id;
        $tanggal = $presensi->sesi_tanggal;
        $presensi->delete();

        $calculator->recalculateForStudentMonth($siswaId, $tanggal);

        return redirect()->route('kegiatan.index', array_filter([
            'tab' => 'eskul',
            'rayon_id' => $request->input('rayon_id'),
        ]))->with('success', 'Presensi eskul dihapus.');
    }

    public function destroySeniPresensi(Request $request, SeniBudayaPresentase $presensi, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $this->authorizeSiswa($presensi->siswa);
        $siswaId = $presensi->siswa_id;
        $tanggal = $presensi->sesi_tanggal;
        $presensi->delete();

        $calculator->recalculateForStudentMonth($siswaId, $tanggal);

        return redirect()->route('kegiatan.index', array_filter([
            'tab' => 'seni',
            'rayon_id' => $request->input('rayon_id'),
        ]))->with('success', 'Presensi seni budaya dihapus.');
    }
}
