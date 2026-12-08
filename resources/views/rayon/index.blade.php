@extends('layouts.app')

@section('title', 'Master Data Rayon - Sistem Siswa Rayon')
@section('header', 'Data Rayon')
@section('subheader', 'Pengelolaan kelompok rayon dan pembimbing penanggung jawab')

@section('content')
<!-- Summary Strip -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Rayon</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ $rayons->count() }}</div>
        </div>
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa Terdaftar</div>
            <div class="text-2xl font-extrabold text-indigo-600 mt-1 tabular-nums">{{ $rayons->sum('siswas_count') }}</div>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rayon Tanpa Pembimbing</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ $rayons->whereNull('pembimbing_id')->count() }}</div>
        </div>
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Form Tambah Rayon -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 h-fit">
        <div class="pb-3 mb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Tambah Rayon Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelompok pembinaan siswa berdasarkan wilayah</p>
        </div>

        <form method="POST" action="{{ route('rayon.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Rayon</label>
                <input name="nama_rayon" type="text" value="{{ old('nama_rayon') }}" required placeholder="Contoh: Rayon Cicurug 2"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
            </div>

            @if(auth()->user()->isAdmin())
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pembimbing Rayon</label>
                    <select name="pembimbing_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        <option value="">-- Pilih Pembimbing --</option>
                        @foreach($pembimbings as $p)
                            <option value="{{ $p->id }}" @selected(old('pembimbing_id') == $p->id)>{{ $p->nama_lengkap }} ({{ $p->nomor_hp }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Wilayah (Opsional)</label>
                <textarea name="deskripsi" rows="3" placeholder="Keterangan cakupan wilayah rayon"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 text-sm shadow-sm shadow-indigo-600/20 transition">
                Simpan Rayon
            </button>
        </form>
    </div>

    <!-- Daftar Rayon -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden h-fit">
        <div class="px-5 py-4 border-b border-slate-200/90 flex items-center justify-between bg-slate-50/50">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Rayon ({{ $rayons->count() }})</h2>
                <p class="text-xs text-slate-500">Klik "Lihat Siswa" untuk mengelola siswa pada rayon terkait</p>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($rayons as $rayon)
                <div class="p-5 hover:bg-slate-50/50 transition space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-slate-900 text-base">{{ $rayon->nama_rayon }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100 tabular-nums">
                                    {{ $rayon->siswas_count }} Siswa
                                </span>
                            </div>
                            <div class="text-xs text-slate-500 mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span>Pembimbing:</span>
                                @if($rayon->pembimbing)
                                    <span class="font-semibold text-slate-700">{{ $rayon->pembimbing->nama_lengkap }}</span>
                                    @if($rayon->pembimbing->nomor_hp && $rayon->pembimbing->nomor_hp !== '-')
                                        <span class="text-slate-400">&middot; {{ $rayon->pembimbing->nomor_hp }}</span>
                                    @endif
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold">Belum ditentukan</span>
                                @endif
                            </div>
                            @if($rayon->deskripsi)
                                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">{{ $rayon->deskripsi }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('siswa.index', ['rayon_id' => $rayon->id]) }}"
                                class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100 transition">
                                Lihat Siswa
                            </a>
                            <button type="button" onclick="document.getElementById('edit-rayon-{{ $rayon->id }}').classList.toggle('hidden')"
                                class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('rayon.destroy', $rayon) }}" data-confirm="Hapus rayon {{ $rayon->nama_rayon }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <form id="edit-rayon-{{ $rayon->id }}" method="POST" action="{{ route('rayon.update', $rayon) }}" class="hidden bg-slate-50 rounded-xl p-4 space-y-3 border border-slate-200">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Rayon</label>
                                <input name="nama_rayon" type="text" value="{{ $rayon->nama_rayon }}" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                            </div>
                            @if(auth()->user()->isAdmin())
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pembimbing</label>
                                    <select name="pembimbing_id" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                                        <option value="">-- Pilih Pembimbing --</option>
                                        @foreach($pembimbings as $p)
                                            <option value="{{ $p->id }}" @selected($rayon->pembimbing_id === $p->id)>{{ $p->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi</label>
                            <input name="deskripsi" type="text" value="{{ $rayon->deskripsi }}"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('edit-rayon-{{ $rayon->id }}').classList.add('hidden')" class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">Belum ada data rayon. Silakan tambahkan rayon baru.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
