@extends('layouts.app')

@section('title', 'Beranda Pengurus BMD')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $totalAsetCount  = 0;
    $baikCount       = 0;
    $kurangBaikCount = 0;
    $rusakBeratCount = 0;
    $totalRuangCount = 0;
    $totalKatCount   = 0;
    $recentAsets     = collect();
    $kategoriList    = collect();

    try {
        $allAsets = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->select('asets.*', 'ruangans.nama_ruang', 'kategoris.nama_kategori', 'kategoris.kode_bmd')
            ->orderByDesc('asets.id')
            ->get();

        $totalAsetCount = $allAsets->count();
        foreach ($allAsets as $a) {
            $k = strtoupper(trim((string) ($a->kondisi ?? 'B')));
            if ($k === 'RB' || str_contains($k, 'RUSAK')) {
                $rusakBeratCount++;
            } elseif ($k === 'KB' || str_contains($k, 'KURANG')) {
                $kurangBaikCount++;
            } else {
                $baikCount++;
            }
        }
        $recentAsets = $allAsets->take(5);
    } catch (\Throwable $e) {
        // Fallback aman
    }

    try {
        $totalRuangCount = DB::table('ruangans')->count();
    } catch (\Throwable $e) {
        $totalRuangCount = 0;
    }

    try {
        $kategoriList = DB::table('kategoris')
            ->leftJoin('asets', 'kategoris.id', '=', 'asets.kategori_id')
            ->select('kategoris.id', 'kategoris.kode_bmd', 'kategoris.nama_kategori', DB::raw('COUNT(asets.id) as asets_count'))
            ->groupBy('kategoris.id', 'kategoris.kode_bmd', 'kategoris.nama_kategori')
            ->orderBy('kategoris.id')
            ->get();
        $totalKatCount = $kategoriList->count();
    } catch (\Throwable $e) {
        try {
            $kategoriList = DB::table('kategoris')->get();
            $totalKatCount = $kategoriList->count();
        } catch (\Throwable $e2) {
            $totalKatCount = 0;
        }
    }

    $perluPerhatian = $kurangBaikCount + $rusakBeratCount;
    $persenBaik = $totalAsetCount > 0 ? round(($baikCount / $totalAsetCount) * 100) : 0;
    $persenKB   = $totalAsetCount > 0 ? round(($kurangBaikCount / $totalAsetCount) * 100) : 0;
    $persenRB   = $totalAsetCount > 0 ? round(($rusakBeratCount / $totalAsetCount) * 100) : 0;
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (IDENTIK DENGAN ADMIN IT) -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Kartu Inventaris Barang (KIB B) • Peralatan & Mesin</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Ikhtisar Pengelolaan Barang Milik Daerah (BMD)
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Pantau register inventaris perangkat keras IT, klasifikasi kode barang Pemprov Jawa Barat, pencetakan label stiker register, serta rekapitulasi kondisi aset.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL TERCATAT</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalAsetCount }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Aset KIB B</span>
                </div>
            </div>

            <a href="{{ route('bmd.master') }}"
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors">
                <span>+ Data Master</span>
            </a>
        </div>
    </div>

    <!-- 4 KARTU STATISTIK UTAMA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Aset IT</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalAsetCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Teregistrasi pada KIB B</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kategori Barang</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalKatCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Klasifikasi Master BMD</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Unit / Ruangan</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalRuangCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Lokasi Penempatan Aset</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#092944] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Perlu Evaluasi</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $perluPerhatian }}</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Status KB & Rusak Berat</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- RINGKASAN KONDISI BARANG MILIK DAERAH (KIB B) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800">
                        Ringkasan Kondisi Barang Milik Daerah (KIB B – Peralatan & Mesin)
                    </h3>
                    <p class="text-xs text-slate-400">
                        Total Terdata: <strong class="text-slate-600">{{ $totalAsetCount }} Aset IT</strong>
                    </p>
                </div>
            </div>
            <a href="{{ route('bmd.laporan') }}" class="text-xs font-bold text-[#15578a] hover:underline">
                Lihat Laporan KIB B →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#1B6B50]">BAIK (B)</span>
                    <span class="text-xs font-bold text-[#1B6B50] bg-emerald-100 px-2.5 py-0.5 rounded-full">{{ $persenBaik }}%</span>
                </div>
                <div class="text-3xl font-extrabold text-[#1B6B50]">{{ $baikCount }}</div>
                <div class="w-full h-1.5 bg-emerald-200/70 rounded-full overflow-hidden">
                    <div class="h-full bg-[#1B6B50] rounded-full" style="width: {{ $persenBaik }}%"></div>
                </div>
            </div>

            <div class="rounded-2xl bg-amber-50/70 border border-amber-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-amber-700">KURANG BAIK (KB)</span>
                    <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full">{{ $persenKB }}%</span>
                </div>
                <div class="text-3xl font-extrabold text-amber-700">{{ $kurangBaikCount }}</div>
                <div class="w-full h-1.5 bg-amber-200/70 rounded-full overflow-hidden">
                    <div class="h-full bg-amber-500 rounded-full" style="width: {{ $persenKB }}%"></div>
                </div>
            </div>

            <div class="rounded-2xl bg-red-50/70 border border-red-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#E32629]">RUSAK BERAT (RB)</span>
                    <span class="text-xs font-bold text-[#E32629] bg-red-100 px-2.5 py-0.5 rounded-full">{{ $persenRB }}%</span>
                </div>
                <div class="text-3xl font-extrabold text-[#E32629]">{{ $rusakBeratCount }}</div>
                <div class="w-full h-1.5 bg-red-200/70 rounded-full overflow-hidden">
                    <div class="h-full bg-[#E32629] rounded-full" style="width: {{ $persenRB }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRID BAWAH: REGISTER ASET TERBARU & KLASIFIKASI KATEGORI -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Register Aset IT Terbaru</h3>
                        <p class="text-xs text-slate-400">Perangkat terbaru yang tercatat pada sistem</p>
                    </div>
                </div>
                <a href="{{ route('bmd.label') }}" class="text-xs font-bold text-[#15578a] hover:underline">
                    Label Register →
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Kode / Register</th>
                            <th class="py-3.5 px-4">Nama Perangkat</th>
                            <th class="py-3.5 px-4">Ruangan</th>
                            <th class="py-3.5 px-5 text-right">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($recentAsets as $item)
                            @php
                                $kodeAset  = data_get($item, 'kode_bmd') ?? '02.06.01.01';
                                $noReg     = str_pad((string) data_get($item, 'id', 1), 4, '0', STR_PAD_LEFT);
                                $namaAset  = data_get($item, 'nama_aset') ?? data_get($item, 'nama_barang') ?? 'Perangkat IT';
                                $namaRuang = data_get($item, 'nama_ruang') ?? '-';
                                $kondUpper = strtoupper((string) data_get($item, 'kondisi', 'B'));

                                if ($kondUpper === 'RB' || str_contains($kondUpper, 'RUSAK')) {
                                    $badgeClass = 'bg-red-50 text-[#E32629] border-red-200';
                                    $badgeText  = 'Rusak Berat';
                                } elseif ($kondUpper === 'KB' || str_contains($kondUpper, 'KURANG')) {
                                    $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                    $badgeText  = 'Kurang Baik';
                                } else {
                                    $badgeClass = 'bg-emerald-50 text-[#1B6B50] border-emerald-200';
                                    $badgeText  = 'Baik';
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-5 font-mono font-bold text-[#092944] whitespace-nowrap">
                                    {{ $kodeAset }} <span class="text-slate-400">({{ $noReg }})</span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $namaAset }}</td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $namaRuang }}</td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                        {{ $badgeText }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 px-5 text-center text-xs text-slate-400">
                                    Belum ada data aset IT yang teregistrasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Klasifikasi Kategori BMD</h3>
                        <p class="text-xs text-slate-400">Sebaran perangkat per kode barang</p>
                    </div>
                </div>
                <a href="{{ route('bmd.master') }}" class="text-xs font-bold text-[#15578a] hover:underline">
                    Kelola →
                </a>
            </div>

            <div class="space-y-3.5">
                @forelse ($kategoriList->take(6) as $kat)
                    @php
                        $katKode  = data_get($kat, 'kode_bmd', '');
                        $katNama  = data_get($kat, 'nama_kategori', 'Kategori');
                        $katCount = (int) data_get($kat, 'asets_count', 0);
                        $katPct   = $totalAsetCount > 0 ? min(100, round(($katCount / $totalAsetCount) * 100)) : 0;
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs gap-2">
                            <span class="font-semibold text-slate-700 truncate">
                                @if($katKode)<span class="font-mono font-bold text-[#1B6B50]">{{ $katKode }}</span> — @endif{{ $katNama }}
                            </span>
                            <span class="font-bold text-slate-800 shrink-0">{{ $katCount }} unit</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#15578a] rounded-full" style="width: {{ $katPct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">
                        Data kategori BMD belum tersedia.
                    </p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection