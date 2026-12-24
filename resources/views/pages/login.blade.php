@extends('layouts.public')

@section('title', 'Login Admin — Universitas Negeri')

@section('content')
    <section class="flex flex-1 items-center justify-center bg-surface-low px-4 py-12 lg:py-16">
        <div class="w-full max-w-md rounded-2xl border border-outline-variant bg-surface p-6 shadow-lg shadow-charcoal/5 sm:p-8">
            <div class="flex flex-col items-center gap-2 text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-on-primary">
                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">school</span>
                </span>
                <p class="font-display text-title-lg font-bold text-on-surface">Universitas Negeri</p>
                <h1 class="font-display text-headline-md text-on-surface">Login Admin</h1>
                <p class="text-body-md text-on-surface-variant">Masuk untuk mengelola konten portal kampus.</p>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-md border border-success/30 bg-success-container px-4 py-3 text-body-sm text-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="mt-6 flex flex-col gap-4" novalidate>
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-label-lg text-on-surface">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required autofocus
                           value="{{ old('email') }}"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           class="min-h-11 w-full rounded-md border bg-surface px-3 text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-error focus:border-error focus:ring-error/30' : 'border-outline-variant focus:border-primary focus:ring-primary/30' }}"
                           placeholder="nama@universitasnegeri.ac.id">
                    @error('email')
                        <p id="email-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-label-lg text-on-surface">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                           class="min-h-11 w-full rounded-md border bg-surface px-3 text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-error focus:border-error focus:ring-error/30' : 'border-outline-variant focus:border-primary focus:ring-primary/30' }}"
                           placeholder="Masukkan password">
                    @error('password')
                        <p id="password-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-primary px-5 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2">
                    Masuk
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center justify-center gap-1.5 text-label-lg text-primary hover:text-primary-hover">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
