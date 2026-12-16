@extends('layouts.app')

@section('title', 'Pengadaan Aset')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $daftarPengadaan = collect();
    try {
        $daftarPengadaan = DB::table('asets')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->select('asets.*', 'kategoris.nama_kategori', 'kategoris.kode_bmd', 'ruangans.nama_ruang')
            ->orderByDesc('asets.tahun_perolehan')
            ->orderByDesc('asets.id')
            ->get();
    } catch (\Throwable $e) {
        $daftarPengadaan = $asets ?? collect();
    }

    $totalUnit  = $daftarPengadaan->count();
    $apbdCount  = 0;
    $hibahCount = 0;
    $tahunList  = [];

    foreach ($daftarPengadaan as $row) {
        $sd = strtoupper(trim((string) (data_get($row, 'sumber_dana') ?? data_get($row, 'asal_usul') ?? 'APBD')));
        if (str_contains($sd, 'APBD')) {
            $apbdCount++;
        } elseif (str_contains($sd, 'HIBAH')) {
            $hibahCount++;
        }
        $th = data_get($row, 'tahun_perolehan') ?? data_get($row, 'tahun');
        if ($th) $tahunList[] = (string) $th;
    }

    $tahunUnik = array_values(array_unique($tahunList));
    rsort($tahunUnik);
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (IDENTIK DENGAN ADMIN IT) -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Riwayat Perolehan & Pengadaan • KIB B Peralatan & Mesin</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Riwayat Pengadaan & Asal Perolehan Aset IT
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Monitoring tahun perolehan, sumber anggaran (APBD, Hibah, BLUD), serta klasifikasi KIB B perangkat IT RS Daerah Sidawangi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL PEROLEHAN</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalUnit }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Unit</span>
                </div>
            </div>

            <a href="{{ route('bmd.laporan') }}"
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors">
                <span>Laporan KIB B →</span>
            </a>
        </div>
    </div>

    <!-- KARTU TABEL PENGADAAN -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Daftar Riwayat Pengadaan Aset</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $totalUnit }}</span>
                    </div>
                    <p class="text-xs text-slate-400">APBD: {{ $apbdCount }} unit • Hibah: {{ $hibahCount }} unit</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filterTahunSelect" onchange="filterPengadaanTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Tahun</option>
                    @foreach ($tahunUnik as $thOpt)
                        <option value="{{ $thOpt }}">Tahun {{ $thOpt }}</option>
                    @endforeach
                </select>

                <select id="filterSumberSelect" onchange="filterPengadaanTable()"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <option value="">Semua Sumber Dana</option>
                    <option value="APBD">APBD</option>
                    <option value="HIBAH">Hibah</option>
                </select>

                <div class="relative w-full sm:w-56">
                    <input type="text" id="searchPengadaanInput" onkeyup="filterPengadaanTable()"
                           placeholder="Cari perangkat, kategori..."
                           class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="pengadaanTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3 w-12">NO</th>
                        <th class="py-3 px-3">TAHUN</th>
                        <th class="py-3 px-3">SUMBER DANA</th>
                        <th class="py-3 px-3">NAMA PERANGKAT</th>
                        <th class="py-3 px-3">KATEGORI KIB B</th>
                        <th class="py-3 px-3 text-right">LOKASI UNIT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($daftarPengadaan as $index => $item)
                        @php
                            $tahunItem   = (string) (data_get($item, 'tahun_perolehan') ?? date('Y'));
                            $sumberItem  = trim((string) (data_get($item, 'sumber_dana') ?? data_get($item, 'asal_usul') ?? 'APBD'));
                            $sumberUpper = strtoupper($sumberItem);
                            $sumberBadge = str_contains($sumberUpper, 'APBD')
                                ? 'bg-emerald-50 text-[#1B6B50] border-emerald-200'
                                : 'bg-sky-50 text-[#15578a] border-sky-200';
                            $namaPerangkat = data_get($item, 'nama_aset') ?? data_get($item, 'nama_barang') ?? 'Perangkat IT';
                            $merkTipe      = data_get($item, 'merk') ?? data_get($item, 'tipe');
                            $namaKategori  = data_get($item, 'nama_kategori') ?? '-';
                            $namaRuang     = data_get($item, 'nama_ruang') ?? '-';
                        @endphp
                        <tr class="pengadaan-row hover:bg-slate-50/70 transition-colors"
                            data-tahun="{{ $tahunItem }}"
                            data-sumber="{{ $sumberUpper }}">
                            <td class="py-3.5 px-3 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-3 font-extrabold text-slate-800 whitespace-nowrap">{{ $tahunItem }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-extrabold border {{ $sumberBadge }}">
                                    {{ $sumberItem }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">
                                {{ $namaPerangkat }}
                                @if ($merkTipe && !str_contains($namaPerangkat, (string) $merkTipe))
                                    <span class="font-medium text-slate-500">({{ $merkTipe }})</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $namaKategori }}</td>
                            <td class="py-3.5 px-3 text-right text-slate-500 whitespace-nowrap">{{ $namaRuang }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-4 text-center text-xs text-slate-400">
                                Belum ada data riwayat pengadaan aset IT.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function filterPengadaanTable() {
        const keyword = document.getElementById('searchPengadaanInput').value.toLowerCase();
        const tahunFilter = document.getElementById('filterTahunSelect').value;
        const sumberFilter = document.getElementById('filterSumberSelect').value.toUpperCase();

        document.querySelectorAll('#pengadaanTable .pengadaan-row').forEach((row) => {
            const matchKeyword = row.textContent.toLowerCase().includes(keyword);
            const matchTahun = !tahunFilter || row.getAttribute('data-tahun') === tahunFilter;
            const matchSumber = !sumberFilter || (row.getAttribute('data-sumber') || '').includes(sumberFilter);
            row.style.display = (matchKeyword && matchTahun && matchSumber) ? '' : 'none';
        });
    }
</script>
@endsection