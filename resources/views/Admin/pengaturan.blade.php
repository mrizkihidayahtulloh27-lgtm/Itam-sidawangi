@extends('layouts.app')

@section('title', 'Pengaturan Sistem & Manajemen Pengguna')

@section('content')
@php
    $daftarUsers = collect($users ?? []);
    $daftarRuang = collect($ruangans ?? []);
    $totalUsers = $daftarUsers->count();

    $urlDashboard = \Illuminate\Support\Facades\Route::has('admin.dashboard')
        ? route('admin.dashboard')
        : url('/admin/dashboard');

    $hasUserStoreRoute = \Illuminate\Support\Facades\Route::has('admin.pengaturan.user.store');
    $hasPasswordRoute = \Illuminate\Support\Facades\Route::has('admin.pengaturan.password');
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER HALAMAN (Selaras dengan Dashboard Admin) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0c3557] via-[#124b78] to-[#15578a] p-6 sm:p-7 text-white shadow-md border-b-4 border-[#8BC53F]">
        <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-16 h-40 w-40 rounded-full bg-[#8BC53F]/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                    <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                    Konfigurasi Aplikasi & Kontrol Hak Akses Multi-Role
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Pengaturan Sistem & Manajemen Pengguna
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/90 max-w-2xl">
                    Kelola akun pengguna SIM-ASET IT RS Daerah Sidawangi (Admin IT, Pengurus BMD, Direktur, dan Staf Ruangan) serta keamanan akun.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 backdrop-blur-sm text-left">
                    <p class="text-[10px] uppercase tracking-wider text-sky-200 font-semibold">Total Akun Aktif</p>
                    <p class="text-lg font-extrabold text-white leading-tight">{{ $totalUsers }} <span class="text-xs font-semibold text-[#8BC53F]">Pengguna</span></p>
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
            <p class="font-bold mb-1">Periksa kembali data yang diisi:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KONTEN UTAMA 2 KOLOM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (5 KOLOM): TAMBAH PENGGUNA & GANTI PASSWORD -->
        <div class="lg:col-span-5 space-y-6">

            <!-- KARTU 1: TAMBAH AKUN PENGGUNA BARU -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#1B6B50]/10 text-[#1B6B50] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Tambah Akun Pengguna</h3>
                        <p class="text-xs text-slate-500">Registrasi hak akses petugas rumah sakit</p>
                    </div>
                </div>

                @if($hasUserStoreRoute)
                    <form action="{{ route('admin.pengaturan.user.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Nama Lengkap <span class="text-[#E32629]">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="Contoh: Budi Santoso, S.Kep"
                                   class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Email Login <span class="text-[#E32629]">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="nama@rsdsidawangi.go.id"
                                   class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Peran (Role) <span class="text-[#E32629]">*</span>
                                </label>
                                <select name="role" required
                                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                                    <option value="staf_ruangan">Staf Ruangan</option>
                                    <option value="admin_it">Admin IT</option>
                                    <option value="pengurus_bmd">Pengurus BMD</option>
                                    <option value="direktur">Direktur</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Unit Ruangan
                                </label>
                                <select name="ruangan_id"
                                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                                    <option value="">-- Semua / Non-Unit --</option>
                                    @foreach($daftarRuang as $r)
                                        <option value="{{ $r->id }}">{{ $r->nama_ruang ?? '-' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Password Awal <span class="text-[#E32629]">*</span>
                            </label>
                            <input type="password" name="password" required minlength="6"
                                   placeholder="Minimal 6 karakter"
                                   class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                        </div>

                        <div class="pt-1">
                            <button type="submit"
                                    class="w-full py-3 px-4 bg-[#1B6B50] hover:bg-[#14523d] text-white text-sm font-bold rounded-xl shadow-sm flex items-center justify-center gap-2 transition cursor-pointer">
                                <svg class="w-4 h-4 text-[#8BC53F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                Simpan Pengguna Baru
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-6 text-xs text-slate-500 space-y-2">
                        <p class="font-semibold text-slate-700">Informasi Instansi & Konfigurasi</p>
                        <p>Instansi: <strong>RS Daerah Sidawangi — Pemprov Jawa Barat</strong></p>
                        <p>Standar Inventaris: <strong>BMD KIB B (Peralatan dan Mesin)</strong></p>
                    </div>
                @endif
            </div>

            <!-- KARTU 2: KEAMANAN AKUN (UBAH PASSWORD) -->
            @if($hasPasswordRoute)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#15578a]/10 text-[#15578a] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Keamanan Akun Saya</h3>
                            <p class="text-xs text-slate-500">Perbarui kata sandi login Admin IT</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.pengaturan.password') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Password Saat Ini
                            </label>
                            <input type="password" name="current_password" required
                                   class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Password Baru
                                </label>
                                <input type="password" name="password" required minlength="6"
                                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Konfirmasi Password
                                </label>
                                <input type="password" name="password_confirmation" required minlength="6"
                                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 bg-[#0f3d62] hover:bg-[#0c3557] text-white text-xs font-bold rounded-xl shadow-sm transition cursor-pointer">
                            Perbarui Password
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- KOLOM KANAN (7 KOLOM): DAFTAR PENGGUNA TERDAFTAR & INFO SISTEM -->
        <div class="lg:col-span-7 space-y-6">

            <!-- TABEL DAFTAR AKUN PENGGUNA -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#0f3d62]/10 text-[#0f3d62] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-bold text-slate-800">Daftar Akun Pengguna Sistem</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#0f3d62]/10 text-[#0f3d62] text-xs font-bold">
                                    {{ $totalUsers }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">Daftar akun terdaftar beserta pembagian peran akses</p>
                        </div>
                    </div>

                    <div class="relative w-full sm:w-56">
                        <input type="text" id="searchUser" onkeyup="filterUsers()"
                               placeholder="Cari nama, email, role..."
                               class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#15578a] transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="tabelUsers">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">Pengguna</th>
                                <th class="py-3.5 px-4">Unit Ruangan</th>
                                <th class="py-3.5 px-5 text-right">Hak Akses (Role)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($daftarUsers as $u)
                                @php
                                    $roleRaw = strtolower(trim($u->role ?? 'user'));
                                    $roleLabel = strtoupper(str_replace('_', ' ', $roleRaw));
                                    $badgeClass = match($roleRaw) {
                                        'admin_it'     => 'bg-[#0f3d62]/10 text-[#0f3d62] border-[#0f3d62]/20',
                                        'pengurus_bmd' => 'bg-emerald-50 text-[#1B6B50] border-emerald-200',
                                        'direktur'     => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default        => 'bg-sky-50 text-[#15578a] border-sky-200',
                                    };
                                @endphp
                                <tr class="user-row hover:bg-slate-50/90 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-[#15578a] text-white font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($u->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 leading-snug">
                                                    {{ $u->name ?? '-' }}
                                                    @if(auth()->id() === $u->id)
                                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-[#8BC53F]/25 text-[#1B6B50] text-[10px] font-extrabold">Anda</span>
                                                    @endif
                                                </p>
                                                <p class="text-xs text-slate-400">{{ $u->email ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-4 text-xs font-semibold text-slate-600">
                                        {{ $u->nama_ruang ?? 'Lintas Unit / Pusat' }}
                                    </td>

                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                            {{ $roleLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 px-6 text-center text-xs text-slate-500">
                                        Belum ada data akun pengguna yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- KARTU INFORMASI SPESIFIKASI SISTEM -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Informasi Lingkungan Sistem</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-slate-400">Aplikasi</p>
                        <p class="font-bold text-slate-800 mt-0.5">SIM-ASET IT v1.0</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-slate-400">Framework & PHP</p>
                        <p class="font-bold text-slate-800 mt-0.5">Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-slate-400">Instansi</p>
                        <p class="font-bold text-[#1B6B50] mt-0.5">RSD Sidawangi</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function filterUsers() {
        const keyword = document.getElementById('searchUser').value.toLowerCase();
        const rows = document.querySelectorAll('#tabelUsers .user-row');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    }
</script>
@endsection