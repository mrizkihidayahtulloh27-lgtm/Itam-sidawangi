@extends('layouts.app')
@section('title', 'Beranda Ruangan')
@section('header_title', 'Inventaris Perangkat: ' . ($ruangan->nama_ruang ?? 'Unit Ruangan'))

@section('content')
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="font-semibold text-slate-800">Daftar Perangkat IT di {{ $ruangan->nama_ruang ?? 'Ruangan Anda' }}</h3>
        <p class="text-sm text-slate-500">Klik tombol di samping apabila ada perangkat yang mengalami kendala.</p>
    </div>
    <a href="{{ route('ruangan.lapor') }}" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
        🚨 Lapor Kerusakan
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3">No. Register</th>
                <th class="px-6 py-3">Nama Perangkat</th>
                <th class="px-6 py-3">Merk / Tipe</th>
                <th class="px-6 py-3">Kondisi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($asetRuangan as $a)
            <tr>
                <td class="px-6 py-3 font-mono">{{ $a->nomor_register }}</td>
                <td class="px-6 py-3 font-medium">{{ $a->nama_aset }}</td>
                <td class="px-6 py-3 text-slate-500">{{ $a->merk_tipe }}</td>
                <td class="px-6 py-3 font-semibold">{{ $a->kondisi }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-4 text-center text-slate-500">Belum ada perangkat terdata di ruangan ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection