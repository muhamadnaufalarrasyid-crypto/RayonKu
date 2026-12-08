@extends('layouts.app')

@section('title', 'Input Pelanggaran - Sistem Siswa Rayon')
@section('header', 'Input Pelanggaran Siswa')
@section('subheader', 'Catat pelanggaran kedisiplinan, poin penalti, bukti foto, dan pantau riwayat')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Form Catat Pelanggaran -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
            <div class="pb-3 mb-4 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Catat Pelanggaran Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Poin pelanggaran otomatis memengaruhi indeks bulanan siswa</p>
            </div>

            @if($siswas->isEmpty())
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                    Belum ada data siswa pada rayon yang Anda kelola. Tambahkan siswa terlebih dahulu di <a href="{{ route('siswa.index') }}" class="font-bold underline">Data Siswa Rayon</a>.
                </div>
            @else
                <form method="POST" action="{{ route('pelanggaran.store') }}" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Siswa</label>
                        <select name="student_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswas as $s)
                                <option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->nama }} ({{ $s->kelas }} - {{ $s->rayon->nama_rayon ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Pelanggaran</label>
                        <select id="jenis_id" name="jenis_id" required onchange="syncPoinDasar(this)" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            <option value="" data-poin="">-- Pilih Jenis Pelanggaran --</option>
                            @foreach($jenisPelanggarans as $j)
                                <option value="{{ $j->id }}" data-poin="{{ $j->poin_dasar }}" @selected(old('jenis_id') == $j->id)>[{{ $j->kategori }}] {{ $j->nama_pelanggaran }} ({{ $j->poin_dasar }} poin)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal &amp; Waktu</label>
                            <input name="tanggal_waktu" type="datetime-local" required value="{{ old('tanggal_waktu', now()->format('Y-m-d\TH:i')) }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Poin Penalti</label>
                            <input id="poin_input" name="poin" type="number" min="1" max="200" value="{{ old('poin') }}" required placeholder="5"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kronologi / Catatan (Opsional)</label>
                        <textarea name="deskripsi" rows="3" placeholder="Jelaskan kronologi kejadian..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Foto Bukti (Opsional, maks 2MB)</label>
                        <input id="bukti_foto_input" name="bukti_foto" type="file" accept="image/*" onchange="previewBuktiFoto(this)"
                            class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold hover:file:bg-indigo-100">
                        <div id="bukti-preview-wrap" class="hidden mt-2.5 rounded-xl border border-slate-200 p-2 bg-slate-50">
                            <img id="bukti-preview-img" src="" alt="Preview foto bukti" class="max-h-36 rounded-lg mx-auto object-contain">
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 text-sm shadow-sm shadow-rose-600/20 transition">
                        Simpan Catatan Pelanggaran
                    </button>
                </form>
            @endif
        </div>

        <!-- Tambah Jenis Pelanggaran -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Tambah Kategori Jenis Pelanggaran</h3>
            <p class="text-xs text-slate-500 mb-3.5">Tambahkan acuan jenis pelanggaran beserta poin standarnya</p>
            <form method="POST" action="{{ route('jenis-pelanggaran.store') }}" class="space-y-3">
                @csrf
                <input name="nama_pelanggaran" type="text" required placeholder="Nama pelanggaran baru"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                <div class="grid grid-cols-2 gap-3">
                    <input name="poin_dasar" type="number" min="1" max="100" required placeholder="Poin dasar"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                    <select name="kategori" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                        <option value="Ringan">Ringan</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Berat">Berat</option>
                    </select>
                </div>
                <button type="submit" class="w-full rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold py-2 text-xs transition">
                    + Tambah Jenis Pelanggaran
                </button>
            </form>
        </div>
    </div>

    <!-- Riwayat Pelanggaran -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden h-fit">
        <div class="p-4 sm:px-5 border-b border-slate-200/90 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Riwayat Pelanggaran ({{ $laporans->total() }})</h2>
                <p class="text-xs text-slate-500">Daftar kejadian kedisiplinan yang tercatat di sistem</p>
            </div>
            <form method="GET" action="{{ route('pelanggaran.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIS siswa..."
                    class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 outline-none">
                <input type="month" name="bulan" value="{{ $bulan }}"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 outline-none">
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">Filter</button>
                @if($search || $bulan)
                    <a href="{{ route('pelanggaran.index') }}" class="px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Pelanggaran</th>
                        <th class="px-4 py-3 text-center">Poin</th>
                        <th class="px-4 py-3 text-center">Bukti</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporans as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap tabular-nums">{{ $item->tanggal_waktu->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('siswa.show', $item->student_id) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition">{{ $item->siswa->nama }}</a>
                                <div class="text-xs text-slate-500">{{ $item->siswa->kelas }} &middot; {{ $item->siswa->rayon->nama_rayon ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $item->jenis->kategori === 'Berat' ? 'bg-rose-100 text-rose-800' : ($item->jenis->kategori === 'Sedang' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $item->jenis->kategori }}
                                    </span>
                                    <span class="font-semibold text-slate-800">{{ $item->jenis->nama_pelanggaran }}</span>
                                </div>
                                @if($item->deskripsi)
                                    <div class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $item->deskripsi }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-100 text-rose-700 tabular-nums">+{{ $item->poin }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($item->bukti_foto)
                                    <button type="button" onclick="openBuktiModal('{{ route('pelanggaran.bukti', $item) }}', '{{ addslashes($item->siswa->nama) }}')"
                                        class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                                        Lihat Foto
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <form method="POST" action="{{ route('pelanggaran.destroy', $item) }}" data-confirm="Hapus catatan pelanggaran {{ $item->siswa->nama }} (+{{ $item->poin }} poin)?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold hover:bg-rose-50 transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">Belum ada riwayat pelanggaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($laporans->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/40">{{ $laporans->links() }}</div>
        @endif
    </div>
</div>

<!-- Modal Preview Foto Bukti -->
<div id="bukti-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-xl w-full overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
            <h3 id="bukti-modal-title" class="text-sm font-bold text-slate-900">Foto Bukti Pelanggaran</h3>
            <button type="button" onclick="closeBuktiModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-4 bg-slate-100 flex items-center justify-center">
            <img id="bukti-modal-img" src="" alt="Bukti Pelanggaran" class="max-h-[70vh] rounded-xl object-contain shadow-sm">
        </div>
        <div class="px-5 py-3 border-t border-slate-200 flex justify-end gap-2 bg-white">
            <a id="bukti-modal-link" href="#" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">Buka di Tab Baru &nearr;</a>
            <button type="button" onclick="closeBuktiModal()" class="px-3.5 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-semibold">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function syncPoinDasar(select) {
    const opt = select.options[select.selectedIndex];
    const poin = opt ? opt.getAttribute('data-poin') : '';
    if (poin) {
        document.getElementById('poin_input').value = poin;
    }
}

function previewBuktiFoto(input) {
    const wrap = document.getElementById('bukti-preview-wrap');
    const img = document.getElementById('bukti-preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        wrap.classList.add('hidden');
    }
}

function openBuktiModal(url, studentName) {
    document.getElementById('bukti-modal-title').textContent = 'Bukti Pelanggaran — ' + studentName;
    document.getElementById('bukti-modal-img').src = url;
    document.getElementById('bukti-modal-link').href = url;
    document.getElementById('bukti-modal').classList.remove('hidden');
}

function closeBuktiModal() {
    document.getElementById('bukti-modal').classList.add('hidden');
    document.getElementById('bukti-modal-img').src = '';
}
</script>
@endpush
