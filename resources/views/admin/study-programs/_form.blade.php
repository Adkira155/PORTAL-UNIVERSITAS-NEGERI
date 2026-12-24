@php
    $inputClass = 'mt-1.5 block min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-body-md text-on-surface transition placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'block text-label-lg text-on-surface';
    $errorClass = 'mt-1.5 text-body-sm text-error';
@endphp

<form method="POST"
      action="{{ $item ? route('admin.program-studi.update', $item) : route('admin.program-studi.store') }}"
      enctype="multipart/form-data"
      class="flex flex-col gap-6 rounded-xl border border-outline-variant bg-surface p-4 sm:p-6">
    @csrf
    @if ($item)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="name" class="{{ $labelClass }}">Nama Program Studi</label>
            <input type="text" id="name" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}">
            @error('name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="degree" class="{{ $labelClass }}">Jenjang</label>
            <input type="text" id="degree" name="degree" value="{{ old('degree', $item?->degree) }}" class="{{ $inputClass }}" placeholder="Contoh: S1">
            @error('degree')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="faculty" class="{{ $labelClass }}">Fakultas</label>
            <input type="text" id="faculty" name="faculty" value="{{ old('faculty', $item?->faculty) }}" class="{{ $inputClass }}" placeholder="Contoh: Fakultas Ilmu Komputer">
            @error('faculty')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="{{ $labelClass }}">Deskripsi</label>
            <textarea id="description" name="description" rows="6" class="{{ $inputClass }}">{{ old('description', $item?->description) }}</textarea>
            @error('description')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="image" class="{{ $labelClass }}">Gambar</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
            <p class="mt-1.5 text-body-sm text-outline">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
            @error('image')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror

            @if ($item?->image_url)
                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-28 w-44 rounded-lg border border-outline-variant object-cover">
                    <label class="inline-flex min-h-11 items-center gap-2 text-body-md text-on-surface">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary/40" @checked(old('remove_image'))>
                        Hapus gambar saat ini
                    </label>
                </div>
            @endif
        </div>

        <div class="md:col-span-2">
            <input type="hidden" name="is_published" value="0">
            <label class="inline-flex min-h-11 items-center gap-2 text-body-md text-on-surface">
                <input type="checkbox" name="is_published" value="1" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary/40" @checked(old('is_published', $item?->is_published ?? false))>
                Terbitkan program studi
            </label>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.program-studi.index') }}"
           class="inline-flex min-h-11 items-center justify-center rounded-md border border-outline-variant bg-surface px-4 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary px-4 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
            {{ $item ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
    </div>
</form>
