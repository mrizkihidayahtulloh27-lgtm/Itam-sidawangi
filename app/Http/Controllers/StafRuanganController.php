<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StafRuanganController extends Controller
{
    public function beranda()
    {
        $ruanganId = Auth::user()->ruangan_id;
        $ruangan = DB::table('ruangans')->where('id', $ruanganId)->first();
        $asetRuangan = DB::table('asets')->where('ruangan_id', $ruanganId)->get();

        return view('ruangan.beranda', compact('ruangan', 'asetRuangan'));
    }

    public function konfirmasi()
    {
        $ruanganId = Auth::user()->ruangan_id;
        $laporansSelesai = DB::table('laporan_kerusakans')
            ->join('asets', 'laporan_kerusakans.aset_id', '=', 'asets.id')
            ->where('laporan_kerusakans.ruangan_id', $ruanganId)
            ->where('laporan_kerusakans.status', 'Selesai')
            ->select('laporan_kerusakans.*', 'asets.nama_aset', 'asets.nomor_register')
            ->get();

        return view('ruangan.konfirmasi', compact('laporansSelesai'));
    }

    public function lapor()
    {
        $ruanganId = Auth::user()->ruangan_id;
        $ruangan = DB::table('ruangans')->where('id', $ruanganId)->first();
        $asetRuangan = DB::table('asets')->where('ruangan_id', $ruanganId)->get();

        return view('ruangan.lapor', compact('ruangan', 'asetRuangan'));
    }

    public function storeLapor(Request $request)
    {
        $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'keluhan' => 'required|min:5',
        ]);

        DB::table('laporan_kerusakans')->insert([
            'aset_id' => $request->aset_id,
            'ruangan_id' => Auth::user()->ruangan_id,
            'pelapor_id' => Auth::id(),
            'keluhan' => $request->keluhan,
            'status' => 'Menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('ruangan.riwayat')->with('success', 'Laporan kerusakan berhasil dikirim ke tim IT.');
    }

    public function riwayat()
    {
        $ruanganId = Auth::user()->ruangan_id;
        $riwayatLaporan = DB::table('laporan_kerusakans')
            ->join('asets', 'laporan_kerusakans.aset_id', '=', 'asets.id')
            ->where('laporan_kerusakans.ruangan_id', $ruanganId)
            ->select('laporan_kerusakans.*', 'asets.nama_aset')
            ->orderByDesc('laporan_kerusakans.created_at')
            ->get();

        return view('ruangan.riwayat', compact('riwayatLaporan'));
    }
}