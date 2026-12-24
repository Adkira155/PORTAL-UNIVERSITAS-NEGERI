@extends('layouts.admin')

@section('title', ($title ?? 'Modul Admin').' — Universitas Negeri')

@section('content')
    <div class="flex flex-col gap-1">
        <h1 class="font-display text-headline-md text-on-surface">{{ $title ?? 'Modul Admin' }}</h1>
        <p class="text-body-md text-on-surface-variant">{{ $description ?? '' }}</p>
    </div>

    <div class="rounded-xl border border-dashed border-outline-variant bg-surface p-8 text-center">
        <span class="material-symbols-outlined text-[32px] text-outline" aria-hidden="true">construction</span>
        <p class="mt-2 text-body-md text-on-surface-variant">Modul ini akan tersedia pada tahap pengembangan berikutnya.</p>
    </div>
@endsection
