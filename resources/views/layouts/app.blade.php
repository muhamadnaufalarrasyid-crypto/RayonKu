<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rayonku - Sistem Pemantauan Siswa Rayon')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Crect width='40' height='40' rx='10' fill='%234F46E5'/%3E%3Cpath d='M20 11L9 16.5L20 22L31 16.5L20 11Z' fill='white'/%3E%3Cpath d='M13 20.5V26C13 27.8 16.1 29.5 20 29.5C23.9 29.5 27 27.8 27 26V20.5L20 24L13 20.5Z' fill='%23E0E7FF'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#EEF2FF',
                            100: '#E0E7FF',
                            500: '#6366F1',
                            600: '#4F46E5',
                            700: '#4338CA',
                            800: '#3730A3',
                            900: '#272462',
                            950: '#1A183B',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.14); border-radius: 9999px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.28); }
    </style>
</head>
<body class="bg-[#F5F7FB] text-slate-800 font-sans antialiased selection:bg-indigo-100 selection:text-indigo-900">
@php
    $user = auth()->user();
    $user->loadMissing('pembimbing.rayons');

    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->join('');
    $initials = $initials ?: 'SR';

    $roleLabel = $user->isAdmin() ? 'Administrator' : 'Pembimbing Rayon';
    $rayonNames = $user->isAdmin()
        ? collect(['Semua Rayon'])
        : ($user->pembimbing?->rayons?->pluck('nama_rayon')->filter()->values() ?? collect());
    $photoUrl = $user->photo_path ? asset('storage/'.ltrim($user->photo_path, '/')) : null;

    $navItem = fn (string $routePattern) => request()->routeIs($routePattern)
        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-950/30 ring-1 ring-indigo-400/40'
        : 'text-slate-300/90 hover:bg-white/10 hover:text-white';
@endphp

