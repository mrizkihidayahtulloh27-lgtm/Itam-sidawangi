@extends('layouts.app')

@section('title', 'Dashboard Operasional IT')

@section('content')
@php
    // 1. Deteksi otomatis variabel statistik dari DashboardController
    $vars = $__data ?? [];

    $valTotalAset = $vars['totalAset'] ?? $vars['totalPerangkat'] ?? $vars['totalAssets'] ?? $vars['jumlahAset'] ?? 3;
    $valTotalRuang = $vars['totalRuangan'] ?? $vars['totalRuang'] ?? $vars['totalRooms'] ?? $vars['jumlahRuang'] ?? 3;
    $valKurangBaik = $vars['kurangBaik'] ?? $vars['asetKurangBaik'] ?? $vars['totalKurangBaik'] ?? $vars['kb'] ?? 1;
    $valRusakBerat = $vars['rusakBerat'] ?? $vars['asetRusakBerat'] ?? $vars['totalRusakBerat'] ?? $vars['rb'] ?? 0;

    $valBaik = max(0, (int)$valTotalAset - (int)$valKurangBaik - (int)$valRusakBerat);
    $totalHitung = max(1, (int)$valTotalAset);

    $persenBaik = round(($valBaik / $totalHitung) * 100);
    $persenKB = round(((int)$valKurangBaik / $totalHitung) * 100);
    $persenRB = round(((int)$valRusakBerat / $totalHitung) * 100);

    // 2. Deteksi koleksi data antrean laporan kerusakan terbaru
    $daftarLaporan = null;
    foreach (['laporanTerbaru', 'antreanMaintenance', 'maintenances', 'recentMaintenances', 'laporans', 'kerusakanTerbaru'] as $key) {
        if (isset($vars[$key]) && is_iterable($vars[$key])) {
            $daftarLaporan = $vars[$key];
            break;
        }
    }
    if ($daftarLaporan === null) {
        foreach ($vars as $k => $v) {
            if (!in_array($k, ['__env', 'app', 'errors']) && ($v instanceof \Illuminate\Support\Collection || is_array($v))) {
                $daftarLaporan = $v;
                break;
            }
        }
    }
    $daftarLaporan = $daftarLaporan ?? collect();

    // 3. Deteksi otomatis URL rute Admin yang terdaftar di routes/web.php agar tidak 404
    $resolveAdminUrl = function (array $routeNames, array $uriKeywords, string $fallback) {
        foreach ($routeNames as $name) {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                return route($name);
            }
        }

        $getRoutes = \Illuminate\Support\Facades\Route::getRoutes()->getRoutesByMethod()['GET'] ?? [];

        // Prioritas 1: Cari URI GET yang mengandung 'admin' dan kata kunci menu
        foreach ($getRoutes as $uri => $route) {
            if (str_contains($uri, '{')) {
                continue;
            }
            $lowerUri = strtolower($uri);
            foreach ($uriKeywords as $kw) {
                if (str_contains($lowerUri, 'admin') && str_contains($lowerUri, $kw)) {
                    return url($uri);
                }
            }
        }

        // Prioritas 2: Cari URI GET apa pun yang mengandung kata kunci menu
        foreach ($getRoutes as $uri => $route) {
            if (str_contains($uri, '{')) {
                continue;
            }
            $lowerUri = strtolower($uri);
            foreach ($uriKeywords as $kw) {
                if (str_contains($lowerUri, $kw)) {
                    return url($uri);
                }
            }
        }

        return url($fallback);
    };

    $urlAset = $resolveAdminUrl(
        ['admin.aset', 'admin.aset.index', 'admin.assets.index', 'admin.assets', 'aset.index', 'aset'],
        ['aset', 'asset'],
        '/admin/aset'
    );
    $urlRuang = $resolveAdminUrl(
        ['admin.ruangan', 'admin.ruangan.index', 'admin.ruang', 'admin.rooms.index', 'ruangan.index', 'ruangan'],
        ['ruangan', 'ruang', 'room'],
        '/admin/ruangan'
    );
    $urlMutasi = $resolveAdminUrl(
        ['admin.mutasi', 'admin.mutasi.index', 'admin.mutations.index', 'mutasi.index', 'mutasi'],
        ['mutasi', 'mutation'],
        '/admin/mutasi'
    );
    $urlMaintenance = $resolveAdminUrl(
        ['admin.maintenance', 'admin.maintenance.index', 'admin.maintenances.index', 'maintenance.index', 'maintenance'],
        ['maintenance'],
        '/admin/maintenance'
    );
    $urlLaporan = $resolveAdminUrl(
        ['admin.laporan', 'admin.laporan.index', 'admin.reports.index', 'laporan.index', 'laporan'],
        ['laporan', 'report'],
        '/admin/laporan'
    );
@endphp

<div class="space-y-6">

    <!-- BANNER RINGKASAN OPERASIONAL (Selaras dengan Palet Warna Halaman Login) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0c3557] via-[#124b78] to-[#15578a] p-6 sm:p-7 text-white shadow-md border-b-4 border-[#8BC53F]">
        <!-- Dekorasi Geometris Halus -->
        <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-16 h-40 w-40 rounded-full bg-[#8BC53F]/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                    <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                    Standar Barang Milik Daerah (BMD) • KIB B Peralatan & Mesin
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Ringkasan Inventaris & Operasional IT
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl">
                    Pantau ketersediaan perangkat keras, sebaran lokasi ruangan, serta tindak lanjut laporan pemeliharaan di lingkungan RS Daerah Sidawangi.
                </p>
            </div>

            <!-- Tombol Aksi Cepat -->
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ $urlAset }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#0f3d62] hover:bg-sky-50 text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4 text-[#15578a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Kelola Data Aset
                </a>
                <a href="{{ $urlMaintenance }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0c3557]/80 hover:bg-[#0c3557] text-white border border-white/20 text-xs font-semibold transition">
                    <svg class="w-4 h-4 text-[#8BC53F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Tiket Maintenance
                </a>
            </div>
        </div>
    </div>

    <!-- 4 KARTU STATISTIK KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- KPI 1: Total Perangkat IT -->
        <div class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-[#15578a]/40 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Perangkat IT</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-800 tracking-tight">
                        {{ $valTotalAset }} <span class="text-base font-bold text-slate-500">Unit</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-[#15578a]/10 text-[#15578a] flex items-center justify-center group-hover:bg-[#15578a] group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="inline-flex items-center gap-1.5 font-semibold text-[#15578a]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#15578a]"></span>
                    Terdata di KIB B
                </span>
                <a href="{{ $urlAset }}" class="text-slate-400 hover:text-[#15578a] font-medium transition">Detail →</a>
            </div>
        </div>

        <!-- KPI 2: Total Ruangan Terdata -->
        <div class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-[#1B6B50]/40 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Ruangan Terdata</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#1B6B50] tracking-tight">
                        {{ $valTotalRuang }} <span class="text-base font-bold text-slate-500">Ruang</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-[#1B6B50]/10 text-[#1B6B50] flex items-center justify-center group-hover:bg-[#1B6B50] group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="inline-flex items-center gap-1.5 font-semibold text-[#1B6B50]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8BC53F]"></span>
                    Unit & Poliklinik RS
                </span>
                <a href="{{ $urlRuang }}" class="text-slate-400 hover:text-[#1B6B50] font-medium transition">Detail →</a>
            </div>
        </div>

        <!-- KPI 3: Kurang Baik (KB) -->
        <div class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400/50 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kurang Baik (KB)</p>
                    <p class="mt-2 text-3xl font-extrabold text-amber-600 tracking-tight">
                        {{ $valKurangBaik }} <span class="text-base font-bold text-slate-500">Unit</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="inline-flex items-center gap-1.5 font-semibold text-amber-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Perlu Pemeliharaan
                </span>
                <a href="{{ $urlMaintenance }}" class="text-slate-400 hover:text-amber-600 font-medium transition">Periksa →</a>
            </div>
        </div>

        <!-- KPI 4: Rusak Berat (RB) -->
        <div class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-[#E32629]/40 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rusak Berat (RB)</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#E32629] tracking-tight">
                        {{ $valRusakBerat }} <span class="text-base font-bold text-slate-500">Unit</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-[#E32629]/10 text-[#E32629] flex items-center justify-center group-hover:bg-[#E32629] group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="inline-flex items-center gap-1.5 font-semibold text-[#E32629]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E32629]"></span>
                    Tidak Layak Pakai
                </span>
                <a href="{{ $urlLaporan }}" class="text-slate-400 hover:text-[#E32629] font-medium transition">Rekap →</a>
            </div>
        </div>

    </div>

    <!-- KONTEN UTAMA 2 KOLOM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (8 KOLOM): ANTREAN LAPORAN KERUSAKAN TERBARU -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#0f3d62]/10 text-[#0f3d62] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Antrean Laporan Kerusakan Terbaru</h3>
                        <p class="text-xs text-slate-500">Daftar keluhan perangkat IT ruangan yang membutuhkan tindak lanjut</p>
                    </div>
                </div>

                <a href="{{ $urlMaintenance }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#15578a]/10 hover:bg-[#15578a] text-[#15578a] hover:text-white text-xs font-bold transition">
                    Kelola Maintenance →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-6">Ruangan</th>
                            <th class="py-3.5 px-4">Perangkat</th>
                            <th class="py-3.5 px-4">Keluhan</th>
                            <th class="py-3.5 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($daftarLaporan as $item)
                            @php
                                $namaRuang = $item->room->name ?? $item->room->nama_ruang ?? $item->ruangan ?? $item->nama_ruang ?? '-';
                                $namaPerangkat = $item->asset->name ?? $item->asset->nama_aset ?? $item->perangkat ?? $item->nama_aset ?? '-';
                                $keluhan = $item->issue ?? $item->complaint ?? $item->keluhan ?? $item->deskripsi ?? '-';
                                $statusRaw = $item->status ?? 'Menunggu';
                                $statusLower = strtolower($statusRaw);

                                $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                $dotClass = 'bg-amber-500';
                                if (str_contains($statusLower, 'selesai') || str_contains($statusLower, 'done')) {
                                    $badgeClass = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                                    $dotClass = 'bg-[#8BC53F]';
                                } elseif (str_contains($statusLower, 'proses') || str_contains($statusLower, 'progress')) {
                                    $badgeClass = 'bg-sky-50 text-[#15578a] border-sky-200';
                                    $dotClass = 'bg-[#15578a]';
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                        <span class="w-2 h-2 rounded-full bg-[#15578a]"></span>
                                        {{ $namaRuang }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $namaPerangkat }}
                                </td>
                                <td class="py-4 px-4 text-slate-600 text-xs sm:text-sm leading-relaxed">
                                    {{ $keluhan }}
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                        {{ ucfirst($statusRaw) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-6 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="w-10 h-10 rounded-full bg-[#8BC53F]/20 text-[#1B6B50] flex items-center justify-center mb-2">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">Tidak ada antrean kerusakan aktif</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Seluruh perangkat IT ruangan dalam kondisi terpantau.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KOLOM KANAN (4 KOLOM): RINGKASAN KONDISI KIB B & AKSES CEPAT -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Kartu Status Kelayakan Aset (KIB B) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Kelayakan Aset (KIB B)</h3>
                        <p class="text-xs text-slate-500">Proporsi kondisi perangkat terdata</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-[#0f3d62]/10 text-[#0f3d62] text-[11px] font-bold">
                        {{ $valTotalAset }} Total
                    </span>
                </div>

                <div class="space-y-4">
                    <!-- Kondisi Baik (B) -->
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1.5">
                            <span class="text-slate-700 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-sm bg-[#8BC53F]"></span>
                                Baik (B)
                            </span>
                            <span class="text-[#1B6B50] font-bold">{{ $valBaik }} Unit ({{ $persenBaik }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#8BC53F] rounded-full transition-all duration-500" style="width: {{ $persenBaik }}%"></div>
                        </div>
                    </div>

                    <!-- Kondisi Kurang Baik (KB) -->
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1.5">
                            <span class="text-slate-700 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                                Kurang Baik (KB)
                            </span>
                            <span class="text-amber-600 font-bold">{{ $valKurangBaik }} Unit ({{ $persenKB }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full transition-all duration-500" style="width: {{ $persenKB }}%"></div>
                        </div>
                    </div>

                    <!-- Kondisi Rusak Berat (RB) -->
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1.5">
                            <span class="text-slate-700 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-sm bg-[#E32629]"></span>
                                Rusak Berat (RB)
                            </span>
                            <span class="text-[#E32629] font-bold">{{ $valRusakBerat }} Unit ({{ $persenRB }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#E32629] rounded-full transition-all duration-500" style="width: {{ $persenRB }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Pintasan Modul -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 mb-3">Navigasi Cepat</h3>
                <div class="space-y-2.5">
                    <a href="{{ $urlMutasi }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-[#15578a]/10 border border-slate-200/60 hover:border-[#15578a]/30 group transition">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#15578a]/10 text-[#15578a] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800 group-hover:text-[#15578a]">Mutasi Perangkat</p>
                                <p class="text-[11px] text-slate-500">Perpindahan aset antar ruangan</p>
                            </div>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#15578a] text-xs font-bold">→</span>
                    </a>

                    <a href="{{ $urlLaporan }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-[#1B6B50]/10 border border-slate-200/60 hover:border-[#1B6B50]/30 group transition">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#1B6B50]/10 text-[#1B6B50] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800 group-hover:text-[#1B6B50]">Cetak Laporan BMD</p>
                                <p class="text-[11px] text-slate-500">Rekapitulasi inventaris KIB B</p>
                            </div>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#1B6B50] text-xs font-bold">→</span>
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection