@extends('layouts.app')

@section('title', 'Ringkasan Eksekutif')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $allAsets    = collect();
    $ruanganList = collect();

    try {
        $allAsets = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->select('asets.*', 'ruangans.nama_ruang', 'kategoris.nama_kategori', 'kategoris.kode_bmd')
            ->orderByDesc('asets.id')
            ->get();
    } catch (\Throwable $e) {
        $allAsets = collect();
    }

    try {
        $ruanganList = DB::table('ruangans')->orderBy('nama_ruang')->get();
    } catch (\Throwable $e) {
        $ruanganList = collect();
    }

    $totalAset       = $allAsets->count();
    $baikCount       = 0;
    $kurangBaikCount = 0;
    $rusakBeratCount = 0;
    $apbdCount       = 0;
    $hibahCount      = 0;

    foreach ($allAsets as $a) {
        $k = strtoupper(trim((string) data_get($a, 'kondisi', 'B')));
        if ($k === 'RB' || str_contains($k, 'RUSAK')) {
            $rusakBeratCount++;
        } elseif ($k === 'KB' || str_contains($k, 'KURANG')) {
            $kurangBaikCount++;
        } else {
            $baikCount++;
        }

        $sd = strtoupper(trim((string) (data_get($a, 'sumber_dana') ?? data_get($a, 'asal_usul') ?? 'APBD')));
        if (str_contains($sd, 'HIBAH')) {
            $hibahCount++;
        } else {
            $apbdCount++;
        }
    }

    $persenBaik  = $totalAset > 0 ? round(($baikCount / $totalAset) * 100, 1) : 0;
    $persenKB    = $totalAset > 0 ? round(($kurangBaikCount / $totalAset) * 100, 1) : 0;
    $persenRB    = $totalAset > 0 ? round(($rusakBeratCount / $totalAset) * 100, 1) : 0;
    $persenApbd  = $totalAset > 0 ? round(($apbdCount / $totalAset) * 100) : 0;
    $persenHibah = $totalAset > 0 ? round(($hibahCount / $totalAset) * 100) : 0;

    // Rekapitulasi per ruangan
    $rekapRuang = $ruanganList->map(function ($r) use ($allAsets) {
        $asetRuang = $allAsets->where('ruangan_id', $r->id);
        $total = $asetRuang->count();
        $baik  = $asetRuang->filter(fn($x) => strtoupper(trim((string) data_get($x, 'kondisi', 'B'))) === 'B')->count();
        $kendala = $total - $baik;
        $siapPct = $total > 0 ? round(($baik / $total) * 100) : 100;

        return (object) [
            'nama_ruang' => data_get($r, 'nama_ruang', 'Ruangan'),
            'total'      => $total,
            'baik'       => $baik,
            'kendala'    => $kendala,
            'siap_pct'   => $siapPct,
        ];
    })->sortByDesc('total')->values();
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Dasbor Eksekutif Pimpinan • RS Daerah Sidawangi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Ringkasan Eksekutif Manajemen Aset IT
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Ikhtisar strategis ketersediaan perangkat keras IT, tingkat kesiapan operasional layanan rumah sakit, serta kebutuhan peremajaan aset KIB B.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">KESIAPAN OPERASIONAL</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $persenBaik }}%</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Siap Pakai</span>
                </div>
            </div>

            <a href="{{ route('direktur.ekspor') }}"
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors">
                <span>Ekspor Laporan PDF →</span>
            </a>
        </div>
    </div>

    <!-- 4 KARTU KPI EKSEKUTIF -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Aset IT RS</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $totalAset }} <span class="text-base font-bold text-slate-500">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">Tersebar di {{ $ruanganList->count() }} unit layanan</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kesiapan Perangkat (B)</p>
                <p class="mt-2 text-3xl font-extrabold text-[#1B6B50]">{{ $persenBaik }}%</p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $baikCount }} unit kondisi prima</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Perlu Pemeliharaan (KB)</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $kurangBaikCount }} <span class="text-base font-bold text-amber-500">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $persenKB }}% butuh servis berkala</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Perlu Peremajaan (RB)</p>
                <p class="mt-2 text-3xl font-extrabold text-[#E32629]">{{ $rusakBeratCount }} <span class="text-base font-bold text-red-400">Unit</span></p>
                <p class="mt-1.5 text-xs font-medium text-slate-500">{{ $persenRB }}% usulan penggantian</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-red-50 text-[#E32629] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- RINGKASAN KELAYAKAN OPERASIONAL -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800">
                        Status Kelayakan & Kesiapan Infrastruktur IT Rumah Sakit
                    </h3>
                    <p class="text-xs text-slate-400">Proporsi kondisi fisik seluruh perangkat keras IT terdaftar</p>
                </div>
            </div>
            <a href="{{ route('direktur.sebaran') }}" class="text-xs font-bold text-[#15578a] hover:underline">
                Lihat Sebaran per Unit →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#1B6B50]">BAIK (SIAP OPERASIONAL)</span>
                    <span class="text-xs font-bold text-[#1B6B50] bg-emerald-100 px-2.5 py-0.5 rounded-full">{{ $persenBaik }}%</span>
                </div>
                <div class="text-3xl font-extrabold text-[#1B6B50]">{{ $baikCount }} <span class="text-sm font-bold">Unit</span></div>
                <div class="w-full h-1.5 bg-emerald-200/70 rounded-full overflow-hidden">
                    <div class="h-full bg-[#1B6B50] rounded-full" style="width: {{ $persenBaik }}%"></div>
                </div>
            </div>

            <div class="rounded-2xl bg-amber-50/70 border border-amber-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-amber-700">KURANG BAIK (PEMELIHARAAN)</span>
                    <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full">{{ $persenKB }}%</span>
                </div>
                <div class="text-3xl font-extrabold text-amber-700">{{ $kurangBaikCount }} <span class="text-sm font-bold">Unit</span></div>
                <div class="w-full h-1.5 bg-amber-200/70 rounded-full overflow-hidden">
                    <div class="h-full bg-amber-500 rounded-full" style="width: {{ $persenKB }}%"></div>
                </div>
            </div>

            <div class="rounded-2xl bg-red-50/70 border border-red-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#E32629]">RUSAK BERAT (PEREMAJAAN)</span>
                    <span class="text-xs font-bold text-[#E32629] bg-red-100 px-2.5 py-0.5 rounded-full">{{ $persenRB }}%</span>
                </div>
                <div class="text-3xl font-extrabold text-[#E32629]">{{ $rusakBeratCount }} <span class="text-sm font-bold">Unit</span></div>
                <div class="w-full h-1.5 bg-red-200/70 rounded-full overflow-hidden">
                    <div class="h-full bg-[#E32629] rounded-full" style="width: {{ $persenRB }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRID BAWAH: SEBARAN PER RUANGAN & KOMPOSISI ANGGARAN -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Distribusi Aset per Unit Layanan</h3>
                        <p class="text-xs text-slate-400">Ringkasan kesiapan perangkat IT pada tiap ruangan</p>
                    </div>
                </div>
                <a href="{{ route('direktur.sebaran') }}" class="text-xs font-bold text-[#15578a] hover:underline">
                    Detail Sebaran →
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Unit / Ruangan</th>
                            <th class="py-3.5 px-4 text-center">Total</th>
                            <th class="py-3.5 px-4 text-center">Baik</th>
                            <th class="py-3.5 px-5 text-right">Kesiapan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($rekapRuang->take(6) as $rg)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-5 font-bold text-slate-800">{{ $rg->nama_ruang }}</td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-600">{{ $rg->total }} Unit</td>
                                <td class="py-3.5 px-4 text-center font-bold text-[#1B6B50]">{{ $rg->baik }} Unit</td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold border {{ $rg->siap_pct >= 80 ? 'bg-emerald-50 text-[#1B6B50] border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                        {{ $rg->siap_pct }}% Siap
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 px-5 text-center text-xs text-slate-400">
                                    Belum ada data ruangan terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Sumber Anggaran Perolehan</h3>
                            <p class="text-xs text-slate-400">Proporsi belanja APBD vs Hibah</p>
                        </div>
                    </div>
                    <a href="{{ route('direktur.laporan') }}" class="text-xs font-bold text-[#15578a] hover:underline">
                        Laporan SLA →
                    </a>
                </div>

                <div class="space-y-3.5">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700">Anggaran APBD</span>
                            <span class="font-extrabold text-[#1B6B50]">{{ $apbdCount }} unit ({{ $persenApbd }}%)</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#1B6B50] rounded-full" style="width: {{ $persenApbd }}%"></div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700">Bantuan / Hibah</span>
                            <span class="font-extrabold text-[#15578a]">{{ $hibahCount }} unit ({{ $persenHibah }}%)</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#15578a] rounded-full" style="width: {{ $persenHibah }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-sky-50/70 border border-sky-200/80 space-y-1">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#092944]">Catatan Eksekutif</div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if ($rusakBeratCount > 0)
                        Terdapat <strong>{{ $rusakBeratCount }} unit</strong> berstatus Rusak Berat yang direkomendasikan untuk pengajuan peremajaan pada rencana anggaran berikutnya.
                    @elseif ($kurangBaikCount > 0)
                        Seluruh perangkat bebas dari kerusakan berat. Fokuskan pemeliharaan berkala pada <strong>{{ $kurangBaikCount }} unit</strong> berstatus Kurang Baik.
                    @else
                        Seluruh infrastruktur perangkat keras IT RS Daerah Sidawangi berada dalam kondisi prima (100% siap operasional).
                    @endif
                </p>
            </div>
        </div>
    </div>

</div>
@endsection