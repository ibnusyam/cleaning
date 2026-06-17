@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
<div class="mx-auto max-w-xl rounded-2xl bg-white p-6 shadow-sm sm:p-8">
    <h2 class="text-2xl font-bold text-slate-900">Edit User</h2>
    <hr class="my-6 border-slate-200">

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
        @csrf @method('PUT')
        @include('admin.users._form', ['user' => $user])
        <div class="flex gap-3 pt-2">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Update</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
        </div>
    </form>
</div>
@endsection
