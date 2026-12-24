@extends('layouts.public')

@section('title', $announcement->title.' — Universitas Negeri')

@section('content')
    <article class="bg-surface">
        <div class="mx-auto w-full max-w-4xl px-4 py-10 lg:px-6 lg:py-14">
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex flex-wrap items-center gap-1 text-body-sm text-outline">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md px-2 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li><a href="{{ route('pengumuman.index') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md px-2 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">Pengumuman</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="min-w-0 max-w-full break-words text-on-surface-variant">{{ $announcement->title }}</li>
                </ol>
            </nav>

            <header class="flex flex-col gap-4">
                @if ($announcement->category)
                    <span class="inline-flex w-fit items-center rounded-full bg-primary-container px-3 py-1 font-mono text-mono-sm text-on-primary-container">{{ $announcement->category }}</span>
                @endif

                <h1 class="font-display text-display-lg-mobile text-on-surface text-balance lg:text-display-lg">{{ $announcement->title }}</h1>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-body-md text-outline">
                    @if ($announcement->published_at)
                        <span class="inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_today</span>
                            <time>{{ $announcement->published_at->locale('id')->translatedFormat('j F Y') }}</time>
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">campaign</span>
                        Pengumuman Resmi
                    </span>
                </div>
            </header>

            @if ($announcement->image_url)
                <div class="mt-8 overflow-hidden rounded-2xl border border-outline-variant bg-surface-low">
                    <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}" class="aspect-[16/9] w-full object-cover">
                </div>
            @endif

            <div class="mt-8 flex flex-col gap-5 border-t border-outline-variant pt-8">
                @php
                    $paragraphs = preg_split('/\R{2,}/', trim((string) $announcement->content)) ?: [];
                @endphp
                @foreach ($paragraphs as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p class="text-body-lg text-on-surface-variant">{!! nl2br(e(trim($paragraph))) !!}</p>
                    @endif
                @endforeach
            </div>

            <div class="mt-10 border-t border-outline-variant pt-6">
                <a href="{{ route('pengumuman.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-outline-variant bg-surface px-4 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar Pengumuman
                </a>
            </div>
        </div>
    </article>
@endsection
