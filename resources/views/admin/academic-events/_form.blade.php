@php
    $inputClass = 'mt-1.5 block min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-body-md text-on-surface transition placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'block text-label-lg text-on-surface';
    $errorClass = 'mt-1.5 text-body-sm text-error';
    $semesters = \App\Models\AcademicEvent::SEMESTERS;
    $categories = \App\Models\AcademicEvent::CATEGORIES;
@endphp

<form method="POST"
      action="{{ $item ? route('admin.kalender-akademik.update', $item) : route('admin.kalender-akademik.store') }}"
      enctype="multipart/form-data"
      class="flex flex-col gap-6 rounded-xl border border-outline-variant bg-surface p-4 sm:p-6">
    @csrf
    @if ($item)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="title" class="{{ $labelClass }}">Judul Kegiatan</label>
            <input type="text" id="title" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}">
            @error('title')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="academic_year" class="{{ $labelClass }}">Tahun Akademik</label>
            <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year', $item?->academic_year) }}" required class="{{ $inputClass }}" placeholder="Contoh: 2026/2027">
            <p class="mt-1.5 text-body-sm text-outline">Format YYYY/YYYY, tahun kedua harus satu tahun setelah tahun pertama.</p>
            @error('academic_year')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="semester" class="{{ $labelClass }}">Semester</label>
            <select id="semester" name="semester" required class="{{ $inputClass }}">
                @foreach ($semesters as $value => $label)
                    <option value="{{ $value }}" @selected(old('semester', $item?->semester) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('semester')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category" class="{{ $labelClass }}">Kategori</label>
            <select id="category" name="category" required class="{{ $inputClass }}">
                @foreach ($categories as $value => $category)
                    <option value="{{ $value }}" @selected(old('category', $item?->category) === $value)>{{ $category['label'] }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location" class="{{ $labelClass }}">Lokasi</label>
            <input type="text" id="location" name="location" value="{{ old('location', $item?->location) }}" class="{{ $inputClass }}" placeholder="Contoh: Sistem Informasi Akademik">
            @error('location')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="start_date" class="{{ $labelClass }}">Tanggal Mulai</label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $item?->start_date?->toDateString()) }}" required class="{{ $inputClass }}">
            @error('start_date')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="end_date" class="{{ $labelClass }}">Tanggal Selesai</label>
            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $item?->end_date?->toDateString()) }}" class="{{ $inputClass }}">
            <p class="mt-1.5 text-body-sm text-outline">Opsional. Tidak boleh lebih awal dari tanggal mulai.</p>
            @error('end_date')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="{{ $labelClass }}">Deskripsi</label>
            <textarea id="description" name="description" rows="4" class="{{ $inputClass }}">{{ old('description', $item?->description) }}</textarea>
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
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-28 w-44 rounded-lg border border-outline-variant object-cover">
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
                Terbitkan kegiatan kalender
            </label>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.kalender-akademik.index') }}"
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
