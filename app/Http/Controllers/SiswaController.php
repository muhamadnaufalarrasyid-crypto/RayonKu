<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRayonScope;
use App\Models\Siswa;
use App\Services\PerkembanganCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    use ResolvesRayonScope;

    public function index(Request $request, PerkembanganCalculatorService $calculator): View
    {
        $search = $request->string('q')->toString();
        $rayonFilter = $request->integer('rayon_id');
        $kelasFilter = $request->string('kelas')->toString();

        $rayons = $this->scopedRayonsQuery()->orderBy('nama_rayon')->get();
        $currentMonth = now()->startOfMonth();
        $currentMonthStr = $currentMonth->toDateString();

        $siswas = $this->scopedSiswaQuery()
            ->with(['presentases' => fn ($q) => $q->whereDate('bulan_tahun', $currentMonthStr)])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('ortu_nama', 'like', "%{$search}%");
                });
            })
            ->when($rayonFilter, fn ($q) => $q->where('rayon_id', $rayonFilter))
            ->when($kelasFilter, fn ($q) => $q->where('kelas', $kelasFilter))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $missingCalculated = false;
        foreach ($siswas->getCollection() as $siswaItem) {
            if ($siswaItem->presentases->isEmpty()) {
                $calculator->recalculateForStudentMonth($siswaItem->id, $currentMonth);
                $missingCalculated = true;
            }
        }

        if ($missingCalculated) {
            $siswas->getCollection()->load([
                'presentases' => fn ($q) => $q->whereDate('bulan_tahun', $currentMonthStr),
            ]);
        }

        $kelasOptions = $this->scopedSiswaQuery()
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('siswa.index', compact('siswas', 'rayons', 'kelasOptions', 'search', 'rayonFilter', 'kelasFilter'));
    }

    public function show(Siswa $siswa, PerkembanganCalculatorService $calculator): View
    {
        $this->authorizeSiswa($siswa);

        $currentMonth = now()->startOfMonth();
        $calculator->recalculateForStudentMonth($siswa->id, $currentMonth);

        $siswa->load('rayon.pembimbing');

        $history = $siswa->presentases()
            ->orderBy('bulan_tahun')
            ->get();

        $pelanggarans = $siswa->pelanggarans()
            ->with('jenis')
            ->orderByDesc('tanggal_waktu')
            ->limit(20)
            ->get();

        $eskulPresensis = $siswa->eskulPresensis()
            ->with('eskul')
            ->orderByDesc('sesi_tanggal')
            ->limit(20)
            ->get();

        $seniPresensis = $siswa->seniPresensis()
            ->with('seni')
            ->orderByDesc('sesi_tanggal')
            ->limit(20)
            ->get();

        $chartLabels = $history->map(fn ($row) => Carbon::parse($row->bulan_tahun)->translatedFormat('M Y'))->values();
        $chartIndexes = $history->pluck('total_index')->values();
        $chartEskul = $history->pluck('persentase_kehadiran_eskul')->values();
        $chartSeni = $history->pluck('persentase_kehadiran_seni')->values();

        return view('siswa.show', compact(
            'siswa',
            'history',
            'pelanggarans',
            'eskulPresensis',
            'seniPresensis',
            'chartLabels',
            'chartIndexes',
            'chartEskul',
            'chartSeni',
        ));
    }

    public function store(Request $request, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'rayon_id' => ['required', 'exists:tb_rayon,id'],
            'nis' => ['required', 'string', 'max:50', 'unique:tb_siswa,nis'],
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'ortu_nama' => ['required', 'string', 'max:255'],
            'ortu_wa' => ['required', 'string', 'max:30'],
            'ortu_email' => ['nullable', 'email', 'max:255'],
        ], [
            'nis.unique' => 'NIS siswa sudah terdaftar.',
        ]);

        $this->authorizeRayonId((int) $validated['rayon_id']);

        $siswa = Siswa::query()->create($validated);
        $calculator->recalculateForStudentMonth($siswa->id, now()->startOfMonth());

        return redirect()->route('siswa.index')->with('success', "Data siswa {$siswa->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $this->authorizeSiswa($siswa);

        $validated = $request->validate([
            'rayon_id' => ['required', 'exists:tb_rayon,id'],
            'nis' => ['required', 'string', 'max:50', Rule::unique('tb_siswa', 'nis')->ignore($siswa->id)],
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'ortu_nama' => ['required', 'string', 'max:255'],
            'ortu_wa' => ['required', 'string', 'max:30'],
            'ortu_email' => ['nullable', 'email', 'max:255'],
        ]);

        $this->authorizeRayonId((int) $validated['rayon_id']);

        $siswa->update($validated);

        return redirect()->route('siswa.index')->with('success', "Data siswa {$siswa->nama} berhasil diperbarui.");
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $this->authorizeSiswa($siswa);

        $nama = $siswa->nama;
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', "Data siswa {$nama} berhasil dihapus.");
    }
}
