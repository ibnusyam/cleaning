@extends('layouts.app')
@section('title', 'Kelola User')

@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Kelola User</h2>
            <p class="mt-1 text-sm text-slate-500">Total: {{ $users->total() }} akun</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Tambah User
        </a>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-3 py-3 font-semibold">Nama</th>
                    <th class="px-3 py-3 font-semibold">Username</th>
                    <th class="px-3 py-3 font-semibold">Role</th>
                    <th class="px-3 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b border-slate-100 hover:bg-slate-50">
                        <td class="px-3 py-4 font-medium text-slate-800">{{ $user->name }}</td>
                        <td class="px-3 py-4 text-slate-600">{{ $user->username }}</td>
                        <td class="px-3 py-4">
                            <span class="inline-block rounded-full px-2.5 py-1 text-xs font-medium
                                {{ $user->isAdmin() ? 'bg-amber-50 text-amber-700' : 'bg-sky-50 text-sky-700' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td class="px-3 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-12 text-center text-slate-400">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection
