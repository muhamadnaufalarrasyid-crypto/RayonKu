@extends('layouts.app')

@section('title', 'Manajemen User - Sistem Siswa Rayon')
@section('header', 'Manajemen User & Hak Akses')
@section('subheader', 'Kelola akun Admin dan Pembimbing Rayon beserta status akses')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Tambah User -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 h-fit">
        <div class="pb-3 mb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Tambah Akun Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Buat akun Administrator atau Pembimbing Rayon</p>
        </div>

        <form method="POST" action="{{ route('users.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input name="name" type="text" value="{{ old('name') }}" required placeholder="Nama lengkap & gelar"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <input name="username" type="text" value="{{ old('username') }}" required placeholder="username"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
                    <select name="role" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                        <option value="pembimbing" @selected(old('role') === 'pembimbing')>Pembimbing Rayon</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" required placeholder="nama@sekolah.sch.id"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">NIP (Opsional)</label>
                    <input name="nip" type="text" value="{{ old('nip') }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WA</label>
                    <input name="nomor_hp" type="text" value="{{ old('nomor_hp') }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Awal</label>
                <input name="password" type="password" required placeholder="Minimal 6 karakter"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
            </div>
            <button type="submit" class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 text-sm shadow-sm shadow-indigo-600/20 transition">
                Tambah Akun
            </button>
        </form>
    </div>

    <!-- Daftar User -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden h-fit">
        <div class="p-4 sm:px-5 border-b border-slate-200/90 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Pengguna ({{ $users->total() }})</h2>
                <p class="text-xs text-slate-500">Atur role, status aktif, atau reset kata sandi pengguna</p>
            </div>
            <form method="GET" action="{{ route('users.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / username..." class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 outline-none">
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">Cari</button>
                @if($search)
                    <a href="{{ route('users.index') }}" class="px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-4 py-3">Role &amp; Rayon</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500">{{ '@' . $u->username }} &middot; {{ $u->email }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $u->role === 'admin' ? 'bg-amber-50 text-amber-800 border border-amber-200/70' : 'bg-indigo-50 text-indigo-700 border border-indigo-200/70' }}">
                                    {{ strtoupper($u->role) }}
                                </span>
                                @if($u->pembimbing && $u->pembimbing->rayons->isNotEmpty())
                                    <div class="text-xs text-slate-500 mt-1">{{ $u->pembimbing->rayons->pluck('nama_rayon')->join(', ') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="document.getElementById('edit-user-{{ $u->id }}').classList.toggle('hidden')"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Edit</button>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" data-confirm="Hapus akun {{ $u->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-user-{{ $u->id }}" class="hidden bg-slate-50">
                            <td colspan="4" class="px-5 py-4">
                                <form method="POST" action="{{ route('users.update', $u) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Nama</label>
                                        <input name="name" value="{{ $u->name }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Username</label>
                                        <input name="username" value="{{ $u->username }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Email</label>
                                        <input name="email" type="email" value="{{ $u->email }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Role</label>
                                        <select name="role" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                            <option value="pembimbing" @selected($u->role === 'pembimbing')>Pembimbing</option>
                                            <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Status</label>
                                        <select name="is_active" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                            <option value="1" @selected($u->is_active)>Aktif</option>
                                            <option value="0" @selected(! $u->is_active)>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Reset Password (Opsional)</label>
                                        <input name="password" type="password" placeholder="Kosongkan jika tetap" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">NIP</label>
                                        <input name="nip" value="{{ $u->pembimbing?->nip }}" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">No. HP / WA</label>
                                        <input name="nomor_hp" value="{{ $u->pembimbing?->nomor_hp }}" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" onclick="document.getElementById('edit-user-{{ $u->id }}').classList.add('hidden')" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600">Batal</button>
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Simpan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/40">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
