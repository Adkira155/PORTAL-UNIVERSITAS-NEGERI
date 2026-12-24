@extends('layouts.public')

@section('title', 'Berita — Universitas Negeri')

@section('content')
    <section class="border-b border-outline-variant bg-surface-low">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 lg:px-6 lg:py-14">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="flex flex-wrap items-center gap-1 text-body-sm text-outline">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md px-2 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="text-on-surface-variant">Berita</li>
                </ol>
            </nav>

            <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Berita Terbaru</h1>
            <p class="mt-3 max-w-2xl text-body-lg text-on-surface-variant">
                Informasi terkini seputar kegiatan akademik, riset, prestasi, dan kemahasiswaan Universitas Negeri.
            </p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 lg:px-6 lg:py-14">
            @if ($news->isEmpty())
                <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-low p-8 text-center">
                    <span class="material-symbols-outlined text-[40px] text-outline" aria-hidden="true">newspaper</span>
                    <h2 class="mt-3 font-display text-headline-sm text-on-surface">Belum Ada Berita</h2>
                    <p class="mt-2 text-body-md text-on-surface-variant">Berita yang dipublikasikan akan tampil di halaman ini.</p>
                </div>
            @else
                <h2 class="sr-only">Daftar Berita</h2>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($news as $item)
                        <x-news-card
                            :title="$item->title"
                            :excerpt="$item->excerpt"
                            :image="$item->image_url"
                            :image-alt="$item->image_alt ?: $item->title"
                            :date="$item->published_at?->locale('id')->translatedFormat('j M Y')"
                            :category="$item->category"
                            :href="route('berita.show', $item->slug)"
                        />
                    @endforeach
                </div>

                <div class="mt-10">
                    <x-pagination :paginator="$news" />
                </div>
            @endif
        </div>
    </section>
@endsection
