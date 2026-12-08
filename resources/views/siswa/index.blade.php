@extends('layouts.app')

@section('title', 'Data Siswa Rayon - Sistem Siswa Rayon')
@section('header', 'Data Siswa Rayon')
@section('subheader', 'Kelola data induk siswa dan pantau indeks perkembangan individu')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Form Tambah Siswa -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 h-fit">
        <div class="pb-3 mb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Tambah Siswa Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Masukkan data induk siswa &amp; kontak resmi orang tua</p>
        </div>

        @if($rayons->isEmpty())
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                Anda belum memiliki rayon binaan. Silakan tambahkan data rayon terlebih dahulu di menu <a href="{{ route('rayon.index') }}" class="font-bold underline">Data Rayon</a>.
            </div>
        @else
            <form method="POST" action="{{ route('siswa.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rayon</label>
                    <select name="rayon_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        @foreach($rayons as $r)
                            <option value="{{ $r->id }}" @selected(old('rayon_id', $rayonFilter) == $r->id)>{{ $r->nama_rayon }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIS</label>
                        <input name="nis" type="text" value="{{ old('nis') }}" required placeholder="12400xxx"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                        <input name="kelas" type="text" value="{{ old('kelas') }}" required placeholder="XI PPLG 1"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Siswa</label>
                    <input name="nama" type="text" value="{{ old('nama') }}" required placeholder="Nama lengkap siswa"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Orang Tua / Wali</label>
                    <input name="ortu_nama" type="text" value="{{ old('ortu_nama') }}" required placeholder="Nama orang tua / wali"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Ortu</label>
                        <input name="ortu_wa" type="text" value="{{ old('ortu_wa') }}" required placeholder="0813xxxx"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Ortu (Opsional)</label>
                        <input name="ortu_email" type="email" value="{{ old('ortu_email') }}" placeholder="ortu@mail.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 text-sm shadow-sm shadow-indigo-600/20 transition">
                    Simpan Data Siswa
                </button>
            </form>
        @endif
    </div>

    <!-- Tabel Siswa -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden h-fit">
        <div class="p-4 sm:px-5 border-b border-slate-200/90 bg-slate-50/50 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Daftar Siswa Binaan ({{ $siswas->total() }})</h2>
                @if($search || $rayonFilter || $kelasFilter)
                    <a href="{{ route('siswa.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Reset Filter</a>
                @endif
            </div>
            <form method="GET" action="{{ route('siswa.index') }}" class="flex flex-wrap items-center gap-2 w-full">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIS, atau ortu..."
                    class="flex-1 min-w-[180px] rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 outline-none">
                <select name="rayon_id" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                    <option value="">Semua Rayon</option>
                    @foreach($rayons as $r)
                        <option value="{{ $r->id }}" @selected($rayonFilter === $r->id)>{{ $r->nama_rayon }}</option>
                    @endforeach
                </select>
                <select name="kelas" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasOptions as $k)
                        <option value="{{ $k }}" @selected($kelasFilter === $k)>{{ $k }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Siswa</th>
                        <th class="px-4 py-3">Rayon</th>
                        <th class="px-4 py-3">Orang Tua / WA</th>
                        <th class="px-4 py-3 text-center">Indeks Bulan Ini</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($siswas as $siswa)
                        @php
                            $rekap = $siswa->presentases->first();
                            $initials = collect(explode(' ', trim($siswa->nama)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('') ?: 'S';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <a href="{{ route('siswa.show', $siswa) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition">
                                            {{ $siswa->nama }}
                                        </a>
                                        <div class="text-xs text-slate-500 tabular-nums">NIS: {{ $siswa->nis }} &middot; {{ $siswa->kelas }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-slate-600">{{ $siswa->rayon->nama_rayon ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <div class="text-xs font-semibold text-slate-800">{{ $siswa->ortu_nama }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">{{ $siswa->ortu_wa }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($rekap)
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="font-extrabold text-slate-900 tabular-nums">{{ number_format($rekap->total_index, 1) }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $rekap->tren === 'Positif' ? 'bg-emerald-50 text-emerald-700' : ($rekap->tren === 'Negatif' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600') }}">
                                            {{ $rekap->tren }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('siswa.show', $siswa) }}" class="px-2.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100 transition">Detail</a>
                                    <button type="button" onclick="document.getElementById('edit-siswa-{{ $siswa->id }}').classList.toggle('hidden')"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">Edit</button>
                                    <form method="POST" action="{{ route('siswa.destroy', $siswa) }}" data-confirm="Hapus data siswa {{ $siswa->nama }}? Seluruh riwayat terkait siswa ini akan ikut terhapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold hover:bg-rose-50 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-siswa-{{ $siswa->id }}" class="hidden bg-slate-50">
                            <td colspan="5" class="px-5 py-4">
                                <form method="POST" action="{{ route('siswa.update', $siswa) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Rayon</label>
                                        <select name="rayon_id" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                            @foreach($rayons as $r)
                                                <option value="{{ $r->id }}" @selected($siswa->rayon_id === $r->id)>{{ $r->nama_rayon }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">NIS</label>
                                        <input name="nis" value="{{ $siswa->nis }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Nama</label>
                                        <input name="nama" value="{{ $siswa->nama }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Kelas</label>
                                        <input name="kelas" value="{{ $siswa->kelas }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">Nama Ortu</label>
                                        <input name="ortu_nama" value="{{ $siswa->ortu_nama }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-600">WA Ortu</label>
                                        <input name="ortu_wa" value="{{ $siswa->ortu_wa }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="text-[11px] font-semibold text-slate-600">Email Ortu</label>
                                        <input name="ortu_email" type="email" value="{{ $siswa->ortu_email }}" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" onclick="document.getElementById('edit-siswa-{{ $siswa->id }}').classList.add('hidden')" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600">Batal</button>
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Simpan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Data siswa tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswas->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/40">{{ $siswas->links() }}</div>
        @endif
    </div>
</div>
@endsection
