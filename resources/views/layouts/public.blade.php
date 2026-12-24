<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', isset($title) ? $title . ' — Universitas Negeri' : 'Universitas Negeri — Unggul & Berintegritas')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Red+Hat+Text:ital,wght@0,400..700;1,400..700&family=Spline+Sans+Mono:ital,wght@0,300..700;1,300..700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-on-surface antialiased">
    @php
        $navItems = [
            ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => 'Kalender Akademik', 'href' => route('kalender-akademik'), 'active' => request()->routeIs('kalender-akademik')],
            ['label' => 'Berita', 'href' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
            ['label' => 'Program Studi', 'href' => route('program-studi'), 'active' => request()->routeIs('program-studi')],
            ['label' => 'Fasilitas', 'href' => route('fasilitas'), 'active' => request()->routeIs('fasilitas')],
        ];
        $loginUrl = route('login');
    @endphp

    <div x-data="{ mobileOpen: false }" x-effect="document.body.classList.toggle('overflow-hidden', mobileOpen)" @keydown.escape.window="mobileOpen = false" class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-40 border-b border-outline-variant bg-surface/95 backdrop-blur">
            <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 lg:px-6">
                <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary text-on-primary">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">school</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-display text-title-lg font-bold leading-tight text-on-surface">Universitas Negeri</span>
                        <span class="hidden text-label-md text-outline sm:block">Unggul &amp; Berintegritas</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="inline-flex min-h-11 items-center rounded-md px-3 text-label-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-low hover:text-primary' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ $loginUrl }}" class="hidden min-h-11 items-center gap-1.5 rounded-md bg-primary px-4 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2 sm:inline-flex">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        Login Admin
                    </a>

                    <button type="button"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-outline-variant text-on-surface transition hover:bg-surface-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 lg:hidden"
                            aria-label="Buka menu navigasi"
                            aria-controls="mobile-menu"
                            :aria-expanded="mobileOpen.toString()"
                            @click="mobileOpen = true">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>
        </header>

        <div id="mobile-menu"
             x-show="mobileOpen"
             x-cloak
             class="fixed inset-0 z-50 lg:hidden"
             role="dialog"
             aria-modal="true"
             aria-label="Menu navigasi">
            <div class="absolute inset-0 bg-charcoal/50"
                 x-show="mobileOpen"
                 x-transition.opacity
                 @click="mobileOpen = false"
                 aria-hidden="true"></div>

            <aside class="absolute inset-y-0 right-0 flex w-72 max-w-[85vw] flex-col bg-surface shadow-xl"
                   x-show="mobileOpen"
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-150"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="translate-x-full">
                <div class="flex h-16 items-center justify-between gap-3 border-b border-outline-variant px-4">
                    <span class="font-display text-title-md font-bold text-on-surface">Menu</span>
                    <button type="button"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-md text-on-surface transition hover:bg-surface-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                            aria-label="Tutup menu navigasi"
                            @click="mobileOpen = false">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <nav aria-label="Navigasi mobile" class="flex-1 overflow-y-auto px-3 py-4">
                    <ul class="flex flex-col gap-1">
                        @foreach ($navItems as $item)
                            <li>
                                <a href="{{ $item['href'] }}"
                                   @if ($item['active']) aria-current="page" @endif
                                   class="flex min-h-11 items-center rounded-lg px-3 py-2 text-body-lg transition {{ $item['active'] ? 'bg-primary-container font-semibold text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-low hover:text-primary' }}">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="border-t border-outline-variant p-4">
                    <a href="{{ $loginUrl }}" class="flex min-h-11 w-full items-center justify-center gap-2 rounded-md bg-primary px-4 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        Login Admin
                    </a>
                </div>
            </aside>
        </div>

        <main class="flex-1">
            @if (isset($slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </main>

        <footer class="bg-charcoal text-on-charcoal">
            <div class="mx-auto w-full max-w-7xl px-4 py-12 lg:px-6 lg:py-16">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="flex flex-col gap-4 sm:col-span-2">
                        <a href="{{ route('home') }}" class="flex min-h-11 w-fit items-center gap-3 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-container">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary text-on-primary">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">school</span>
                            </span>
                            <span class="flex flex-col">
                                <span class="font-display text-title-lg font-bold leading-tight">Universitas Negeri</span>
                                <span class="text-label-md text-white/70">Unggul &amp; Berintegritas</span>
                            </span>
                        </a>
                        <p class="max-w-sm text-body-md text-white/75">
                            Kampus Utama, Jl. Pendidikan No. 1, Kota Pendidikan, Indonesia
                        </p>
                    </div>

                    <div>
                        <h2 class="mb-3 font-display text-title-md font-semibold">Tautan Akademik</h2>
                        <ul class="flex flex-col">
                            <li>
                                <a href="{{ route('kalender-akademik') }}" class="inline-flex min-h-11 items-center text-body-md text-white/75 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-container">Kalender Akademik</a>
                            </li>
                            <li>
                                <a href="{{ route('berita.index') }}" class="inline-flex min-h-11 items-center text-body-md text-white/75 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-container">Berita &amp; Pengumuman</a>
                            </li>
                            <li>
                                <a href="{{ $loginUrl }}" class="inline-flex min-h-11 items-center text-body-md text-white/75 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-container">Portal Admin</a>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="mb-3 font-display text-title-md font-semibold">Kontak Resmi</h2>
                        <ul class="flex flex-col gap-1">
                            <li>
                                <a href="mailto:humas@universitasnegeri.ac.id" class="inline-flex min-h-11 items-center gap-2 text-body-md text-white/75 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-container">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                                    <span class="break-all">humas@universitasnegeri.ac.id</span>
                                </a>
                            </li>
                            <li>
                                <a href="tel:+62217864000" class="inline-flex min-h-11 items-center gap-2 text-body-md text-white/75 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-container">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">call</span>
                                    <span>(021) 786-4000</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-center justify-between gap-2 border-t border-white/10 pt-6 text-center text-body-sm text-white/70 sm:flex-row sm:text-left">
                    <p>&copy; 2026 Universitas Negeri. Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
