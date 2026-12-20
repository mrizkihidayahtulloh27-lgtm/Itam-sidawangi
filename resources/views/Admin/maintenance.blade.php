@extends('layouts.app')

@section('title', 'Maintenance & Pemeliharaan Perangkat IT — SIM-ASET IT')

@section('content')
@php
    $items = $laporans ?? $maintenances ?? collect();

    $totalTiket = $items->count();
    $countMenunggu = $items->filter(function ($row) {
        $s = strtolower(trim((string) ($row->status ?? 'menunggu')));
        return in_array($s, ['menunggu', 'pending', 'baru', 'open']);
    })->count();

    $countDiproses = $items->filter(function ($row) {
        $s = strtolower(trim((string) ($row->status ?? '')));
        return in_array($s, ['sedang diproses', 'diproses', 'proses', 'in progress', 'on progress']);
    })->count();

    $countSelesai = $items->filter(function ($row) {
        $s = strtolower(trim((string) ($row->status ?? '')));
        return in_array($s, ['selesai', 'completed', 'done', 'tuntas']);
    })->count();

    $updateBaseUrl = \Illuminate\Support\Facades\Route::has('admin.maintenance.update')
        ? route('admin.maintenance.update', '__ID__')
        : url('/admin/maintenance/__ID__');

    $formSpoofMethod = 'PUT';
    try {
        $routeObj = \Illuminate\Support\Facades\Route::getRoutes()->getByName('admin.maintenance.update');
        if ($routeObj && !in_array('PUT', $routeObj->methods()) && !in_array('PATCH', $routeObj->methods())) {
            $formSpoofMethod = 'POST';
        }
    } catch (\Throwable $e) {
        $formSpoofMethod = 'PUT';
    }
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER BIRU -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-3xl p-5 sm:p-7 text-white shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold tracking-wider uppercase text-sky-200">
                <span class="w-1.5 h-1.5 rounded-full bg-[#8BC53F]"></span>
                <span>Pemeliharaan & Perbaikan Perangkat • Standar BMD KIB B</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                Manajemen Maintenance & Tiket Kerusakan IT
            </h1>
            <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl leading-relaxed">
                Kelola laporan kendala perangkat keras dari setiap ruangan, catat tindakan teknis perbaikan, dan mutakhirkan status kelayakan aset.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2 rounded-2xl bg-white/10 border border-white/15 text-right">
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-sky-200">TOTAL TIKET</div>
                <div class="text-sm font-extrabold text-white">{{ $totalTiket }} Laporan</div>
            </div>

            <a href="{{ url('/admin/dashboard') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-800 text-xs sm:text-sm font-bold shadow-sm transition-colors">
                <span>← Dashboard</span>
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm space-y-1">
            <div class="font-extrabold">Periksa kembali input Anda:</div>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 4 KARTU RINGKASAN TIKET -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL LAPORAN</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-extrabold text-slate-800">{{ $totalTiket }}</span>
                    <span class="text-xs font-semibold text-slate-400">Tiket</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">MENUNGGU</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-extrabold text-amber-500">{{ $countMenunggu }}</span>
                    <span class="text-xs font-semibold text-slate-400">Tiket</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">SEDANG DIPROSES</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-extrabold text-[#15578a]">{{ $countDiproses }}</span>
                    <span class="text-xs font-semibold text-slate-400">Tiket</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">SELESAI DIPERBAIKI</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-extrabold text-[#1B6B50]">{{ $countSelesai }}</span>
                    <span class="text-xs font-semibold text-slate-400">Tiket</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- TABEL DAFTAR ANTREAN & RIWAYAT MAINTENANCE -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-800">
                            Daftar Antrean & Riwayat Maintenance
                        </h2>
                        <span id="maintBadgeCount" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-extrabold">
                            {{ $totalTiket }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Tiket aktif dapat ditindaklanjuti; tiket berstatus selesai beralih ke Detail Riwayat perbaikan
                    </p>
                </div>
            </div>

            <!-- FILTER STATUS & PENCARIAN -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                <select id="filterStatusMaint" onchange="filterMaintenance()"
                        class="w-full sm:w-auto px-3.5 py-2 text-xs font-semibold bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="diproses">Sedang Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>

                <div class="relative w-full sm:w-auto">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input type="text" id="searchInputMaint" onkeyup="filterMaintenance()"
                           placeholder="Cari ruangan, perangkat, keluhan..."
                           class="w-full sm:w-60 pl-8 pr-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                </div>
            </div>
        </div>

        <!-- PETUNJUK GESER KHUSUS MOBILE -->
        <div class="px-5 py-2 bg-slate-50/70 border-b border-slate-100 text-[11px] text-slate-400 sm:hidden">
            ← Geser tabel ke samping untuk melihat detail lengkap →
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5 whitespace-nowrap">TANGGAL</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">RUANGAN</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">PERANGKAT IT</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">KELUHAN & TINDAKAN</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">STATUS</th>
                        <th class="px-5 py-3.5 text-center whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse ($items as $laporan)
                        @php
                            $rawTgl     = $laporan->tanggal_lapor ?? $laporan->tanggal ?? $laporan->created_at ?? null;
                            $tglFormat  = $rawTgl ? \Carbon\Carbon::parse($rawTgl)->format('d/m/Y') : '-';
                            $rawSelesai = $laporan->updated_at ?? $laporan->tanggal_selesai ?? null;
                            $tglSelesai = $rawSelesai ? \Carbon\Carbon::parse($rawSelesai)->format('d/m/Y H:i') : '-';

                            $pelapor    = $laporan->nama_pelapor ?? $laporan->pelapor ?? 'Kepala Ruangan';
                            $namaRuang  = $laporan->nama_ruang ?? $laporan->nama_ruangan ?? '-';
                            $kodeRuang  = $laporan->kode_ruang ?? '';
                            $namaAset   = $laporan->nama_aset ?? $laporan->nama_barang ?? '-';
                            $kodeAset   = $laporan->kode_aset ?? $laporan->kode_barang ?? '-';

                            $keluhan    = trim((string) ($laporan->keluhan ?? $laporan->deskripsi_kerusakan ?? $laporan->deskripsi ?? $laporan->masalah ?? '-'));
                            $tindakan   = trim((string) ($laporan->tindakan ?? $laporan->catatan_teknisi ?? $laporan->solusi ?? $laporan->keterangan ?? ''));
                            $kondisiAset = strtoupper(trim((string) ($laporan->kondisi_aset ?? $laporan->kondisi ?? 'B')));

                            $rawStatus   = trim((string) ($laporan->status ?? 'Menunggu'));
                            $statusLower = strtolower($rawStatus);

                            if (in_array($statusLower, ['selesai', 'completed', 'done', 'tuntas'])) {
                                $statusKey   = 'selesai';
                                $statusLabel = 'Selesai';
                                $badgeClass  = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                                $dotClass    = 'bg-[#1B6B50]';
                                $isSelesai   = true;
                            } elseif (in_array($statusLower, ['sedang diproses', 'diproses', 'proses', 'in progress', 'on progress'])) {
                                $statusKey   = 'diproses';
                                $statusLabel = 'Sedang Diproses';
                                $badgeClass  = 'bg-sky-50 text-[#15578a] border-sky-200';
                                $dotClass    = 'bg-[#15578a]';
                                $isSelesai   = false;
                            } else {
                                $statusKey   = 'menunggu';
                                $statusLabel = 'Menunggu';
                                $badgeClass  = 'bg-amber-50 text-amber-700 border-amber-200';
                                $dotClass    = 'bg-amber-500';
                                $isSelesai   = false;
                            }

                            $searchBlob = strtolower($tglFormat . ' ' . $pelapor . ' ' . $namaRuang . ' ' . $kodeRuang . ' ' . $namaAset . ' ' . $kodeAset . ' ' . $keluhan . ' ' . $tindakan);
                        @endphp
                        <tr class="maint-row hover:bg-slate-50/70 transition-colors"
                            data-status="{{ $statusKey }}"
                            data-search="{{ $searchBlob }}">
                            <td class="px-5 py-4 align-top whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $tglFormat }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">Oleh {{ $pelapor }}</div>
                            </td>

                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <div class="flex items-start gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#15578a] mt-1.5 shrink-0"></span>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $namaRuang }}</div>
                                        @if ($kodeRuang !== '')
                                            <div class="text-xs font-mono text-slate-400 mt-0.5">{{ $kodeRuang }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $namaAset }}</div>
                                <div class="text-xs font-mono font-bold text-[#15578a] mt-0.5">{{ $kodeAset }}</div>
                            </td>

                            <td class="px-4 py-4 align-top min-w-[220px]">
                                <div class="text-slate-700 leading-relaxed">{{ $keluhan }}</div>
                                @if ($tindakan !== '' && $tindakan !== '-')
                                    <div class="mt-1.5 px-2.5 py-1.5 rounded-lg bg-emerald-50/70 border border-emerald-100 text-xs text-[#1B6B50]">
                                        <span class="font-extrabold">Tindakan IT:</span> {{ $tindakan }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-4 align-top text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-extrabold whitespace-nowrap {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="px-5 py-4 align-top text-center whitespace-nowrap">
                                @if ($isSelesai)
                                    <!-- Tombol sekunder Read-Only saat tiket sudah Selesai -->
                                    <button type="button"
                                            onclick="bukaModalDetail(this)"
                                            data-tanggal="{{ $tglFormat }}"
                                            data-selesai="{{ $tglSelesai }}"
                                            data-pelapor="{{ $pelapor }}"
                                            data-ruangan="{{ $kodeRuang ? ($kodeRuang . ' • ' . $namaRuang) : $namaRuang }}"
                                            data-aset="{{ $namaAset }}"
                                            data-kodeaset="{{ $kodeAset }}"
                                            data-keluhan="{{ $keluhan }}"
                                            data-tindakan="{{ $tindakan !== '' ? $tindakan : 'Perbaikan telah diselesaikan oleh tim IT.' }}"
                                            data-kondisi="{{ $kondisiAset }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-200 transition-colors cursor-pointer whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Detail Riwayat</span>
                                    </button>
                                @else
                                    <!-- Tombol aktif untuk tiket Menunggu / Sedang Diproses -->
                                    <button type="button"
                                            onclick="bukaModalTindakLanjut(this)"
                                            data-id="{{ $laporan->id }}"
                                            data-tanggal="{{ $tglFormat }}"
                                            data-pelapor="{{ $pelapor }}"
                                            data-ruangan="{{ $kodeRuang ? ($kodeRuang . ' • ' . $namaRuang) : $namaRuang }}"
                                            data-aset="{{ $namaAset }}"
                                            data-kodeaset="{{ $kodeAset }}"
                                            data-keluhan="{{ $keluhan }}"
                                            data-tindakan="{{ $tindakan }}"
                                            data-status="{{ $statusLabel }}"
                                            data-kondisi="{{ $kondisiAset }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#15578a] hover:bg-[#0f3d62] text-white text-xs font-extrabold shadow-sm transition-colors cursor-pointer whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        <span>Tindak Lanjuti</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">
                                Belum ada laporan kerusakan atau tiket pemeliharaan perangkat IT.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="emptyMaintFilterRow" class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">
                            Tidak ada tiket maintenance yang sesuai dengan filter atau pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 1: TINDAK LANJUTI TIKET (UNTUK STATUS MENUNGGU / DIPROSES)      -->
<!-- ===================================================================== -->
<div id="modalTindakLanjut" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4" onclick="if(event.target === this) tutupModalTindakLanjut()">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl w-full max-w-lg max-h-[90dvh] overflow-y-auto">
        <div class="px-6 py-4 bg-gradient-to-r from-[#092944] to-[#15578a] text-white flex items-center justify-between sticky top-0 z-10">
            <div>
                <h3 class="text-base font-extrabold">Tindak Lanjuti Tiket Perbaikan</h3>
                <p class="text-xs text-sky-200 mt-0.5">Perbarui progres penanganan dan kelayakan perangkat</p>
            </div>
            <button type="button" onclick="tutupModalTindakLanjut()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white font-bold cursor-pointer">✕</button>
        </div>

        <form id="formTindakLanjut" method="POST" action="" class="p-5 sm:p-6 space-y-4">
            @csrf
            @if ($formSpoofMethod !== 'POST')
                @method($formSpoofMethod)
            @endif

            <!-- Ringkasan Info Tiket -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5 text-xs">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500 shrink-0">Perangkat IT:</span>
                    <span id="tlAset" class="font-extrabold text-slate-800 text-right">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500 shrink-0">Lokasi Ruangan:</span>
                    <span id="tlRuangan" class="font-bold text-[#15578a] text-right">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500 shrink-0">Pelapor & Tanggal:</span>
                    <span id="tlPelapor" class="font-semibold text-slate-700 text-right">-</span>
                </div>
                <div class="pt-1.5 border-t border-slate-200">
                    <span class="text-slate-500 block mb-0.5">Keluhan Dilaporkan:</span>
                    <p id="tlKeluhan" class="font-medium text-slate-800">-</p>
                </div>
            </div>

            <!-- Status Penanganan -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                    Status Penanganan Tiket <span class="text-red-500">*</span>
                </label>
                <select name="status" id="tlStatusSelect" required
                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-semibold focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="Menunggu">Menunggu</option>
                    <option value="Sedang Diproses">Sedang Diproses</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>

            <!-- Catatan Tindakan Teknisi -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                    Catatan Tindakan Perbaikan Teknisi IT <span class="text-red-500">*</span>
                </label>
                <textarea name="tindakan" id="tlTindakanInput" rows="3" required
                          placeholder="Contoh: Pembersihan head printer, penggantian roller penarik kertas, dan uji cetak normal."
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:border-[#15578a]"></textarea>
            </div>

            <!-- Pemutakhiran Kondisi Aset KIB B -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                    Pemutakhiran Kondisi Perangkat (KIB B)
                </label>
                <select name="kondisi_aset" id="tlKondisiSelect"
                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-semibold focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="B">Baik (B) — Siap Operasional</option>
                    <option value="KB">Kurang Baik (KB) — Perlu Pemantauan</option>
                    <option value="RB">Rusak Berat (RB) — Tidak Dapat Diperbaiki</option>
                </select>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" onclick="tutupModalTindakLanjut()"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#15578a] hover:bg-[#0f3d62] text-white text-xs font-extrabold shadow-sm cursor-pointer">
                    Simpan Progres Perbaikan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 2: DETAIL RIWAYAT PERBAIKAN (READ-ONLY UNTUK STATUS SELESAI)    -->
<!-- ===================================================================== -->
<div id="modalDetailRiwayat" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4" onclick="if(event.target === this) tutupModalDetail()">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl w-full max-w-lg max-h-[90dvh] overflow-y-auto">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-[#1B6B50] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Detail Riwayat Pemeliharaan</h3>
                    <p class="text-xs text-slate-500">Arsip tiket perbaikan yang telah tuntas</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalDetail()" class="w-8 h-8 rounded-xl bg-slate-200/70 hover:bg-slate-200 flex items-center justify-center text-slate-600 font-bold cursor-pointer">✕</button>
        </div>

        <div class="p-5 sm:p-6 space-y-4 text-xs sm:text-sm">
            <div class="flex items-center justify-between gap-2 p-3 rounded-2xl bg-emerald-50 border border-emerald-200">
                <span class="font-bold text-[#1B6B50]">Status Penanganan Tiket</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-[#1B6B50] border border-emerald-200 text-xs font-extrabold shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#1B6B50]"></span>
                    Selesai Diperbaiki
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs">
                <div>
                    <span class="text-slate-400 block">Tanggal Laporan</span>
                    <span id="detTanggal" class="font-bold text-slate-800">-</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Waktu Selesai / Diperbarui</span>
                    <span id="detSelesai" class="font-bold text-slate-800">-</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Pelapor Ruangan</span>
                    <span id="detPelapor" class="font-bold text-slate-800">-</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Lokasi Ruangan</span>
                    <span id="detRuangan" class="font-bold text-[#15578a]">-</span>
                </div>
                <div class="sm:col-span-2 pt-2 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-slate-400 block">Perangkat IT</span>
                        <span id="detAset" class="font-extrabold text-slate-800">-</span>
                    </div>
                    <span id="detKodeAset" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 font-mono font-extrabold text-[#15578a]">-</span>
                </div>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="font-extrabold uppercase tracking-wider text-[10px] text-slate-400 mb-1">Keluhan Awal dari Ruangan</div>
                    <p id="detKeluhan" class="text-slate-700 leading-relaxed">-</p>
                </div>

                <div class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200/80">
                    <div class="font-extrabold uppercase tracking-wider text-[10px] text-[#1B6B50] mb-1">Tindakan Perbaikan Teknisi IT</div>
                    <p id="detTindakan" class="text-slate-800 font-medium leading-relaxed">-</p>
                </div>
            </div>

            <div class="pt-1 flex items-center justify-between text-xs text-slate-500">
                <span>Kondisi Akhir Perangkat (KIB B):</span>
                <span id="detKondisi" class="font-extrabold text-slate-800">-</span>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="button" onclick="tutupModalDetail()"
                        class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-extrabold cursor-pointer">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const updateBaseUrl = @json($updateBaseUrl);

    function filterMaintenance() {
        const statusVal = document.getElementById('filterStatusMaint').value;
        const searchVal = document.getElementById('searchInputMaint').value.toLowerCase().trim();
        const rows      = document.querySelectorAll('.maint-row');

        let visible = 0;
        rows.forEach((row) => {
            const rowStatus = row.getAttribute('data-status') || '';
            const rowSearch = row.getAttribute('data-search') || '';

            const matchStatus = !statusVal || rowStatus === statusVal;
            const matchSearch = !searchVal || rowSearch.includes(searchVal);

            if (matchStatus && matchSearch) {
                row.classList.remove('hidden');
                visible++;
            } else {
                row.classList.add('hidden');
            }
        });

        document.getElementById('maintBadgeCount').textContent = visible;
        const emptyRow = document.getElementById('emptyMaintFilterRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', visible > 0 || rows.length === 0);
        }
    }

    function bukaModalTindakLanjut(btn) {
        const id       = btn.getAttribute('data-id');
        const tanggal  = btn.getAttribute('data-tanggal');
        const pelapor  = btn.getAttribute('data-pelapor');
        const ruangan  = btn.getAttribute('data-ruangan');
        const aset     = btn.getAttribute('data-aset');
        const kodeAset = btn.getAttribute('data-kodeaset');
        const keluhan  = btn.getAttribute('data-keluhan');
        const tindakan = btn.getAttribute('data-tindakan');
        const status   = btn.getAttribute('data-status');
        const kondisi  = btn.getAttribute('data-kondisi');

        document.getElementById('formTindakLanjut').action = updateBaseUrl.replace('__ID__', id);
        document.getElementById('tlAset').textContent     = aset + ' (' + kodeAset + ')';
        document.getElementById('tlRuangan').textContent  = ruangan;
        document.getElementById('tlPelapor').textContent  = pelapor + ' • ' + tanggal;
        document.getElementById('tlKeluhan').textContent  = keluhan;
        document.getElementById('tlTindakanInput').value  = tindakan;

        const statusSelect = document.getElementById('tlStatusSelect');
        statusSelect.value = (status === 'Sedang Diproses') ? 'Sedang Diproses' : 'Selesai';

        const kondisiSelect = document.getElementById('tlKondisiSelect');
        if (['B', 'KB', 'RB'].includes(kondisi)) {
            kondisiSelect.value = kondisi;
        } else {
            kondisiSelect.value = 'B';
        }

        const modal = document.getElementById('modalTindakLanjut');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalTindakLanjut() {
        const modal = document.getElementById('modalTindakLanjut');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function bukaModalDetail(btn) {
        document.getElementById('detTanggal').textContent  = btn.getAttribute('data-tanggal');
        document.getElementById('detSelesai').textContent  = btn.getAttribute('data-selesai');
        document.getElementById('detPelapor').textContent  = btn.getAttribute('data-pelapor');
        document.getElementById('detRuangan').textContent  = btn.getAttribute('data-ruangan');
        document.getElementById('detAset').textContent     = btn.getAttribute('data-aset');
        document.getElementById('detKodeAset').textContent = btn.getAttribute('data-kodeaset');
        document.getElementById('detKeluhan').textContent  = btn.getAttribute('data-keluhan');
        document.getElementById('detTindakan').textContent = btn.getAttribute('data-tindakan');

        const kodeKondisi = btn.getAttribute('data-kondisi') || 'B';
        let labelKondisi = 'Baik (B)';
        if (kodeKondisi === 'KB') labelKondisi = 'Kurang Baik (KB)';
        else if (kodeKondisi === 'RB') labelKondisi = 'Rusak Berat (RB)';
        document.getElementById('detKondisi').textContent = labelKondisi;

        const modal = document.getElementById('modalDetailRiwayat');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalDetail() {
        const modal = document.getElementById('modalDetailRiwayat');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection