@extends('layouts.app')
@section('title', 'Konfirmasi Servis')
@section('header_title', 'Konfirmasi Perangkat Selesai Diperbaiki')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800">Perangkat yang Telah Selesai Ditangani Tim IT</h3>
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3">Perangkat</th>
                <th class="px-6 py-3">Tindakan Perbaikan IT</th>
                <th class="px-6 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($laporansSelesai as $s)
            <tr>
                <td class="px-6 py-3 font-medium">{{ $s->nama_aset }} ({{ $s->nomor_register }})</td>
                <td class="px-6 py-3">{{ $s->tindakan_it ?? 'Selesai diperbaiki oleh teknisi IT' }}</td>
                <td class="px-6 py-3"><span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Selesai</span></td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-6 py-4 text-center text-slate-500">Belum ada perangkat yang perlu dikonfirmasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection