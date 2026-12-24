@extends('layouts.admin')

@section('title', 'Manajemen Kalender Akademik - Universitas Negeri')

@section('content')
    <div x-data="{ deleteOpen: false, deleteAction: '', deleteTitle: '' }"
         @open-delete.window="deleteOpen = true; deleteAction = $event.detail.action; deleteTitle = $event.detail.title"
         @keydown.escape.window="deleteOpen = false"
         class="flex flex-col gap-6">
        <x-admin.page-header title="Kalender Akademik" description="Kelola kegiatan kalender akademik per tahun akademik dan semester.">
            <a href="{{ route('admin.kalender-akademik.create') }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary px-4 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                Tambah Kegiatan
            </a>
        </x-admin.page-header>

        @if ($items->isEmpty())
            <div class="rounded-xl border border-dashed border-outline-variant bg-surface p-8 text-center">
                <span class="material-symbols-outlined text-[36px] text-outline" aria-hidden="true">calendar_month</span>
                <h2 class="mt-2 font-display text-headline-sm text-on-surface">Belum Ada Kegiatan Kalender</h2>
                <p class="mt-1 text-body-md text-on-surface-variant">Tambahkan kegiatan pertama untuk ditampilkan di halaman kalender akademik.</p>
            </div>
        @else
            <div class="flex flex-col gap-3">
                @foreach ($items as $item)
                    <article class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface p-4 sm:flex-row sm:items-center">
                        <div class="h-24 w-full shrink-0 overflow-hidden rounded-lg border border-outline-variant bg-surface-low sm:h-16 sm:w-24">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                            @else
                                <span class="flex h-full w-full items-center justify-center text-outline">
                                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">calendar_month</span>
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="break-words font-display text-title-md text-on-surface">{{ $item->title }}</h2>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-body-sm text-outline">
                                <span>{{ $item->academic_year }}</span>
                                <span>Semester {{ $item->semesterLabel() }}</span>
                                <span>{{ $item->categoryLabel() }}</span>
                                <span>{{ $item->start_date?->locale('id')->translatedFormat('j M Y') }}@if ($item->end_date && $item->end_date->ne($item->start_date)) - {{ $item->end_date->locale('id')->translatedFormat('j M Y') }}@endif</span>
                            </div>
                        </div>

                        <span class="inline-flex w-fit shrink-0 items-center rounded-full px-2.5 py-1 text-label-md {{ $item->is_published ? 'bg-success-container text-success' : 'bg-surface-default text-on-surface-variant' }}">
                            {{ $item->is_published ? 'Terbit' : 'Draf' }}
                        </span>

                        <div class="flex shrink-0 flex-wrap gap-2">
                            <a href="{{ route('admin.kalender-akademik.edit', $item) }}"
                               class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-md border border-outline-variant px-3 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                Ubah
                            </a>
                            <button type="button"
                                    data-action="{{ route('admin.kalender-akademik.destroy', $item) }}"
                                    data-title="{{ $item->title }}"
                                    @click="$dispatch('open-delete', { action: $el.dataset.action, title: $el.dataset.title })"
                                    class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-md border border-error/30 px-3 text-label-lg text-error transition hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error/40">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                Hapus
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$items" />
        @endif

        <x-admin.delete-modal />
    </div>
@endsection
