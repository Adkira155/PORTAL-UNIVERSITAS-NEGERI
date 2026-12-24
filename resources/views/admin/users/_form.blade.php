@php
    $inputClass = 'mt-1.5 block min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-body-md text-on-surface transition placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'block text-label-lg text-on-surface';
    $errorClass = 'mt-1.5 text-body-sm text-error';
    $currentRole = old('role', $item?->role ?? 'editor');
@endphp

<form method="POST"
      action="{{ $item ? route('admin.users.update', $item) : route('admin.users.store') }}"
      class="flex flex-col gap-6 rounded-xl border border-outline-variant bg-surface p-4 sm:p-6">
    @csrf
    @if ($item)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="{{ $labelClass }}">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}">
            @error('name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="{{ $labelClass }}">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $item?->email) }}" required class="{{ $inputClass }}">
            @error('email')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role" class="{{ $labelClass }}">Peran</label>
            <select id="role" name="role" required class="{{ $inputClass }}">
                <option value="editor" @selected($currentRole === 'editor')>Editor</option>
                <option value="admin" @selected($currentRole === 'admin')>Admin</option>
            </select>
            @error('role')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="{{ $labelClass }}">Password</label>
            <input type="password" id="password" name="password" class="{{ $inputClass }}" autocomplete="new-password" @required(! $item)>
            <p class="mt-1.5 text-body-sm text-outline">
                {{ $item ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}
            </p>
            @error('password')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="{{ $inputClass }}" autocomplete="new-password" @required(! $item)>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.users.index') }}"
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
