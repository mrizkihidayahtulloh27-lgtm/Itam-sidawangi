<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminItController extends Controller
{
    /**
     * Deteksi otomatis Model atau Tabel Ruangan
     */
    private function resolveRoomSource(): array
    {
        if (class_exists(\App\Models\Ruangan::class)) {
            $model = \App\Models\Ruangan::class;
            return ['model' => $model, 'table' => (new $model)->getTable()];
        }

        if (class_exists(\App\Models\Room::class)) {
            $model = \App\Models\Room::class;
            return ['model' => $model, 'table' => (new $model)->getTable()];
        }

        $table = Schema::hasTable('ruangans') ? 'ruangans' : 'rooms';
        return ['model' => null, 'table' => $table];
    }

    /**
     * Deteksi otomatis Tabel Aset, Foreign Key Ruangan, dan Kolom Kondisi
     */
    private function resolveAssetSource(): array
    {
        foreach (['asets', 'assets'] as $table) {
            if (Schema::hasTable($table)) {
                $fk = Schema::hasColumn($table, 'ruangan_id') ? 'ruangan_id'
                    : (Schema::hasColumn($table, 'room_id') ? 'room_id' : null);

                $kondisiCol = Schema::hasColumn($table, 'kondisi') ? 'kondisi'
                            : (Schema::hasColumn($table, 'condition') ? 'condition' : null);

                return ['table' => $table, 'fk' => $fk, 'kondisi' => $kondisiCol];
            }
        }

        return ['table' => null, 'fk' => null, 'kondisi' => null];
    }

    /**
     * Deteksi nama kolom kode barang pada tabel aset
     */
    private function resolveAssetCodeColumn(string $table): string
    {
        if (Schema::hasColumn($table, 'kode_barang')) {
            return 'kode_barang';
        }
        if (Schema::hasColumn($table, 'kode_aset')) {
            return 'kode_aset';
        }
        if (Schema::hasColumn($table, 'kode')) {
            return 'kode';
        }

        return 'id';
    }

    /**
     * Pemetaan otomatis Kode Barang BMD KIB B berdasarkan Kategori
     */
    private function resolveBmdCodeFromCategory($kategoriId = null, string $kategoriNama = ''): string
    {
        $namaLower = strtolower(trim($kategoriNama));

        if ($kategoriId !== null && $kategoriId !== '') {
            foreach (['kategoris', 'categories'] as $katTable) {
                if (Schema::hasTable($katTable)) {
                    $katRow = DB::table($katTable)->where('id', $kategoriId)->first();
                    if ($katRow) {
                        foreach (['kode_barang', 'kode_kategori', 'kode_bmd', 'kode'] as $col) {
                            if (isset($katRow->$col) && trim((string) $katRow->$col) !== '') {
                                return strtoupper(trim((string) $katRow->$col));
                            }
                        }
                        $namaLower = strtolower(trim((string) ($katRow->nama_kategori ?? $katRow->nama ?? $namaLower)));
                    }
                    break;
                }
            }
        }

        if ($namaLower !== '') {
            if (str_contains($namaLower, 'pengolah data') || str_contains($namaLower, 'pc') || str_contains($namaLower, 'laptop') || str_contains($namaLower, 'server') || str_contains($namaLower, 'komputer')) {
                return '02.06.01.01';
            }
            if (str_contains($namaLower, 'cetak') || str_contains($namaLower, 'printer') || str_contains($namaLower, 'scanner') || str_contains($namaLower, 'pengganda')) {
                return '02.06.01.02';
            }
            if (str_contains($namaLower, 'jaringan') || str_contains($namaLower, 'router') || str_contains($namaLower, 'switch') || str_contains($namaLower, 'access point')) {
                return '02.06.01.03';
            }
            if (str_contains($namaLower, 'keyboard') || str_contains($namaLower, 'mouse') || str_contains($namaLower, 'aksesoris') || str_contains($namaLower, 'pendukung')) {
                return '02.06.01.04';
            }
            if (str_contains($namaLower, 'komunikasi') || str_contains($namaLower, 'telepon') || str_contains($namaLower, 'pabx')) {
                return '02.06.01.05';
            }
            if (str_contains($namaLower, 'monitor') || str_contains($namaLower, 'proyektor') || str_contains($namaLower, 'visual') || str_contains($namaLower, 'cctv')) {
                return '02.06.01.06';
            }
            if (str_contains($namaLower, 'ups') || str_contains($namaLower, 'stabilizer') || str_contains($namaLower, 'daya')) {
                return '02.06.01.07';
            }
        }

        $mapById = [
            1 => '02.06.01.01',
            2 => '02.06.01.02',
            3 => '02.06.01.03',
            4 => '02.06.01.04',
            5 => '02.06.01.05',
            6 => '02.06.01.06',
            7 => '02.06.01.07',
        ];

        return $mapById[(int) $kategoriId] ?? '02.06.01.01';
    }

    /**
     * Pastikan kategori tambahan (Jaringan & Aksesoris Keyboard/Mouse) tersedia di daftar kategori.
     */
    private function getSyncedCategories()
    {
        $extraCategories = collect([
            (object) [
                'id'            => 3,
                'nama_kategori' => 'Perangkat Jaringan (Router / Switch / AP)',
                'kode_bmd'      => '02.06.01.03',
            ],
            (object) [
                'id'            => 4,
                'nama_kategori' => 'Aksesoris & Perangkat Pendukung (Keyboard / Mouse)',
                'kode_bmd'      => '02.06.01.04',
            ],
        ]);

        $kategoris = collect();
        foreach (['kategoris', 'categories'] as $katTable) {
            if (Schema::hasTable($katTable)) {
                $kategoris = DB::table($katTable)->get()->map(function ($kat) {
                    $kat->kode_bmd = $this->resolveBmdCodeFromCategory($kat->id, (string) ($kat->nama_kategori ?? $kat->nama ?? ''));
                    return $kat;
                });
                break;
            }
        }

        if ($kategoris->isEmpty()) {
            return collect([
                (object) ['id' => 1, 'nama_kategori' => 'Alat Pengolah Data (PC/Laptop/Server)', 'kode_bmd' => '02.06.01.01'],
                (object) ['id' => 2, 'nama_kategori' => 'Alat Cetak & Pengganda (Printer/Scanner)', 'kode_bmd' => '02.06.01.02'],
            ])->concat($extraCategories);
        }

        foreach ($extraCategories as $extraKat) {
            $exists = $kategoris->contains(function ($kat) use ($extraKat) {
                $nama = strtolower(trim((string) ($kat->nama_kategori ?? $kat->nama ?? '')));
                $kode = strtoupper(trim((string) ($kat->kode_bmd ?? '')));
                if ($extraKat->kode_bmd === '02.06.01.03') {
                    return $kode === '02.06.01.03' || str_contains($nama, 'router') || str_contains($nama, 'jaringan');
                }
                return $kode === '02.06.01.04' || str_contains($nama, 'keyboard') || str_contains($nama, 'mouse') || str_contains($nama, 'aksesoris');
            });

            if (!$exists) {
                $kategoris->push($extraKat);
            }
        }

        return $kategoris->values();
    }

    /**
     * Hitung Nomor Register berikutnya secara otomatis (0001, 0002, dst.) berdasarkan jumlah data aktif.
     */
    private function getNextNomorRegister(string $table, array $columns): string
    {
        $totalRows = (int) DB::table($table)->count();
        return str_pad((string) ($totalRows + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Metode 1: Otomatis seragamkan kode lama (AST-...) ke Kode BMD KIB B sesuai kategori
     */
    private function syncLegacyAssetCodes(string $table, array $columns): void
    {
        $kodeCol = $this->resolveAssetCodeColumn($table);
        $regCol  = in_array('nomor_register', $columns) ? 'nomor_register'
                 : (in_array('no_register', $columns) ? 'no_register'
                 : (in_array('register', $columns) ? 'register' : null));

        $katMap = [];
        foreach (['kategoris', 'categories'] as $katTbl) {
            if (Schema::hasTable($katTbl)) {
                $katMap = DB::table($katTbl)->pluck('nama_kategori', 'id')->toArray();
                break;
            }
        }

        $rows = DB::table($table)->orderBy('id', 'asc')->get();

        foreach ($rows as $idx => $row) {
            $updates = [];
            $currentKode = strtoupper(trim((string) ($row->$kodeCol ?? '')));

            if ($currentKode === '' || str_starts_with($currentKode, 'AST-')) {
                $katId   = $row->kategori_id ?? null;
                $katNama = ($katId && isset($katMap[$katId]))
                    ? $katMap[$katId]
                    : ($row->kategori ?? ($row->nama_aset ?? ''));
                $bmdKode = $this->resolveBmdCodeFromCategory($katId, (string) $katNama);

                if (in_array('kode_barang', $columns)) {
                    $updates['kode_barang'] = $bmdKode;
                }
                if (in_array('kode_aset', $columns)) {
                    $updates['kode_aset'] = $bmdKode;
                }
                if (in_array('kode', $columns)) {
                    $updates['kode'] = $bmdKode;
                }
            }

            if ($regCol && trim((string) ($row->$regCol ?? '')) === '') {
                $updates[$regCol] = str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);
            }

            if (!empty($updates)) {
                if (in_array('updated_at', $columns)) {
                    $updates['updated_at'] = now();
                }
                DB::table($table)->where('id', $row->id)->update($updates);
            }
        }
    }

    /**
     * Deteksi otomatis Tabel Laporan Kerusakan / Maintenance
     */
    private function resolveMaintenanceTable(): ?string
    {
        foreach (['laporan_kerusakans', 'maintenances'] as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }

        return null;
    }

    /**
     * Konversi teks kondisi perangkat menjadi kode ENUM database ('B', 'KB', 'RB')
     */
    private function normalizeKondisi(?string $kondisi): string
    {
        $val = strtoupper(trim((string) $kondisi));

        if ($val === 'RB' || str_contains($val, 'BERAT')) {
            return 'RB';
        }

        if ($val === 'KB' || str_contains($val, 'KURANG') || str_contains($val, 'RINGAN')) {
            return 'KB';
        }

        return 'B';
    }

    /**
     * Ambil daftar laporan kerusakan beserta relasi nama ruangan, nama aset, dan pelapor
     */
    private function fetchMaintenanceRecords(?int $limit = null)
    {
        $maintTable = $this->resolveMaintenanceTable();
        if (!$maintTable) {
            return collect();
        }

        $assetSource = $this->resolveAssetSource();
        $roomSource = $this->resolveRoomSource();
        $maintCols = Schema::getColumnListing($maintTable);

        $assetFk = in_array('aset_id', $maintCols) ? 'aset_id'
                 : (in_array('asset_id', $maintCols) ? 'asset_id' : null);

        $roomFk = in_array('ruangan_id', $maintCols) ? 'ruangan_id'
                : (in_array('room_id', $maintCols) ? 'room_id' : null);

        $userFk = in_array('user_id', $maintCols) ? 'user_id'
                : (in_array('pelapor_id', $maintCols) ? 'pelapor_id' : null);

        $query = DB::table($maintTable);
        $selects = ["{$maintTable}.*"];

        if ($assetFk && $assetSource['table']) {
            $assetTbl = $assetSource['table'];
            $query->leftJoin($assetTbl, "{$maintTable}.{$assetFk}", '=', "{$assetTbl}.id");

            if (Schema::hasColumn($assetTbl, 'nama_aset')) {
                $selects[] = "{$assetTbl}.nama_aset as nama_aset";
            } elseif (Schema::hasColumn($assetTbl, 'nama')) {
                $selects[] = "{$assetTbl}.nama as nama_aset";
            }

            if (Schema::hasColumn($assetTbl, 'kode_barang')) {
                $selects[] = "{$assetTbl}.kode_barang as kode_aset";
            } elseif (Schema::hasColumn($assetTbl, 'kode_aset')) {
                $selects[] = "{$assetTbl}.kode_aset as kode_aset";
            } elseif (Schema::hasColumn($assetTbl, 'kode')) {
                $selects[] = "{$assetTbl}.kode as kode_aset";
            }

            if ($assetSource['kondisi']) {
                $selects[] = "{$assetTbl}.{$assetSource['kondisi']} as kondisi_aset";
            }
        }

        $roomTbl = $roomSource['table'];
        if (Schema::hasTable($roomTbl)) {
            if ($roomFk) {
                $query->leftJoin($roomTbl, "{$maintTable}.{$roomFk}", '=', "{$roomTbl}.id");
            } elseif ($assetFk && $assetSource['table'] && $assetSource['fk']) {
                $query->leftJoin($roomTbl, "{$assetSource['table']}.{$assetSource['fk']}", '=', "{$roomTbl}.id");
            }

            if (Schema::hasColumn($roomTbl, 'nama_ruang')) {
                $selects[] = "{$roomTbl}.nama_ruang as nama_ruang";
            } elseif (Schema::hasColumn($roomTbl, 'nama_ruangan')) {
                $selects[] = "{$roomTbl}.nama_ruangan as nama_ruang";
            }

            if (Schema::hasColumn($roomTbl, 'kode_ruang')) {
                $selects[] = "{$roomTbl}.kode_ruang as kode_ruang";
            }
        }

        if ($userFk && Schema::hasTable('users')) {
            $query->leftJoin('users', "{$maintTable}.{$userFk}", '=', 'users.id');
            if (Schema::hasColumn('users', 'name')) {
                $selects[] = 'users.name as nama_pelapor';
            }
        }

        $query->select($selects)->orderByDesc("{$maintTable}.created_at");

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * 1. Halaman Dashboard Operasional Admin IT
     */
    public function dashboard()
    {
        $roomSource = $this->resolveRoomSource();
        $assetSource = $this->resolveAssetSource();

        $totalRuangan = Schema::hasTable($roomSource['table'])
            ? DB::table($roomSource['table'])->count()
            : 0;

        $totalAset = 0;
        $kurangBaik = 0;
        $rusakBerat = 0;

        if ($assetSource['table']) {
            $totalAset = DB::table($assetSource['table'])->count();

            if ($assetSource['kondisi']) {
                $kurangBaik = DB::table($assetSource['table'])
                    ->whereIn($assetSource['kondisi'], ['KB', 'Kurang Baik', 'kurang_baik'])
                    ->count();

                $rusakBerat = DB::table($assetSource['table'])
                    ->whereIn($assetSource['kondisi'], ['RB', 'Rusak Berat', 'rusak_berat'])
                    ->count();
            }
        }

        $laporanTerbaru = $this->fetchMaintenanceRecords(5);

        return view('Admin.dashboard', compact(
            'totalAset',
            'totalRuangan',
            'kurangBaik',
            'rusakBerat',
            'laporanTerbaru'
        ));
    }

    /**
     * 2. Halaman Master Data Ruangan (/admin/data-ruang)
     */
    public function ruangan()
    {
        $roomSource = $this->resolveRoomSource();

        if ($roomSource['model']) {
            $model = $roomSource['model'];
            $ruangans = $model::orderBy('kode_ruang', 'asc')->get();
        } else {
            $ruangans = DB::table($roomSource['table'])->orderBy('kode_ruang', 'asc')->get();
        }

        return view('Admin.ruangan', compact('ruangans'));
    }

    /**
     * Simpan Data Ruangan Baru + Buat Akun Kepala Ruangan Otomatis
     */
    public function storeRuangan(Request $request)
    {
        $roomSource = $this->resolveRoomSource();
        $table = $roomSource['table'];

        $validated = $request->validate([
            'kode_ruang' => ['required', 'string', 'max:20', Rule::unique($table, 'kode_ruang')],
            'nama_ruang' => ['required', 'string', 'max:100'],
            'gedung'     => ['required', 'string', 'max:100'],
        ], [
            'kode_ruang.required' => 'Kode ruang wajib diisi.',
            'kode_ruang.unique'   => 'Kode ruang sudah terdaftar.',
            'nama_ruang.required' => 'Nama ruangan wajib diisi.',
            'gedung.required'     => 'Gedung / lantai wajib diisi.',
        ]);

        $kodeRuang = strtoupper(trim($validated['kode_ruang']));
        $namaRuang = trim($validated['nama_ruang']);
        $gedung    = trim($validated['gedung']);

        $roomPayload = [
            'kode_ruang' => $kodeRuang,
            'nama_ruang' => $namaRuang,
            'gedung'     => $gedung,
        ];

        if ($roomSource['model']) {
            $model = $roomSource['model'];
            $room = $model::create($roomPayload);
            $ruanganId = $room->id;
        } else {
            if (Schema::hasColumns($table, ['created_at', 'updated_at'])) {
                $roomPayload['created_at'] = now();
                $roomPayload['updated_at'] = now();
            }
            $ruanganId = DB::table($table)->insertGetId($roomPayload);
        }

        $namaBersih = preg_replace('/^(ruang|ruangan)\s+/i', '', $namaRuang);
        $slugEmail  = Str::slug($namaBersih) ?: Str::slug($kodeRuang);
        $emailAkun  = $slugEmail . '@sidawangi.go.id';

        if (Schema::hasTable('users')) {
            $userCols = Schema::getColumnListing('users');
            $userPayload = [
                'name'     => 'Kepala ' . $namaRuang,
                'password' => Hash::make('password123'),
            ];

            if (in_array('role', $userCols)) {
                $userPayload['role'] = 'staf_ruangan';
            }
            if (in_array('ruangan_id', $userCols)) {
                $userPayload['ruangan_id'] = $ruanganId;
            }
            if (in_array('updated_at', $userCols)) {
                $userPayload['updated_at'] = now();
            }

            $existingUser = DB::table('users')->where('email', $emailAkun)->first();
            if ($existingUser) {
                DB::table('users')->where('id', $existingUser->id)->update($userPayload);
            } else {
                if (in_array('created_at', $userCols)) {
                    $userPayload['created_at'] = now();
                }
                $userPayload['email'] = $emailAkun;
                DB::table('users')->insert($userPayload);
            }
        }

        return back()->with(
            'success',
            "Ruangan \"{$namaRuang}\" ({$kodeRuang}) berhasil ditambahkan. Akun login otomatis dibuat — Email: {$emailAkun} | Password: password123"
        );
    }

    /**
     * Perbarui Data Ruangan (Dari Modal Edit)
     */
    public function updateRuangan(Request $request, $id)
    {
        $roomSource = $this->resolveRoomSource();
        $table = $roomSource['table'];

        $validated = $request->validate([
            'kode_ruang' => ['required', 'string', 'max:20', Rule::unique($table, 'kode_ruang')->ignore($id)],
            'nama_ruang' => ['required', 'string', 'max:100'],
            'gedung'     => ['required', 'string', 'max:100'],
        ], [
            'kode_ruang.required' => 'Kode ruang wajib diisi.',
            'kode_ruang.unique'   => 'Kode ruang sudah digunakan oleh ruangan lain.',
            'nama_ruang.required' => 'Nama ruangan wajib diisi.',
            'gedung.required'     => 'Gedung / lantai wajib diisi.',
        ]);

        if ($roomSource['model']) {
            $model = $roomSource['model'];
            $room = $model::findOrFail($id);
            $room->kode_ruang = strtoupper(trim($validated['kode_ruang']));
            $room->nama_ruang = trim($validated['nama_ruang']);
            $room->gedung     = trim($validated['gedung']);
            $room->save();
        } else {
            DB::table($table)->where('id', $id)->update([
                'kode_ruang' => strtoupper(trim($validated['kode_ruang'])),
                'nama_ruang' => trim($validated['nama_ruang']),
                'gedung'     => trim($validated['gedung']),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Data ruangan "' . $validated['nama_ruang'] . '" (' . strtoupper($validated['kode_ruang']) . ') berhasil diperbarui.');
    }

    /**
     * Hapus Data Ruangan dengan Proteksi Safe Delete
     */
    public function destroyRuangan($id)
    {
        $roomSource = $this->resolveRoomSource();
        $assetSource = $this->resolveAssetSource();
        $table = $roomSource['table'];

        $room = $roomSource['model']
            ? ($roomSource['model'])::findOrFail($id)
            : DB::table($table)->where('id', $id)->first();

        if (!$room) {
            return back()->with('error', 'Data ruangan tidak ditemukan.');
        }

        $jumlahAset = 0;
        if ($assetSource['table'] && $assetSource['fk']) {
            $jumlahAset = DB::table($assetSource['table'])
                ->where($assetSource['fk'], $id)
                ->count();
        }

        if ($jumlahAset > 0) {
            return back()->with(
                'error',
                "Ruangan \"{$room->nama_ruang}\" ({$room->kode_ruang}) tidak dapat dihapus karena masih memiliki {$jumlahAset} perangkat IT aktif. Pindahkan perangkat terlebih dahulu melalui menu Mutasi."
            );
        }

        $namaTerhapus = $room->nama_ruang;
        $kodeTerhapus = $room->kode_ruang;

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'ruangan_id')) {
            DB::table('users')->where('ruangan_id', $id)->update(['ruangan_id' => null]);
        }

        if ($roomSource['model']) {
            $room->delete();
        } else {
            DB::table($table)->where('id', $id)->delete();
        }

        return back()->with('success', "Ruangan \"{$namaTerhapus}\" ({$kodeTerhapus}) berhasil dihapus.");
    }

    /**
     * 3. Halaman Data Aset IT (/admin/data-aset)
     */
    public function aset()
    {
        $assetSource = $this->resolveAssetSource();
        $roomSource  = $this->resolveRoomSource();
        $kategoris   = $this->getSyncedCategories();

        $asets = collect();
        $nextRegister = '0001';

        if ($assetSource['table']) {
            $assetTbl  = $assetSource['table'];
            $assetCols = Schema::getColumnListing($assetTbl);
            $kodeCol   = $this->resolveAssetCodeColumn($assetTbl);

            $this->syncLegacyAssetCodes($assetTbl, $assetCols);
            $nextRegister = $this->getNextNomorRegister($assetTbl, $assetCols);

            $asets = DB::table($assetTbl)
                ->get()
                ->sort(function ($a, $b) use ($kodeCol) {
                    $cmpKode = strnatcasecmp((string) ($a->$kodeCol ?? ''), (string) ($b->$kodeCol ?? ''));
                    if ($cmpKode !== 0) {
                        return $cmpKode;
                    }
                    $regA = (string) ($a->nomor_register ?? $a->no_register ?? $a->id);
                    $regB = (string) ($b->nomor_register ?? $b->no_register ?? $b->id);
                    return strnatcasecmp($regA, $regB);
                })
                ->values();
        }

        $nextNoRegister = $nextRegister;

        $ruangans = Schema::hasTable($roomSource['table'])
            ? DB::table($roomSource['table'])->orderBy('kode_ruang', 'asc')->get()
            : collect();

        return view('Admin.aset', compact('asets', 'ruangans', 'kategoris', 'nextRegister', 'nextNoRegister'));
    }

    /**
     * Simpan Data Aset IT Baru dengan Kode BMD & Nomor Register Otomatis
     */
    public function storeAset(Request $request)
    {
        $assetSource = $this->resolveAssetSource();
        $table   = $assetSource['table'] ?? 'asets';
        $columns = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];

        $request->validate([
            'nama_aset' => ['required', 'string', 'max:150'],
            'kondisi'   => ['required', 'string', 'max:50'],
        ], [
            'nama_aset.required' => 'Nama perangkat IT wajib diisi.',
            'kondisi.required'   => 'Kondisi perangkat wajib dipilih.',
        ]);

        // Pastikan kategori tambahan tersedia di tabel kategoris jika ada foreign key constraint
        $katId   = $request->input('kategori_id');
        $katNama = (string) ($request->input('kategori') ?? '');
        if ($katId !== null && $katId !== '') {
            foreach (['kategoris', 'categories'] as $katTbl) {
                if (Schema::hasTable($katTbl)) {
                    $katRow = DB::table($katTbl)->where('id', $katId)->first();
                    if ($katRow) {
                        $katNama = $katNama !== '' ? $katNama : (string) ($katRow->nama_kategori ?? $katRow->nama ?? '');
                    } else {
                        $extraMap = [
                            3 => ['nama_kategori' => 'Perangkat Jaringan (Router / Switch / AP)', 'kode_barang' => '02.06.01.03'],
                            4 => ['nama_kategori' => 'Aksesoris & Perangkat Pendukung (Keyboard / Mouse)', 'kode_barang' => '02.06.01.04'],
                        ];
                        $katIdInt = (int) $katId;
                        if (isset($extraMap[$katIdInt])) {
                            $katNama = $katNama !== '' ? $katNama : $extraMap[$katIdInt]['nama_kategori'];
                            $katCols = Schema::getColumnListing($katTbl);
                            $insertKat = ['id' => $katIdInt];
                            if (in_array('nama_kategori', $katCols)) {
                                $insertKat['nama_kategori'] = $extraMap[$katIdInt]['nama_kategori'];
                            } elseif (in_array('nama', $katCols)) {
                                $insertKat['nama'] = $extraMap[$katIdInt]['nama_kategori'];
                            }
                            if (in_array('kode_barang', $katCols)) {
                                $insertKat['kode_barang'] = $extraMap[$katIdInt]['kode_barang'];
                            }
                            if (in_array('created_at', $katCols)) {
                                $insertKat['created_at'] = now();
                            }
                            if (in_array('updated_at', $katCols)) {
                                $insertKat['updated_at'] = now();
                            }
                            DB::table($katTbl)->insertOrIgnore($insertKat);
                        }
                    }
                    break;
                }
            }
        }

        // 1. Tentukan Kode Barang BMD otomatis berdasarkan Kategori yang dipilih
        $kodeInput = trim((string) (
            $request->input('kode_barang')
            ?? $request->input('kode_aset')
            ?? $request->input('kode')
            ?? ''
        ));

        if ($kodeInput === '' || str_starts_with(strtoupper($kodeInput), 'AST-')) {
            $kodeInput = $this->resolveBmdCodeFromCategory($katId, $katNama);
        } else {
            $kodeInput = strtoupper($kodeInput);
        }

        // 2. Tentukan Nomor Register otomatis (0001, 0002, dst.)
        $regInput = trim((string) (
            $request->input('nomor_register')
            ?? $request->input('no_register')
            ?? $request->input('register')
            ?? ''
        ));
        if ($regInput === '') {
            $regInput = $this->getNextNomorRegister($table, $columns);
        }

        $data = [];

        if (in_array('kode_barang', $columns)) {
            $data['kode_barang'] = $kodeInput;
        }
        if (in_array('kode_aset', $columns)) {
            $data['kode_aset'] = $kodeInput;
        }
        if (in_array('kode', $columns)) {
            $data['kode'] = $kodeInput;
        }

        if (in_array('nomor_register', $columns)) {
            $data['nomor_register'] = $regInput;
        } elseif (in_array('no_register', $columns)) {
            $data['no_register'] = $regInput;
        } elseif (in_array('register', $columns)) {
            $data['register'] = $regInput;
        }

        if (in_array('nama_aset', $columns)) {
            $data['nama_aset'] = trim($request->nama_aset);
        } elseif (in_array('nama', $columns)) {
            $data['nama'] = trim($request->nama_aset);
        } elseif (in_array('nama_barang', $columns)) {
            $data['nama_barang'] = trim($request->nama_aset);
        }

        if (in_array('kategori_id', $columns) && $request->filled('kategori_id')) {
            $data['kategori_id'] = $request->kategori_id;
        } elseif (in_array('kategori', $columns) && $request->filled('kategori')) {
            $data['kategori'] = trim($request->kategori);
        }

        $ruangInput = $request->input('ruangan_id') ?? $request->input('room_id');
        if (in_array('ruangan_id', $columns) && $ruangInput) {
            $data['ruangan_id'] = $ruangInput;
        } elseif (in_array('room_id', $columns) && $ruangInput) {
            $data['room_id'] = $ruangInput;
        }

        $merkInput = trim((string) (
            $request->input('merk_tipe')
            ?? $request->input('merk')
            ?? $request->input('merek')
            ?? $request->input('merk_type')
            ?? ''
        ));
        $merkNilai = $merkInput !== '' ? $merkInput : '-';
        if (in_array('merk_tipe', $columns)) {
            $data['merk_tipe'] = $merkNilai;
        } elseif (in_array('merk', $columns)) {
            $data['merk'] = $merkNilai;
        } elseif (in_array('merek', $columns)) {
            $data['merek'] = $merkNilai;
        } elseif (in_array('merk_type', $columns)) {
            $data['merk_type'] = $merkNilai;
        }

        if (in_array('spesifikasi', $columns)) {
            $data['spesifikasi'] = trim((string) ($request->input('spesifikasi') ?: '-'));
        }

        $tahunInput = $request->filled('tahun_perolehan') ? $request->tahun_perolehan : date('Y');
        if (in_array('tahun_perolehan', $columns)) {
            $data['tahun_perolehan'] = $tahunInput;
        } elseif (in_array('tahun', $columns)) {
            $data['tahun'] = $tahunInput;
        }

        $hargaClean = $request->filled('harga')
            ? preg_replace('/[^0-9]/', '', (string) $request->input('harga'))
            : '0';
        $hargaNilai = $hargaClean !== '' ? (int) $hargaClean : 0;

        if (in_array('harga', $columns)) {
            $data['harga'] = $hargaNilai;
        } elseif (in_array('nilai_perolehan', $columns)) {
            $data['nilai_perolehan'] = $hargaNilai;
        } elseif (in_array('harga_perolehan', $columns)) {
            $data['harga_perolehan'] = $hargaNilai;
        }

        if (in_array('sumber_dana', $columns)) {
            $data['sumber_dana'] = trim((string) ($request->input('sumber_dana') ?: 'APBD'));
        } elseif (in_array('asal_usul', $columns)) {
            $data['asal_usul'] = trim((string) ($request->input('asal_usul') ?: 'APBD'));
        }

        $kodeKondisi = $this->normalizeKondisi($request->kondisi);
        if (in_array('kondisi', $columns)) {
            $data['kondisi'] = $kodeKondisi;
        } elseif (in_array('condition', $columns)) {
            $data['condition'] = $kodeKondisi;
        }

        if (in_array('created_at', $columns)) {
            $data['created_at'] = now();
        }
        if (in_array('updated_at', $columns)) {
            $data['updated_at'] = now();
        }

        // Pengaman otomatis untuk kolom NOT NULL lainnya tanpa default value
        if (method_exists(Schema::class, 'getColumns')) {
            foreach (Schema::getColumns($table) as $colMeta) {
                $colName = $colMeta['name'] ?? null;
                if (!$colName || array_key_exists($colName, $data)) {
                    continue;
                }
                if (!empty($colMeta['auto_increment']) || $colName === 'id') {
                    continue;
                }
                if (($colMeta['nullable'] ?? true) === false && ($colMeta['default'] ?? null) === null) {
                    $typeName = strtolower((string) ($colMeta['type_name'] ?? ''));
                    if (in_array($typeName, ['int', 'integer', 'bigint', 'smallint', 'tinyint', 'mediumint', 'decimal', 'numeric', 'float', 'double'])) {
                        $data[$colName] = 0;
                    } elseif ($typeName === 'date') {
                        $data[$colName] = date('Y-m-d');
                    } elseif (in_array($typeName, ['datetime', 'timestamp'])) {
                        $data[$colName] = now();
                    } elseif ($typeName === 'year') {
                        $data[$colName] = date('Y');
                    } else {
                        $data[$colName] = '-';
                    }
                }
            }
        }

        DB::table($table)->insert($data);

        return back()->with(
            'success',
            "Perangkat IT \"{$request->nama_aset}\" berhasil ditambahkan (Kode Barang BMD: {$kodeInput} | No. Register: {$regInput})."
        );
    }

    /**
     * Hapus Data Aset IT (disarankan hanya untuk data salah input / duplikat)
     */
    public function destroyAset($id)
    {
        $assetSource = $this->resolveAssetSource();
        if (!$assetSource['table']) {
            return back()->with('error', 'Tabel aset tidak ditemukan.');
        }

        $table = $assetSource['table'];
        $aset  = DB::table($table)->where('id', $id)->first();

        if (!$aset) {
            return back()->with('error', 'Data perangkat IT tidak ditemukan.');
        }

        $namaAset = $aset->nama_aset ?? $aset->nama_barang ?? $aset->nama ?? 'Perangkat IT';

        foreach (['mutasis', 'laporan_kerusakans', 'maintenances'] as $relTable) {
            if (Schema::hasTable($relTable)) {
                $relCols = Schema::getColumnListing($relTable);
                foreach (['aset_id', 'asset_id'] as $fkCol) {
                    if (in_array($fkCol, $relCols)) {
                        DB::table($relTable)->where($fkCol, $id)->delete();
                    }
                }
            }
        }

        DB::table($table)->where('id', $id)->delete();

        return back()->with('success', "Data perangkat IT \"{$namaAset}\" berhasil dihapus.");
    }

    /**
     * 4. Halaman Mutasi Perangkat IT (/admin/mutasi)
     */
    public function mutasi()
    {
        $assetSource = $this->resolveAssetSource();
        $roomSource = $this->resolveRoomSource();

        $asets = collect();
        if ($assetSource['table']) {
            $assetTbl = $assetSource['table'];
            $kodeCol  = $this->resolveAssetCodeColumn($assetTbl);

            $asets = DB::table($assetTbl)
                ->get()
                ->sortBy($kodeCol, SORT_NATURAL | SORT_FLAG_CASE)
                ->values();
        }

        $ruangans = Schema::hasTable($roomSource['table'])
            ? DB::table($roomSource['table'])->orderBy('kode_ruang', 'asc')->get()
            : collect();

        $mutasis = Schema::hasTable('mutasis')
            ? DB::table('mutasis')->orderByDesc('created_at')->get()
            : collect();

        return view('Admin.mutasi', compact('asets', 'ruangans', 'mutasis'));
    }

    /**
     * Simpan Riwayat Mutasi & Perbarui Lokasi Ruangan Aset
     */
    public function storeMutasi(Request $request)
    {
        $request->validate([
            'aset_id'        => ['required'],
            'ke_ruangan_id'  => ['required'],
            'tanggal_mutasi' => ['required', 'date'],
            'keterangan'     => ['nullable', 'string', 'max:255'],
        ], [
            'aset_id.required'        => 'Silakan pilih perangkat IT yang akan dimutasi.',
            'ke_ruangan_id.required'  => 'Silakan pilih ruangan tujuan pemindahan.',
            'tanggal_mutasi.required' => 'Tanggal mutasi wajib diisi.',
        ]);

        $assetSource = $this->resolveAssetSource();
        $asetId = $request->input('aset_id') ?? $request->input('asset_id');
        $keRuangId = $request->input('ke_ruangan_id') ?? $request->input('ruangan_tujuan_id') ?? $request->input('room_id');

        $aset = $assetSource['table']
            ? DB::table($assetSource['table'])->where('id', $asetId)->first()
            : null;

        if (!$aset) {
            return back()->with('error', 'Data perangkat IT tidak ditemukan.');
        }

        $fkCol = $assetSource['fk'];
        $dariRuangId = ($fkCol && isset($aset->$fkCol)) ? $aset->$fkCol : $request->input('dari_ruangan_id');

        if ($dariRuangId && (string) $dariRuangId === (string) $keRuangId) {
            return back()->with('error', 'Ruangan tujuan tidak boleh sama dengan ruangan lokasi perangkat saat ini.');
        }

        if (Schema::hasTable('mutasis')) {
            $cols = Schema::getColumnListing('mutasis');
            $insertData = [];

            if (in_array('aset_id', $cols)) $insertData['aset_id'] = $asetId;
            if (in_array('asset_id', $cols)) $insertData['asset_id'] = $asetId;

            if (in_array('dari_ruangan_id', $cols)) $insertData['dari_ruangan_id'] = $dariRuangId;
            if (in_array('ruangan_asal_id', $cols)) $insertData['ruangan_asal_id'] = $dariRuangId;
            if (in_array('from_room_id', $cols)) $insertData['from_room_id'] = $dariRuangId;

            if (in_array('ke_ruangan_id', $cols)) $insertData['ke_ruangan_id'] = $keRuangId;
            if (in_array('ruangan_tujuan_id', $cols)) $insertData['ruangan_tujuan_id'] = $keRuangId;
            if (in_array('to_room_id', $cols)) $insertData['to_room_id'] = $keRuangId;

            if (in_array('tanggal_mutasi', $cols)) $insertData['tanggal_mutasi'] = $request->input('tanggal_mutasi');
            if (in_array('tanggal', $cols)) $insertData['tanggal'] = $request->input('tanggal_mutasi');

            $ket = trim((string) $request->input('keterangan', '')) ?: 'Mutasi operasional ruangan';
            if (in_array('keterangan', $cols)) $insertData['keterangan'] = $ket;
            if (in_array('alasan', $cols)) $insertData['alasan'] = $ket;

            if (in_array('user_id', $cols) && Auth::check()) $insertData['user_id'] = Auth::id();
            if (in_array('petugas_id', $cols) && Auth::check()) $insertData['petugas_id'] = Auth::id();

            if (in_array('created_at', $cols)) $insertData['created_at'] = now();
            if (in_array('updated_at', $cols)) $insertData['updated_at'] = now();

            DB::table('mutasis')->insert($insertData);
        }

        if ($assetSource['table'] && $fkCol) {
            $updateAsset = [$fkCol => $keRuangId];
            if (Schema::hasColumn($assetSource['table'], 'updated_at')) {
                $updateAsset['updated_at'] = now();
            }

            DB::table($assetSource['table'])
                ->where('id', $asetId)
                ->update($updateAsset);
        }

        $namaPerangkat = $aset->nama_aset ?? $aset->nama ?? 'Perangkat IT';
        return back()->with('success', "Mutasi perangkat \"{$namaPerangkat}\" berhasil diproses dan lokasi ruangan telah diperbarui.");
    }

    /**
     * 5. Halaman Maintenance / Perbaikan (/admin/maintenance)
     */
    public function maintenance()
    {
        $laporans = $this->fetchMaintenanceRecords();
        $maintenances = $laporans;

        return view('Admin.maintenance', compact('laporans', 'maintenances'));
    }

    /**
     * Perbarui Status Tiket Maintenance & Kondisi Perangkat
     */
    public function updateMaintenance(Request $request, $id)
    {
        $request->validate([
            'status'       => ['required', 'string', 'max:50'],
            'tindakan'     => ['nullable', 'string', 'max:500'],
            'kondisi_aset' => ['nullable', 'string', 'max:50'],
        ]);

        $maintTable = $this->resolveMaintenanceTable();
        $assetSource = $this->resolveAssetSource();

        if ($maintTable) {
            $cols = Schema::getColumnListing($maintTable);
            $laporan = DB::table($maintTable)->where('id', $id)->first();

            $updateData = [];
            if (in_array('status', $cols)) {
                $updateData['status'] = $request->input('status');
            }

            $tindakanText = trim((string) $request->input('tindakan', ''));
            if ($tindakanText !== '') {
                if (in_array('tindakan', $cols)) {
                    $updateData['tindakan'] = $tindakanText;
                } elseif (in_array('catatan_teknisi', $cols)) {
                    $updateData['catatan_teknisi'] = $tindakanText;
                } elseif (in_array('solusi', $cols)) {
                    $updateData['solusi'] = $tindakanText;
                } elseif (in_array('keterangan', $cols)) {
                    $updateData['keterangan'] = $tindakanText;
                }
            }

            if (in_array('updated_at', $cols)) {
                $updateData['updated_at'] = now();
            }

            if (!empty($updateData)) {
                DB::table($maintTable)->where('id', $id)->update($updateData);
            }

            if ($laporan && $request->filled('kondisi_aset') && $assetSource['table'] && $assetSource['kondisi']) {
                $asetId = $laporan->aset_id ?? $laporan->asset_id ?? null;
                if ($asetId) {
                    $kodeKondisi = $this->normalizeKondisi($request->input('kondisi_aset'));
                    $assetUpdate = [$assetSource['kondisi'] => $kodeKondisi];
                    if (Schema::hasColumn($assetSource['table'], 'updated_at')) {
                        $assetUpdate['updated_at'] = now();
                    }
                    DB::table($assetSource['table'])->where('id', $asetId)->update($assetUpdate);
                }
            }
        }

        return back()->with('success', 'Status tiket pemeliharaan berhasil diperbarui menjadi "' . $request->input('status') . '".');
    }

    /**
     * 6. Halaman Laporan BMD KIB B (/admin/laporan)
     */
    public function laporan()
    {
        $assetSource = $this->resolveAssetSource();
        $roomSource = $this->resolveRoomSource();
        $roomTbl = $roomSource['table'];
        $kategoris = $this->getSyncedCategories();

        $ruangans = Schema::hasTable($roomTbl)
            ? DB::table($roomTbl)->orderBy('kode_ruang', 'asc')->get()
            : collect();

        $asets = collect();
        if ($assetSource['table']) {
            $assetTbl  = $assetSource['table'];
            $assetCols = Schema::getColumnListing($assetTbl);
            $kodeCol   = $this->resolveAssetCodeColumn($assetTbl);

            $this->syncLegacyAssetCodes($assetTbl, $assetCols);

            $query = DB::table($assetTbl);
            $selects = ["{$assetTbl}.*"];

            if ($assetSource['fk'] && Schema::hasTable($roomTbl)) {
                $query->leftJoin($roomTbl, "{$assetTbl}.{$assetSource['fk']}", '=', "{$roomTbl}.id");

                if (Schema::hasColumn($roomTbl, 'nama_ruang')) {
                    $selects[] = "{$roomTbl}.nama_ruang as nama_ruang";
                } elseif (Schema::hasColumn($roomTbl, 'nama_ruangan')) {
                    $selects[] = "{$roomTbl}.nama_ruangan as nama_ruang";
                }

                if (Schema::hasColumn($roomTbl, 'kode_ruang')) {
                    $selects[] = "{$roomTbl}.kode_ruang as kode_ruang";
                }

                if (Schema::hasColumn($roomTbl, 'gedung')) {
                    $selects[] = "{$roomTbl}.gedung as gedung";
                }
            }

            if (in_array('kategori_id', $assetCols)) {
                foreach (['kategoris', 'categories'] as $katTbl) {
                    if (Schema::hasTable($katTbl)) {
                        $query->leftJoin($katTbl, "{$assetTbl}.kategori_id", '=', "{$katTbl}.id");
                        if (Schema::hasColumn($katTbl, 'nama_kategori')) {
                            $selects[] = "{$katTbl}.nama_kategori as nama_kategori";
                        } elseif (Schema::hasColumn($katTbl, 'nama')) {
                            $selects[] = "{$katTbl}.nama as nama_kategori";
                        }
                        break;
                    }
                }
            }

            $asets = $query->select($selects)->get()->map(function ($item) use ($kategoris) {
                $item->nama_ruang = $item->nama_ruang ?? '-';
                $item->kode_ruang = $item->kode_ruang ?? '';
                $item->gedung = $item->gedung ?? '-';

                if (empty($item->nama_kategori) && !empty($item->kategori_id)) {
                    $matchedKat = $kategoris->firstWhere('id', (int) $item->kategori_id);
                    if ($matchedKat) {
                        $item->nama_kategori = $matchedKat->nama_kategori;
                    }
                }

                $rawHarga = $item->harga ?? $item->nilai_perolehan ?? $item->harga_perolehan ?? 0;
                $cleanHarga = (int) preg_replace('/[^0-9]/', '', (string) $rawHarga);
                $item->harga_bersih = $cleanHarga;

                $rawKondisi = strtoupper(trim((string) ($item->kondisi ?? $item->condition ?? 'B')));
                if ($rawKondisi === 'RB' || str_contains($rawKondisi, 'BERAT')) {
                    $item->kode_kondisi = 'RB';
                } elseif ($rawKondisi === 'KB' || str_contains($rawKondisi, 'KURANG') || str_contains($rawKondisi, 'RINGAN')) {
                    $item->kode_kondisi = 'KB';
                } else {
                    $item->kode_kondisi = 'B';
                }

                return $item;
            })->sort(function ($a, $b) use ($kodeCol) {
                $cmpKode = strnatcasecmp((string) ($a->$kodeCol ?? ''), (string) ($b->$kodeCol ?? ''));
                if ($cmpKode !== 0) {
                    return $cmpKode;
                }
                $regA = (string) ($a->nomor_register ?? $a->no_register ?? $a->id);
                $regB = (string) ($b->nomor_register ?? $b->no_register ?? $b->id);
                return strnatcasecmp($regA, $regB);
            })->values();
        }

        return view('Admin.laporan', compact('asets', 'ruangans'));
    }

    /**
     * 7. Halaman Pengaturan Sistem & Manajemen Pengguna (/admin/pengaturan)
     */
    public function pengaturan()
    {
        $roomSource = $this->resolveRoomSource();
        $roomTbl = $roomSource['table'];

        $ruangans = Schema::hasTable($roomTbl)
            ? DB::table($roomTbl)->orderBy('kode_ruang', 'asc')->get()
            : collect();

        $users = collect();
        if (Schema::hasTable('users')) {
            $userCols = Schema::getColumnListing('users');
            $query = DB::table('users');
            $selects = ['users.*'];

            if (in_array('ruangan_id', $userCols) && Schema::hasTable($roomTbl)) {
                $query->leftJoin($roomTbl, 'users.ruangan_id', '=', "{$roomTbl}.id");
                if (Schema::hasColumn($roomTbl, 'nama_ruang')) {
                    $selects[] = "{$roomTbl}.nama_ruang as nama_ruang";
                }
            }

            $users = $query->select($selects)->orderBy('users.id', 'asc')->get();
        }

        return view('Admin.pengaturan', compact('users', 'ruangans'));
    }

    /**
     * Simpan Akun Pengguna Baru (Multi-Role)
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:120', 'unique:users,email'],
            'role'     => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required'     => 'Nama lengkap pengguna wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar pada akun lain.',
            'role.required'     => 'Peran akses (role) wajib dipilih.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $cols = Schema::getColumnListing('users');
        $roleVal = $request->role === 'kepala_ruangan' ? 'staf_ruangan' : $request->role;

        $data = [
            'name'     => trim($request->name),
            'email'    => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
        ];

        if (in_array('role', $cols)) {
            $data['role'] = $roleVal;
        }
        if (in_array('ruangan_id', $cols) && $request->filled('ruangan_id')) {
            $data['ruangan_id'] = $request->ruangan_id;
        }
        if (in_array('created_at', $cols)) {
            $data['created_at'] = now();
        }
        if (in_array('updated_at', $cols)) {
            $data['updated_at'] = now();
        }

        DB::table('users')->insert($data);

        return back()->with('success', 'Akun pengguna "' . $request->name . '" berhasil dibuat.');
    }

    /**
     * Perbarui Password Akun Admin IT yang Sedang Login
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();
        if (!$user || !Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini tidak sesuai.');
        }

        DB::table('users')->where('id', $user->id)->update([
            'password'   => Hash::make($request->password),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Password akun Anda berhasil diperbarui.');
    }
}