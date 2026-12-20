@extends('layouts.app')

@section('title', 'Laporan Inventaris BMD KIB B — RS Daerah Sidawangi')

@section('content')
@php
    $asetsSorted = $asets->sortBy(function ($item) {
        return $item->kode_barang ?? $item->kode_aset ?? $item->kode ?? (string) $item->id;
    }, SORT_NATURAL | SORT_FLAG_CASE)->values();

    $totalUnit  = $asetsSorted->count();
    $totalRuang = $ruangans->count();

    $countBaik = $asetsSorted->filter(function ($item) {
        $k = strtoupper(trim((string) ($item->kode_kondisi ?? $item->kondisi ?? $item->condition ?? 'B')));
        return $k === 'B' || (str_contains($k, 'BAIK') && !str_contains($k, 'KURANG'));
    })->count();

    $countKurangBaik = $asetsSorted->filter(function ($item) {
        $k = strtoupper(trim((string) ($item->kode_kondisi ?? $item->kondisi ?? $item->condition ?? '')));
        return $k === 'KB' || str_contains($k, 'KURANG') || str_contains($k, 'RINGAN');
    })->count();

    $countRusakBerat = $asetsSorted->filter(function ($item) {
        $k = strtoupper(trim((string) ($item->kode_kondisi ?? $item->kondisi ?? $item->condition ?? '')));
        return $k === 'RB' || str_contains($k, 'BERAT');
    })->count();

    $totalNilaiAset = $asetsSorted->sum(function ($item) {
        $rawHarga = $item->harga_bersih ?? ($item->harga ?? $item->nilai_perolehan ?? $item->harga_perolehan ?? 0);
        return (float) preg_replace('/[^0-9]/', '', (string) $rawHarga);
    });

    $persenBaik = $totalUnit > 0 ? round(($countBaik / $totalUnit) * 100) : 0;
    $persenKB   = $totalUnit > 0 ? round(($countKurangBaik / $totalUnit) * 100) : 0;
    $persenRB   = $totalUnit > 0 ? round(($countRusakBerat / $totalUnit) * 100) : 0;

    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $tanggalCetakIndo = now()->day . ' ' . $bulanIndo[(int) now()->month] . ' ' . now()->year;
@endphp

<style>
    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm 12mm 12mm 12mm;
        }

        html, body {
            width: 100% !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Sembunyikan sidebar, topbar, dan tampilan layar */
        aside, nav, header, footer, .screen-only, .no-print {
            display: none !important;
        }

        /* Reset seluruh offset layout utama agar kertas 100% simetris kiri-kanan */
        body > div,
        main,
        section,
        [class*="pl-"],
        [class*="ml-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .print-only {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 auto !important;
            padding: 0 !important;
        }

        table.print-kib-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9pt !important;
        }

        table.print-kib-table thead {
            display: table-header-group;
        }

        table.print-kib-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        table.print-kib-table th,
        table.print-kib-table td {
            border: 1px solid #94a3b8 !important;
            padding: 5px 6px !important;
            vertical-align: top;
        }

        .signature-section {
            page-break-inside: avoid;
            break-inside: avoid;
        }
    }
</style>

<!-- ===================================================================== -->
<!-- 1. TAMPILAN LAYAR                                                     -->
<!-- ===================================================================== -->
<div class="screen-only space-y-6">

    <!-- BANNER HEADER BIRU -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-3xl p-5 sm:p-7 text-white shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="space-y-1.5">
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                Laporan Inventaris Perangkat IT per Ruangan
            </h1>
            <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl leading-relaxed">
                Rekapitulasi resmi daftar perangkat keras teknologi informasi, lokasi penempatan ruangan, nilai perolehan, dan status kelayakan operasional RS Daerah Sidawangi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button" onclick="cetakLaporanKib()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#8BC53F] hover:bg-[#7ab332] text-[#092944] text-xs sm:text-sm font-extrabold shadow-sm transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/>
                </svg>
                Cetak Laporan KIB B
            </button>

            <a href="{{ url('/admin/dashboard') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-800 text-xs sm:text-sm font-bold shadow-sm transition-colors">
                <span>← Dashboard</span>
            </a>
        </div>
    </div>

    <!-- 4 KARTU STATISTIK KONDISI OTOMATIS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Perangkat -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL PERANGKAT IT</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span id="statTotal" class="text-2xl font-extrabold text-slate-800">{{ $totalUnit }}</span>
                    <span class="text-xs font-semibold text-slate-400">Unit</span>
                </div>
                <p class="mt-1 text-xs text-slate-400">Tersebar di {{ $totalRuang }} ruangan</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        <!-- Kondisi Baik -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">KONDISI BAIK (B)</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span id="statBaik" class="text-2xl font-extrabold text-[#1B6B50]">{{ $countBaik }}</span>
                    <span class="text-xs font-semibold text-slate-400">Unit</span>
                </div>
                <p id="statPersenBaik" class="mt-1 text-xs font-semibold text-[#1B6B50]">{{ $persenBaik }}% layak pakai</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Kurang Baik -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">KURANG BAIK (KB)</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span id="statKB" class="text-2xl font-extrabold text-amber-500">{{ $countKurangBaik }}</span>
                    <span class="text-xs font-semibold text-slate-400">Unit</span>
                </div>
                <p id="statPersenKB" class="mt-1 text-xs font-semibold text-amber-500">{{ $persenKB }}% perlu perawatan</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        <!-- Rusak Berat -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">RUSAK BERAT (RB)</p>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span id="statRB" class="text-2xl font-extrabold text-[#E32629]">{{ $countRusakBerat }}</span>
                    <span class="text-xs font-semibold text-slate-400">Unit</span>
                </div>
                <p id="statPersenRB" class="mt-1 text-xs font-semibold text-[#E32629]">{{ $persenRB }}% tidak layak</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-red-50 text-[#E32629] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- KARTU TABEL DAFTAR INVENTARIS (LAYAR) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-800">
                            Daftar Inventaris Perangkat IT (BMD KIB B)
                        </h2>
                        <span id="badgeJumlahUnit" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-extrabold">
                            {{ $totalUnit }} Unit
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Gunakan filter ruangan atau kondisi untuk menyaring data sebelum mencetak laporan
                    </p>
                </div>
            </div>

            <!-- FILTER & SEARCH -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full xl:w-auto">
                <select id="filterRuangan" onchange="filterLaporan()"
                        class="w-full sm:w-auto px-3.5 py-2 text-xs font-semibold bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Ruangan</option>
                    @foreach ($ruangans as $rg)
                        <option value="{{ $rg->id }}">{{ $rg->kode_ruang }} • {{ $rg->nama_ruang }}</option>
                    @endforeach
                </select>

                <select id="filterKondisi" onchange="filterLaporan()"
                        class="w-full sm:w-auto px-3.5 py-2 text-xs font-semibold bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Kondisi</option>
                    <option value="B">Baik (B)</option>
                    <option value="KB">Kurang Baik (KB)</option>
                    <option value="RB">Rusak Berat (RB)</option>
                </select>

                <div class="relative w-full sm:w-auto">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input type="text" id="filterSearch" onkeyup="filterLaporan()"
                           placeholder="Cari kode, perangkat, merk..."
                           class="w-full sm:w-56 pl-8 pr-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                </div>
            </div>
        </div>

        <!-- PETUNJUK GESER KHUSUS MOBILE -->
        <div class="px-5 py-2 bg-slate-50/70 border-b border-slate-100 text-[11px] text-slate-400 sm:hidden">
            ← Geser tabel ke samping untuk melihat detail lengkap →
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5 text-center whitespace-nowrap">NO</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">KODE & REGISTER</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">NAMA PERANGKAT IT</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">KATEGORI & MERK</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">LOKASI RUANGAN</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">TAHUN</th>
                        <th class="px-4 py-3.5 text-right whitespace-nowrap">HARGA (RP)</th>
                        <th class="px-5 py-3.5 text-center whitespace-nowrap">KONDISI (KIB B)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse ($asetsSorted as $index => $aset)
                        @php
                            $kodeBarang = $aset->kode_barang ?? $aset->kode_aset ?? $aset->kode ?? ('AST-' . $aset->id);
                            $noReg      = $aset->nomor_register ?? $aset->no_register ?? $aset->register ?? str_pad((string) $aset->id, 4, '0', STR_PAD_LEFT);
                            $namaAset   = $aset->nama_aset ?? $aset->nama_barang ?? $aset->nama ?? '-';
                            $kategori   = $aset->nama_kategori ?? $aset->kategori ?? '-';
                            $merkTipe   = trim((string) ($aset->merk_tipe ?? $aset->merk ?? $aset->merek ?? ''));
                            $tahun      = $aset->tahun_perolehan ?? $aset->tahun ?? '-';
                            $ruangId    = $aset->ruangan_id ?? $aset->room_id ?? '';
                            $kodeRuang  = $aset->kode_ruang ?? '';
                            $namaRuang  = $aset->nama_ruang ?? '-';

                            $rawHarga   = $aset->harga_bersih ?? ($aset->harga ?? $aset->nilai_perolehan ?? $aset->harga_perolehan ?? 0);
                            $hargaAngka = (float) preg_replace('/[^0-9]/', '', (string) $rawHarga);

                            $rawKondisi = strtoupper(trim((string) ($aset->kode_kondisi ?? $aset->kondisi ?? $aset->condition ?? 'B')));
                            if ($rawKondisi === 'RB' || str_contains($rawKondisi, 'BERAT')) {
                                $kodeKondisi  = 'RB';
                                $labelKondisi = 'Rusak Berat (RB)';
                                $badgeClass   = 'bg-red-50 text-[#E32629] border-red-200';
                                $dotClass     = 'bg-[#E32629]';
                            } elseif ($rawKondisi === 'KB' || str_contains($rawKondisi, 'KURANG') || str_contains($rawKondisi, 'RINGAN')) {
                                $kodeKondisi  = 'KB';
                                $labelKondisi = 'Kurang Baik (KB)';
                                $badgeClass   = 'bg-amber-50 text-amber-700 border-amber-200';
                                $dotClass     = 'bg-amber-500';
                            } else {
                                $kodeKondisi  = 'B';
                                $labelKondisi = 'Baik (B)';
                                $badgeClass   = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                                $dotClass     = 'bg-[#1B6B50]';
                            }

                            $searchBlob = strtolower($kodeBarang . ' ' . $noReg . ' ' . $namaAset . ' ' . $kategori . ' ' . $merkTipe . ' ' . $kodeRuang . ' ' . $namaRuang);
                        @endphp
                        <tr class="screen-row hover:bg-slate-50/70 transition-colors"
                            data-index="{{ $index }}"
                            data-ruangan="{{ $ruangId }}"
                            data-kondisi="{{ $kodeKondisi }}"
                            data-harga="{{ $hargaAngka }}"
                            data-search="{{ $searchBlob }}">
                            <td class="screen-row-num px-5 py-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-[#15578a] font-extrabold text-xs font-mono">
                                    {{ $kodeBarang }}
                                </span>
                                <div class="text-[11px] font-mono text-slate-400 mt-1">
                                    Reg: <span class="font-bold text-slate-600">{{ $noReg }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $namaAset }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-slate-600 font-medium">{{ $kategori }}</div>
                                @if ($merkTipe !== '' && $merkTipe !== '-')
                                    <div class="text-xs text-slate-400 mt-0.5">
                                        Merk/Tipe: <span class="font-semibold text-slate-700">{{ $merkTipe }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-slate-700 font-medium whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#15578a]"></span>
                                    {{ $kodeRuang ? ($kodeRuang . ' • ' . $namaRuang) : $namaRuang }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center font-semibold text-slate-600 whitespace-nowrap">
                                {{ $tahun }}
                            </td>
                            <td class="px-4 py-4 text-right font-bold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($hargaAngka, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-extrabold whitespace-nowrap {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                    {{ $labelKondisi }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-xs text-slate-400">
                                Belum ada data perangkat IT yang tercatat di inventaris.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="screenEmptyRow" class="hidden">
                        <td colspan="8" class="px-4 py-8 text-center text-xs text-slate-400">
                            Tidak ada perangkat IT yang sesuai dengan filter yang dipilih.
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 border-t-2 border-slate-200 text-xs font-extrabold text-slate-800">
                        <td colspan="6" class="px-5 py-3.5 text-right uppercase tracking-wide whitespace-nowrap">
                            TOTAL PERANGKAT (<span id="screenFooterUnit">{{ $totalUnit }}</span> UNIT) — JUMLAH NILAI PEROLEHAN BMD KIB B :
                        </td>
                        <td id="screenFooterHarga" class="px-4 py-3.5 text-right text-[#15578a] whitespace-nowrap">
                            Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-center text-[11px] whitespace-nowrap">
                            B: <span id="screenFooterB">{{ $countBaik }}</span> | KB: <span id="screenFooterKB">{{ $countKurangBaik }}</span> | RB: <span id="screenFooterRB">{{ $countRusakBerat }}</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- 2. DOKUMEN CETAK RESMI KIB B (SIMETRIS A4 LANDSCAPE & DETAIL KOMPLIT)  -->
<!-- ===================================================================== -->
<div class="print-only hidden bg-white text-slate-900">

    <!-- KOP SURAT RESMI SIMETRIS -->
    <div style="border-bottom: 3px double #0f172a; padding-bottom: 10px; margin-bottom: 12px;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 72px; text-align: left; vertical-align: middle;">
                    <svg style="width: 56px; height: 56px;" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                        <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                        <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                        <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                        <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                        <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                        <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                        <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                    </svg>
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <div style="font-size: 9.5pt; font-weight: 700; letter-spacing: 1.5px; color: #334155; text-transform: uppercase;">
                        PEMERINTAH PROVINSI JAWA BARAT • DINAS KESEHATAN
                    </div>
                    <div style="font-size: 16pt; font-weight: 800; color: #0f172a; letter-spacing: 0.5px; margin: 2px 0;">
                        RUMAH SAKIT DAERAH (RSD) SIDAWANGI
                    </div>
                    <div style="font-size: 8.5pt; color: #475569;">
                        Jl. Pangeran Kejaksan, Sidawangi, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611
                    </div>
                    <div style="font-size: 8pt; color: #64748b; margin-top: 1px;">
                        Instalasi Sistem Informasi Manajemen Rumah Sakit (SIMRS) & Pengelola Aset Teknologi Informasi
                    </div>
                </td>
                <td style="width: 72px; text-align: right; vertical-align: middle;">
                    <div style="display: inline-block; border: 1.5px solid #0f172a; padding: 4px 8px; border-radius: 6px; font-size: 8.5pt; font-weight: 800; color: #0f172a;">
                        BMD KIB B
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL DOKUMEN & METADATA FILTER -->
    <div style="text-align: center; margin-bottom: 10px;">
        <div style="font-size: 11.5pt; font-weight: 800; text-transform: uppercase; letter-spacing: 0.4px; color: #0f172a;">
            LAPORAN KARTU INVENTARIS BARANG (KIB B) — PERALATAN DAN MESIN (PERANGKAT KERAS IT)
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse; font-size: 8.5pt; margin-bottom: 10px; background: #f8fafc; border: 1px solid #cbd5e1;">
        <tr>
            <td style="padding: 6px 10px; width: 50%; vertical-align: top;">
                <div><strong>Unit Organisasi:</strong> Rumah Sakit Daerah (RSD) Sidawangi</div>
                <div style="margin-top: 2px;"><strong>Unit Pengelola:</strong> Instalasi SIMRS & Teknologi Informasi</div>
                <div style="margin-top: 2px;"><strong>Cakupan Ruangan:</strong> <span id="printMetaRuangan">Semua Ruangan ({{ $totalRuang }} Unit Ruang)</span></div>
            </td>
            <td style="padding: 6px 10px; width: 50%; text-align: right; vertical-align: top;">
                <div><strong>Tanggal Cetak:</strong> {{ $tanggalCetakIndo }}</div>
                <div style="margin-top: 2px;"><strong>Filter Kondisi:</strong> <span id="printMetaKondisi">Semua Kondisi (B, KB, RB)</span></div>
                <div style="margin-top: 2px;"><strong>Dicetak Oleh:</strong> {{ auth()->user()->name ?? 'Admin IT' }}</div>
            </td>
        </tr>
    </table>

    <!-- RINGKASAN 4 KOTAK SIMETRIS -->
    <table style="width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 10px -8px;">
        <tr>
            <td style="width: 25%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 7px 10px; background: #ffffff;">
                <div style="font-size: 7.5pt; font-weight: 800; color: #64748b; text-transform: uppercase;">TOTAL PERANGKAT IT</div>
                <div style="font-size: 13pt; font-weight: 800; color: #0f172a; margin-top: 2px;"><span id="printStatTotal">{{ $totalUnit }}</span> <span style="font-size: 8.5pt; font-weight: 600; color: #64748b;">Unit</span></div>
                <div style="font-size: 7.5pt; color: #64748b;">Tersebar di {{ $totalRuang }} ruangan</div>
            </td>
            <td style="width: 25%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 7px 10px; background: #ffffff;">
                <div style="font-size: 7.5pt; font-weight: 800; color: #64748b; text-transform: uppercase;">KONDISI BAIK (B)</div>
                <div style="font-size: 13pt; font-weight: 800; color: #1B6B50; margin-top: 2px;"><span id="printStatBaik">{{ $countBaik }}</span> <span style="font-size: 8.5pt; font-weight: 600; color: #64748b;">Unit</span></div>
                <div id="printStatPersenBaik" style="font-size: 7.5pt; font-weight: 700; color: #1B6B50;">{{ $persenBaik }}% layak pakai</div>
            </td>
            <td style="width: 25%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 7px 10px; background: #ffffff;">
                <div style="font-size: 7.5pt; font-weight: 800; color: #64748b; text-transform: uppercase;">KURANG BAIK (KB)</div>
                <div style="font-size: 13pt; font-weight: 800; color: #d97706; margin-top: 2px;"><span id="printStatKB">{{ $countKurangBaik }}</span> <span style="font-size: 8.5pt; font-weight: 600; color: #64748b;">Unit</span></div>
                <div id="printStatPersenKB" style="font-size: 7.5pt; font-weight: 700; color: #d97706;">{{ $persenKB }}% perlu perawatan</div>
            </td>
            <td style="width: 25%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 7px 10px; background: #ffffff;">
                <div style="font-size: 7.5pt; font-weight: 800; color: #64748b; text-transform: uppercase;">RUSAK BERAT (RB)</div>
                <div style="font-size: 13pt; font-weight: 800; color: #E32629; margin-top: 2px;"><span id="printStatRB">{{ $countRusakBerat }}</span> <span style="font-size: 8.5pt; font-weight: 600; color: #64748b;">Unit</span></div>
                <div id="printStatPersenRB" style="font-size: 7.5pt; font-weight: 700; color: #E32629;">{{ $persenRB }}% tidak layak</div>
            </td>
        </tr>
    </table>

    <!-- TABEL DETAIL KOMPLIT BMD KIB B -->
    <table class="print-kib-table">
        <thead>
            <tr style="background: #e2e8f0; color: #0f172a; font-weight: 800; font-size: 8pt; text-transform: uppercase;">
                <th style="width: 30px; text-align: center;">NO</th>
                <th style="width: 82px; text-align: left;">KODE & REGISTER</th>
                <th style="width: 175px; text-align: left;">NAMA PERANGKAT & KATEGORI</th>
                <th style="width: 145px; text-align: left;">MERK / TIPE & SPESIFIKASI</th>
                <th style="width: 140px; text-align: left;">LOKASI RUANGAN & GEDUNG</th>
                <th style="width: 45px; text-align: center;">TAHUN</th>
                <th style="width: 65px; text-align: center;">ASAL-USUL</th>
                <th style="width: 95px; text-align: right;">HARGA (RP)</th>
                <th style="width: 85px; text-align: center;">KONDISI</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($asetsSorted as $index => $aset)
                @php
                    $kodeBarang  = $aset->kode_barang ?? $aset->kode_aset ?? $aset->kode ?? ('AST-' . $aset->id);
                    $noReg       = $aset->nomor_register ?? $aset->no_register ?? $aset->register ?? str_pad((string) $aset->id, 4, '0', STR_PAD_LEFT);
                    $namaAset    = $aset->nama_aset ?? $aset->nama_barang ?? $aset->nama ?? '-';
                    $kategori    = $aset->nama_kategori ?? $aset->kategori ?? '-';
                    $merkTipe    = trim((string) ($aset->merk_tipe ?? $aset->merk ?? $aset->merek ?? ''));
                    $spesifikasi = trim((string) ($aset->spesifikasi ?? ''));
                    $tahun       = $aset->tahun_perolehan ?? $aset->tahun ?? '-';
                    $asalUsul    = $aset->asal_usul ?? $aset->sumber_dana ?? 'APBD';
                    $rawHarga    = $aset->harga_bersih ?? ($aset->harga ?? $aset->nilai_perolehan ?? $aset->harga_perolehan ?? 0);
                    $hargaAngka  = (float) preg_replace('/[^0-9]/', '', (string) $rawHarga);
                    $kodeRuang   = $aset->kode_ruang ?? '';
                    $namaRuang   = $aset->nama_ruang ?? '-';
                    $gedung      = $aset->gedung ?? '';

                    $rawKondisi = strtoupper(trim((string) ($aset->kode_kondisi ?? $aset->kondisi ?? $aset->condition ?? 'B')));
                    if ($rawKondisi === 'RB' || str_contains($rawKondisi, 'BERAT')) {
                        $labelKondisi = 'Rusak Berat (RB)';
                        $colorKondisi = '#E32629';
                    } elseif ($rawKondisi === 'KB' || str_contains($rawKondisi, 'KURANG') || str_contains($rawKondisi, 'RINGAN')) {
                        $labelKondisi = 'Kurang Baik (KB)';
                        $colorKondisi = '#d97706';
                    } else {
                        $labelKondisi = 'Baik (B)';
                        $colorKondisi = '#1B6B50';
                    }
                @endphp
                <tr class="print-row" data-index="{{ $index }}" data-harga="{{ $hargaAngka }}">
                    <td class="print-row-num" style="text-align: center; font-weight: 700;">{{ $index + 1 }}</td>
                    <td>
                        <div style="font-weight: 800; color: #15578a;">{{ $kodeBarang }}</div>
                        <div style="font-size: 7.5pt; color: #475569;">Reg: {{ $noReg }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #0f172a;">{{ $namaAset }}</div>
                        <div style="font-size: 7.5pt; color: #475569; margin-top: 1px;">{{ $kategori }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #0f172a;">{{ ($merkTipe !== '' && $merkTipe !== '-') ? $merkTipe : '-' }}</div>
                        @if ($spesifikasi !== '' && $spesifikasi !== '-')
                            <div style="font-size: 7.5pt; color: #475569; margin-top: 1px;">{{ $spesifikasi }}</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #0f172a;">{{ $kodeRuang ? ($kodeRuang . ' • ' . $namaRuang) : $namaRuang }}</div>
                        @if ($gedung !== '' && $gedung !== '-')
                            <div style="font-size: 7.5pt; color: #475569; margin-top: 1px;">{{ $gedung }}</div>
                        @endif
                    </td>
                    <td style="text-align: center; font-weight: 600;">{{ $tahun }}</td>
                    <td style="text-align: center; font-weight: 600;">{{ $asalUsul }}</td>
                    <td style="text-align: right; font-weight: 700; white-space: nowrap;">
                        {{ 'Rp ' . number_format($hargaAngka, 0, ',', '.') }}
                    </td>
                    <td style="text-align: center; font-weight: 800; color: {{ $colorKondisi }};">
                        {{ $labelKondisi }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 14px; color: #64748b;">
                        Belum ada data perangkat IT yang tercatat di inventaris.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f1f5f9; font-weight: 800; font-size: 8.5pt;">
                <td colspan="7" style="text-align: right; text-transform: uppercase;">
                    Total Perangkat (<span id="printFooterUnit">{{ $totalUnit }}</span> Unit) — Jumlah Nilai Perolehan BMD KIB B :
                </td>
                <td id="printFooterHarga" style="text-align: right; color: #15578a; white-space: nowrap;">
                    Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}
                </td>
                <td style="text-align: center; font-size: 7.5pt;">
                    B: <span id="printFooterB">{{ $countBaik }}</span> | KB: <span id="printFooterKB">{{ $countKurangBaik }}</span> | RB: <span id="printFooterRB">{{ $countRusakBerat }}</span>
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- KETERANGAN KONDISI -->
    <div style="font-size: 7.5pt; color: #475569; margin-top: 6px; margin-bottom: 14px;">
        <strong>Keterangan Kode Kondisi (Permendagri No. 19 Tahun 2016):</strong>
        <strong>B</strong> = Baik (Layak Operasional),
        <strong>KB</strong> = Kurang Baik (Perlu Perawatan/Perbaikan),
        <strong>RB</strong> = Rusak Berat (Usul Penghapusan/Penggantian).
    </div>

    <!-- BLOK PENGESAHAN TANDA TANGAN 3 KOLOM SIMETRIS -->
    <div class="signature-section">
        <table style="width: 100%; border-collapse: collapse; font-size: 8.5pt; text-align: center; margin-top: 8px;">
            <tr>
                <td style="width: 33.33%; vertical-align: top; padding: 0 8px;">
                    <div>Mengetahui,</div>
                    <div style="font-weight: 800; color: #0f172a;">Direktur RS Daerah Sidawangi</div>
                    <div style="height: 52px;"></div>
                    <div style="font-weight: 700; text-decoration: underline;">.......................................................</div>
                    <div style="font-size: 7.5pt; color: #64748b; margin-top: 2px;">NIP. ...........................................</div>
                </td>
                <td style="width: 33.33%; vertical-align: top; padding: 0 8px;">
                    <div>Menyetujui,</div>
                    <div style="font-weight: 800; color: #0f172a;">Pengurus Barang Milik Daerah (BMD)</div>
                    <div style="height: 52px;"></div>
                    <div style="font-weight: 700; text-decoration: underline;">.......................................................</div>
                    <div style="font-size: 7.5pt; color: #64748b; margin-top: 2px;">NIP. ...........................................</div>
                </td>
                <td style="width: 33.33%; vertical-align: top; padding: 0 8px;">
                    <div>Cirebon, {{ $tanggalCetakIndo }}</div>
                    <div style="font-weight: 800; color: #0f172a;">Kepala Unit SIMRS / Admin IT</div>
                    <div style="height: 52px;"></div>
                    <div style="font-weight: 700; text-decoration: underline;">{{ auth()->user()->name ?? 'Admin IT' }}</div>
                    <div style="font-size: 7.5pt; color: #64748b; margin-top: 2px;">NIP. ...........................................</div>
                </td>
            </tr>
        </table>
    </div>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function filterLaporan() {
        const ruanganSelect = document.getElementById('filterRuangan');
        const kondisiSelect = document.getElementById('filterKondisi');
        const ruanganVal    = ruanganSelect.value;
        const kondisiVal    = kondisiSelect.value;
        const searchVal     = document.getElementById('filterSearch').value.toLowerCase().trim();

        const screenRows = document.querySelectorAll('.screen-row');
        const printRows  = document.querySelectorAll('.print-row');

        let visibleCount = 0;
        let countB = 0;
        let countKB = 0;
        let countRB = 0;
        let totalHarga = 0;

        screenRows.forEach((row, idx) => {
            const rowRuang   = row.getAttribute('data-ruangan') || '';
            const rowKondisi = row.getAttribute('data-kondisi') || '';
            const rowSearch  = row.getAttribute('data-search') || '';
            const printRow   = printRows[idx];
            const rowHarga   = parseFloat(row.getAttribute('data-harga') || (printRow ? printRow.getAttribute('data-harga') : '0') || '0');

            const matchRuang   = !ruanganVal || rowRuang === ruanganVal;
            const matchKondisi = !kondisiVal || rowKondisi === kondisiVal;
            const matchSearch  = !searchVal || rowSearch.includes(searchVal);

            if (matchRuang && matchKondisi && matchSearch) {
                row.classList.remove('hidden');
                visibleCount++;
                row.querySelector('.screen-row-num').textContent = visibleCount;
                totalHarga += rowHarga;

                if (printRow) {
                    printRow.style.display = '';
                    printRow.querySelector('.print-row-num').textContent = visibleCount;
                }

                if (rowKondisi === 'B') countB++;
                else if (rowKondisi === 'KB') countKB++;
                else if (rowKondisi === 'RB') countRB++;
            } else {
                row.classList.add('hidden');
                if (printRow) {
                    printRow.style.display = 'none';
                }
            }
        });

        const emptyRow = document.getElementById('screenEmptyRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', visibleCount > 0 || screenRows.length === 0);
        }

        // Update angka pada tampilan layar
        document.getElementById('badgeJumlahUnit').textContent = visibleCount + ' Unit';
        document.getElementById('statTotal').textContent       = visibleCount;
        document.getElementById('statBaik').textContent        = countB;
        document.getElementById('statKB').textContent          = countKB;
        document.getElementById('statRB').textContent          = countRB;

        const pB  = visibleCount > 0 ? Math.round((countB / visibleCount) * 100) : 0;
        const pKB = visibleCount > 0 ? Math.round((countKB / visibleCount) * 100) : 0;
        const pRB = visibleCount > 0 ? Math.round((countRB / visibleCount) * 100) : 0;

        document.getElementById('statPersenBaik').textContent = pB + '% layak pakai';
        document.getElementById('statPersenKB').textContent   = pKB + '% perlu perawatan';
        document.getElementById('statPersenRB').textContent   = pRB + '% tidak layak';

        document.getElementById('screenFooterUnit').textContent  = visibleCount;
        document.getElementById('screenFooterHarga').textContent = formatRupiah(totalHarga);
        document.getElementById('screenFooterB').textContent     = countB;
        document.getElementById('screenFooterKB').textContent    = countKB;
        document.getElementById('screenFooterRB').textContent    = countRB;

        // Update angka & metadata pada dokumen cetak KIB B
        document.getElementById('printStatTotal').textContent       = visibleCount;
        document.getElementById('printStatBaik').textContent        = countB;
        document.getElementById('printStatKB').textContent          = countKB;
        document.getElementById('printStatRB').textContent          = countRB;
        document.getElementById('printStatPersenBaik').textContent = pB + '% layak pakai';
        document.getElementById('printStatPersenKB').textContent   = pKB + '% perlu perawatan';
        document.getElementById('printStatPersenRB').textContent   = pRB + '% tidak layak';

        document.getElementById('printFooterUnit').textContent  = visibleCount;
        document.getElementById('printFooterHarga').textContent = formatRupiah(totalHarga);
        document.getElementById('printFooterB').textContent     = countB;
        document.getElementById('printFooterKB').textContent    = countKB;
        document.getElementById('printFooterRB').textContent    = countRB;

        const teksRuang = ruanganVal
            ? ruanganSelect.options[ruanganSelect.selectedIndex].text
            : 'Semua Ruangan ({{ $totalRuang }} Unit Ruang)';
        const teksKondisi = kondisiVal
            ? kondisiSelect.options[kondisiSelect.selectedIndex].text
            : 'Semua Kondisi (B, KB, RB)';

        document.getElementById('printMetaRuangan').textContent = teksRuang;
        document.getElementById('printMetaKondisi').textContent = teksKondisi;
    }

    function cetakLaporanKib() {
        window.scrollTo(0, 0);
        window.print();
    }
</script>
@endsection