@extends('layouts.app')

@section('title', 'Ekspor PDF')

@push('styles')
<style>
    @media print {
        html, body, #appShell, #mainScrollContainer {
            height: auto !important;
            overflow: visible !important;
            background: #ffffff !important;
            color: #000000 !important;
        }
        #appSidebar,
        #sidebarBackdrop,
        header,
        .no-print {
            display: none !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
        }
        #dokumenLaporanPdf {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
        }
        #tabelEksporPdf {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9.5pt !important;
        }
        #tabelEksporPdf th,
        #tabelEksporPdf td {
            border: 1px solid #1e293b !important;
            padding: 6px 8px !important;
            color: #000000 !important;
        }
        #tabelEksporPdf thead th {
            background-color: #f1f5f9 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge-print {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            color: #000000 !important;
            font-weight: 800 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    // Ambil koleksi aset dari controller atau fallback langsung ke database
    $daftarAset = $asets ?? $laporans ?? $items ?? $data ?? collect();

    if ($daftarAset instanceof \Illuminate\Support\Collection && $daftarAset->isEmpty()) {
        try {
            $daftarAset = DB::table('asets')
                ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
                ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
                ->select(
                    'asets.*',
                    'ruangans.nama_ruang',
                    'kategoris.nama_kategori',
                    'kategoris.kode_bmd'
                )
                ->orderBy('asets.id')
                ->get();
        } catch (\Throwable $e) {
            try {
                $daftarAset = DB::table('asets')->orderBy('id')->get();
            } catch (\Throwable $e2) {
                $daftarAset = collect();
            }
        }
    }

    $totalAset       = $daftarAset->count();
    $baikCount       = 0;
    $kurangBaikCount = 0;
    $rusakBeratCount = 0;
    $ruangList       = [];
    $tahunList       = [];

    foreach ($daftarAset as $row) {
        $k = strtoupper(trim((string) data_get($row, 'kondisi', 'B')));
        if ($k === 'RB' || str_contains($k, 'RUSAK')) {
            $rusakBeratCount++;
        } elseif ($k === 'KB' || str_contains($k, 'KURANG')) {
            $kurangBaikCount++;
        } else {
            $baikCount++;
        }

        $rg = data_get($row, 'nama_ruang')
            ?? data_get($row, 'ruangan.nama_ruang')
            ?? data_get($row, 'lokasi');
        if ($rg && is_string($rg)) {
            $ruangList[] = trim($rg);
        }

        $th = data_get($row, 'tahun_perolehan') ?? data_get($row, 'tahun');
        if ($th) {
            $tahunList[] = trim((string) $th);
        }
    }

    $ruangUnik = array_values(array_unique($ruangList));
    sort($ruangUnik);

    $tahunUnik = array_values(array_unique($tahunList));
    rsort($tahunUnik);

    $persenBaik = $totalAset > 0 ? round(($baikCount / $totalAset) * 100, 1) : 0;

    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $tanggalCetak = date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (SERAGAM DENGAN ADMIN IT & BMD) -->
    <div class="no-print bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Dokumen Eksekutif Pimpinan • Siap Cetak & Simpan PDF</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Ekspor Laporan Eksekutif Aset Teknologi Informasi
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Pratinjau dokumen rekapitulasi inventaris perangkat IT RS Daerah Sidawangi Provinsi Jawa Barat. Klik tombol <strong>Simpan / Cetak PDF</strong> lalu pilih <em>Save as PDF</em>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL TERDATA</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalAset }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Perangkat</span>
                </div>
            </div>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-[#1B6B50]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Simpan / Cetak PDF</span>
            </button>
        </div>
    </div>

    <!-- 4 KARTU RINGKASAN KPI (HANYA TAMPIL DI LAYAR) -->
    <div class="no-print grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Perangkat</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalAset }} <span class="text-base font-bold text-slate-500">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Tercatat pada KIB B</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kondisi Baik (B)</p>
                <p class="mt-2 text-3xl font-extrabold text-[#1B6B50]">{{ $baikCount }} <span class="text-base font-bold text-slate-500">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $persenBaik }}% siap operasional</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kurang Baik (KB)</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $kurangBaikCount }} <span class="text-base font-bold text-amber-500">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Perlu pemeliharaan</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Rusak Berat (RB)</p>
                <p class="mt-2 text-3xl font-extrabold text-[#E32629]">{{ $rusakBeratCount }} <span class="text-base font-bold text-red-400">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Usulan peremajaan</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-red-50 text-[#E32629] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- TOOLBAR FILTER DOKUMEN SEBELUM CETAK (HANYA TAMPIL DI LAYAR) -->
    <div class="no-print bg-white rounded-2xl border border-slate-200/80 p-4 sm:px-6 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="text-xs font-bold text-slate-600">
            Filter Data Lampiran PDF: <span id="pdfVisibleCount" class="text-[#15578a]">{{ $totalAset }} perangkat ditampilkan</span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <select id="filterLokasiPdf" onchange="filterDokumenPdf()"
                    class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                <option value="">Semua Lokasi / Ruangan</option>
                @foreach ($ruangUnik as $rgOpt)
                    <option value="{{ $rgOpt }}">{{ $rgOpt }}</option>
                @endforeach
            </select>

            <select id="filterKondisiPdf" onchange="filterDokumenPdf()"
                    class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                <option value="">Semua Kondisi</option>
                <option value="B">Baik (B)</option>
                <option value="KB">Kurang Baik (KB)</option>
                <option value="RB">Rusak Berat (RB)</option>
            </select>

            <select id="filterTahunPdf" onchange="filterDokumenPdf()"
                    class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                <option value="">Semua Tahun</option>
                @foreach ($tahunUnik as $thOpt)
                    <option value="{{ $thOpt }}">Tahun {{ $thOpt }}</option>
                @endforeach
            </select>

            <div class="relative w-full sm:w-56">
                <input type="text" id="searchPdfInput" onkeyup="filterDokumenPdf()"
                       placeholder="Cari perangkat atau lokasi..."
                       class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- LEMBAR PRATINJAU DOKUMEN LAPORAN EKSEKUTIF PDF -->
    <div id="dokumenLaporanPdf" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-10 space-y-7">

        <!-- KOP INSTANSI RESMI -->
        <div class="border-b-2 border-slate-900 pb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <svg class="w-12 h-12 shrink-0" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                    <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                    <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                    <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                    <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                    <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                    <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                    <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                </svg>

                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        Pemerintah Provinsi Jawa Barat
                    </div>
                    <div class="text-base sm:text-lg font-extrabold uppercase text-[#092944]">
                        Laporan Eksekutif Aset Teknologi Informasi
                    </div>
                    <div class="text-xs font-medium text-slate-600">
                        RS Paru Sidawangi / RS Daerah Sidawangi Provinsi Jawa Barat
                    </div>
                </div>
            </div>

            <div class="text-left sm:text-right text-xs text-slate-500 space-y-0.5">
                <div><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</div>
                <div><strong>Klasifikasi:</strong> KIB B (Peralatan & Mesin)</div>
            </div>
        </div>

        <!-- TABEL INVENTARIS EKSEKUTIF -->
        <div class="overflow-x-auto">
            <table id="tabelEksporPdf" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/90 border-y border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-4 w-12">No</th>
                        <th class="py-3.5 px-4">Kode / Register</th>
                        <th class="py-3.5 px-4">Perangkat</th>
                        <th class="py-3.5 px-4">Lokasi</th>
                        <th class="py-3.5 px-4">Tahun</th>
                        <th class="py-3.5 px-4">Sumber Dana</th>
                        <th class="py-3.5 px-4 text-center">Kondisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($daftarAset as $index => $item)
                        @php
                            $kodeBmd   = data_get($item, 'kode_bmd') ?? '02.06.01.01';
                            $noReg     = str_pad((string) data_get($item, 'id', $index + 1), 4, '0', STR_PAD_LEFT);
                            $perangkat = data_get($item, 'nama_aset') ?? data_get($item, 'nama_barang') ?? 'Perangkat IT';
                            $lokasi    = trim((string) (data_get($item, 'nama_ruang') ?? data_get($item, 'lokasi') ?? '-'));
                            $tahun     = (string) (data_get($item, 'tahun_perolehan') ?? data_get($item, 'tahun') ?? date('Y'));
                            $sumber    = trim((string) (data_get($item, 'sumber_dana') ?? data_get($item, 'asal_usul') ?? 'APBD'));

                            $kondRaw = strtoupper(trim((string) data_get($item, 'kondisi', 'B')));
                            if ($kondRaw === 'RB' || str_contains($kondRaw, 'RUSAK')) {
                                $kondKode  = 'RB';
                                $kondBadge = 'bg-red-50 text-[#E32629] border-red-200';
                            } elseif ($kondRaw === 'KB' || str_contains($kondRaw, 'KURANG')) {
                                $kondKode  = 'KB';
                                $kondBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                            } else {
                                $kondKode  = 'B';
                                $kondBadge = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                            }
                        @endphp

                        <tr class="pdf-row hover:bg-slate-50/70 transition-colors"
                            data-lokasi="{{ $lokasi }}"
                            data-kondisi="{{ $kondKode }}"
                            data-tahun="{{ $tahun }}">
                            <td class="py-3.5 px-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-[#092944] whitespace-nowrap">
                                {{ $kodeBmd }} <span class="text-slate-400 font-normal">({{ $noReg }})</span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ $perangkat }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $lokasi }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap">{{ $tahun }}</td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $sumber }}</td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="badge-print inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-lg text-[11px] font-extrabold border {{ $kondBadge }}">
                                    {{ $kondKode }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-xs text-slate-400">
                                Belum ada data aset teknologi informasi untuk diekspor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- KETERANGAN KONDISI & KOLOM PENGESAHAN DIREKTUR -->
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-8 text-xs">
            <div class="space-y-1 text-slate-500">
                <div class="font-bold text-slate-700">Keterangan Status Kondisi:</div>
                <div>• <strong class="text-[#1B6B50]">B (Baik):</strong> Perangkat berfungsi normal dan siap operasional ({{ $baikCount }} unit)</div>
                <div>• <strong class="text-amber-700">KB (Kurang Baik):</strong> Perangkat memerlukan pemeliharaan / perbaikan ringan ({{ $kurangBaikCount }} unit)</div>
                <div>• <strong class="text-[#E32629]">RB (Rusak Berat):</strong> Perangkat tidak layak pakai / usulan peremajaan ({{ $rusakBeratCount }} unit)</div>
            </div>

            <div class="text-center space-y-16 sm:min-w-[240px]">
                <div>
                    <div class="text-slate-600">Cirebon, {{ $tanggalCetak }}</div>
                    <div class="font-extrabold text-slate-800">Direktur RS Daerah Sidawangi</div>
                    <div class="text-slate-500">Provinsi Jawa Barat</div>
                </div>
                <div>
                    <div class="font-bold underline text-slate-900">{{ auth()->user()->name ?? 'Direktur RS Paru Sidawangi' }}</div>
                    <div class="text-slate-500">NIP. ........................................</div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
    function filterDokumenPdf() {
        const keyword = document.getElementById('searchPdfInput').value.toLowerCase();
        const lokasi  = document.getElementById('filterLokasiPdf').value;
        const kondisi = document.getElementById('filterKondisiPdf').value;
        const tahun   = document.getElementById('filterTahunPdf').value;

        let visibleCount = 0;

        document.querySelectorAll('#tabelEksporPdf .pdf-row').forEach((row) => {
            const matchKeyword = row.textContent.toLowerCase().includes(keyword);
            const matchLokasi  = !lokasi || row.getAttribute('data-lokasi') === lokasi;
            const matchKondisi = !kondisi || row.getAttribute('data-kondisi') === kondisi;
            const matchTahun   = !tahun || row.getAttribute('data-tahun') === tahun;

            if (matchKeyword && matchLokasi && matchKondisi && matchTahun) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const counterEl = document.getElementById('pdfVisibleCount');
        if (counterEl) {
            counterEl.textContent = `${visibleCount} perangkat ditampilkan`;
        }
    }
</script>
@endsection