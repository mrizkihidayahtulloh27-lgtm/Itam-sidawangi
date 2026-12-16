@extends('layouts.app')

@section('title', 'Laporan BMD')

@push('styles')
<style>
    @media print {
        body {
            background: #ffffff !important;
            color: #000000 !important;
            font-size: 11pt !important;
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
        .print-only {
            display: block !important;
        }
        .print-card {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
        }
        #kibTable {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9.5pt !important;
        }
        #kibTable th,
        #kibTable td {
            border: 1px solid #1e293b !important;
            padding: 6px 8px !important;
            color: #000000 !important;
        }
        #kibTable thead th {
            background-color: #f1f5f9 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge-print {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            color: #000000 !important;
            font-weight: 700 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $daftarLaporan = collect();
    try {
        $daftarLaporan = DB::table('asets')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->select('asets.*', 'kategoris.kode_bmd', 'kategoris.nama_kategori', 'ruangans.nama_ruang')
            ->orderBy('asets.id')
            ->get();
    } catch (\Throwable $e) {
        $daftarLaporan = $asets ?? collect();
    }

    $totalUnit = $daftarLaporan->count();
    $baikCount = 0;
    $kbCount   = 0;
    $rbCount   = 0;
    $ruangList = [];

    foreach ($daftarLaporan as $row) {
        $k = strtoupper(trim((string) (data_get($row, 'kondisi') ?? 'B')));
        if ($k === 'RB' || str_contains($k, 'RUSAK')) {
            $rbCount++;
        } elseif ($k === 'KB' || str_contains($k, 'KURANG')) {
            $kbCount++;
        } else {
            $baikCount++;
        }
        $rg = data_get($row, 'nama_ruang');
        if ($rg) $ruangList[] = trim((string) $rg);
    }

    $ruangUnik = array_values(array_unique($ruangList));
    sort($ruangUnik);

    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $tanggalCetak = date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');
@endphp

<div class="space-y-6">

    <!-- KOP SURAT RESMI (HANYA SAAT CETAK) -->
    <div class="hidden print-only border-b-2 border-slate-900 pb-4 mb-5">
        <div class="text-center space-y-0.5">
            <div class="text-xs font-bold uppercase tracking-wider">Pemerintah Provinsi Jawa Barat</div>
            <div class="text-base font-extrabold uppercase">Rumah Sakit Daerah Sidawangi</div>
            <div class="text-xs">Kartu Inventaris Barang (KIB) B — Peralatan dan Mesin (Unit Teknologi Informasi)</div>
        </div>
        <div class="mt-3 pt-2 border-t border-slate-300 flex justify-between text-[10pt]">
            <span><strong>SKPD / Unit Kerja:</strong> RS Daerah Sidawangi Provinsi Jawa Barat</span>
            <span><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</span>
        </div>
    </div>

    <!-- BANNER HEADER GRADASI BIRU GELAP (IDENTIK DENGAN ADMIN IT) -->
    <div class="no-print bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Kartu Inventaris Barang (KIB B) • Standar Pemprov Jawa Barat</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Format Laporan KIB B Provinsi Jawa Barat
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Buku induk rekapitulasi kode barang, nomor register, merk/tipe perangkat, asal-usul perolehan, lokasi ruangan, dan kondisi fisik aset IT.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL INVENTARIS</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalUnit }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Barang</span>
                </div>
            </div>

            <button type="button" onclick="exportKibToCsv()"
                    class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-extrabold transition-colors cursor-pointer">
                <span>Unduh CSV</span>
            </button>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-[#15578a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak KIB B</span>
            </button>
        </div>
    </div>

    <!-- KARTU TABEL FORMAT LAPORAN KIB B -->
    <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
        <div class="no-print flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Buku Inventaris KIB B</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $totalUnit }}</span>
                    </div>
                    <p class="text-xs text-slate-400">Baik (B): {{ $baikCount }} • Kurang Baik (KB): {{ $kbCount }} • Rusak Berat (RB): {{ $rbCount }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filterKondisiSelect" onchange="filterKibTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Kondisi</option>
                    <option value="B">Baik (B)</option>
                    <option value="KB">Kurang Baik (KB)</option>
                    <option value="RB">Rusak Berat (RB)</option>
                </select>

                <select id="filterRuangSelect" onchange="filterKibTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Ruangan</option>
                    @foreach ($ruangUnik as $rgOpt)
                        <option value="{{ $rgOpt }}">{{ $rgOpt }}</option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-56">
                    <input type="text" id="searchKibInput" onkeyup="filterKibTable()"
                           placeholder="Cari kode, register, barang..."
                           class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="kibTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3 w-12">NO</th>
                        <th class="py-3 px-3">KODE BARANG</th>
                        <th class="py-3 px-3">REGISTER</th>
                        <th class="py-3 px-3">NAMA / JENIS BARANG</th>
                        <th class="py-3 px-3">MERK / TIPE</th>
                        <th class="py-3 px-3">TAHUN</th>
                        <th class="py-3 px-3">ASAL USUL</th>
                        <th class="py-3 px-3">RUANGAN</th>
                        <th class="py-3 px-3 text-center">KONDISI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($daftarLaporan as $index => $item)
                        @php
                            $kodeBarang = data_get($item, 'kode_bmd') ?? data_get($item, 'kode_barang') ?? '02.06.01.01';
                            $itemId     = data_get($item, 'id', $index + 1);
                            $register   = data_get($item, 'no_register') ?? str_pad((string) $itemId, 4, '0', STR_PAD_LEFT);
                            $namaBarang = data_get($item, 'nama_aset') ?? data_get($item, 'nama_barang') ?? 'Perangkat IT';
                            $merkTipe   = data_get($item, 'merk') ?? data_get($item, 'tipe') ?? '-';
                            $tahun      = (string) (data_get($item, 'tahun_perolehan') ?? date('Y'));
                            $asalUsul   = trim((string) (data_get($item, 'asal_usul') ?? data_get($item, 'sumber_dana') ?? 'APBD'));
                            $ruangan    = trim((string) (data_get($item, 'nama_ruang') ?? '-'));

                            $kondRaw = strtoupper(trim((string) (data_get($item, 'kondisi') ?? 'B')));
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
                        <tr class="kib-row hover:bg-slate-50/70 transition-colors"
                            data-kondisi="{{ $kondKode }}"
                            data-ruang="{{ $ruangan }}">
                            <td class="py-3.5 px-3 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-3 font-mono font-bold text-[#092944] whitespace-nowrap">{{ $kodeBarang }}</td>
                            <td class="py-3.5 px-3 font-mono font-semibold text-slate-700 whitespace-nowrap">{{ $register }}</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">{{ $namaBarang }}</td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $merkTipe }}</td>
                            <td class="py-3.5 px-3 font-semibold text-slate-700 whitespace-nowrap">{{ $tahun }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="badge-print inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold {{ strtoupper($asalUsul) === 'APBD' ? 'bg-emerald-50 text-[#1B6B50] border border-emerald-200' : 'bg-sky-50 text-[#15578a] border border-sky-200' }}">
                                    {{ $asalUsul }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $ruangan }}</td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <span class="badge-print inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-lg text-[11px] font-extrabold border {{ $kondBadge }}">
                                    {{ $kondKode }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 px-4 text-center text-xs text-slate-400">
                                Belum ada data inventaris KIB B.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- BLOK PENGESAHAN TANDA TANGAN (HANYA SAAT CETAK) -->
    <div class="hidden print-only pt-8">
        <div class="grid grid-cols-2 gap-8 text-center text-[10pt]">
            <div class="space-y-16">
                <div>
                    <div>Mengetahui,</div>
                    <div class="font-bold">Direktur RS Daerah Sidawangi</div>
                    <div>Provinsi Jawa Barat</div>
                </div>
                <div>
                    <div class="font-bold underline">....................................................</div>
                    <div>NIP. ........................................</div>
                </div>
            </div>
            <div class="space-y-16">
                <div>
                    <div>Cirebon, {{ $tanggalCetak }}</div>
                    <div class="font-bold">Pengurus Barang Pengguna (BMD)</div>
                    <div>RS Daerah Sidawangi</div>
                </div>
                <div>
                    <div class="font-bold underline">{{ auth()->user()->name ?? 'Staf Pengurus Barang BMD' }}</div>
                    <div>NIP. ........................................</div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function filterKibTable() {
        const keyword = document.getElementById('searchKibInput').value.toLowerCase();
        const kondisiFilter = document.getElementById('filterKondisiSelect').value;
        const ruangFilter = document.getElementById('filterRuangSelect').value;

        document.querySelectorAll('#kibTable .kib-row').forEach((row) => {
            const matchKeyword = row.textContent.toLowerCase().includes(keyword);
            const matchKondisi = !kondisiFilter || row.getAttribute('data-kondisi') === kondisiFilter;
            const matchRuang = !ruangFilter || row.getAttribute('data-ruang') === ruangFilter;
            row.style.display = (matchKeyword && matchKondisi && matchRuang) ? '' : 'none';
        });
    }

    function exportKibToCsv() {
        const rows = document.querySelectorAll('#kibTable tr');
        const csvLines = [];

        rows.forEach((row) => {
            if (row.style.display === 'none') return;
            const rowData = [];
            row.querySelectorAll('th, td').forEach((col) => {
                let text = col.innerText.replace(/\s+/g, ' ').trim();
                rowData.push('"' + text.replace(/"/g, '""') + '"');
            });
            csvLines.push(rowData.join(','));
        });

        const blob = new Blob(['\uFEFF' + csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'Laporan_KIB_B_RS_Daerah_Sidawangi_{{ date("Y-m-d") }}.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
</script>
@endsection