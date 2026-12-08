<?php

namespace App\Http\Controllers;

use App\Models\PembimbingSiswa;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($validated['login']);
        $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::query()->where($loginField, $loginInput)->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Username/email atau kata sandi tidak sesuai.']);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        try {
            $rayons = Rayon::query()
                ->whereNull('pembimbing_id')
                ->orderBy('nama_rayon')
                ->get();
        } catch (\Throwable) {
            $rayons = collect();
        }

        return view('auth.register', compact('rayons'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:50'],
            'nomor_hp' => ['required', 'string', 'max:30'],
            'rayon_id' => ['nullable', 'exists:tb_rayon,id'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::query()->create([
                'name' => $validated['nama_lengkap'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => 'pembimbing',
                'is_active' => true,
                'password' => $validated['password'],
            ]);

            $pembimbing = PembimbingSiswa::query()->create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nip' => $validated['nip'] ?? null,
                'nomor_hp' => $validated['nomor_hp'],
            ]);

            if (! empty($validated['rayon_id'])) {
                Rayon::query()
                    ->where('id', $validated['rayon_id'])
                    ->whereNull('pembimbing_id')
                    ->update(['pembimbing_id' => $pembimbing->id]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi pembimbing berhasil! Selamat datang di sistem.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
