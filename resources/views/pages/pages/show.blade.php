@extends('layouts.public')

@section('title', $page->title.' — Universitas Negeri')

@section('content')
    <article class="bg-surface">
        <div class="mx-auto w-full max-w-4xl px-4 py-10 lg:px-6 lg:py-14">
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex flex-wrap items-center gap-1 text-body-sm text-outline">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md px-2 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="min-w-0 max-w-full break-words text-on-surface-variant">{{ $page->title }}</li>
                </ol>
            </nav>

            <header class="flex flex-col gap-3">
                <h1 class="font-display text-display-lg-mobile text-on-surface text-balance lg:text-display-lg">{{ $page->title }}</h1>
                <p class="text-body-sm text-outline">Diperbarui {{ $page->updated_at?->locale('id')->translatedFormat('j F Y') }}</p>
            </header>

            @if ($page->image_url)
                <div class="mt-8 overflow-hidden rounded-2xl border border-outline-variant bg-surface-low">
                    <img src="{{ $page->image_url }}" alt="{{ $page->title }}" class="aspect-[16/9] w-full object-cover">
                </div>
            @endif

            <div class="mt-8 flex flex-col gap-5 border-t border-outline-variant pt-8">
                @php
                    $paragraphs = preg_split('/\R{2,}/', trim((string) $page->body)) ?: [];
                @endphp
                @foreach ($paragraphs as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p class="text-body-lg text-on-surface-variant">{!! nl2br(e(trim($paragraph))) !!}</p>
                    @endif
                @endforeach
            </div>
        </div>
    </article>
@endsection
