@extends('layouts.app')

@section('title', 'Label & Register')

@push('styles')
<style>
    @media print {
        body {
            background: #ffffff !important;
        }
        #appSidebar,
        #sidebarBackdrop,
        header,
        .no-print {
            display: none !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
        }
        #labelGrid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 14px !important;
        }
        .stiker-card {
            break-inside: avoid;
            page-break-inside: avoid;
            box-shadow: none !important;
            border: 1.5px solid #0f172a !important;
        }
        .stiker-card.unchecked-print {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $daftarAset = collect();
    try {
        $daftarAset = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->select('asets.*', 'ruangans.nama_ruang', 'kategoris.kode_bmd')
            ->orderBy('asets.id')
            ->get();
    } catch (\Throwable $e) {
        $daftarAset = $asets ?? collect();
    }

    $totalLabel = $daftarAset->count();
@endphp

<div class="space-y-6">

    <!-- BANNER HEADER GRADASI BIRU GELAP (IDENTIK DENGAN ADMIN IT) -->
    <div class="no-print bg-gradient-to-r from-[#092944] via-[#0f3d62] to-[#15578a] rounded-2xl p-6 sm:p-7 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100">
                <span class="w-2 h-2 rounded-full bg-[#8BC53F]"></span>
                <span>Label Inventaris BMD • KIB B Peralatan & Mesin</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Label & Nomor Register Barang Milik Daerah
            </h2>
            <p class="text-xs sm:text-[13px] text-sky-100/85 max-w-2xl leading-relaxed">
                Pratinjau dan cetak stiker kode barang serta nomor register untuk ditempel pada setiap perangkat keras IT RS Daerah Sidawangi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">TOTAL STIKER</div>
                <div class="mt-0.5 flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-white">{{ $totalLabel }}</span>
                    <span class="text-xs font-bold text-[#8BC53F]">Label</span>
                </div>
            </div>

            <button type="button" onclick="cetakStikerTerpilih()"
                    class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 text-[#092944] text-xs font-extrabold shadow-sm transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-[#15578a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Stiker Label</span>
            </button>
        </div>
    </div>

    <!-- KARTU KONTENER STIKER -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <input type="checkbox" id="checkAllLabels" checked onchange="toggleAllLabels(this)"
                       class="w-4 h-4 rounded border-slate-300 text-[#15578a] focus:ring-[#15578a] cursor-pointer">
                <label for="checkAllLabels" class="text-xs font-bold text-slate-700 cursor-pointer select-none">
                    Pilih Semua Label untuk Dicetak
                </label>
                <span id="selectedCounter" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                    {{ $totalLabel }} dipilih
                </span>
            </div>

            <div class="relative w-full sm:w-64">
                <input type="text" id="searchLabelInput" onkeyup="filterLabelCards()"
                       placeholder="Cari kode barang, aset, ruangan..."
                       class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#15578a]">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </div>
        </div>

        @if ($daftarAset->isEmpty())
            <div class="py-10 text-center text-xs text-slate-400">
                Belum ada data aset untuk dicetak labelnya.
            </div>
        @else
            <div id="labelGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach ($daftarAset as $index => $item)
                    @php
                        $kodeBarang = data_get($item, 'kode_bmd') ?? data_get($item, 'kode_barang') ?? '02.06.01.01';
                        $itemId     = data_get($item, 'id', $index + 1);
                        $noRegister = data_get($item, 'no_register') ?? str_pad((string) $itemId, 4, '0', STR_PAD_LEFT);
                        $namaAset   = data_get($item, 'nama_aset') ?? data_get($item, 'nama_barang') ?? 'Perangkat IT';
                        $namaRuang  = data_get($item, 'nama_ruang') ?? 'Unit IT';
                        $tahun      = data_get($item, 'tahun_perolehan') ?? date('Y');
                    @endphp

                    <div class="stiker-card bg-white rounded-2xl border-2 border-slate-800 overflow-hidden flex flex-col justify-between transition-all hover:shadow-md">
                        <div class="px-4 py-3 bg-slate-50 border-b-2 border-slate-800 flex items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-8 h-8 shrink-0" viewBox="0 0 200 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M74 18C56 20 35 48 30 92C27 114 31 128 36 131C43 134 62 121 77 115C86 111 90 96 90 72C90 42 84 17 74 18Z" fill="#8BC53F"/>
                                    <path d="M126 16C144 18 165 47 170 92C173 114 169 129 164 132C157 135 138 122 123 115C114 111 110 96 110 72C110 41 116 15 126 16Z" fill="#8BC53F"/>
                                    <path d="M30 141H170C163 165 135 176 100 176C65 176 37 165 30 141Z" fill="#8BC53F"/>
                                    <path d="M67 142C75 140 87 139 93 135C95 131 95 123 94 117C86 111 75 103 63 94C55 93 49 92 46 90C51 89 56 90 61 91C53 84 45 78 41 73C45 73 51 78 58 83C54 75 50 67 48 61C52 63 56 71 62 80C63 70 62 59 62 52C65 55 66 64 66 74C69 68 71 61 73 56C75 60 72 69 69 78C72 83 75 88 78 92C78 78 77 62 78 48C81 52 82 65 82 77C84 71 86 64 88 60C89 65 86 74 83 82C83 90 83 96 83 101C89 106 95 110 100 113C105 110 111 105 116 100C115 91 114 78 113 66C116 69 118 77 119 85C121 71 122 55 123 42C126 46 126 57 126 67C129 60 132 52 135 47C136 53 132 63 128 72C127 79 126 86 125 92C131 84 138 73 144 65C146 69 141 78 136 86C142 83 148 80 153 79C151 83 144 87 136 91C144 90 152 90 158 91C154 94 146 95 137 95C142 98 148 100 152 102C146 103 139 101 132 98C123 105 114 112 106 117C105 123 105 131 107 135C113 139 125 140 133 142C121 143 110 143 100 143C90 143 79 143 67 142Z" fill="#1B6B50"/>
                                    <path d="M12 137C27 166 53 181 81 186V194C49 189 23 171 12 137Z" fill="#E32629"/>
                                    <path d="M188 137C173 166 147 181 119 186V194C151 189 177 171 188 137Z" fill="#E32629"/>
                                    <rect x="95" y="178" width="10" height="28" rx="4.5" fill="#E32629"/>
                                    <rect x="86" y="187" width="28" height="10" rx="4.5" fill="#E32629"/>
                                </svg>
                                <div class="text-left leading-tight truncate">
                                    <div class="text-[10px] font-extrabold tracking-wide text-slate-900 uppercase">
                                        Pemerintah Provinsi Jawa Barat
                                    </div>
                                    <div class="text-xs font-extrabold tracking-tight text-[#092944] uppercase truncate">
                                        RS Daerah Sidawangi
                                    </div>
                                </div>
                            </div>

                            <div class="no-print shrink-0">
                                <input type="checkbox" checked onchange="updateLabelSelection(this)"
                                       class="label-checkbox w-4 h-4 rounded border-slate-400 text-[#15578a] focus:ring-[#15578a] cursor-pointer">
                            </div>
                        </div>

                        <div class="p-4 space-y-2 text-xs">
                            <div class="grid grid-cols-12 items-baseline gap-1">
                                <span class="col-span-5 font-bold text-slate-600">Kode Barang</span>
                                <span class="col-span-7 font-mono font-extrabold text-slate-900">: {{ $kodeBarang }}</span>
                            </div>
                            <div class="grid grid-cols-12 items-baseline gap-1">
                                <span class="col-span-5 font-bold text-slate-600">No. Register</span>
                                <span class="col-span-7 font-mono font-extrabold text-[#1B6B50]">: {{ $noRegister }}</span>
                            </div>
                            <div class="grid grid-cols-12 items-baseline gap-1">
                                <span class="col-span-5 font-bold text-slate-600">Nama Aset</span>
                                <span class="col-span-7 font-bold text-slate-800">: {{ $namaAset }}</span>
                            </div>
                            <div class="grid grid-cols-12 items-baseline gap-1">
                                <span class="col-span-5 font-bold text-slate-600">Lokasi / Tahun</span>
                                <span class="col-span-7 font-medium text-slate-700">: {{ $namaRuang }} ({{ $tahun }})</span>
                            </div>
                        </div>

                        <div class="px-4 py-2 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-[10px] font-mono text-slate-500">
                            <span>KIB B • INVENTARIS IT</span>
                            <span class="font-bold text-slate-700">{{ $kodeBarang }}.{{ $noRegister }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

<script>
    function updateLabelSelection(checkbox) {
        const card = checkbox.closest('.stiker-card');
        if (checkbox.checked) {
            card.classList.remove('unchecked-print', 'opacity-50');
        } else {
            card.classList.add('unchecked-print', 'opacity-50');
        }
        syncSelectionCounter();
    }

    function toggleAllLabels(masterCheckbox) {
        document.querySelectorAll('.label-checkbox').forEach((cb) => {
            cb.checked = masterCheckbox.checked;
            updateLabelSelection(cb);
        });
    }

    function syncSelectionCounter() {
        const total = document.querySelectorAll('.label-checkbox').length;
        const checked = document.querySelectorAll('.label-checkbox:checked').length;
        const counterEl = document.getElementById('selectedCounter');
        const masterEl = document.getElementById('checkAllLabels');

        if (counterEl) counterEl.textContent = `${checked} dari ${total} dipilih`;
        if (masterEl) masterEl.checked = total > 0 && checked === total;
    }

    function filterLabelCards() {
        const keyword = document.getElementById('searchLabelInput').value.toLowerCase();
        document.querySelectorAll('#labelGrid .stiker-card').forEach((card) => {
            card.style.display = card.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    }

    function cetakStikerTerpilih() {
        if (document.querySelectorAll('.label-checkbox:checked').length === 0) {
            alert('Pilih minimal satu stiker label terlebih dahulu untuk dicetak.');
            return;
        }
        window.print();
    }
</script>
@endsection