<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Perkembangan Siswa - {{ $summary['siswa']->nama }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F5F7FB] text-slate-800 font-sans antialiased py-8 px-4">
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg border border-slate-200/90 overflow-hidden">
    <!-- Institutional Header -->
    <div class="bg-gradient-to-r from-[#272462] via-[#3F3A96] to-[#4F46E5] text-white p-6 sm:p-7 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="text-[11px] uppercase tracking-[0.14em] text-indigo-200 font-bold">{{ $summary['nama_sekolah'] }}</div>
            <h1 class="text-xl sm:text-2xl font-extrabold mt-1 tracking-tight">Laporan Perkembangan Siswa Rayon</h1>
            <p class="text-xs text-indigo-100/90 mt-1">Periode Penilaian: {{ $summary['periode']->translatedFormat('F Y') }}</p>
        </div>
        <a href="{{ route('laporan.publik.pdf', $laporan->public_token) }}"
            class="px-4 py-2.5 rounded-xl bg-white text-[#3F3A96] hover:bg-indigo-50 text-xs font-bold shadow-md transition inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Unduh Rapor PDF</span>
        </a>
    </div>

    <div class="p-6 sm:p-7 space-y-6">
        <!-- Student Metadata -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-slate-50 rounded-xl p-4 border border-slate-200/80 text-sm">
            <div><span class="text-slate-500 text-xs block">Nama Siswa</span><span class="font-bold text-slate-900">{{ $summary['siswa']->nama }}</span></div>
            <div><span class="text-slate-500 text-xs block">NIS / Kelas</span><span class="font-semibold text-slate-800">{{ $summary['siswa']->nis }} / {{ $summary['siswa']->kelas }}</span></div>
            <div><span class="text-slate-500 text-xs block">Kelompok Rayon</span><span class="font-semibold text-slate-800">{{ $summary['siswa']->rayon->nama_rayon ?? '-' }}</span></div>
            <div><span class="text-slate-500 text-xs block">Pembimbing Rayon</span><span class="font-semibold text-slate-800">{{ $summary['siswa']->rayon->pembimbing->nama_lengkap ?? '-' }}</span></div>
        </div>

        <!-- Score Summary -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
            <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-100">
                <div class="text-xs text-indigo-700 font-semibold">Indeks Total</div>
                <div class="text-2xl font-extrabold text-indigo-700 mt-1">{{ number_format($summary['rekap']->total_index, 1) }}</div>
                <div class="text-xs text-indigo-600 mt-0.5">Tren: {{ $summary['rekap']->tren }}</div>
            </div>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-100">
                <div class="text-xs text-rose-700 font-semibold">Poin Pelanggaran</div>
                <div class="text-2xl font-extrabold text-rose-700 mt-1">{{ $summary['rekap']->total_poin_pelanggaran }}</div>
                <div class="text-xs text-rose-600 mt-0.5">Bobot {{ $summary['weights']['disiplin'] }}%</div>
            </div>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                <div class="text-xs text-emerald-700 font-semibold">Kehadiran Eskul</div>
                <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ number_format($summary['rekap']->persentase_kehadiran_eskul, 0) }}%</div>
                <div class="text-xs text-emerald-600 mt-0.5">Bobot {{ $summary['weights']['eskul'] }}%</div>
            </div>
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                <div class="text-xs text-amber-700 font-semibold">Seni Budaya</div>
                <div class="text-2xl font-extrabold text-amber-700 mt-1">{{ number_format($summary['rekap']->persentase_kehadiran_seni, 0) }}%</div>
                <div class="text-xs text-amber-600 mt-0.5">Bobot {{ $summary['weights']['seni'] }}%</div>
            </div>
        </div>

        @if($laporan->catatan_pembimbing)
            <div class="p-4 rounded-xl bg-indigo-50/70 border border-indigo-200 text-sm">
                <div class="font-bold text-indigo-900 mb-1">Evaluasi &amp; Catatan Pembimbing Rayon</div>
                <p class="text-indigo-900/90 leading-relaxed">{{ $laporan->catatan_pembimbing }}</p>
            </div>
        @endif

        <!-- Violation Details -->
        <div class="space-y-4 text-sm">
            <div>
                <h2 class="font-bold text-slate-900 mb-2">1. Catatan Kedisiplinan / Pelanggaran</h2>
                @forelse($summary['pelanggarans'] as $p)
                    <div class="flex justify-between py-2.5 border-b border-slate-100 gap-3">
                        <div>
                            <div class="font-semibold text-slate-800">{{ $p->jenis->nama_pelanggaran }}</div>
                            <div class="text-xs text-slate-500">{{ $p->tanggal_waktu->format('d/m/Y H:i') }} {{ $p->deskripsi ? '· '.$p->deskripsi : '' }}</div>
                        </div>
                        <span class="font-bold text-rose-600 shrink-0">+{{ $p->poin }} poin</span>
                    </div>
                @empty
                    <div class="text-xs text-emerald-800 bg-emerald-50 border border-emerald-200/70 px-3.5 py-2.5 rounded-xl">
                        Tidak ada pelanggaran tercatat pada periode ini.
                    </div>
                @endforelse
            </div>

            <!-- Extracurricular & Arts Details -->
            <div>
                <h2 class="font-bold text-slate-900 mb-2">2. Kehadiran Ekstrakurikuler &amp; Seni Budaya</h2>
                @if($summary['eskuls']->isEmpty() && $summary['senis']->isEmpty())
                    <div class="text-xs text-slate-500 bg-slate-50 border border-slate-200/70 px-3.5 py-2.5 rounded-xl">
                        Belum ada catatan kegiatan eskul atau seni budaya pada periode ini.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 border border-slate-200/80 rounded-xl overflow-hidden">
                        @foreach($summary['eskuls'] as $e)
                            <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs bg-white">
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $e->eskul->nama_eskul }}</span>
                                    <span class="text-slate-400 mx-1">&middot;</span>
                                    <span class="text-slate-500">Eskul ({{ $e->sesi_tanggal->format('d/m/Y') }})</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $e->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $e->status }}</span>
                            </div>
                        @endforeach
                        @foreach($summary['senis'] as $s)
                            <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs bg-white">
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $s->seni->nama_seni }}</span>
                                    <span class="text-slate-400 mx-1">&middot;</span>
                                    <span class="text-slate-500">Seni Budaya ({{ $s->sesi_tanggal->format('d/m/Y') }})</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $s->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $s->status }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 text-[11px] text-slate-400 flex flex-wrap justify-between gap-2">
        <span>Dokumen resmi {{ $summary['nama_sekolah'] }}</span>
        <span>Diakses pada {{ now()->translatedFormat('d F Y') }}</span>
    </div>
</div>
</body>
</html>
