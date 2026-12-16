<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk SIM-ASET IT — RS Daerah Sidawangi Provinsi Jawa Barat</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }
        .lenis.lenis-stopped {
            overflow: hidden;
        }

        .gsap-reveal {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#0c3557] text-white selection:bg-[#8BC53F] selection:text-[#0c3557]">

@php
    // Pemindaian otomatis foto latar gedung di seluruh subfolder public/ dengan path relatif
    $bgUrl = null;
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $skipDirs = ['build', 'vendor', 'node_modules', 'css', 'js', 'fonts'];
    $candidates = [];

    $publicDir = public_path();
    if (is_dir($publicDir)) {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveCallbackFilterIterator(
                new \RecursiveDirectoryIterator($publicDir, \FilesystemIterator::SKIP_DOTS),
                function ($file) use ($skipDirs) {
                    if ($file->isDir()) {
                        return !in_array(strtolower($file->getFilename()), $skipDirs, true);
                    }
                    return true;
                }
            )
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) continue;
            $ext = strtolower($file->getExtension());
            $name = strtolower($file->getFilename());
            if (!in_array($ext, $allowedExt, true)) continue;
            if (preg_match('/(favicon|icon|logo|lambang|emblem)/', $name)) continue;

            $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen($publicDir) + 1));
            $candidates[] = [
                'rel'  => $relativePath,
                'name' => $name,
                'size' => $file->getSize(),
            ];
        }
    }

    foreach ($candidates as $c) {
        if (preg_match('/(bg|background|gedung|sidawangi|rs|hospital|depan|banner|hero|login)/', $c['name'])) {
            $bgUrl = '/' . ltrim($c['rel'], '/');
            break;
        }
    }

    if (!$bgUrl && !empty($candidates)) {
        usort($candidates, fn($a, $b) => $b['size'] <=> $a['size']);
        $bgUrl = '/' . ltrim($candidates[0]['rel'], '/');
    }
