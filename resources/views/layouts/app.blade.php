<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Gracia Pharmindo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-100 text-slate-800 antialiased">
<div class="flex min-h-full">
    {{-- Sidebar --}}
    <aside class="hidden w-64 flex-col border-r border-slate-200 bg-white lg:flex">
        <div class="flex h-16 items-center px-6 text-xl font-bold text-slate-900">
            Gracia<span class="text-indigo-600">Pharmindo</span>
        </div>
        <nav class="flex-1 space-y-1 px-3 py-4">
            <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Human Resource</p>
            @php
                $nav = [
                    ['admin.dashboard', 'Dashboard'],
                    ['admin.monthly-report', 'Monthly Report'],
                    ['admin.cleaning-logs', 'Cleaning Logs'],
                    ['admin.users.index', 'Kelola User'],
                ];
            @endphp
            @foreach ($nav as [$route, $label])
                @php $active = request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route)); @endphp
                <a href="{{ route($route) }}"
                   class="flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition
                          {{ $active ? 'bg-slate-900 text-white shadow' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="border-t border-slate-200 p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-lg bg-red-600 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex flex-1 flex-col">
        <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
            <h1 class="text-lg font-semibold text-slate-700">
                Dashboard <span class="text-indigo-600">HRD</span>
            </h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-600">{{ auth()->user()->username }}</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
        </header>

        {{-- Mobile nav --}}
        <div class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 lg:hidden">
            @foreach ($nav as [$route, $label])
                <a href="{{ route($route) }}"
                   class="whitespace-nowrap rounded-lg px-3 py-1.5 text-sm {{ request()->routeIs($route) ? 'bg-slate-900 text-white' : 'text-slate-600' }}">
                    {{ $label }}
                </a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="whitespace-nowrap rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white">Sign Out</button>
            </form>
        </div>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white px-6 py-4 text-center text-sm text-slate-500">
            © {{ date('Y') }} <span class="font-semibold text-indigo-600">Gracia Pharmindo</span>. All rights reserved.
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
