@extends('layouts.app')

@section('title', 'Mutasi / Perpindahan Aset Antar Ruangan')

@section('content')
@php
    // 1. Siapkan koleksi & peta lookup ID -> Nama
    $daftarAset = collect($asets ?? []);
    $daftarRuang = collect($ruangans ?? []);
    $daftarMutasi = collect($mutasis ?? []);

    $asetMap = $daftarAset->keyBy('id');
    $ruangMap = $daftarRuang->keyBy('id');
    $totalMutasi = $daftarMutasi->count();

    // 2. URL Route Form & Dashboard
    $formAction = \Illuminate\Support\Facades\Route::has('admin.mutasi.store')
        ? route('admin.mutasi.store')
        : url('/admin/mutasi');

    $urlDashboard = \Illuminate\Support\Facades\Route::has('admin.dashboard')
        ? route('admin.dashboard')
        : url('/admin/dashboard');
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER HALAMAN (Selaras dengan Dashboard Admin) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0c3557] via-[#124b78] to-[#15578a] p-5 sm:p-7 text-white shadow-md border-b-4 border-[#8BC53F]">
        <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-16 h-40 w-40 rounded-full bg-[#8BC53F]/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                    <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                    Pelacakan Lokasi & Logistik KIB B • Mutasi Antar Ruangan
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Mutasi / Perpindahan Aset Antar Ruangan
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl">
                    Catat setiap pemindahan perangkat keras IT antar unit ruangan agar sebaran inventaris dan riwayat lokasi selalu akurat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 backdrop-blur-sm text-left">
                    <p class="text-[10px] uppercase tracking-wider text-sky-200 font-semibold">Total Tercatat</p>
                    <p class="text-lg font-extrabold text-white leading-tight">{{ $totalMutasi }} <span class="text-xs font-semibold text-[#8BC53F]">Mutasi</span></p>
                </div>

                <a href="{{ $urlDashboard }}"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white text-[#0f3d62] hover:bg-sky-50 text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4 text-[#15578a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES / ERROR / VALIDASI -->
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-[#1B6B50] text-xs sm:text-sm font-semibold shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-[#8BC53F]/25 text-[#1B6B50] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 p-4 rounded-2xl bg-red-50 border border-red-200 text-[#E32629] text-xs sm:text-sm font-semibold shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-[#E32629]/15 text-[#E32629] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-[#E32629] text-xs sm:text-sm font-medium shadow-sm">
            <p class="font-bold mb-1">Periksa kembali data mutasi yang diisi:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KONTEN UTAMA 2 KOLOM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (4 KOLOM): FORM CATAT PEMINDAHAN PERANGKAT -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#1B6B50]/10 text-[#1B6B50] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">Catat Pemindahan Perangkat</h3>
                    <p class="text-xs text-slate-500">Formulir relokasi aset IT antar ruangan</p>
                </div>
            </div>

            <form action="{{ $formAction }}" method="POST" class="p-5 sm:p-6 space-y-4">
                @csrf

                <!-- Pilih Perangkat -->
                <div>
                    <label for="aset_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Pilih Perangkat <span class="text-[#E32629]">*</span>
                    </label>
                    <select id="aset_id" name="aset_id" required onchange="updateLokasiAsal()"
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                        <option value="" data-ruang="-" data-ruang-id="">-- Pilih Perangkat IT --</option>
                        @foreach($daftarAset as $item)
                            @php
                                $kodeItem = $item->kode_aset ?? $item->kode ?? $item->no_register ?? ('AST-' . $item->id);
                                $namaItem = $item->nama_aset ?? $item->nama ?? $item->name ?? '-';
                                $rIdItem = $item->ruangan_id ?? $item->room_id ?? null;
                                $rObjItem = ($rIdItem && $ruangMap->has($rIdItem)) ? $ruangMap->get($rIdItem) : null;
                                $namaRuangAsal = $rObjItem
                                    ? (($rObjItem->kode_ruang ? $rObjItem->kode_ruang . ' • ' : '') . ($rObjItem->nama_ruang ?? $rObjItem->nama_ruangan ?? '-'))
                                    : 'Belum ditempatkan';
                            @endphp
                            <option value="{{ $item->id }}"
                                    data-ruang="{{ $namaRuangAsal }}"
                                    data-ruang-id="{{ $rIdItem }}"
                                    {{ old('aset_id') == $item->id ? 'selected' : '' }}>
                                {{ $namaItem }} ({{ $kodeItem }})
                            </option>
                        @endforeach
                    </select>

                    <!-- Info Otomatis Lokasi Asal Perangkat -->
                    <div id="infoLokasiAsal" class="mt-2 px-3.5 py-2.5 rounded-xl bg-[#0f3d62]/5 border border-[#0f3d62]/15 flex items-center justify-between gap-2 text-xs">
                        <span class="text-slate-500 font-medium shrink-0">Lokasi Saat Ini:</span>
                        <span id="teksLokasiAsal" class="font-bold text-[#0f3d62] text-right">Pilih perangkat dahulu</span>
                    </div>
                </div>

                <!-- Ruangan Tujuan -->
                <div>
                    <label for="ke_ruangan_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Ruangan Tujuan <span class="text-[#E32629]">*</span>
                    </label>
                    <select id="ke_ruangan_id" name="ke_ruangan_id" required
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                        <option value="">-- Pilih Ruangan Tujuan --</option>
                        @foreach($daftarRuang as $r)
                            @php
                                $rKode = $r->kode_ruang ?? '';
                                $rNama = $r->nama_ruang ?? $r->nama_ruangan ?? $r->name ?? '-';
                                $rGedung = $r->gedung ?? '';
                            @endphp
                            <option value="{{ $r->id }}" {{ old('ke_ruangan_id') == $r->id ? 'selected' : '' }}>
                                {{ $rKode ? $rKode . ' — ' : '' }}{{ $rNama }}{{ $rGedung ? ' (' . $rGedung . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Mutasi -->
                <div>
                    <label for="tanggal_mutasi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Tanggal Mutasi <span class="text-[#E32629]">*</span>
                    </label>
                    <input type="date" id="tanggal_mutasi" name="tanggal_mutasi"
                           value="{{ old('tanggal_mutasi', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                </div>

                <!-- Keterangan -->
                <div>
                    <label for="keterangan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Keterangan / Alasan Mutasi
                    </label>
                    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                           placeholder="Contoh: Kebutuhan pelayanan poliklinik"
                           class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 bg-[#1B6B50] hover:bg-[#14523d] text-white text-sm font-bold rounded-xl shadow-sm hover:shadow-md flex items-center justify-center gap-2 transition cursor-pointer">
                        <svg class="w-4 h-4 text-[#8BC53F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        Proses Mutasi Aset
                    </button>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Saat tombol diproses, lokasi ruangan perangkat pada <strong class="text-slate-600">Data Aset</strong> otomatis berpindah ke ruangan tujuan dan riwayatnya tersimpan permanen.
                    </p>
                </div>
            </form>
        </div>

        <!-- KOLOM KANAN (8 KOLOM): RIWAYAT MUTASI PERANGKAT -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <!-- Header Tabel & Pencarian -->
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#15578a]/10 text-[#15578a] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-800">Riwayat Mutasi Perangkat</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#0f3d62]/10 text-[#0f3d62] text-xs font-bold">
                                {{ $totalMutasi }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Log perpindahan perangkat keras IT antar ruangan RS Daerah Sidawangi</p>
                    </div>
                </div>

                <!-- Kotak Pencarian Cepat -->
                <div class="relative w-full sm:w-64">
                    <input type="text" id="searchMutasi" onkeyup="filterMutasi()"
                           placeholder="Cari perangkat, ruangan, ket..."
                           class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- PETUNJUK GESER KHUSUS MOBILE -->
            <div class="px-5 py-2 bg-slate-50/70 border-b border-slate-100 text-[11px] text-slate-400 sm:hidden">
                ← Geser tabel ke samping untuk melihat detail lengkap →
            </div>

            <!-- Tabel Riwayat Mutasi -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left border-collapse" id="tabelMutasi">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5 whitespace-nowrap">Tanggal</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Perangkat</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Dari Ruangan</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Ke Ruangan</th>
                            <th class="py-3.5 px-5 whitespace-nowrap">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($daftarMutasi as $m)
                            @php
                                // Resolusi Tanggal
                                $tglRaw = $m->tanggal_mutasi ?? $m->tanggal ?? $m->created_at ?? null;
                                $tglFormat = $tglRaw ? \Carbon\Carbon::parse($tglRaw)->format('d/m/Y') : '-';

                                // Resolusi Perangkat
                                $aId = $m->aset_id ?? $m->asset_id ?? null;
                                $aObj = ($aId && $asetMap->has($aId)) ? $asetMap->get($aId) : null;
                                $namaPerangkat = $aObj
                                    ? ($aObj->nama_aset ?? $aObj->nama ?? '-')
                                    : ($m->nama_aset ?? 'Perangkat #' . $aId);
                                $kodePerangkat = $aObj
                                    ? ($aObj->kode_aset ?? $aObj->kode ?? '')
                                    : '';

                                // Resolusi Dari Ruangan
                                $dariId = $m->dari_ruangan_id ?? $m->ruangan_asal_id ?? $m->from_room_id ?? null;
                                $dariObj = ($dariId && $ruangMap->has($dariId)) ? $ruangMap->get($dariId) : null;
                                $dariNama = $dariObj
                                    ? ($dariObj->nama_ruang ?? $dariObj->nama_ruangan ?? '-')
                                    : ($m->dari_ruangan ?? '-');

                                // Resolusi Ke Ruangan
                                $keId = $m->ke_ruangan_id ?? $m->ruangan_tujuan_id ?? $m->to_room_id ?? null;
                                $keObj = ($keId && $ruangMap->has($keId)) ? $ruangMap->get($keId) : null;
                                $keNama = $keObj
                                    ? ($keObj->nama_ruang ?? $keObj->nama_ruangan ?? '-')
                                    : ($m->ke_ruangan ?? '-');

                                // Resolusi Keterangan
                                $ketText = $m->keterangan ?? $m->alasan ?? $m->catatan ?? '-';
                            @endphp
                            <tr class="mutasi-row hover:bg-slate-50/90 transition">
                                <!-- Tanggal -->
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-semibold">
                                        {{ $tglFormat }}
                                    </span>
                                </td>

                                <!-- Perangkat -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-bold text-slate-800 leading-snug">{{ $namaPerangkat }}</p>
                                    @if($kodePerangkat)
                                        <span class="text-[11px] font-mono font-semibold text-[#15578a]">{{ $kodePerangkat }}</span>
                                    @endif
                                </td>

                                <!-- Dari Ruangan -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-medium">
                                        {{ $dariNama }}
                                    </span>
                                </td>

                                <!-- Ke Ruangan -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-[#1B6B50] border border-emerald-200 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#8BC53F]"></span>
                                        {{ $keNama }}
                                    </span>
                                </td>

                                <!-- Keterangan -->
                                <td class="py-3.5 px-5 text-xs sm:text-sm text-slate-600">
                                    {{ $ketText }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-6 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="w-11 h-11 rounded-full bg-[#15578a]/10 text-[#15578a] flex items-center justify-center mb-2.5">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-700">Belum ada riwayat mutasi perangkat</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Gunakan formulir di sebelah kiri untuk mencatat perpindahan perangkat antar ruangan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="emptyMutasiSearch" class="hidden">
                            <td colspan="5" class="py-10 px-6 text-center text-xs text-slate-500">
                                Tidak ada riwayat mutasi yang cocok dengan kata kunci pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    // Tampilkan otomatis ruangan lokasi perangkat saat ini ketika dropdown perangkat diubah
    function updateLokasiAsal() {
        const select = document.getElementById('aset_id');
        const selectedOption = select.options[select.selectedIndex];
        const ruangNama = selectedOption ? selectedOption.getAttribute('data-ruang') : '-';
        const ruangId = selectedOption ? selectedOption.getAttribute('data-ruang-id') : '';

        const teksLokasi = document.getElementById('teksLokasiAsal');
        if (teksLokasi) {
            teksLokasi.textContent = select.value ? ruangNama : 'Pilih perangkat dahulu';
        }

        // Tandai ruangan asal di dropdown ruangan tujuan agar tidak tertukar
        const tujuanSelect = document.getElementById('ke_ruangan_id');
        if (tujuanSelect) {
            Array.from(tujuanSelect.options).forEach(opt => {
                if (!opt.dataset.originalText) {
                    opt.dataset.originalText = opt.textContent;
                }
                if (opt.value && opt.value === ruangId) {
                    opt.textContent = opt.dataset.originalText + ' [Lokasi Saat Ini]';
                } else {
                    opt.textContent = opt.dataset.originalText;
                }
            });
        }
    }

    // Filter pencarian riwayat mutasi
    function filterMutasi() {
        const keyword = document.getElementById('searchMutasi').value.toLowerCase();
        const rows = document.querySelectorAll('#tabelMutasi .mutasi-row');
        const emptyRow = document.getElementById('emptyMutasiSearch');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(keyword)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (emptyRow) {
            emptyRow.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
        }
    }

    document.addEventListener('DOMContentLoaded', updateLokasiAsal);
</script>
@endsection