<?php

namespace App\Http\Controllers;

use App\Models\PembimbingSiswa;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\PerkembanganCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $user->load('pembimbing.rayons');

        $settings = [
            'nama_sekolah' => SystemSetting::getValue('nama_sekolah', 'SMK Rayon Pembinaan'),
            'bobot_disiplin' => SystemSetting::getValue('bobot_disiplin', '40'),
            'bobot_eskul' => SystemSetting::getValue('bobot_eskul', '30'),
            'bobot_seni' => SystemSetting::getValue('bobot_seni', '30'),
            'wa_api_url' => SystemSetting::getValue('wa_api_url', ''),
            'wa_api_token' => SystemSetting::getValue('wa_api_token', ''),
        ];

        return view('settings.index', compact('user', 'settings'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'nip' => ['nullable', 'string', 'max:50'],
            'nomor_hp' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $photoPath = $user->photo_path;

        if ($request->boolean('remove_photo') && $photoPath) {
            Storage::disk('public')->delete($photoPath);
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('profile-photos', 'public');
            if ($photoPath && $photoPath !== $newPhotoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $newPhotoPath;
        }

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'photo_path' => $photoPath,
        ]);

        if ($user->isPembimbing() || $user->pembimbing()->exists()) {
            PembimbingSiswa::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => $validated['name'],
                    'nip' => $validated['nip'] ?? null,
                    'nomor_hp' => ($validated['nomor_hp'] ?? null) ?: '-',
                ]
            );
        }

        return redirect()->route('settings.index')->with('success', 'Profil akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update(['password' => $validated['password']]);

        return redirect()->route('settings.index')->with('success', 'Kata sandi berhasil diubah.');
    }

    public function updateSystem(Request $request, PerkembanganCalculatorService $calculator): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat mengubah konfigurasi sistem.');
        }

        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'bobot_disiplin' => ['required', 'numeric', 'min:0', 'max:100'],
            'bobot_eskul' => ['required', 'numeric', 'min:0', 'max:100'],
            'bobot_seni' => ['required', 'numeric', 'min:0', 'max:100'],
            'wa_api_url' => ['nullable', 'url', 'max:255'],
            'wa_api_token' => ['nullable', 'string', 'max:255'],
        ]);

        $sum = (float) $validated['bobot_disiplin'] + (float) $validated['bobot_eskul'] + (float) $validated['bobot_seni'];
        if (abs($sum - 100) > 0.01) {
            return back()->withErrors(['bobot_disiplin' => 'Total bobot (Kedisiplinan + Eskul + Seni Budaya) harus berjumlah 100%.'])->withInput();
        }

        foreach ($validated as $key => $value) {
            SystemSetting::setValue($key, $value);
        }

        $calculator->recalculateMonthForAll(now()->startOfMonth());

        return redirect()->route('settings.index')->with('success', 'Konfigurasi sistem berhasil disimpan & indeks bulan ini diperbarui.');
    }
}