@endphp

    <!-- LAPISAN LATAR BELAKANG GEDUNG DENGAN EFEK PARALLAX GSAP -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none bg-[#092944]">
        @if($bgUrl)
            <img id="heroBgImage" src="{{ $bgUrl }}" alt="Gedung RS Daerah Sidawangi"
                 class="w-full h-full object-cover object-center scale-105 opacity-50">
        @endif
        <div class="absolute inset-0 bg-gradient-to-br from-[#092944]/82 via-[#0f3d62]/76 to-[#15578a]/72"></div>
        <div id="ambientOrb1" class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#15578a]/30 blur-3xl"></div>
        <div id="ambientOrb2" class="absolute bottom-10 right-1/3 w-80 h-80 rounded-full bg-[#8BC53F]/10 blur-3xl"></div>
    </div>

    <!-- TOP NAVBAR -->
    <header id="loginNavbar" class="gsap-reveal w-full bg-[#092944]/85 backdrop-blur-md border-b border-white/10 sticky top-0 z-30">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <!-- Logo RS Daerah Sidawangi (Navbar) -->
                <svg class="w-9 h-9 shrink-0" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                    <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                    <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                    <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                    <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                    <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                    <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                    <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                </svg>

                <span class="font-bold text-sm sm:text-base tracking-tight text-white">
                    RS Daerah Sidawangi
                </span>
            </div>

            <div class="relative py-1">
                <span class="text-xs sm:text-sm font-extrabold tracking-wider text-white">SIM-ASET IT</span>
                <span class="block h-0.5 w-full bg-[#8BC53F] rounded-full mt-0.5"></span>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex items-center py-10 sm:py-14 px-4 sm:px-8">
        <div class="max-w-[1400px] mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

            <!-- KOLOM KIRI: IDENTITAS INSTANSI & DESKRIPSI SISTEM -->
            <div class="lg:col-span-7 space-y-6">
                <div class="gsap-reveal inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#092944]/80 border border-white/15 shadow-sm">
                    <span id="statusDot" class="w-2.5 h-2.5 rounded-full bg-[#8BC53F]"></span>
                    <span class="text-xs font-semibold text-sky-100">
                        Pemerintah Provinsi Jawa Barat • Unit Teknologi Informasi
                    </span>
                </div>

                <div class="space-y-3">
                    <h1 class="gsap-reveal text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15] text-white">
                        RS Daerah Sidawangi Provinsi Jawa Barat
                    </h1>
                    <p class="gsap-reveal text-base sm:text-lg font-medium text-sky-100/90">
                        Sistem Terpadu Pengelolaan Inventaris & Pemeliharaan Perangkat IT
                    </p>
                </div>

                <!-- Baris Emblem Logo RS & Kartu Deskripsi SIM-ASET -->
                <div class="pt-2 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                    <div id="heroEmblem" class="gsap-reveal shrink-0">
                        <!-- Logo Utama RS Daerah Sidawangi -->
                        <svg class="w-40 h-44 sm:w-44 sm:h-48 drop-shadow-[0_12px_24px_rgba(0,0,0,0.35)]" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                            <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                            <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                            <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                            <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                            <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                            <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                            <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                        </svg>
                    </div>

                    <div class="gsap-reveal motion-card flex-1 rounded-2xl bg-[#092944]/75 backdrop-blur-md border border-white/15 p-6 shadow-xl space-y-3">
                        <h2 class="text-base sm:text-lg font-extrabold text-white">
                            Sistem Informasi Manajemen Aset IT (SIM-ASET)
                        </h2>
                        <p class="text-xs sm:text-[13px] leading-relaxed text-sky-100/85">
                            Aplikasi internal untuk pencatatan inventaris perangkat keras IT, pemantauan lokasi dan mutasi aset antar ruangan, pelaporan tiket kerusakan serta riwayat perbaikan (<em class="italic">maintenance log</em>), hingga rekapitulasi kondisi barang sesuai regulasi <strong>Barang Milik Daerah (BMD) KIB B</strong> Provinsi Jawa Barat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: KARTU FORMULIR LOGIN -->
            <div class="lg:col-span-5">
                <div id="loginCard" class="gsap-reveal rounded-2xl bg-white text-slate-800 shadow-[0_24px_60px_rgba(4,20,36,0.45)] overflow-hidden border border-white/20">

                    <div class="bg-[#0f3d62] px-6 sm:px-7 py-5 border-b-4 border-[#8BC53F] flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                                Masuk SIM-ASET IT
                            </h2>
                            <p class="text-xs text-sky-200 mt-0.5">
                                Silakan masuk menggunakan akun resmi instansi
                            </p>
                        </div>

                        <div id="cardLogoBadge" class="w-12 h-12 rounded-full bg-white p-1.5 shadow-md flex items-center justify-center shrink-0">
                            <!-- Logo RS Daerah Sidawangi (Badge Kartu Login) -->
                            <svg class="w-9 h-9" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                                <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                                <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                                <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                                <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                                <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                                <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                                <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                            </svg>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 space-y-5">
                        @if ($errors->any())
                            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-[#E32629] font-semibold">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-[#1B6B50] font-semibold">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="/login" class="space-y-4">
                            @csrf

                            <div class="form-field-group">
                                <label for="email" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Email Pengguna
                                </label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                       placeholder="admin@sidawangi.go.id"
                                       class="motion-input w-full px-4 py-3 text-sm bg-sky-50/60 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a] focus:ring-2 focus:ring-[#15578a]/25 transition-colors">
                            </div>

                            <div class="form-field-group">
                                <label for="password" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Kata Sandi
                                </label>
                                <div class="relative">
                                    <input id="password" type="password" name="password" required autocomplete="current-password"
                                           placeholder="••••••••••••"
                                           class="motion-input w-full pl-4 pr-11 py-3 text-sm bg-sky-50/60 border border-slate-300 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a] focus:ring-2 focus:ring-[#15578a]/25 transition-colors">

                                    <button type="button" id="togglePasswordBtn" onclick="togglePasswordVisibility()"
                                            aria-label="Tampilkan atau sembunyikan kata sandi"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-[#15578a] transition-colors cursor-pointer">
                                        <svg id="eyeIconOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eyeIconClosed" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-0.5">
                                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" name="remember"
                                           class="w-4 h-4 rounded border-slate-300 text-[#15578a] focus:ring-[#15578a]">
                                    <span class="text-xs font-medium text-slate-600">Ingat sesi masuk</span>
                                </label>
                            </div>

                            <div class="pt-1">
                                <button type="submit" id="submitLoginBtn"
                                        class="motion-btn w-full py-3.5 px-5 rounded-xl bg-[#15578a] hover:bg-[#0f3d62] text-white text-sm font-extrabold shadow-md flex items-center justify-center gap-2 transition-colors cursor-pointer">
                                    <span>Masuk ke Sistem</span>
                                    <span id="submitArrow" class="inline-block">→</span>
                                </button>
                            </div>
                        </form>

                        <div class="pt-4 border-t border-slate-100 text-center">
                            <p class="text-[11px] leading-relaxed text-slate-400">
                                Akses sistem terbatas untuk pegawai dan petugas berwenang di lingkungan <strong class="text-slate-600">RS Daerah Sidawangi</strong>. Hubungi Unit IT apabila membutuhkan pembuatan akun baru.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer id="loginFooter" class="gsap-reveal w-full bg-[#092944]/90 border-t border-white/10 py-4 px-4 text-center">
        <p class="text-xs text-sky-200/80">
            © {{ date('Y') }} RS Daerah Sidawangi Provinsi Jawa Barat — Sistem Manajemen Aset IT (SIM-ASET)
        </p>
    </footer>

    <!-- LENIS + GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            let lenis = null;
            if (typeof Lenis !== 'undefined') {
                lenis = new Lenis({
                    duration: 1.15,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                });
            }

            if (typeof gsap !== 'undefined') {
                if (typeof ScrollTrigger !== 'undefined') {
                    gsap.registerPlugin(ScrollTrigger);
                    if (lenis) {
                        lenis.on('scroll', ScrollTrigger.update);
                    }
                }

                if (lenis) {
                    gsap.ticker.add((time) => {
                        lenis.raf(time * 1000);
                    });
                    gsap.ticker.lagSmoothing(0);
                }

                const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

                tl.from('#loginNavbar', { y: -20, opacity: 0, duration: 0.6, clearProps: 'all' })
                  .from('.lg\\:col-span-7 > .gsap-reveal, .lg\\:col-span-7 .space-y-3 > .gsap-reveal', {
                      y: 22, opacity: 0, duration: 0.65, stagger: 0.1, clearProps: 'all'
                  }, '-=0.3')
                  .from(['#heroEmblem', '.motion-card'], {
                      y: 20, scale: 0.97, opacity: 0, duration: 0.65, stagger: 0.12, clearProps: 'all'
                  }, '-=0.35')
                  .from('#loginCard', {
                      y: 28, scale: 0.97, opacity: 0, duration: 0.75, ease: 'back.out(1.2)', clearProps: 'all'
                  }, '-=0.5')
                  .from('#loginFooter', { y: 12, opacity: 0, duration: 0.45, clearProps: 'all' }, '-=0.35');

                gsap.to('#heroEmblem', {
                    y: -8,
                    duration: 2.8,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut'
                });

                gsap.to('#ambientOrb1', {
                    x: 35,
                    y: 25,
                    duration: 7,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut'
                });

                const bgImg = document.getElementById('heroBgImage');
                if (bgImg) {
                    window.addEventListener('mousemove', (e) => {
                        const xPos = (e.clientX / window.innerWidth - 0.5) * 16;
                        const yPos = (e.clientY / window.innerHeight - 0.5) * 16;
                        gsap.to(bgImg, { x: xPos, y: yPos, duration: 1.2, ease: 'power2.out' });
                    });
                }
            }
        });
    </script>

    <!-- MOTION (SPRING PHYSICS) -->
    <script type="module">
        import { animate, spring } from "https://cdn.jsdelivr.net/npm/motion@11.15.0/+esm";

        const springFast = { duration: 0.35, easing: spring({ stiffness: 380, damping: 22 }) };
        const springSoft = { duration: 0.45, easing: spring({ stiffness: 260, damping: 20 }) };

        document.querySelectorAll('.motion-btn').forEach((btn) => {
            btn.addEventListener('mouseenter', () => {
                animate(btn, { transform: 'translateY(-2px) scale(1.015)' }, springFast);
                const arrow = btn.querySelector('#submitArrow');
                if (arrow) animate(arrow, { transform: 'translateX(4px)' }, springFast);
            });

            btn.addEventListener('mouseleave', () => {
                animate(btn, { transform: 'translateY(0px) scale(1)' }, springFast);
                const arrow = btn.querySelector('#submitArrow');
                if (arrow) animate(arrow, { transform: 'translateX(0px)' }, springFast);
            });

            btn.addEventListener('mousedown', () => {
                animate(btn, { transform: 'translateY(1px) scale(0.975)' }, { duration: 0.12 });
            });

            btn.addEventListener('mouseup', () => {
                animate(btn, { transform: 'translateY(-2px) scale(1.015)' }, springFast);
            });
        });

        document.querySelectorAll('.motion-input').forEach((input) => {
            input.addEventListener('focus', () => {
                animate(input, { transform: 'scale(1.012)' }, springSoft);
            });
            input.addEventListener('blur', () => {
                animate(input, { transform: 'scale(1)' }, springSoft);
            });
        });

        const badge = document.getElementById('cardLogoBadge');
        if (badge) {
            badge.addEventListener('mouseenter', () => {
                animate(badge, { transform: 'scale(1.1) rotate(6deg)' }, springSoft);
            });
            badge.addEventListener('mouseleave', () => {
                animate(badge, { transform: 'scale(1) rotate(0deg)' }, springSoft);
            });
        }
    </script>
</body>
</html>