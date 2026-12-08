<?php

namespace App\Http\Controllers;

use App\Models\PembimbingSiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $users = User::query()
            ->with('pembimbing.rayons')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('role')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'pembimbing'])],
            'nip' => ['nullable', 'string', 'max:50'],
            'nomor_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(6)],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::query()->create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'is_active' => true,
                'password' => $validated['password'],
            ]);

            if ($validated['role'] === 'pembimbing') {
                PembimbingSiswa::query()->create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $validated['name'],
                    'nip' => $validated['nip'] ?? null,
                    'nomor_hp' => $validated['nomor_hp'] ?: '-',
                ]);
            }
        });

        return redirect()->route('users.index')->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'pembimbing'])],
            'is_active' => ['required', 'boolean'],
            'nip' => ['nullable', 'string', 'max:50'],
            'nomor_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', Password::min(6)],
        ]);

        if ($user->id === auth()->id() && ! (bool) $validated['is_active']) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang login.');
        }

        DB::transaction(function () use ($user, $validated) {
            $payload = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'is_active' => (bool) $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];
            }

            $user->update($payload);

            if ($validated['role'] === 'pembimbing') {
                PembimbingSiswa::query()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nama_lengkap' => $validated['name'],
                        'nip' => $validated['nip'] ?? null,
                        'nomor_hp' => $validated['nomor_hp'] ?: '-',
                    ]
                );
            }
        });

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang login.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
