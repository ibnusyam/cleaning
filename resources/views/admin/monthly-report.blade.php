@extends('layouts.app')
@section('title', 'Monthly Report')

@php
    $monthNames = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
@endphp

@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Rekap Bulanan</h2>
            <p class="mt-1 text-sm text-slate-500">Monitoring kebersihan per lokasi</p>
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="type" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
                <option value="">Semua Tipe</option>
                @foreach ($types as $t)
                    <option value="{{ $t->id }}" @selected($type == $t->id)>{{ $t->type_name }}</option>
                @endforeach
            </select>
            <select name="month" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
                @foreach ($monthNames as $num => $label)
                    <option value="{{ $num }}" @selected($month == $num)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="year" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
                @foreach ($years as $y)
                    <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="min-w-full border-collapse text-sm">
            <thead>
                <tr class="text-slate-500">
                    <th class="sticky left-0 z-10 bg-white px-3 py-3 text-left font-semibold">Lokasi</th>
                    @for ($d = 1; $d <= $daysInMonth; $d++)
                        <th class="w-8 px-1 py-3 text-center font-semibold">{{ $d }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse ($locations as $loc)
                    <tr class="border-t border-slate-100">
                        <td class="sticky left-0 z-10 max-w-[14rem] truncate bg-white px-3 py-3 text-slate-700" title="{{ $loc->location_name }}">
                            {{ $loc->location_name }}
                        </td>
                        @for ($d = 1; $d <= $daysInMonth; $d++)
                            <td class="px-1 py-3 text-center">
                                @if (!empty($grid[$loc->id][$d]))
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </span>
                                @else
                                    <span class="text-slate-300">·</span>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @empty
                    <tr><td colspan="{{ $daysInMonth + 1 }}" class="py-12 text-center text-slate-400">Tidak ada lokasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
