<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengurusBmdController extends Controller
{
    public function beranda()
    {
        $baik = DB::table('asets')->where('kondisi', 'B')->count();
        $kurangBaik = DB::table('asets')->where('kondisi', 'KB')->count();
        $rusakBerat = DB::table('asets')->where('kondisi', 'RB')->count();
        $totalAset = DB::table('asets')->count();

        return view('bmd.beranda', compact('baik', 'kurangBaik', 'rusakBerat', 'totalAset'));
    }

    public function master()
    {
        $kategoris = DB::table('kategoris')->get();
        return view('bmd.master', compact('kategoris'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'kode_bmd' => 'required',
            'nama_kategori' => 'required',
        ]);

        DB::table('kategoris')->insert([
            'kode_bmd' => $request->kode_bmd,
            'nama_kategori' => $request->nama_kategori,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kategori klasifikasi BMD KIB B berhasil ditambahkan.');
    }

    public function label()
    {
        $asets = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->select('asets.*', 'ruangans.nama_ruang')
            ->get();

        return view('bmd.label', compact('asets'));
    }

    public function pengadaan()
    {
        $asets = DB::table('asets')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->select('asets.*', 'kategoris.nama_kategori')
            ->orderByDesc('tahun_perolehan')
            ->get();

        return view('bmd.pengadaan', compact('asets'));
    }

    public function laporan()
    {
        $asets = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->leftJoin('kategoris', 'asets.kategori_id', '=', 'kategoris.id')
            ->select('asets.*', 'ruangans.nama_ruang', 'kategoris.nama_kategori')
            ->get();

        return view('bmd.laporan', compact('asets'));
    }
}