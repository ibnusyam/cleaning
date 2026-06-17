@extends('layouts.app')
@section('title', 'Cleaning Logs')

@php
    $monthNames = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
@endphp

@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Log Kebersihan</h2>
            <p class="mt-1 text-sm text-slate-500">Total Data: {{ number_format($total) }}</p>
        </div>
        <a href="{{ route('admin.cleaning-logs') }}"
           class="self-start rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
            Reset Filter
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <input name="cleaner" value="{{ $filters['cleaner'] }}" placeholder="Cari Nama Cleaner..." oninput="clearTimeout(window._t);window._t=setTimeout(()=>this.form.submit(),500)"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
        <select name="month" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
            <option value="">Semua Bulan</option>
            @foreach ($monthNames as $num => $label)
                <option value="{{ $num }}" @selected($filters['month'] == $num)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="year" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
            <option value="">Semua Tahun</option>
            @foreach ($years as $y)
                <option value="{{ $y }}" @selected($filters['year'] == $y)>{{ $y }}</option>
            @endforeach
        </select>
        <select name="type" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
            <option value="">Semua Tipe</option>
            @foreach ($types as $type)
                <option value="{{ $type->id }}" @selected($filters['type'] == $type->id)>{{ $type->type_name }}</option>
            @endforeach
        </select>
        <select name="location" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
            <option value="">Semua Lokasi</option>
            @foreach ($locations as $loc)
                <option value="{{ $loc->id }}" @selected($filters['location'] == $loc->id)>{{ $loc->location_name }}</option>
            @endforeach
        </select>
    </form>

    {{-- Table --}}
    <div class="mt-6 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-3 py-3 font-semibold">Tanggal</th>
                    <th class="px-3 py-3 font-semibold">Cleaner</th>
                    <th class="px-3 py-3 font-semibold">Tipe Lokasi</th>
                    <th class="px-3 py-3 font-semibold">Lokasi Detail</th>
                    <th class="px-3 py-3 font-semibold">Mulai</th>
                    <th class="px-3 py-3 font-semibold">Selesai</th>
                    <th class="px-3 py-3 font-semibold">Durasi</th>
                    <th class="px-3 py-3 text-center font-semibold">Sebelum</th>
                    <th class="px-3 py-3 text-center font-semibold">Sesudah</th>
                    <th class="px-3 py-3 font-semibold">Catatan</th>
                    <th class="px-3 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr class="border-b border-slate-100 align-middle hover:bg-slate-50">
                        <td class="whitespace-nowrap px-3 py-4 text-slate-700">{{ $log->start_time->translatedFormat('d M Y') }}</td>
                        <td class="px-3 py-4 capitalize text-slate-700">{{ $log->cleaner_name }}</td>
                        <td class="px-3 py-4">
                            <span class="inline-block rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                {{ $log->locationType?->type_name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-3 py-4 text-slate-700">{{ $log->location?->location_name ?? '-' }}</td>
                        <td class="px-3 py-4 text-indigo-600">{{ $log->start_time->format('H.i') }}</td>
                        <td class="px-3 py-4 text-indigo-600">{{ $log->end_time?->format('H.i') ?? '-' }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-slate-700">{{ $log->duration_label }}</td>
                        <td class="px-3 py-4 text-center">
                            @if ($log->image_before_path)
                                <a href="{{ Storage::url($log->image_before_path) }}" target="_blank">
                                    <img src="{{ Storage::url($log->image_before_path) }}" class="mx-auto h-12 w-12 rounded object-cover" alt="before">
                                </a>
                            @else <span class="text-slate-300">-</span> @endif
                        </td>
                        <td class="px-3 py-4 text-center">
                            @if ($log->image_after_path)
                                <a href="{{ Storage::url($log->image_after_path) }}" target="_blank">
                                    <img src="{{ Storage::url($log->image_after_path) }}" class="mx-auto h-12 w-12 rounded object-cover" alt="after">
                                </a>
                            @else <span class="text-slate-300">-</span> @endif
                        </td>
                        <td class="max-w-xs px-3 py-4 text-slate-500">{{ $log->notes ?: '-' }}</td>
                        <td class="px-3 py-4 text-right">
                            <form method="POST" action="{{ route('admin.cleaning-logs.destroy', $log) }}"
                                  onsubmit="return confirm('Hapus log {{ $log->cleaner_name }} - {{ $log->location?->location_name }} ({{ $log->start_time->translatedFormat('d M Y') }})?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="py-12 text-center text-slate-400">Tidak ada data yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $logs->links() }}
    </div>
</div>
@endsection
