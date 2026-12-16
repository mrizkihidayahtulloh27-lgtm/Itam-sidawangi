@extends('layouts.app')

@section('title', 'Sebaran Unit')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $ruanganList = collect();
    $allAsets    = collect();

    try {
        $ruanganList = DB::table('ruangans')
            ->orderBy('kode_ruang')
            ->orderBy('id')
            ->get();
    } catch (\Throwable $e) {
        $ruanganList = $ruangans ?? collect();
    }

    try {
        $allAsets = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->select(
                'asets.*',
                'ruangans.kode_ruang',
                'ruangans.nama_ruang',
                'ruangans.gedung',
                'kategoris.nama_kategori',
                'kategoris.kode_bmd'
            )
            ->orderBy('ruangans.kode_ruang')
            ->orderBy('asets.id')
            ->get();
    } catch (\Throwable $e) {
        try {
            $allAsets = DB::table('asets')->orderBy('id')->get();
        } catch (\Throwable $e2) {
            $allAsets = $asets ?? collect();
        }
    }

    $totalRuangan = $ruanganList->count();
    $totalAset    = $allAsets->count();
    $gedungList   = [];

    $rekapRuang = $ruanganList->map(function ($r) use ($allAsets, &$gedungList) {
        $gedungNama = trim((string) (data_get($r, 'gedung') ?? '-'));
        if ($gedungNama !== '' && $gedungNama !== '-') {
            $gedungList[] = $gedungNama;
        }

        $items = $allAsets->where('ruangan_id', data_get($r, 'id'));
        $total = $items->count();
        $baik  = 0;
        $kb    = 0;
        $rb    = 0;

        foreach ($items as $it) {
            $k = strtoupper(trim((string) data_get($it, 'kondisi', 'B')));
            if ($k === 'RB' || str_contains($k, 'RUSAK')) {
                $rb++;
            } elseif ($k === 'KB' || str_contains($k, 'KURANG')) {
                $kb++;
            } else {
                $baik++;
            }
        }

        $siapPct = $total > 0 ? round(($baik / $total) * 100) : 100;

        return (object) [
            'id'         => data_get($r, 'id'),
            'kode_ruang' => data_get($r, 'kode_ruang', '-'),
            'nama_ruang' => data_get($r, 'nama_ruang', 'Ruangan'),
            'gedung'     => $gedungNama,
            'total'      => $total,
            'baik'       => $baik,
            'kb'         => $kb,
            'rb'         => $rb,
            'siap_pct'   => $siapPct,
        ];
    });

    $gedungUnik       = array_values(array_unique($gedungList));
    sort($gedungUnik);

    $unitTerisiCount  = $rekapRuang->where('total', '>', 0)->count();
    $unitKosongCount  = $totalRuangan - $unitTerisiCount;
    $totalBaikAll     = $rekapRuang->sum('baik');
    $kesiapanGlobal   = $totalAset > 0 ? round(($totalBaikAll / $totalAset) * 100, 1) : 100;
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (IDENTIK DENGAN ADMIN IT & BMD) -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Distribusi Inventaris • Unit Pelayanan & Gedung RS Daerah Sidawangi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Sebaran Aset IT per Unit & Ruangan
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Pemetaan jumlah perangkat keras IT, lokasi gedung, serta tingkat kelayakan operasional pada setiap unit pelayanan rumah sakit.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL UNIT LAYANAN</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalRuangan }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Ruangan</span>
                </div>
            </div>

            <a href="{{ route('direktur.ringkasan') }}"
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors">
                <span>← Ringkasan</span>
            </a>
        </div>
    </div>

    <!-- 4 KARTU STATISTIK SEBARAN UNIT -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Ruangan</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalRuangan }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Tersebar di {{ count($gedungUnik) }} gedung</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Perangkat IT</p>
                <p class="mt-2 text-3xl font-extrabold text-[#1B6B50]">{{ $totalAset }} <span class="text-base font-bold text-slate-500">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Teralokasi pada unit layanan</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Unit Terisi Aset</p>
                <p class="mt-2 text-3xl font-extrabold text-[#15578a]">{{ $unitTerisiCount }} <span class="text-base font-bold text-slate-400">/ {{ $totalRuangan }}</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $unitKosongCount }} ruangan belum terisi</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#092944] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kesiapan Perangkat</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $kesiapanGlobal }}%</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $totalBaikAll }} unit kondisi Baik (B)</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- KARTU TABEL UTAMA: REKAPITULASI SEBARAN PER UNIT / RUANGAN -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Daftar Sebaran Perangkat per Unit / Ruangan</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $totalRuangan }}</span>
                    </div>
                    <p class="text-xs text-slate-400">Distribusi kode ruang, lokasi gedung, dan jumlah perangkat IT aktif</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filterGedungSelect" onchange="filterSebaranTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Gedung</option>
                    @foreach ($gedungUnik as $gdOpt)
                        <option value="{{ $gdOpt }}">{{ $gdOpt }}</option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-60">
                    <input type="text" id="searchSebaranInput" onkeyup="filterSebaranTable()"
                           placeholder="Cari kode, ruangan, gedung..."
                           class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="sebaranTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3 w-12">NO</th>
                        <th class="py-3 px-3">KODE RUANG</th>
                        <th class="py-3 px-3">NAMA UNIT / RUANGAN</th>
                        <th class="py-3 px-3">GEDUNG</th>
                        <th class="py-3 px-3 text-center">BAIK (B)</th>
                        <th class="py-3 px-3 text-center">KB / RB</th>
                        <th class="py-3 px-3 text-right">JUMLAH PERANGKAT IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($rekapRuang as $index => $rg)
                        <tr class="sebaran-row hover:bg-slate-50/70 transition-colors" data-gedung="{{ $rg->gedung }}">
                            <td class="py-3.5 px-3 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 font-mono text-xs font-extrabold text-[#092944]">
                                    {{ $rg->kode_ruang }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">{{ $rg->nama_ruang }}</td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $rg->gedung }}</td>
                            <td class="py-3.5 px-3 text-center font-bold text-[#1B6B50]">{{ $rg->baik }}</td>
                            <td class="py-3.5 px-3 text-center font-bold {{ ($rg->kb + $rg->rb) > 0 ? 'text-amber-600' : 'text-slate-400' }}">
                                {{ $rg->kb + $rg->rb }}
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold border {{ $rg->total > 0 ? 'bg-emerald-50 text-[#1B6B50] border-emerald-200' : 'bg-slate-50 text-slate-500 border-slate-200' }}">
                                    {{ $rg->total }} Unit
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-xs text-slate-400">
                                Belum ada data unit / ruangan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- KARTU RINCIAN PENEMPATAN PERANGKAT PER RUANGAN -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Rincian Penempatan Perangkat IT per Ruangan</h3>
                    <p class="text-xs text-slate-400">Daftar detail perangkat keras IT beserta lokasi dan kondisi terkini</p>
                </div>
            </div>

            <select id="filterRuanganDetail" onchange="filterDetailAsetRuang()"
                    class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                <option value="">Semua Ruangan</option>
                @foreach ($ruanganList as $rOpt)
                    <option value="{{ data_get($rOpt, 'nama_ruang') }}">{{ data_get($rOpt, 'nama_ruang') }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table id="detailAsetRuangTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3 w-12">NO</th>
                        <th class="py-3 px-3">RUANGAN</th>
                        <th class="py-3 px-3">KODE / REGISTER</th>
                        <th class="py-3 px-3">NAMA PERANGKAT</th>
                        <th class="py-3 px-3">KATEGORI KIB B</th>
                        <th class="py-3 px-3 text-center">KONDISI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($allAsets as $index => $item)
                        @php
                            $ruangNama = data_get($item, 'nama_ruang') ?? '-';
                            $kodeBmd   = data_get($item, 'kode_bmd') ?? '02.06.01.01';
                            $noReg     = str_pad((string) data_get($item, 'id', $index + 1), 4, '0', STR_PAD_LEFT);
                            $namaAset  = data_get($item, 'nama_aset') ?? 'Perangkat IT';
                            $katNama   = data_get($item, 'nama_kategori') ?? '-';
                            $kondRaw   = strtoupper(trim((string) data_get($item, 'kondisi', 'B')));

                            if ($kondRaw === 'RB' || str_contains($kondRaw, 'RUSAK')) {
                                $badgeClass = 'bg-red-50 text-[#E32629] border-red-200';
                                $badgeText  = 'Rusak Berat';
                            } elseif ($kondRaw === 'KB' || str_contains($kondRaw, 'KURANG')) {
                                $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                $badgeText  = 'Kurang Baik';
                            } else {
                                $badgeClass = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                                $badgeText  = 'Baik';
                            }
                        @endphp
                        <tr class="detail-aset-row hover:bg-slate-50/70 transition-colors" data-ruang="{{ $ruangNama }}">
                            <td class="py-3.5 px-3 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-3 font-bold text-[#092944]">{{ $ruangNama }}</td>
                            <td class="py-3.5 px-3 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $kodeBmd }} ({{ $noReg }})</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">{{ $namaAset }}</td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $katNama }}</td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                    {{ $badgeText }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-xs text-slate-400">
                                Belum ada data aset terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function filterSebaranTable() {
        const keyword = document.getElementById('searchSebaranInput').value.toLowerCase();
        const gedung  = document.getElementById('filterGedungSelect').value;

        document.querySelectorAll('#sebaranTable .sebaran-row').forEach((row) => {
            const matchKeyword = row.textContent.toLowerCase().includes(keyword);
            const matchGedung  = !gedung || row.getAttribute('data-gedung') === gedung;
            row.style.display  = (matchKeyword && matchGedung) ? '' : 'none';
        });
    }

    function filterDetailAsetRuang() {
        const ruang = document.getElementById('filterRuanganDetail').value;
        document.querySelectorAll('#detailAsetRuangTable .detail-aset-row').forEach((row) => {
            row.style.display = (!ruang || row.getAttribute('data-ruang') === ruang) ? '' : 'none';
        });
    }
</script>
@endsection