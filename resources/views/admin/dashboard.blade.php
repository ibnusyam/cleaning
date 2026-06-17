@extends('layouts.app')
@section('title', 'Dashboard')

@php
    $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    function fmtDuration($mins) {
        if (!$mins) return '-';
        $h = intdiv($mins, 60); $m = $mins % 60;
        if ($h && $m) return "{$h}j {$m}m";
        if ($h) return "{$h}j";
        return "{$m}m";
    }
@endphp

@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-2xl font-bold text-slate-900">Performa Tim Kebersihan {{ $year }}</h2>
        <form method="GET" class="flex items-center gap-2">
            <select name="year" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
                @foreach ($years as $y)
                    <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <hr class="my-6 border-slate-200">

    @if ($cleaners->isEmpty())
        <p class="py-12 text-center text-slate-400">Belum ada data untuk tahun ini.</p>
    @else
        {{-- Jumlah Log --}}
        <h3 class="mb-3 text-lg font-bold text-slate-800">Jumlah Log</h3>
        <div class="mb-10 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-slate-500">
                        <th class="py-3 pr-4 font-semibold">Nama</th>
                        @foreach ($months as $m)<th class="px-3 py-3 text-center font-semibold">{{ $m }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cleaners as $name)
                        <tr class="border-b border-slate-100">
                            <td class="py-3 pr-4 font-semibold capitalize text-slate-800">{{ $name }}</td>
                            @for ($mo = 1; $mo <= 12; $mo++)
                                <td class="px-3 py-3 text-center {{ ($countGrid[$name][$mo] ?? 0) ? 'text-indigo-600' : 'text-slate-300' }}">
                                    {{ ($countGrid[$name][$mo] ?? 0) ?: '' }}
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Total Waktu Kerja --}}
        <h3 class="mb-3 text-lg font-bold text-slate-800">Total Waktu Kerja</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-slate-500">
                        <th class="py-3 pr-4 font-semibold">Nama</th>
                        @foreach ($months as $m)<th class="px-3 py-3 text-center font-semibold">{{ $m }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cleaners as $name)
                        <tr class="border-b border-slate-100">
                            <td class="py-3 pr-4 font-semibold capitalize text-slate-800">{{ $name }}</td>
                            @for ($mo = 1; $mo <= 12; $mo++)
                                @php $mins = $minutesGrid[$name][$mo] ?? 0; @endphp
                                <td class="px-3 py-3 text-center {{ $mins ? 'text-slate-700' : 'text-slate-300' }}">
                                    {{ $mins ? fmtDuration($mins) : '' }}
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
