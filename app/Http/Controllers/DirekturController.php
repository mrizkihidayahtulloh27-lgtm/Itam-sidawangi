<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DirekturController extends Controller
{
    public function ringkasan()
    {
        $totalAset = DB::table('asets')->count();
        $asetBaik = DB::table('asets')->where('kondisi', 'B')->count();
        $asetKurangBaik = DB::table('asets')->where('kondisi', 'KB')->count();
        $asetRusakBerat = DB::table('asets')->where('kondisi', 'RB')->count();
        $persenLayak = $totalAset > 0 ? round(($asetBaik / $totalAset) * 100, 1) : 0;

        return view('direktur.ringkasan', compact('totalAset', 'asetBaik', 'asetKurangBaik', 'asetRusakBerat', 'persenLayak'));
    }

    public function sebaran()
    {
        $sebaranRuang = DB::table('ruangans')
            ->leftJoin('asets', 'ruangans.id', '=', 'asets.ruangan_id')
            ->select('ruangans.kode_ruang', 'ruangans.nama_ruang', 'ruangans.gedung', DB::raw('count(asets.id) as jumlah_aset'))
            ->groupBy('ruangans.id', 'ruangans.kode_ruang', 'ruangans.nama_ruang', 'ruangans.gedung')
            ->get();

        return view('direktur.sebaran', compact('sebaranRuang'));
    }

    public function laporan()
    {
        $laporans = DB::table('laporan_kerusakans')
            ->join('asets', 'laporan_kerusakans.aset_id', '=', 'asets.id')
            ->join('ruangans', 'laporan_kerusakans.ruangan_id', '=', 'ruangans.id')
            ->select('laporan_kerusakans.*', 'asets.nama_aset', 'ruangans.nama_ruang')
            ->orderByDesc('laporan_kerusakans.created_at')
            ->get();

        return view('direktur.laporan', compact('laporans'));
    }

    public function ekspor()
    {
        $asets = DB::table('asets')
            ->leftJoin('ruangans', 'asets.ruangan_id', '=', 'ruangans.id')
            ->select('asets.*', 'ruangans.nama_ruang')
            ->get();

        return view('direktur.ekspor', compact('asets'));
    }
}