<div class="min-h-screen flex">
    <!-- Sidebar Desktop -->
    <aside class="hidden lg:flex lg:flex-col lg:w-68 lg:shrink-0 w-[272px] bg-gradient-to-b from-[#1E1B4B] via-[#17153B] to-[#0F172A] text-slate-100 border-r border-indigo-950/40 sticky top-0 h-screen">
        <!-- Brand Header -->
        <div class="px-5 py-5 border-b border-white/10 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-600 ring-1 ring-white/20 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-950/50 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <div class="font-bold text-sm tracking-tight text-white truncate">Rayonku</div>
                <div class="text-[11px] text-indigo-200/80 truncate" title="{{ $appSchoolName ?? 'Sistem Pemantauan Siswa' }}">
                    {{ $appSchoolName ?? 'Sistem Pemantauan Siswa' }}
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto sidebar-scroll text-[13.5px]">
            <div class="px-3 pb-1.5 text-[10.5px] font-bold uppercase tracking-[0.12em] text-indigo-300/60">Ringkasan</div>

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('dashboard') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>

            <div class="pt-4 pb-1.5 px-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-indigo-300/60">Master Data</div>

            <a href="{{ route('rayon.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('rayon.*') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Data Rayon</span>
            </a>

            <a href="{{ route('siswa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('siswa.*') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Data Siswa Rayon</span>
            </a>

            <div class="pt-4 pb-1.5 px-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-indigo-300/60">Pemantauan &amp; Laporan</div>

            <a href="{{ route('pelanggaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('pelanggaran.*') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Input Pelanggaran</span>
            </a>

            <a href="{{ route('kegiatan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('kegiatan.*') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>Eskul &amp; Seni Budaya</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('laporan.*') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Rekap Laporan Ortu</span>
            </a>

            <div class="pt-4 pb-1.5 px-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-indigo-300/60">Administrasi</div>

            @if($user->isAdmin())
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('users.*') }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>Manajemen User</span>
                </a>
            @endif

            <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ $navItem('settings.*') }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Pengaturan</span>
            </a>
        </nav>

        <!-- User Profile Footer -->
        <div class="p-4 border-t border-white/10 bg-black/15">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-xl overflow-hidden bg-indigo-500/25 border border-indigo-400/30 text-indigo-100 flex items-center justify-center text-xs font-bold shrink-0">
                        @if($photoUrl)
                            <img src="{{ $photoUrl }}" alt="Foto profil {{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            <span>{{ $initials }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                        <div class="text-[10.5px] text-indigo-300 font-medium tracking-wide">
                            {{ $roleLabel }}
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar dari sistem" class="p-2 rounded-lg text-slate-300 hover:bg-white/10 hover:text-rose-300 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar -->
        <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3.5 min-w-0">
                <button type="button" onclick="toggleMobileNav()" aria-label="Buka menu navigasi"
                    class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight truncate">@yield('header', 'Dashboard')</h1>
                    </div>
                    @hasSection('subheader')
                        <p class="text-xs text-slate-500 mt-0.5 truncate">@yield('subheader')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-medium bg-slate-50 text-slate-600 border border-slate-200/80 text-xs">
                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ now()->translatedFormat('d F Y') }}</span>
                </span>

                <!-- Profile (top-right) -->
                <div class="relative">
                    <button type="button" id="profile-menu-button" onclick="toggleProfileMenu()" aria-haspopup="true" aria-expanded="false" aria-controls="profile-menu"
                        class="flex items-center gap-2.5 pl-1.5 pr-2 sm:pr-3 py-1.5 rounded-xl border border-slate-200/90 bg-white hover:bg-slate-50 hover:border-slate-300 transition shadow-sm">
                        <div class="w-9 h-9 rounded-lg overflow-hidden bg-indigo-600 text-white flex items-center justify-center text-xs font-bold shrink-0 ring-1 ring-indigo-200/60">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" alt="Foto profil {{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <span>{{ $initials }}</span>
                            @endif
                        </div>
                        <div class="hidden sm:block text-left min-w-0 max-w-[180px]">
                            <div class="text-xs font-semibold text-slate-800 truncate leading-tight">{{ $user->name }}</div>
                            <div class="text-[10.5px] text-slate-500 truncate leading-tight mt-0.5">{{ $roleLabel }}</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 hidden sm:block shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div id="profile-menu" class="hidden absolute right-0 mt-2 w-[290px] sm:w-[320px] rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-200/60 z-40 overflow-hidden">
                        <div class="p-4 bg-slate-50/80 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-indigo-600 text-white flex items-center justify-center text-sm font-bold shrink-0 ring-2 ring-white shadow-sm">
                                    @if($photoUrl)
                                        <img src="{{ $photoUrl }}" alt="Foto profil {{ $user->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span>{{ $initials }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-slate-900 truncate">{{ $user->name }}</div>
                                    <div class="text-[11px] text-slate-500 truncate">{{ $user->email }}</div>
                                    <div class="mt-1.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $user->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $user->isAdmin() ? 'bg-amber-500' : 'bg-indigo-600' }}"></span>
                                        <span>{{ $roleLabel }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 space-y-2.5">
                            <div>
                                <div class="px-1 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Rayon yang Diurus</div>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    @forelse($rayonNames as $rayonName)
                                        <span class="inline-flex items-center px-2 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium border border-slate-200/80">
                                            {{ $rayonName }}
                                        </span>
                                    @empty
                                        <span class="inline-flex items-center px-2 py-1 rounded-md bg-rose-50 text-rose-700 text-[11px] font-medium border border-rose-100">
                                            Belum ada rayon ditugaskan
                                        </span>
                                    @endforelse
                                </div>
                            </div>

                            @if($user->pembimbing?->nip)
                                <div class="px-1 text-[11px] text-slate-500">
                                    <span class="text-slate-400">NIP:</span> <span class="font-medium text-slate-600">{{ $user->pembimbing->nip }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-2 border-t border-slate-100 bg-white">
                            <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Pengaturan Profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-rose-600 hover:bg-rose-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Slide-down Navigation -->
        <div id="mobile-nav" class="hidden lg:hidden bg-[#17153B] text-slate-200 px-4 py-4 space-y-1.5 text-sm border-b border-indigo-950 shadow-xl">
            <div class="px-3 pb-2 mb-2 border-b border-white/10 flex items-center justify-between">
                <div>
                    <div class="font-bold text-white text-sm">{{ $user->name }}</div>
                    <div class="text-[11px] text-indigo-300">{{ $appSchoolName ?? 'Sistem Pembimbing Siswa' }}</div>
                </div>
                <button type="button" onclick="toggleMobileNav()" class="p-1.5 rounded-lg text-slate-300 hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('dashboard') }}">Dashboard</a>
            <a href="{{ route('rayon.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('rayon.*') }}">Data Rayon</a>
            <a href="{{ route('siswa.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('siswa.*') }}">Data Siswa Rayon</a>
            <a href="{{ route('pelanggaran.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('pelanggaran.*') }}">Input Pelanggaran</a>
            <a href="{{ route('kegiatan.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('kegiatan.*') }}">Eskul &amp; Seni Budaya</a>
            <a href="{{ route('laporan.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('laporan.*') }}">Rekap Laporan Ortu</a>
            @if($user->isAdmin())
                <a href="{{ route('users.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('users.*') }}">Manajemen User</a>
            @endif
            <a href="{{ route('settings.index') }}" class="block px-3.5 py-2.5 rounded-xl font-medium {{ $navItem('settings.*') }}">Pengaturan</a>
            <form method="POST" action="{{ route('logout') }}" class="pt-2 mt-2 border-t border-white/10">
                @csrf
                <button type="submit" class="w-full text-left px-3.5 py-2.5 rounded-xl text-rose-300 font-medium hover:bg-white/10">Keluar dari Sistem</button>
            </form>
        </div>

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto space-y-6">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm text-emerald-900 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if(session('wa_url'))
                            <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 shadow-sm transition">
                                <span>Buka WhatsApp ({{ session('wa_student') }})</span>
                                <span aria-hidden="true">&nearr;</span>
                            </a>
                        @endif
                        <button type="button" onclick="this.closest('.rounded-xl').remove()" class="p-1 text-emerald-600 hover:text-emerald-800" aria-label="Tutup notifikasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-900 flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.closest('.rounded-xl').remove()" class="p-1 text-rose-600 hover:text-rose-800" aria-label="Tutup notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-900 shadow-sm">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="font-bold text-rose-800 flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Terdapat kesalahan pada data yang dikirim:</span>
                        </div>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-800 pl-6">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Institutional Footer -->
        <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200/80 bg-white/60 text-xs text-slate-400 flex flex-wrap items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $appSchoolName ?? 'Sistem Pemantauan Siswa Rayon' }} &middot; Portal Pembinaan Rayon</span>
            <span>Terintegrasi Indeks Kedisiplinan, Ekstrakurikuler &amp; Seni Budaya</span>
        </footer>
    </div>
</div>

<!-- Formal Confirmation Modal -->
<div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900">Konfirmasi Tindakan</h3>
                <p id="confirm-modal-message" class="text-sm text-slate-600 mt-1">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-2">
            <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </button>
            <button type="button" id="confirm-modal-submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
function toggleMobileNav() {
    const nav = document.getElementById('mobile-nav');
    if (nav) nav.classList.toggle('hidden');
}

function toggleProfileMenu() {
    const menu = document.getElementById('profile-menu');
    const button = document.getElementById('profile-menu-button');
    if (!menu) return;
    const willOpen = menu.classList.contains('hidden');
    menu.classList.toggle('hidden');
    if (button) button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
}

function closeProfileMenu() {
    const menu = document.getElementById('profile-menu');
    const button = document.getElementById('profile-menu-button');
    if (menu) menu.classList.add('hidden');
    if (button) button.setAttribute('aria-expanded', 'false');
}

let pendingConfirmForm = null;

function openConfirmModal(form, message) {
    pendingConfirmForm = form;
    const modal = document.getElementById('confirm-modal');
    const msgEl = document.getElementById('confirm-modal-message');
    if (msgEl) msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
    if (modal) modal.classList.remove('hidden');
    return false;
}

function closeConfirmModal() {
    pendingConfirmForm = null;
    const modal = document.getElementById('confirm-modal');
    if (modal) modal.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function () {
    const submitBtn = document.getElementById('confirm-modal-submit');
    if (submitBtn) {
        submitBtn.addEventListener('click', function () {
            if (pendingConfirmForm) {
                const form = pendingConfirmForm;
                pendingConfirmForm = null;
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === 'true') return true;
            e.preventDefault();
            openConfirmModal(form, form.getAttribute('data-confirm'));
        });
    });

    document.addEventListener('click', function (e) {
        const menu = document.getElementById('profile-menu');
        const button = document.getElementById('profile-menu-button');
        if (!menu || !button || menu.classList.contains('hidden')) return;
        if (menu.contains(e.target) || button.contains(e.target)) return;
        closeProfileMenu();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeProfileMenu();
            closeConfirmModal();
        }
    });
});
</script>
@stack('scripts')
</body>
</html>
