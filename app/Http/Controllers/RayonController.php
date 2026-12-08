<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRayonScope;
use App\Models\PembimbingSiswa;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RayonController extends Controller
{
    use ResolvesRayonScope;

    public function index(): View
    {
        $rayons = $this->scopedRayonsQuery()
            ->withCount('siswas')
            ->orderBy('nama_rayon')
            ->get();

        $pembimbings = PembimbingSiswa::query()
            ->with('user')
            ->orderBy('nama_lengkap')
            ->get();

        return view('rayon.index', compact('rayons', 'pembimbings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama_rayon' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'pembimbing_id' => ['nullable', 'exists:tb_pembimbing_siswa,id'],
        ]);

        $pembimbingId = $user->isAdmin()
            ? ($validated['pembimbing_id'] ?? null)
            : $user->pembimbing?->id;

        Rayon::query()->create([
            'nama_rayon' => $validated['nama_rayon'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'pembimbing_id' => $pembimbingId,
        ]);

        return redirect()->route('rayon.index')->with('success', 'Data rayon berhasil ditambahkan.');
    }

    public function update(Request $request, Rayon $rayon): RedirectResponse
    {
        $this->authorizeRayonId($rayon->id);

        $validated = $request->validate([
            'nama_rayon' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'pembimbing_id' => ['nullable', 'exists:tb_pembimbing_siswa,id'],
        ]);

        $payload = [
            'nama_rayon' => $validated['nama_rayon'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        if ($request->user()->isAdmin()) {
            $payload['pembimbing_id'] = $validated['pembimbing_id'] ?? null;
        }

        $rayon->update($payload);

        return redirect()->route('rayon.index')->with('success', 'Data rayon berhasil diperbarui.');
    }

    public function destroy(Rayon $rayon): RedirectResponse
    {
        $this->authorizeRayonId($rayon->id);

        if ($rayon->siswas()->exists()) {
            return back()->with('error', 'Rayon tidak dapat dihapus karena masih memiliki data siswa.');
        }

        $rayon->delete();

        return redirect()->route('rayon.index')->with('success', 'Data rayon berhasil dihapus.');
    }
}
