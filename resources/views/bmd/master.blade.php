@extends('layouts.app')

@section('title', 'Data Master BMD')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $daftarKategori = collect();
    try {
        $daftarKategori = DB::table('kategoris')
            ->leftJoin('asets', 'kategoris.id', '=', 'asets.kategori_id')
            ->select('kategoris.*', DB::raw('COUNT(asets.id) as asets_count'))
            ->groupBy('kategoris.id', 'kategoris.kode_bmd', 'kategoris.nama_kategori', 'kategoris.created_at', 'kategoris.updated_at')
            ->orderBy('kategoris.id')
            ->get();
    } catch (\Throwable $e) {
        try {
            $daftarKategori = DB::table('kategoris')->orderBy('id')->get();
        } catch (\Throwable $e2) {
            $daftarKategori = $kategoris ?? collect();
        }
    }

    $totalKategori = $daftarKategori->count();
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (IDENTIK DENGAN ADMIN IT) -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Master Klasifikasi Barang • KIB B Peralatan & Mesin</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Data Master Kode & Klasifikasi Kategori BMD
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Kelola standar kode barang Pemerintah Provinsi Jawa Barat untuk pengelompokan inventaris perangkat IT RS Daerah Sidawangi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL TERCATAT</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalKategori }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Kategori</span>
                </div>
            </div>

            <a href="{{ route('bmd.beranda') }}"
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors">
                <span>← Beranda BMD</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-[13px] text-[#1B6B50] font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-xs text-[#E32629] font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- GRID KIRI (FORM) & KANAN (TABEL) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KARTU KIRI: FORM TAMBAH KODE KATEGORI BMD -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Tambah Kode Kategori BMD</h3>
                    <p class="text-xs text-slate-400">Formulir registrasi kode klasifikasi baru KIB B</p>
                </div>
            </div>

            <form method="POST" action="{{ route('bmd.master.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="kode_bmd" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Barang Pemprov Jabar <span class="text-[#E32629]">*</span>
                    </label>
                    <input type="text" id="kode_bmd" name="kode_bmd" value="{{ old('kode_bmd') }}" required
                           placeholder="02.06.01.03"
                           class="w-full px-4 py-2.5 text-sm font-mono bg-slate-50/70 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a] focus:ring-2 focus:ring-[#15578a]/20 transition-colors">
                </div>

                <div>
                    <label for="nama_kategori" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Kategori <span class="text-[#E32629]">*</span>
                    </label>
                    <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                           placeholder="Alat Komunikasi / Jaringan"
                           class="w-full px-4 py-2.5 text-sm bg-slate-50/70 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a] focus:ring-2 focus:ring-[#15578a]/20 transition-colors">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#15578a] hover:bg-[#0f3d62] text-white text-xs sm:text-sm font-extrabold shadow-sm flex items-center justify-center gap-2 transition-colors cursor-pointer">
                        <span>+ Simpan Kategori</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- KARTU KANAN: DAFTAR KLASIFIKASI KATEGORI -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Daftar Klasifikasi Kategori</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $totalKategori }}</span>
                        </div>
                        <p class="text-xs text-slate-400">Standar kode barang KIB B RS Daerah Sidawangi</p>
                    </div>
                </div>

                <div class="relative w-full sm:w-56">
                    <input type="text" id="searchKategoriInput" onkeyup="filterKategoriTable()"
                           placeholder="Cari kode atau kategori..."
                           class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="kategoriTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3 w-12">NO</th>
                            <th class="py-3 px-3">KODE BMD</th>
                            <th class="py-3 px-3">NAMA KLASIFIKASI KATEGORI</th>
                            <th class="py-3 px-3 text-right">UNIT ASET</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                        @forelse ($daftarKategori as $index => $kat)
                            <tr class="kategori-row hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-3 font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 font-mono text-xs font-extrabold text-[#1B6B50]">
                                        {{ data_get($kat, 'kode_bmd', '-') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 font-semibold text-slate-800">{{ data_get($kat, 'nama_kategori', '-') }}</td>
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-[#15578a] border border-sky-200">
                                        {{ (int) data_get($kat, 'asets_count', 0) }} Unit
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-4 text-center text-xs text-slate-400">
                                    Belum ada data klasifikasi kategori BMD.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<script>
    function filterKategoriTable() {
        const keyword = document.getElementById('searchKategoriInput').value.toLowerCase();
        document.querySelectorAll('#kategoriTable .kategori-row').forEach((row) => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    }
</script>
@endsection