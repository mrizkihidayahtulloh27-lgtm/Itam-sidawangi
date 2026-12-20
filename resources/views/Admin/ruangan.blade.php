@extends('layouts.app')

@section('title', 'Master Data Ruangan RS Daerah Sidawangi')

@section('content')
@php
    // 1. Deteksi otomatis variabel daftar ruangan dari Controller
    $vars = $__data ?? [];
    $daftarRuangan = null;

    foreach (['ruangans', 'rooms', 'dataRuangan', 'ruangan', 'daftarRuangan', 'items'] as $key) {
        if (isset($vars[$key]) && is_iterable($vars[$key])) {
            $daftarRuangan = $vars[$key];
            break;
        }
    }

    if ($daftarRuangan === null) {
        foreach ($vars as $k => $v) {
            if (!in_array($k, ['__env', 'app', 'errors']) && ($v instanceof \Illuminate\Support\Collection || is_array($v))) {
                $daftarRuangan = $v;
                break;
            }
        }
    }

    $daftarRuangan = collect($daftarRuangan ?? []);
    $totalRuang = $daftarRuangan->count();

    // 2. Deteksi otomatis route POST penyimpanan ruangan
    $formAction = url('/admin/data-ruang');
    foreach ([
        'admin.ruangan.store',
        'admin.data-ruang.store',
        'admin.ruang.store',
        'admin.rooms.store',
        'ruangan.store',
        'rooms.store'
    ] as $routeName) {
        if (\Illuminate\Support\Facades\Route::has($routeName)) {
            $formAction = route($routeName);
            break;
        }
    }

    // 3. Deteksi tabel aset untuk menghitung jumlah perangkat per ruangan secara akurat
    $assetTable = null;
    $assetFk = null;
    foreach (['assets', 'asets'] as $tbl) {
        if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
            $assetTable = $tbl;
            $assetFk = \Illuminate\Support\Facades\Schema::hasColumn($tbl, 'room_id') ? 'room_id'
                     : (\Illuminate\Support\Facades\Schema::hasColumn($tbl, 'ruangan_id') ? 'ruangan_id' : null);
            break;
        }
    }

    // 4. Deteksi URL Dashboard
    $urlDashboard = \Illuminate\Support\Facades\Route::has('admin.dashboard')
        ? route('admin.dashboard')
        : (\Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/admin/dashboard'));
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER HALAMAN -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0c3557] via-[#124b78] to-[#15578a] p-5 sm:p-7 text-white shadow-md border-b-4 border-[#8BC53F]">
        <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-16 h-40 w-40 rounded-full bg-[#8BC53F]/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                    <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                    Master Lokasi & Unit Kerja • Referensi Inventaris KIB B
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Master Data Ruangan RS Daerah Sidawangi
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl">
                    Kelola penambahan, pembaruan, serta penghapusan data ruangan instalasi, poliklinik, dan unit kerja penempatan perangkat IT.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 backdrop-blur-sm text-left">
                    <p class="text-[10px] uppercase tracking-wider text-sky-200 font-semibold">Total Terdaftar</p>
                    <p class="text-lg font-extrabold text-white leading-tight">{{ $totalRuang }} <span class="text-xs font-semibold text-[#8BC53F]">Ruangan</span></p>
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

    <!-- NOTIFIKASI SUKSES -->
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

    <!-- NOTIFIKASI ERROR / PROTEKSI SAFE DELETE -->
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

    <!-- NOTIFIKASI VALIDASI INPUT -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-[#E32629] text-xs sm:text-sm font-medium shadow-sm">
            <p class="font-bold mb-1">Periksa kembali data yang dimasukkan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KONTEN UTAMA 2 KOLOM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (4 KOLOM): FORM TAMBAH RUANGAN BARU -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#1B6B50]/10 text-[#1B6B50] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">Tambah Ruangan Baru</h3>
                    <p class="text-xs text-slate-500">Registrasi kode & lokasi gedung ruangan</p>
                </div>
            </div>

            <form action="{{ $formAction }}" method="POST" class="p-5 sm:p-6 space-y-4">
                @csrf

                <!-- Kode Ruang -->
                <div>
                    <label for="kode_ruang" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Ruang <span class="text-[#E32629]">*</span>
                    </label>
                    <input type="text" id="kode_ruang" name="kode_ruang" value="{{ old('kode_ruang') }}" required
                           placeholder="Contoh: R-04"
                           class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                </div>

                <!-- Nama Ruangan -->
                <div>
                    <label for="nama_ruang" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Ruangan <span class="text-[#E32629]">*</span>
                    </label>
                    <input type="text" id="nama_ruang" name="nama_ruang" value="{{ old('nama_ruang') }}" required
                           placeholder="Contoh: Ruang Dahlia"
                           class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                </div>

                <!-- Gedung / Lantai -->
                <div>
                    <label for="gedung" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Gedung / Lantai <span class="text-[#E32629]">*</span>
                    </label>
                    <input type="text" id="gedung" name="gedung" value="{{ old('gedung') }}" required
                           placeholder="Contoh: Gedung Rawat Inap B"
                           class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 bg-[#1B6B50] hover:bg-[#14523d] text-white text-sm font-bold rounded-xl shadow-sm hover:shadow-md flex items-center justify-center gap-2 transition cursor-pointer">
                        <svg class="w-4 h-4 text-[#8BC53F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Simpan Ruangan
                    </button>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Gunakan format kode berurutan (misal <strong class="text-slate-600">R-04</strong>, <strong class="text-slate-600">R-05</strong>). Ruangan yang masih memiliki perangkat aktif tidak dapat dihapus sebelum aset dimutasi.
                    </p>
                </div>
            </form>
        </div>

        <!-- KOLOM KANAN (8 KOLOM): DAFTAR RUANGAN TERDAFTAR -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#15578a]/10 text-[#15578a] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-800">Daftar Ruangan Terdaftar</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#0f3d62]/10 text-[#0f3d62] text-xs font-bold">
                                {{ $totalRuang }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Klik tombol Edit atau Hapus pada kolom Aksi untuk mengelola data</p>
                    </div>
                </div>

                <!-- Kotak Pencarian Cepat -->
                <div class="relative w-full sm:w-64">
                    <input type="text" id="searchRuangan" onkeyup="filterRuangan()"
                           placeholder="Cari kode, ruangan, gedung..."
                           class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- PETUNJUK GESER KHUSUS MOBILE -->
            <div class="px-5 py-2 bg-slate-50/70 border-b border-slate-100 text-[11px] text-slate-400 sm:hidden">
                ← Geser tabel ke samping untuk melihat detail lengkap →
            </div>

            <!-- Tabel Ruangan -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left border-collapse" id="tabelRuangan">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5 whitespace-nowrap">Kode</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Nama Ruangan</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Gedung</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Perangkat</th>
                            <th class="py-3.5 px-5 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($daftarRuangan as $room)
                            @php
                                $kode = $room->kode_ruang ?? $room->kode ?? $room->code ?? '-';
                                $nama = $room->nama_ruang ?? $room->nama_ruangan ?? $room->nama ?? $room->name ?? '-';
                                $gedung = $room->gedung ?? $room->lokasi ?? $room->building ?? '-';

                                // Hitung jumlah perangkat IT di ruangan ini
                                $jumlahPerangkat = 0;
                                if (isset($room->assets_count)) {
                                    $jumlahPerangkat = (int) $room->assets_count;
                                } elseif (isset($room->asets_count)) {
                                    $jumlahPerangkat = (int) $room->asets_count;
                                } elseif ($assetTable && $assetFk && isset($room->id)) {
                                    $jumlahPerangkat = \Illuminate\Support\Facades\DB::table($assetTable)
                                        ->where($assetFk, $room->id)
                                        ->count();
                                }

                                // URL Update & Delete otomatis
                                $updateUrl = \Illuminate\Support\Facades\Route::has('admin.ruangan.update')
                                    ? route('admin.ruangan.update', $room->id)
                                    : url('/admin/data-ruang/' . $room->id);

                                $deleteUrl = \Illuminate\Support\Facades\Route::has('admin.ruangan.destroy')
                                    ? route('admin.ruangan.destroy', $room->id)
                                    : url('/admin/data-ruang/' . $room->id);
                            @endphp
                            <tr class="ruangan-row hover:bg-slate-50/90 transition">
                                <!-- Kode -->
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#0f3d62]/10 text-[#0f3d62] font-mono text-xs font-bold border border-[#0f3d62]/15">
                                        {{ $kode }}
                                    </span>
                                </td>

                                <!-- Nama Ruangan -->
                                <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[#8BC53F] shrink-0"></span>
                                        <span>{{ $nama }}</span>
                                    </div>
                                </td>

                                <!-- Gedung -->
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-medium">
                                        <svg class="w-3.5 h-3.5 text-[#15578a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $gedung }}
                                    </span>
                                </td>

                                <!-- Indikator Jumlah Perangkat -->
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($jumlahPerangkat > 0)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#15578a]/10 text-[#15578a] text-xs font-bold">
                                            {{ $jumlahPerangkat }} Unit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-400 text-xs font-semibold">
                                            0 Unit
                                        </span>
                                    @endif
                                </td>

                                <!-- Tombol Aksi Edit & Hapus -->
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <!-- Tombol Edit -->
                                        <button type="button"
                                                onclick="openEditModal(this)"
                                                data-kode="{{ $kode }}"
                                                data-nama="{{ $nama }}"
                                                data-gedung="{{ $gedung }}"
                                                data-url="{{ $updateUrl }}"
                                                title="Edit data ruangan"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#15578a]/10 hover:bg-[#15578a] text-[#15578a] hover:text-white text-xs font-bold transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </button>

                                        <!-- Tombol Hapus (Dengan Proteksi Safe Delete) -->
                                        <button type="button"
                                                onclick="openDeleteModal(this)"
                                                data-kode="{{ $kode }}"
                                                data-nama="{{ $nama }}"
                                                data-count="{{ $jumlahPerangkat }}"
                                                data-url="{{ $deleteUrl }}"
                                                title="{{ $jumlahPerangkat > 0 ? 'Ruangan masih terisi perangkat IT' : 'Hapus ruangan' }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer {{ $jumlahPerangkat > 0 ? 'bg-slate-100 text-slate-400 hover:bg-amber-50 hover:text-amber-600' : 'bg-[#E32629]/10 hover:bg-[#E32629] text-[#E32629] hover:text-white' }}">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-6 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="w-11 h-11 rounded-full bg-[#15578a]/10 text-[#15578a] flex items-center justify-center mb-2.5">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-700">Belum ada data ruangan</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Silakan tambahkan ruangan baru melalui formulir di sebelah kiri.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="emptySearchRow" class="hidden">
                            <td colspan="5" class="py-10 px-6 text-center text-xs text-slate-500">
                                Tidak ada ruangan yang cocok dengan kata kunci pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- MODAL EDIT RUANGAN -->
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" onclick="if(event.target === this) closeEditModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90dvh] overflow-y-auto border border-slate-200 animate-fadeIn">
        <!-- Header Modal -->
        <div class="bg-[#0f3d62] px-6 py-4 border-b-4 border-[#8BC53F] flex items-center justify-between text-white">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#8BC53F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold leading-tight">Edit Data Ruangan</h3>
                    <p class="text-[11px] text-sky-200">Perbarui identitas kode, nama, atau gedung</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-sky-200 hover:text-white p-1 rounded-lg cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form Edit -->
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_kode_ruang" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Kode Ruang <span class="text-[#E32629]">*</span>
                </label>
                <input type="text" id="edit_kode_ruang" name="kode_ruang" required
                       class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
            </div>

            <div>
                <label for="edit_nama_ruang" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Nama Ruangan <span class="text-[#E32629]">*</span>
                </label>
                <input type="text" id="edit_nama_ruang" name="nama_ruang" required
                       class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
            </div>

            <div>
                <label for="edit_gedung" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Gedung / Lantai <span class="text-[#E32629]">*</span>
                </label>
                <input type="text" id="edit_gedung" name="gedung" required
                       class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] focus:border-[#15578a] transition">
            </div>

            <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#15578a] hover:bg-[#0f3d62] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS / PERINGATAN SAFE DELETE -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" onclick="if(event.target === this) closeDeleteModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90dvh] overflow-y-auto border border-slate-200">
        <div class="p-6 text-center space-y-4">
            <!-- Ikon Status -->
            <div id="deleteIconWrapper" class="w-14 h-14 rounded-2xl mx-auto flex items-center justify-center bg-[#E32629]/10 text-[#E32629]">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>

            <div class="space-y-1.5">
                <h3 id="deleteModalTitle" class="text-lg font-extrabold text-slate-800">Hapus Data Ruangan?</h3>
                <p id="deleteModalDesc" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
            </div>

            <!-- Form Hapus (Hanya tampil jika 0 perangkat) -->
            <form id="deleteForm" method="POST" class="pt-2 flex items-center justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="confirmDeleteBtn"
                        class="px-5 py-2.5 rounded-xl bg-[#E32629] hover:bg-red-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Ya, Hapus Ruangan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Filter Pencarian Cepat
    function filterRuangan() {
        const keyword = document.getElementById('searchRuangan').value.toLowerCase();
        const rows = document.querySelectorAll('#tabelRuangan .ruangan-row');
        const emptyRow = document.getElementById('emptySearchRow');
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

    // Modal Edit Ruangan
    function openEditModal(btn) {
        const modal = document.getElementById('editModal');
        document.getElementById('editForm').action = btn.dataset.url;
        document.getElementById('edit_kode_ruang').value = btn.dataset.kode;
        document.getElementById('edit_nama_ruang').value = btn.dataset.nama;
        document.getElementById('edit_gedung').value = btn.dataset.gedung;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Modal Hapus & Safe Delete Check
    function openDeleteModal(btn) {
        const modal = document.getElementById('deleteModal');
        const kode = btn.dataset.kode;
        const nama = btn.dataset.nama;
        const count = parseInt(btn.dataset.count || '0', 10);

        const title = document.getElementById('deleteModalTitle');
        const desc = document.getElementById('deleteModalDesc');
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const iconWrap = document.getElementById('deleteIconWrapper');

        if (count > 0) {
            // Mode Peringatan Safe Delete
            iconWrap.className = 'w-14 h-14 rounded-2xl mx-auto flex items-center justify-center bg-amber-100 text-amber-600';
            title.textContent = 'Ruangan Tidak Dapat Dihapus';
            desc.innerHTML = `Ruangan <strong>${nama} (${kode})</strong> masih memiliki <strong>${count} perangkat IT aktif</strong>. Pindahkan seluruh perangkat ke ruangan lain melalui menu <strong>Mutasi</strong> terlebih dahulu sebelum menghapus ruangan ini.`;
            confirmBtn.classList.add('hidden');
        } else {
            // Mode Konfirmasi Hapus Aman
            iconWrap.className = 'w-14 h-14 rounded-2xl mx-auto flex items-center justify-center bg-[#E32629]/10 text-[#E32629]';
            title.textContent = 'Hapus Data Ruangan?';
            desc.innerHTML = `Anda yakin ingin menghapus ruangan <strong>${nama} (${kode})</strong>? Tindakan ini tidak dapat dibatalkan.`;
            document.getElementById('deleteForm').action = btn.dataset.url;
            confirmBtn.classList.remove('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeEditModal();
            closeDeleteModal();
        }
    });
</script>
@endsection