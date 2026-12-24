@extends('layouts.public')

@section('title', 'Pengumuman — Universitas Negeri')

@section('content')
    <section class="border-b border-outline-variant bg-surface-low">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 lg:px-6 lg:py-14">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="flex flex-wrap items-center gap-1 text-body-sm text-outline">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md px-2 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="text-on-surface-variant">Pengumuman</li>
                </ol>
            </nav>

            <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Pengumuman Resmi</h1>
            <p class="mt-3 max-w-2xl text-body-lg text-on-surface-variant">
                Pengumuman resmi terkait akademik, keuangan, kemahasiswaan, dan kegiatan kampus.
            </p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto w-full max-w-4xl px-4 py-10 lg:px-6 lg:py-14">
            @if ($announcements->isEmpty())
                <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-low p-8 text-center">
                    <span class="material-symbols-outlined text-[40px] text-outline" aria-hidden="true">campaign</span>
                    <h2 class="mt-3 font-display text-headline-sm text-on-surface">Belum Ada Pengumuman</h2>
                    <p class="mt-2 text-body-md text-on-surface-variant">Pengumuman resmi akan tampil di halaman ini.</p>
                </div>
            @else
                <div class="flex flex-col gap-3">
                    @foreach ($announcements as $announcement)
                        <x-announcement-item
                            :title="$announcement->title"
                            :date="$announcement->published_at?->locale('id')->translatedFormat('j M Y')"
                            :category="$announcement->category"
                            :excerpt="$announcement->excerpt"
                            :href="route('pengumuman.show', $announcement->slug)"
                        />
                    @endforeach
                </div>

                <div class="mt-10">
                    <x-pagination :paginator="$announcements" />
                </div>
            @endif
        </div>
    </section>
@endsection
