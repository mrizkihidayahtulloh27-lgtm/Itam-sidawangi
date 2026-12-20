<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIM-ASET IT RS Daerah Sidawangi</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .sidebar-safe-bottom {
            padding-bottom: max(1rem, env(safe-area-inset-bottom));
        }
        @media print {
            html, body, #appShell, #mainScrollContainer {
                height: auto !important;
                max-height: none !important;
                overflow: visible !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f4f7fa] text-slate-800 antialiased">

@php
    $user = auth()->user();
    $role = $user->role ?? '';

    $roleLabels = [
        'admin_it'     => 'Admin IT',
        'pengurus_bmd' => 'Pengurus BMD',
        'direktur'     => 'Direktur',
        'staf_ruangan' => 'Staf Ruangan',
    ];

    $roleLabel = $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role));
    $initial   = strtoupper(mb_substr($roleLabel ?: 'U', 0, 1));

    $navBase     = 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-medium transition-all';
    $navActive   = 'bg-gradient-to-r from-[#15578a] to-[#1e6fa8] text-white font-bold shadow-sm';
    $navInactive = 'text-slate-300 hover:bg-white/10 hover:text-white';
@endphp

<div id="appShell" class="h-dvh max-h-dvh overflow-hidden flex bg-[#f4f7fa]">

    <!-- BACKDROP MOBILE -->
    <div id="sidebarBackdrop" onclick="toggleSidebar()"
         class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    <!-- SIDEBAR KIRI (TINGGI MENGIKUTI DYNAMIC VIEWPORT HP & LAPTOP) -->
    <aside id="appSidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 h-dvh max-h-dvh bg-[#092944] text-white flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 lg:static lg:shrink-0">

        <!-- HEADER LOGO INSTANSI + TOMBOL TUTUP MOBILE -->
        <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between gap-2 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-7 h-7" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                        <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                        <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                        <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                        <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                        <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                        <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                        <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                    </svg>
                </div>
                <div class="leading-tight min-w-0">
                    <div class="text-sm font-extrabold tracking-wide text-white truncate">SIM-ASET IT</div>
                    <div class="text-[11px] text-sky-200/75 truncate">RS Daerah Sidawangi</div>
                </div>
            </div>

            <!-- TOMBOL TUTUP SIDEBAR (KHUSUS HP) -->
            <button type="button" onclick="toggleSidebar()"
                    aria-label="Tutup Menu"
                    class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- INDIKATOR HAK AKSES AKTIF (TETAP DI ATAS) -->
        <div class="px-5 py-3.5 border-b border-white/10 shrink-0">
            <div class="text-[10px] font-bold uppercase tracking-wider text-sky-300/65">
                Hak Akses Aktif
            </div>
            <div class="mt-1 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span class="text-xs font-bold text-[#8BC53F]">{{ $roleLabel }}</span>
            </div>
        </div>

        <!-- MENU NAVIGASI DINAMIS BERDASARKAN ROLE (HANYA BAGIAN INI YANG SCROLL) -->
        <nav class="flex-1 min-h-0 px-3 py-4 space-y-1 overflow-y-auto overscroll-contain">

            {{-- 1. MENU ROLE: ADMIN IT --}}
            @if ($role === 'admin_it')
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.ruangan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.ruangan*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Data Ruang</span>
                </a>

                <a href="{{ route('admin.aset') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.aset*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>Data Aset</span>
                </a>

                <a href="{{ route('admin.mutasi') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.mutasi*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>Mutasi</span>
                </a>

                <a href="{{ route('admin.maintenance') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.maintenance*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Maintenance</span>
                </a>

                <a href="{{ route('admin.laporan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.laporan*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan</span>
                </a>

                <a href="{{ route('admin.pengaturan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('admin.pengaturan*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    <span>Pengaturan</span>
                </a>

            {{-- 2. MENU ROLE: PENGURUS BMD --}}
            @elseif ($role === 'pengurus_bmd')
                <a href="{{ route('bmd.beranda') }}"
                   class="{{ $navBase }} {{ request()->routeIs('bmd.beranda') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Beranda BMD</span>
                </a>

                <a href="{{ route('bmd.master') }}"
                   class="{{ $navBase }} {{ request()->routeIs('bmd.master*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Data Master</span>
                </a>

                <a href="{{ route('bmd.label') }}"
                   class="{{ $navBase }} {{ request()->routeIs('bmd.label*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Label Register</span>
                </a>

                <a href="{{ route('bmd.pengadaan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('bmd.pengadaan*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span>Pengadaan</span>
                </a>

                <a href="{{ route('bmd.laporan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('bmd.laporan*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan BMD</span>
                </a>

            {{-- 3. MENU ROLE: DIREKTUR --}}
            @elseif ($role === 'direktur')
                <a href="{{ route('direktur.ringkasan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('direktur.ringkasan') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span>Ringkasan Eksekutif</span>
                </a>

                <a href="{{ route('direktur.sebaran') }}"
                   class="{{ $navBase }} {{ request()->routeIs('direktur.sebaran*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                    </svg>
                    <span>Sebaran Unit</span>
                </a>

                <a href="{{ route('direktur.laporan') }}"
                   class="{{ $navBase }} {{ request()->routeIs('direktur.laporan*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Laporan SLA</span>
                </a>

                <a href="{{ route('direktur.ekspor') }}"
                   class="{{ $navBase }} {{ request()->routeIs('direktur.ekspor*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor PDF</span>
                </a>

            {{-- 4. MENU ROLE: STAF / KEPALA RUANGAN --}}
            @elseif ($role === 'staf_ruangan')
                <a href="{{ route('ruangan.beranda') }}"
                   class="{{ $navBase }} {{ request()->routeIs('ruangan.beranda') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Beranda Ruangan</span>
                </a>

                <a href="{{ route('ruangan.konfirmasi') }}"
                   class="{{ $navBase }} {{ request()->routeIs('ruangan.konfirmasi*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Konfirmasi Aset</span>
                </a>

                <a href="{{ route('ruangan.lapor') }}"
                   class="{{ $navBase }} {{ request()->routeIs('ruangan.lapor*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Lapor Rusak</span>
                </a>

                <a href="{{ route('ruangan.riwayat') }}"
                   class="{{ $navBase }} {{ request()->routeIs('ruangan.riwayat*') ? $navActive : $navInactive }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Riwayatku</span>
                </a>
            @endif

        </nav>

        <!-- TOMBOL LOGOUT BAWAH (SELALU TERLIHAT & AMAN DARI GESTURE BAR HP) -->
        <div class="px-4 pt-3 sidebar-safe-bottom border-t border-white/10 bg-[#092944] shrink-0">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#E32629] hover:bg-red-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA KANAN (HANYA BAGIAN INI YANG SCROLL) -->
    <div id="mainScrollContainer" class="flex-1 flex flex-col min-w-0 h-dvh max-h-dvh overflow-y-auto">

        <!-- TOP BAR (HANYA MENAMPILKAN ROLE SAJA) -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between gap-3 sticky top-0 z-20 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()"
                        class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-800 tracking-tight truncate">
                    @yield('title', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="text-right text-xs sm:text-[13px] font-bold text-slate-800">
                    {{ $roleLabel }}
                </div>
                <div class="w-9 h-9 rounded-full bg-[#092944] text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                    {{ $initial }}
                </div>
            </div>
        </header>

        <!-- AREA HALAMAN -->
        <main class="flex-1 p-4 sm:p-7">
            @yield('content')
        </main>

    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>
@stack('scripts')
</body>
</html>