@extends('layouts.app')

@section('title', 'Pengaturan - Sistem Siswa Rayon')
@section('header', 'Pengaturan Akun & Sistem')
@section('subheader', 'Perbarui profil pribadi, ubah kata sandi, dan konfigurasi bobot penilaian')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Profil Pembimbing -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
        <div class="pb-3 mb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Profil Pribadi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Informasi identitas, foto profil, dan kontak pembimbing rayon</p>
        </div>

        @php
            $profileInitials = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('') ?: 'SR';
            $profilePhotoUrl = $user->photo_path ? asset('storage/'.ltrim($user->photo_path, '/')) : null;
            $profileRayons = $user->isAdmin()
                ? collect(['Semua Rayon (Administrator)'])
                : ($user->pembimbing?->rayons?->pluck('nama_rayon')->filter()->values() ?? collect());
        @endphp

        <form method="POST" action="{{ route('settings.profile') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="flex flex-col sm:flex-row sm:items-start gap-4 p-4 rounded-xl border border-slate-200 bg-slate-50/60">
                <div class="w-20 h-20 rounded-2xl overflow-hidden bg-indigo-600 text-white flex items-center justify-center text-xl font-bold shrink-0 ring-2 ring-white shadow-sm">
                    @if($profilePhotoUrl)
                        <img id="profile-photo-preview" src="{{ $profilePhotoUrl }}" alt="Foto profil" class="w-full h-full object-cover">
                        <span id="profile-photo-initials" class="hidden">{{ $profileInitials }}</span>
                    @else
                        <img id="profile-photo-preview" src="" alt="Foto profil" class="w-full h-full object-cover hidden">
                        <span id="profile-photo-initials">{{ $profileInitials }}</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1 space-y-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Profil</label>
                        <input name="photo" type="file" accept="image/*" onchange="previewProfilePhoto(this)"
                            class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="text-[11px] text-slate-500 mt-1">Format JPG/PNG, maksimal 2MB. Foto akan tampil di pojok kanan atas.</p>
                    </div>
                    @if($profilePhotoUrl)
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span>Hapus foto profil saat ini</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Peran Akun</label>
                    <div class="w-full rounded-xl border border-slate-200 bg-slate-100/80 px-3.5 py-2.5 text-sm text-slate-700">
                        <span class="inline-flex items-center gap-2 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->isAdmin() ? 'bg-amber-500' : 'bg-indigo-600' }}"></span>
                            {{ $user->isAdmin() ? 'Administrator' : 'Pembimbing Rayon' }}
                        </span>
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rayon yang Diurus</label>
                    <div class="w-full rounded-xl border border-slate-200 bg-slate-100/80 px-3.5 py-2.5 text-sm min-h-[42px]">
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($profileRayons as $rayonName)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-white text-slate-700 text-[11px] font-medium border border-slate-200">
                                    {{ $rayonName }}
                                </span>
                            @empty
                                <span class="text-xs text-rose-600 font-medium">Belum ada rayon ditugaskan. Hubungi administrator.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input name="name" type="text" value="{{ old('name', $user->pembimbing?->nama_lengkap ?? $user->name) }}" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <input name="username" type="text" value="{{ old('username', $user->username) }}" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">NIP</label>
                    <input name="nip" type="text" value="{{ old('nip', $user->pembimbing?->nip) }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WA</label>
                    <input name="nomor_hp" type="text" value="{{ old('nomor_hp', $user->pembimbing?->nomor_hp) }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shadow-indigo-600/20 transition">
                Simpan Profil
            </button>
        </form>
    </div>

    <!-- Ubah Password -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
        <div class="pb-3 mb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Ubah Kata Sandi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan kata sandi yang kuat minimal 6 karakter</p>
        </div>

        <form method="POST" action="{{ route('settings.password') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                <input name="current_password" type="password" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                <input name="password" type="password" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input name="password_confirmation" type="password" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                Ubah Kata Sandi
            </button>
        </form>
    </div>
</div>

@if($user->isAdmin())
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
    <div class="pb-3 mb-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-base font-bold text-slate-900">Konfigurasi Sistem &amp; Bobot Kalkulasi (Admin)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pengaturan bobot indeks perkembangan (total harus 100%) dan integrasi WhatsApp API opsional</p>
        </div>
        <span id="bobot-total-badge" class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 tabular-nums">
            Total Bobot: 100%
        </span>
    </div>

    <form method="POST" action="{{ route('settings.system') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        @method('PUT')
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sekolah / Institusi</label>
            <input name="nama_sekolah" type="text" value="{{ old('nama_sekolah', $settings['nama_sekolah']) }}" required
                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
        </div>
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bobot Kedisiplinan (%)</label>
                <input id="bobot_disiplin" name="bobot_disiplin" type="number" step="1" min="0" max="100" value="{{ old('bobot_disiplin', $settings['bobot_disiplin']) }}" required oninput="updateBobotSum()"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm tabular-nums focus:bg-white focus:border-indigo-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bobot Eskul (%)</label>
                <input id="bobot_eskul" name="bobot_eskul" type="number" step="1" min="0" max="100" value="{{ old('bobot_eskul', $settings['bobot_eskul']) }}" required oninput="updateBobotSum()"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm tabular-nums focus:bg-white focus:border-indigo-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bobot Seni Budaya (%)</label>
                <input id="bobot_seni" name="bobot_seni" type="number" step="1" min="0" max="100" value="{{ old('bobot_seni', $settings['bobot_seni']) }}" required oninput="updateBobotSum()"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm tabular-nums focus:bg-white focus:border-indigo-500 outline-none transition">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Endpoint WhatsApp API (Opsional)</label>
            <input name="wa_api_url" type="url" value="{{ old('wa_api_url', $settings['wa_api_url']) }}" placeholder="https://api.fonnte.com/send"
                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Token WhatsApp API (Opsional)</label>
            <input name="wa_api_token" type="text" value="{{ old('wa_api_token', $settings['wa_api_token']) }}" placeholder="Token gateway WA"
                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
        </div>
        <div class="md:col-span-2 pt-1">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shadow-indigo-600/20 transition">
                Simpan Konfigurasi &amp; Hitung Ulang Indeks
            </button>
        </div>
    </form>
</div>
@endif
@endsection

@push('scripts')
<script>
function updateBobotSum() {
    const d = Number(document.getElementById('bobot_disiplin')?.value || 0);
    const e = Number(document.getElementById('bobot_eskul')?.value || 0);
    const s = Number(document.getElementById('bobot_seni')?.value || 0);
    const sum = d + e + s;
    const badge = document.getElementById('bobot-total-badge');
    if (!badge) return;
    badge.textContent = 'Total Bobot: ' + sum + '%';
    badge.className = 'px-3 py-1 rounded-full text-xs font-bold tabular-nums border ' +
        (Math.abs(sum - 100) <= 0.01
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
            : 'bg-rose-50 text-rose-700 border-rose-200');
}

function previewProfilePhoto(input) {
    const file = input.files && input.files[0];
    const preview = document.getElementById('profile-photo-preview');
    const initials = document.getElementById('profile-photo-initials');
    if (!file || !preview) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        if (initials) initials.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

document.addEventListener('DOMContentLoaded', updateBobotSum);
</script>
@endpush
