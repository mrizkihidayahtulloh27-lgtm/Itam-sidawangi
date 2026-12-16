@extends('layouts.app')
@section('title', 'Riwayatku')
@section('header_title', 'Riwayat Laporan Kerusakan Ruangan')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3">Perangkat</th>
                <th class="px-6 py-3">Keluhan</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Catatan Teknisi IT</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($riwayatLaporan as $r)
            <tr>
                <td class="px-6 py-3 font-medium">{{ $r->nama_aset }}</td>
                <td class="px-6 py-3">{{ $r->keluhan }}</td>
                <td class="px-6 py-3">
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $r->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $r->status }}
                    </span>
                </td>
                <td class="px-6 py-3 text-slate-500">{{ $r->tindakan_it ?? 'Menunggu pengecekan IT' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-4 text-center text-slate-500">Belum ada riwayat laporan dari ruangan Anda.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection