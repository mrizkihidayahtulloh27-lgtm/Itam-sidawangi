@extends('layouts.app')

@section('title', 'Data Aset Perangkat IT — SIM-ASET IT RS Daerah Sidawangi')

@section('content')
@php
    $ruanganMap = $ruangans->keyBy('id');
    $kategoriMap = $kategoris->keyBy('id');
    $firstKategori = $kategoris->first();
    $defaultKodeBmd = $firstKategori->kode_bmd ?? '02.06.01.01';
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER -->
    <div class="bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-3xl p-5 sm:p-7 text-white shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="space-y-1.5">
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                Inventaris Perangkat Keras IT (BMD KIB B)
            </h1>
            <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl leading-relaxed">
                Registrasi perangkat IT baru dengan kodefikasi otomatis Barang Milik Daerah (BMD), penempatan unit ruangan, serta pemantauan merk/tipe dan kelayakan perangkat.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ url('/admin/laporan') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#8BC53F] hover:bg-[#7ab332] text-[#092944] text-xs sm:text-sm font-extrabold shadow-sm transition-colors">
                <span>Laporan KIB B</span>
            </a>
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

    <!-- GRID UTAMA: FORM INPUT (KIRI) & DAFTAR PERANGKAT (KANAN) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        <!-- FORM REGISTRASI PERANGKAT IT BARU -->
        <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800">Tambah Perangkat IT</h2>
                    <p class="text-xs text-slate-400">Kode BMD & register terisi otomatis</p>
                </div>
            </div>

            <form action="{{ route('admin.aset.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf

                <!-- Kategori Perangkat (Menentukan Kode Barang BMD & Tampilnya Spesifikasi) -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Kategori Perangkat (Golongan KIB B) <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id" id="kategoriSelect" onchange="sinkronKategoriForm()" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-semibold focus:bg-white focus:outline-none focus:border-[#15578a]">
                        @foreach ($kategoris as $kat)
                            @php
                                $katId   = is_object($kat) ? $kat->id : $loop->iteration;
                                $katNama = is_object($kat) ? ($kat->nama_kategori ?? $kat->nama ?? 'Perangkat IT') : $kat;
                                $katKode = is_object($kat) ? ($kat->kode_bmd ?? '02.06.01.01') : '02.06.01.01';
                            @endphp
                            <option value="{{ $katId }}" data-kode="{{ $katKode }}" data-nama="{{ strtolower($katNama) }}">
                                {{ $katNama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kode Barang BMD & Nomor Register Otomatis -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-2xl bg-sky-50/70 border border-sky-100">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#15578a] mb-1">
                            Kode Barang BMD
                        </label>
                        <input type="text" name="kode_barang" id="kodeBarangInput" value="{{ $defaultKodeBmd }}" readonly
                               class="w-full px-3 py-2 text-xs sm:text-sm font-extrabold font-mono bg-white border border-sky-200 rounded-xl text-[#15578a] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">
                            No. Register Auto
                        </label>
                        <input type="text" name="nomor_register" value="{{ $nextRegister ?? '0001' }}" readonly
                               class="w-full px-3 py-2 text-xs sm:text-sm font-extrabold font-mono bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none">
                    </div>
                </div>

                <!-- Nama Perangkat IT -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Nama Perangkat IT <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_aset" required placeholder="Contoh: PC Nurse Station Dahlia / Printer"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:border-[#15578a]">
                </div>

                <!-- Merk / Tipe -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Merk / Tipe Perangkat <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="merk_tipe" required placeholder="Contoh: Lenovo ThinkCentre M70q / Epson L3110"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:border-[#15578a]">
                </div>

                <!-- Lokasi Ruangan -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Lokasi Penempatan Ruangan <span class="text-red-500">*</span>
                    </label>
                    <select name="ruangan_id" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-semibold focus:bg-white focus:outline-none focus:border-[#15578a]">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($ruangans as $rg)
                            <option value="{{ $rg->id }}">{{ $rg->kode_ruang }} • {{ $rg->nama_ruang }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tahun Perolehan & Asal-Usul -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Tahun Perolehan
                        </label>
                        <input type="number" name="tahun_perolehan" value="{{ date('Y') }}" min="2000" max="2099"
                               class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Asal-Usul / Dana
                        </label>
                        <select name="asal_usul"
                                class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-semibold focus:bg-white focus:outline-none focus:border-[#15578a]">
                            <option value="APBD">APBD</option>
                            <option value="BLUD">BLUD RS</option>
                            <option value="DAK">DAK Kesehatan</option>
                            <option value="Hibah">Hibah</option>
                        </select>
                    </div>
                </div>

                <!-- Harga Perolehan (Format Currency Rupiah) & Kondisi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Harga Perolehan (Rp)
                        </label>
                        <input type="text" name="harga" id="hargaCurrencyInput" inputmode="numeric"
                               oninput="formatCurrencyInput(this)"
                               placeholder="Rp 0"
                               class="w-full px-3.5 py-2.5 text-xs sm:text-sm font-bold bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Kondisi Awal <span class="text-red-500">*</span>
                        </label>
                        <select name="kondisi" required
                                class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-semibold focus:bg-white focus:outline-none focus:border-[#15578a]">
                            <option value="B">Baik (B)</option>
                            <option value="KB">Kurang Baik (KB)</option>
                            <option value="RB">Rusak Berat (RB)</option>
                        </select>
                    </div>
                </div>

                <!-- Spesifikasi Singkat (HANYA MUNCUL UNTUK KOMPUTER / PC / LAPTOP / SERVER) -->
                <div id="spesifikasiWrapper">
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Spesifikasi Komputer (Opsional)
                    </label>
                    <input type="text" name="spesifikasi" id="spesifikasiInput"
                           placeholder="Contoh: Core i5, RAM 8GB, SSD 512GB"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:border-[#15578a]">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-[#15578a] hover:bg-[#0f3d62] text-white text-xs sm:text-sm font-extrabold shadow-sm transition-colors cursor-pointer">
                    + Simpan ke Inventaris Aset
                </button>
            </form>
        </div>

        <!-- TABEL DAFTAR PERANGKAT IT TERDAFTAR -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#15578a] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-extrabold text-slate-800">
                                Daftar Perangkat IT Terdaftar
                            </h2>
                            <span id="asetBadgeCount" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-extrabold">
                                {{ $asets->count() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Seluruh inventaris perangkat keras IT terurut berdasarkan Kode Barang BMD & Nomor Register
                        </p>
                    </div>
                </div>

                <!-- FILTER KONDISI & CARI -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    <select id="filterKondisiAset" onchange="filterTabelAset()"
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
                        <input type="text" id="searchInputAset" onkeyup="filterTabelAset()"
                               placeholder="Cari kode, nama, merk, ruangan..."
                               class="w-full sm:w-56 pl-8 pr-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:border-[#15578a]">
                    </div>
                </div>
            </div>

            <!-- PETUNJUK GESER KHUSUS MOBILE -->
            <div class="px-5 py-2 bg-slate-50/70 border-b border-slate-100 text-[11px] text-slate-400 sm:hidden">
                ← Geser tabel ke samping untuk melihat detail lengkap →
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3.5 whitespace-nowrap">KODE & REGISTER</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">PERANGKAT, MERK & KATEGORI</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">LOKASI RUANGAN</th>
                            <th class="px-4 py-3.5 text-center whitespace-nowrap">KONDISI</th>
                            <th class="px-5 py-3.5 text-center whitespace-nowrap">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @forelse ($asets as $aset)
                            @php
                                $kodeBarang  = $aset->kode_barang ?? $aset->kode_aset ?? $aset->kode ?? '02.06.01.01';
                                $noReg       = $aset->nomor_register ?? $aset->no_register ?? $aset->register ?? str_pad((string) $aset->id, 4, '0', STR_PAD_LEFT);
                                $namaAset    = $aset->nama_aset ?? $aset->nama_barang ?? $aset->nama ?? '-';
                                $merkTipe    = trim((string) ($aset->merk_tipe ?? $aset->merk ?? $aset->merek ?? ''));
                                $spesifikasi = trim((string) ($aset->spesifikasi ?? ''));
                                $tahun       = $aset->tahun_perolehan ?? $aset->tahun ?? '';

                                $katObj     = isset($aset->kategori_id) ? ($kategoriMap[$aset->kategori_id] ?? null) : null;
                                $namaKat    = $katObj ? ($katObj->nama_kategori ?? $katObj->nama ?? '-') : ($aset->kategori ?? '-');

                                $ruangId    = $aset->ruangan_id ?? $aset->room_id ?? null;
                                $ruangObj   = $ruangId ? ($ruanganMap[$ruangId] ?? null) : null;
                                $kodeRuang  = $ruangObj->kode_ruang ?? '';
                                $namaRuang  = $ruangObj->nama_ruang ?? '-';

                                $rawKondisi = strtoupper(trim((string) ($aset->kondisi ?? $aset->condition ?? 'B')));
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

                                $searchBlob = strtolower($kodeBarang . ' ' . $noReg . ' ' . $namaAset . ' ' . $merkTipe . ' ' . $spesifikasi . ' ' . $namaKat . ' ' . $kodeRuang . ' ' . $namaRuang);
                            @endphp
                            <tr class="aset-row hover:bg-slate-50/70 transition-colors"
                                data-kondisi="{{ $kodeKondisi }}"
                                data-search="{{ $searchBlob }}">
                                <td class="px-5 py-4 align-top whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-[#15578a] font-extrabold text-xs font-mono">
                                        {{ $kodeBarang }}
                                    </span>
                                    <div class="text-[11px] font-mono text-slate-400 mt-1">
                                        Reg: <span class="font-bold text-slate-600">{{ $noReg }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 align-top">
                                    <div class="font-bold text-slate-800">{{ $namaAset }}</div>
                                    @if ($merkTipe !== '' && $merkTipe !== '-')
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Merk/Tipe: <span class="font-semibold text-slate-700">{{ $merkTipe }}</span>
                                            @if ($tahun !== '')
                                                • Thn {{ $tahun }}
                                            @endif
                                        </div>
                                    @endif
                                    @if ($spesifikasi !== '' && $spesifikasi !== '-')
                                        <div class="text-xs text-slate-400 mt-0.5">
                                            Spesifikasi: <span class="text-slate-600">{{ $spesifikasi }}</span>
                                        </div>
                                    @endif
                                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[11px] font-medium">
                                        {{ $namaKat }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 align-top text-slate-700 font-medium whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-[#15578a]"></span>
                                        {{ $kodeRuang ? ($kodeRuang . ' • ' . $namaRuang) : $namaRuang }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 align-top text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-extrabold whitespace-nowrap {{ $badgeClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                        {{ $labelKondisi }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 align-top text-center whitespace-nowrap">
                                    <form action="{{ route('admin.aset.destroy', $aset->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus data aset &quot;{{ addslashes($namaAset) }}&quot; ({{ $kodeBarang }} / Reg. {{ $noReg }})? Gunakan hanya jika data salah input.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus data aset"
                                                class="inline-flex items-center justify-center px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-[#E32629] border border-red-200 text-xs font-bold transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">
                                    Belum ada data perangkat IT yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="emptyAsetFilterRow" class="hidden">
                            <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">
                                Tidak ada perangkat IT yang sesuai dengan pencarian atau filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function sinkronKategoriForm() {
        const select      = document.getElementById('kategoriSelect');
        const kodeInput   = document.getElementById('kodeBarangInput');
        const spekWrapper = document.getElementById('spesifikasiWrapper');
        const spekInput   = document.getElementById('spesifikasiInput');
        if (!select) return;

        const selectedOption = select.options[select.selectedIndex];
        const kodeBmd  = selectedOption ? (selectedOption.getAttribute('data-kode') || '02.06.01.01') : '02.06.01.01';
        const namaKat  = selectedOption ? (selectedOption.getAttribute('data-nama') || '') : '';

        if (kodeInput) {
            kodeInput.value = kodeBmd;
        }

        // Tampilkan kolom spesifikasi hanya jika kategori adalah Komputer / PC / Laptop / Server (02.06.01.01)
        const isKomputer = kodeBmd === '02.06.01.01'
            || namaKat.includes('pengolah data')
            || namaKat.includes('pc')
            || namaKat.includes('laptop')
            || namaKat.includes('server')
            || namaKat.includes('komputer');

        if (spekWrapper) {
            if (isKomputer) {
                spekWrapper.classList.remove('hidden');
            } else {
                spekWrapper.classList.add('hidden');
                if (spekInput) spekInput.value = '';
            }
        }
    }

    function formatCurrencyInput(el) {
        const angka = el.value.replace(/[^0-9]/g, '');
        if (!angka) {
            el.value = '';
            return;
        }
        el.value = 'Rp ' + angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function filterTabelAset() {
        const kondisiVal = document.getElementById('filterKondisiAset').value;
        const searchVal  = document.getElementById('searchInputAset').value.toLowerCase().trim();
        const rows       = document.querySelectorAll('.aset-row');

        let visible = 0;
        rows.forEach((row) => {
            const rowKondisi = row.getAttribute('data-kondisi') || '';
            const rowSearch  = row.getAttribute('data-search') || '';

            const matchKondisi = !kondisiVal || rowKondisi === kondisiVal;
            const matchSearch  = !searchVal || rowSearch.includes(searchVal);

            if (matchKondisi && matchSearch) {
                row.classList.remove('hidden');
                visible++;
            } else {
                row.classList.add('hidden');
            }
        });

        document.getElementById('asetBadgeCount').textContent = visible;
        const emptyRow = document.getElementById('emptyAsetFilterRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', visible > 0 || rows.length === 0);
        }
    }

    document.addEventListener('DOMContentLoaded', sinkronKategoriForm);
</script>
@endsection