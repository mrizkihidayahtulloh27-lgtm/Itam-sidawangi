@extends('layouts.app')
@section('title', 'Lapor Rusak')
@section('header_title', 'Form Pelaporan Kerusakan Perangkat IT')

@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
    <h3 class="font-semibold text-slate-800 mb-4">Buat Tiket Laporan Kerusakan ({{ $ruangan->nama_ruang ?? 'Ruangan' }})</h3>
    <form action="{{ route('ruangan.lapor.store') }}" method="POST" class="space-y-4 text-sm">
        @csrf
        <div>
            <label class="block font-medium text-slate-700 mb-1">Pilih Perangkat yang Bermasalah</label>
            <select name="aset_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @foreach($asetRuangan as $a)
                    <option value="{{ $a->id }}">{{ $a->nama_aset }} - {{ $a->merk_tipe }} (Reg: {{ $a->nomor_register }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Deskripsi Keluhan / Kerusakan</label>
            <textarea name="keluhan" rows="4" required placeholder="Jelaskan kendala perangkat (misal: PC tidak mau menyala, printer kertas macet)..." class="w-full px-3 py-2 border border-slate-300 rounded-lg"></textarea>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg">
            🚨 Kirim Laporan ke Tim IT
        </button>
    </form>
</div>
@endsection