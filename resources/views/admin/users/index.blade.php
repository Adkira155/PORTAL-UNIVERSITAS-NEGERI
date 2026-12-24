@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Universitas Negeri')

@section('content')
    <div x-data="{ deleteOpen: false, deleteAction: '', deleteTitle: '' }"
         @open-delete.window="deleteOpen = true; deleteAction = $event.detail.action; deleteTitle = $event.detail.title"
         @keydown.escape.window="deleteOpen = false"
         class="flex flex-col gap-6">
        <x-admin.page-header title="Manajemen Pengguna" description="Kelola akun pengguna portal admin.">
            <a href="{{ route('admin.users.create') }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary px-4 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person_add</span>
                Tambah Pengguna
            </a>
        </x-admin.page-header>

        @if ($items->isEmpty())
            <div class="rounded-xl border border-dashed border-outline-variant bg-surface p-8 text-center">
                <span class="material-symbols-outlined text-[36px] text-outline" aria-hidden="true">group</span>
                <h2 class="mt-2 font-display text-headline-sm text-on-surface">Belum Ada Pengguna</h2>
                <p class="mt-1 text-body-md text-on-surface-variant">Tambahkan akun admin atau editor untuk mengelola portal.</p>
            </div>
        @else
            <div class="flex flex-col gap-3">
                @foreach ($items as $item)
                    <article class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface p-4 sm:flex-row sm:items-center">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary-container text-title-md font-semibold text-on-primary-container" aria-hidden="true">
                            {{ strtoupper(mb_substr($item->name, 0, 1)) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <h2 class="break-words font-display text-title-md text-on-surface">
                                {{ $item->name }}
                                @if ($item->is(auth()->user()))
                                    <span class="ml-1 text-body-sm font-normal text-outline">(Akun Anda)</span>
                                @endif
                            </h2>
                            <p class="mt-1 break-all text-body-sm text-outline">{{ $item->email }}</p>
                        </div>

                        <span class="inline-flex w-fit shrink-0 items-center rounded-full px-2.5 py-1 text-label-md {{ $item->role === 'admin' ? 'bg-primary-container text-on-primary-container' : 'bg-surface-default text-on-surface-variant' }}">
                            {{ $item->role === 'admin' ? 'Admin' : 'Editor' }}
                        </span>

                        <div class="flex shrink-0 flex-wrap gap-2">
                            <a href="{{ route('admin.users.edit', $item) }}"
                               class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-md border border-outline-variant px-3 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                Ubah
                            </a>
                            @if (! $item->is(auth()->user()))
                                <button type="button"
                                        data-action="{{ route('admin.users.destroy', $item) }}"
                                        data-title="{{ $item->name }}"
                                        @click="$dispatch('open-delete', { action: $el.dataset.action, title: $el.dataset.title })"
                                        class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-md border border-error/30 px-3 text-label-lg text-error transition hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error/40">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                    Hapus
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$items" />
        @endif

        <x-admin.delete-modal />
    </div>
@endsection
