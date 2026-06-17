<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Kebersihan Harian · Gracia Pharmindo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 text-slate-800 antialiased">
<div class="mx-auto max-w-3xl px-4 py-8">
    {{-- Top bar --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="text-lg font-bold text-slate-900">Gracia<span class="text-indigo-600">Pharmindo</span></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Sign Out</button>
        </form>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-2xl font-bold text-slate-900">Log Kebersihan Harian</h2>
        <p class="mt-1 text-sm text-slate-500">Silakan isi formulir di bawah ini dengan lengkap.</p>
        <hr class="my-6 border-slate-200">

        <form method="POST" action="{{ route('cs.logs.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Cleaner</label>
                    <input name="cleaner_name" type="text" value="{{ old('cleaner_name', $cleanerName) }}" required
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Tipe Lokasi <span class="text-red-500">*</span></label>
                    <select id="location_type_id" name="location_type_id" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">Pilih Tipe</option>
                        @foreach ($locationTypes as $type)
                            <option value="{{ $type->id }}" @selected(old('location_type_id') == $type->id)>{{ $type->type_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Lokasi Detail <span class="text-red-500">*</span></label>
                <select id="location_id" name="location_id" required disabled
                        class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    <option value="">Pilih Tipe Lokasi Terlebih Dahulu</option>
                </select>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Waktu Mulai <span class="text-red-500">*</span></label>
                    <input name="start_time" type="time" value="{{ old('start_time') }}" required
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Waktu Selesai <span class="text-red-500">*</span></label>
                    <input name="end_time" type="time" value="{{ old('end_time') }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                @foreach (['before' => 'Foto Sebelum', 'after' => 'Foto Sesudah'] as $key => $label)
                    @php $required = $key === 'before'; @endphp
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
                        </label>
                        <input type="file" name="image_{{ $key }}" id="image_{{ $key }}" accept="image/*" class="hidden"
                               data-preview="preview_{{ $key }}" data-name="name_{{ $key }}" @if($required) required @endif>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" data-trigger="image_{{ $key }}" data-capture="environment"
                                    class="flex flex-col items-center gap-1 rounded-lg border-2 border-indigo-200 bg-indigo-50 px-4 py-4 text-sm font-medium text-indigo-700 hover:bg-indigo-100">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                                Kamera
                            </button>
                            <button type="button" data-trigger="image_{{ $key }}"
                                    class="flex flex-col items-center gap-1 rounded-lg border-2 border-slate-200 bg-white px-4 py-4 text-sm font-medium text-slate-600 hover:bg-slate-50">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                Galeri
                            </button>
                        </div>
                        <div class="mt-2 flex items-center gap-3">
                            <img id="preview_{{ $key }}" class="hidden h-14 w-14 rounded-lg border border-slate-200 object-cover" alt="">
                            <p id="name_{{ $key }}" class="text-xs italic text-slate-400">Belum ada foto diambil</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan</label>
                <textarea name="notes" rows="3" placeholder="Tambahkan catatan penting..."
                          class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('notes') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Submit Log Kebersihan
            </button>
        </form>
    </div>
</div>

<script>
    const byTypeUrl = "{{ url('/cs/location-types') }}";
    const oldLocation = "{{ old('location_id') }}";
    const typeSelect = document.getElementById('location_type_id');
    const locationSelect = document.getElementById('location_id');

    async function loadLocations(typeId, preselect) {
        locationSelect.innerHTML = '<option value="">Memuat...</option>';
        locationSelect.disabled = true;
        if (!typeId) {
            locationSelect.innerHTML = '<option value="">Pilih Tipe Lokasi Terlebih Dahulu</option>';
            return;
        }
        try {
            const res = await fetch(`${byTypeUrl}/${typeId}/locations`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            locationSelect.innerHTML = '<option value="">Pilih Lokasi</option>';
            data.forEach(loc => {
                const opt = document.createElement('option');
                opt.value = loc.id;
                opt.textContent = loc.location_name;
                if (String(loc.id) === String(preselect)) opt.selected = true;
                locationSelect.appendChild(opt);
            });
            locationSelect.disabled = false;
            locationSelect.classList.remove('bg-slate-50');
        } catch (e) {
            locationSelect.innerHTML = '<option value="">Gagal memuat lokasi</option>';
        }
    }

    typeSelect.addEventListener('change', () => loadLocations(typeSelect.value, null));
    if (typeSelect.value) loadLocations(typeSelect.value, oldLocation);

    // Camera / gallery triggers
    document.querySelectorAll('[data-trigger]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.trigger);
            if (btn.dataset.capture) {
                input.setAttribute('capture', btn.dataset.capture);
            } else {
                input.removeAttribute('capture');
            }
            input.click();
        });
    });

    // Previews
    document.querySelectorAll('input[type=file]').forEach(input => {
        input.addEventListener('change', () => {
            const file = input.files[0];
            const preview = document.getElementById(input.dataset.preview);
            const nameEl = document.getElementById(input.dataset.name);
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                nameEl.textContent = file.name;
                nameEl.classList.remove('italic', 'text-slate-400');
                nameEl.classList.add('text-slate-600');
            }
        });
    });
</script>
</body>
</html>
