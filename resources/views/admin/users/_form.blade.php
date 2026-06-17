<div>
    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
    <input name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required
           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
</div>
<div>
    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Username</label>
    <input name="username" type="text" value="{{ old('username', $user->username ?? '') }}" required
           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
</div>
<div>
    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Role</label>
    <select name="role" required
            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
        <option value="cs" @selected(old('role', $user->role ?? 'cs') === 'cs')>CS (Cleaning Service)</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
    </select>
</div>
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
            Password @if($user) <span class="font-normal text-slate-400">(kosongkan jika tetap)</span> @endif
        </label>
        <input name="password" type="password" {{ $user ? '' : 'required' }}
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
        <input name="password_confirmation" type="password" {{ $user ? '' : 'required' }}
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
    </div>
</div>
