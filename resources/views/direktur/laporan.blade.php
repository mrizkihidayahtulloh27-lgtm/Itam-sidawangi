@extends('layouts.app')

@section('title', 'Laporan SLA IT')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    // 1. Ambil data dari controller jika tersedia, atau fallback langsung ke database
    $daftarSla = $laporans ?? $laporanSlas ?? $keluhans ?? $maintenances ?? $slas ?? $items ?? $data ?? collect();

    if ($daftarSla instanceof \Illuminate\Support\Collection && $daftarSla->isEmpty()) {
        $tabelKandidat = ['maintenances', 'keluhans', 'laporan_kerusakans', 'laporan_rusaks', 'laporans'];

        foreach ($tabelKandidat as $namaTabel) {
            try {
                $hasil = DB::table($namaTabel)
                    ->leftJoin('asets', $namaTabel . '.aset_id', '=', 'asets.id')
                    ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
                    ->select($namaTabel . '.*', 'asets.nama_aset', 'ruangans.nama_ruang')
                    ->orderByDesc($namaTabel . '.id')
                    ->get();

                if ($hasil->isNotEmpty()) {
                    $daftarSla = $hasil;
                    break;
                }
            } catch (\Throwable $e) {
                try {
                    $hasilPolos = DB::table($namaTabel)->orderByDesc('id')->get();
                    if ($hasilPolos->isNotEmpty()) {
                        $daftarSla = $hasilPolos;
                        break;
                    }
                } catch (\Throwable $e2) {
                    continue;
                }
            }
        }
    }

    // 2. Hitung metrik KPI SLA & daftar ruangan unik
    $totalTiket    = $daftarSla->count();
    $selesaiCount  = 0;
    $menungguCount = 0;
    $prosesCount   = 0;
    $ruangList     = [];

    foreach ($daftarSla as $row) {
        $st = strtolower(trim((string) data_get($row, 'status', 'menunggu')));
        if (str_contains($st, 'selesai') || str_contains($st, 'done') || str_contains($st, 'tuntas')) {
            $selesaiCount++;
        } elseif (str_contains($st, 'proses') || str_contains($st, 'kerjakan')) {
            $prosesCount++;
        } else {
            $menungguCount++;
        }

        $rg = data_get($row, 'nama_ruang')
            ?? data_get($row, 'aset.ruangan.nama_ruang')
            ?? data_get($row, 'ruangan.nama_ruang')
            ?? data_get($row, 'ruangan');

        if ($rg && is_string($rg)) {
            $ruangList[] = trim($rg);
        }
    }

    $ruangUnik = array_values(array_unique($ruangList));
    sort($ruangUnik);

    $aktifCount = $menungguCount + $prosesCount;
    $slaRate    = $totalTiket > 0 ? round(($selesaiCount / $totalTiket) * 100) : 100;
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (SERAGAM DENGAN ADMIN IT & BMD) -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Evaluasi Kinerja Teknis • Service Level Agreement (SLA)</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Laporan SLA Pemeliharaan & Penanganan Gangguan IT
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Pemantauan keluhan perangkat IT dari setiap unit pelayanan, progres tindak lanjut teknisi, serta tingkat penyelesaian layanan RS Daerah Sidawangi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">CAPAIAN SLA</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $slaRate }}%</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Tuntas</span>
                </div>
            </div>

            <a href="{{ route('direktur.ekspor') }}"
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors">
                <span>Ekspor PDF →</span>
            </a>
        </div>
    </div>

    <!-- 4 KARTU STATISTIK KPI SLA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Laporan</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalTiket }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Tiket keluhan & servis IT</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Menunggu / Diproses</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $aktifCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $menungguCount }} menunggu • {{ $prosesCount }} proses</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Selesai Ditangani</p>
                <p class="mt-2 text-3xl font-extrabold text-[#1B6B50]">{{ $selesaiCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Perangkat kembali normal</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kepatuhan SLA</p>
                <p class="mt-2 text-3xl font-extrabold text-[#15578a]">{{ $slaRate }}%</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Target standar &ge; 90%</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#092944] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- KARTU TABEL LAPORAN SLA IT -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Daftar Laporan SLA & Tindak Lanjut IT</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $totalTiket }}</span>
                    </div>
                    <p class="text-xs text-slate-400">Monitoring status penanganan keluhan perangkat keras di seluruh unit ruangan</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filterStatusSla" onchange="filterSlaTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="proses">Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>

                <select id="filterRuangSla" onchange="filterSlaTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Ruangan</option>
                    @foreach ($ruangUnik as $rgOpt)
                        <option value="{{ $rgOpt }}">{{ $rgOpt }}</option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-60">
                    <input type="text" id="searchSlaInput" onkeyup="filterSlaTable()"
                           placeholder="Cari ruangan, perangkat, keluhan..."
                           class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="slaTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3 w-12">NO</th>
                        <th class="py-3 px-3">RUANGAN</th>
                        <th class="py-3 px-3">PERANGKAT</th>
                        <th class="py-3 px-3">KELUHAN</th>
                        <th class="py-3 px-3 text-center">STATUS</th>
                        <th class="py-3 px-3">TINDAKAN IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($daftarSla as $index => $row)
                        @php
                            $ruangan = trim((string) (
                                data_get($row, 'nama_ruang')
                                ?? data_get($row, 'aset.ruangan.nama_ruang')
                                ?? data_get($row, 'ruangan.nama_ruang')
                                ?? data_get($row, 'ruangan')
                                ?? '-'
                            ));

                            $perangkat = trim((string) (
                                data_get($row, 'nama_aset')
                                ?? data_get($row, 'aset.nama_aset')
                                ?? data_get($row, 'perangkat')
                                ?? data_get($row, 'nama_barang')
                                ?? 'Perangkat IT'
                            ));

                            $keluhan = trim((string) (
                                data_get($row, 'keluhan')
                                ?? data_get($row, 'deskripsi_kerusakan')
                                ?? data_get($row, 'deskripsi')
                                ?? data_get($row, 'masalah')
                                ?? data_get($row, 'keterangan')
                                ?? '-'
                            ));

                            $statusRaw   = trim((string) (data_get($row, 'status') ?? 'Menunggu'));
                            $statusLower = strtolower($statusRaw);

                            if (str_contains($statusLower, 'selesai') || str_contains($statusLower, 'done') || str_contains($statusLower, 'tuntas')) {
                                $statusKey   = 'selesai';
                                $statusBadge = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                            } elseif (str_contains($statusLower, 'proses') || str_contains($statusLower, 'kerjakan')) {
                                $statusKey   = 'proses';
                                $statusBadge = 'bg-sky-50 text-[#15578a] border-sky-200';
                            } else {
                                $statusKey   = 'menunggu';
                                $statusBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                            }

                            $tindakanIt = trim((string) (
                                data_get($row, 'tindakan_it')
                                ?? data_get($row, 'tindakan')
                                ?? data_get($row, 'catatan_teknisi')
                                ?? data_get($row, 'solusi')
                                ?? ''
                            ));

                            if ($tindakanIt === '') {
                                $tindakanIt = $statusKey === 'selesai' ? 'Perbaikan selesai dilaksanakan' : 'Dalam proses';
                            }
                        @endphp

                        <tr class="sla-row hover:bg-slate-50/70 transition-colors"
                            data-status="{{ $statusKey }}"
                            data-ruang="{{ $ruangan }}">
                            <td class="py-3.5 px-3 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-3 font-bold text-[#092944] whitespace-nowrap">{{ $ruangan }}</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">{{ $perangkat }}</td>
                            <td class="py-3.5 px-3 text-slate-600 max-w-md">{{ $keluhan }}</td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold border {{ $statusBadge }}">
                                    {{ ucfirst($statusRaw ?: 'Menunggu') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">{{ $tindakanIt }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center">
                                <p class="text-sm font-bold text-slate-700">Belum ada laporan keluhan / SLA IT</p>
                                <p class="text-xs text-slate-400 mt-1">Seluruh perangkat keras IT beroperasi normal tanpa tiket gangguan aktif.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function filterSlaTable() {
        const keyword = document.getElementById('searchSlaInput').value.toLowerCase();
        const status  = document.getElementById('filterStatusSla').value;
        const ruang   = document.getElementById('filterRuangSla').value;

        document.querySelectorAll('#slaTable .sla-row').forEach((row) => {
            const matchKeyword = row.textContent.toLowerCase().includes(keyword);
            const matchStatus  = !status || row.getAttribute('data-status') === status;
            const matchRuang   = !ruang || row.getAttribute('data-ruang') === ruang;
            row.style.display  = (matchKeyword && matchStatus && matchRuang) ? '' : 'none';
        });
    }
</script>
@endsection