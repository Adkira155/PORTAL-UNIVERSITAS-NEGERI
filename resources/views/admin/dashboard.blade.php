@extends('layouts.admin')

@section('title', 'Dashboard Admin — Universitas Negeri')

@section('content')
    <div class="flex flex-col gap-1">
        <h1 class="font-display text-headline-md text-on-surface">Dashboard</h1>
        <p class="text-body-md text-on-surface-variant">Selamat datang, {{ auth()->user()->name }}. Ringkasan konten portal kampus.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as $stat)
            <div class="flex items-center gap-4 rounded-xl border border-outline-variant bg-surface p-5">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-container text-on-primary-container">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $stat['icon'] }}</span>
                </span>
                <div class="min-w-0">
                    <p class="text-body-sm text-on-surface-variant">{{ $stat['label'] }}</p>
                    <p class="font-display text-headline-md font-bold text-on-surface">{{ $stat['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection
