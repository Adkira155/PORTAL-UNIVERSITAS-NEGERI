<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin — Universitas Negeri')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Red+Hat+Text:ital,wght@0,400..700;1,400..700&family=Spline+Sans+Mono:ital,wght@0,300..700;1,300..700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-low font-sans text-on-surface antialiased">
    @php
        $user = auth()->user();
        $menuItems = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => 'admin.dashboard', 'roles' => ['admin', 'editor']],
            ['label' => 'Berita', 'route' => 'admin.berita.index', 'icon' => 'newspaper', 'active' => 'admin.berita.*', 'roles' => ['admin', 'editor']],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'icon' => 'campaign', 'active' => 'admin.pengumuman.*', 'roles' => ['admin', 'editor']],
            ['label' => 'Kalender Akademik', 'route' => 'admin.kalender-akademik.index', 'icon' => 'calendar_month', 'active' => 'admin.kalender-akademik.*', 'roles' => ['admin', 'editor']],
            ['label' => 'Program Studi', 'route' => 'admin.program-studi.index', 'icon' => 'school', 'active' => 'admin.program-studi.*', 'roles' => ['admin']],
            ['label' => 'Fasilitas', 'route' => 'admin.fasilitas.index', 'icon' => 'domain', 'active' => 'admin.fasilitas.*', 'roles' => ['admin']],
            ['label' => 'Halaman', 'route' => 'admin.halaman.index', 'icon' => 'description', 'active' => 'admin.halaman.*', 'roles' => ['admin']],
            ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'active' => 'admin.users.*', 'roles' => ['admin']],
        ];
        $roleLabel = $user?->role === 'admin' ? 'Admin' : 'Editor';
    @endphp

    <div x-data="{ sidebarOpen: false }" x-effect="document.body.classList.toggle('overflow-hidden', sidebarOpen)" @keydown.escape.window="sidebarOpen = false" class="flex min-h-screen">
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-charcoal/50 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[85vw] flex-col border-r border-outline-variant bg-surface transition-transform duration-200 lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               aria-label="Navigasi admin">
            <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-outline-variant px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center gap-3 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary text-on-primary">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">school</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-display text-title-md font-bold leading-tight text-on-surface">Universitas Negeri</span>
                        <span class="text-label-md text-outline">Portal Admin</span>
                    </span>
                </a>
                <button type="button"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-md text-on-surface transition hover:bg-surface-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 lg:hidden"
                        aria-label="Tutup menu navigasi"
                        @click="sidebarOpen = false">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Menu admin">
                <ul class="flex flex-col gap-1">
                    @foreach ($menuItems as $item)
                        @continue(! in_array($user?->role, $item['roles'], true))
                        @php $active = request()->routeIs($item['active']); @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                               @if ($active) aria-current="page" @endif
                               class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2 text-body-md transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 {{ $active ? 'bg-primary-container font-semibold text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-low hover:text-primary' }}">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="border-t border-outline-variant p-4">
                <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 text-body-md text-on-surface-variant transition hover:bg-surface-low hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                    <span>Lihat Situs Publik</span>
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-outline-variant bg-surface px-4 lg:px-6">
                <div class="flex min-w-0 items-center gap-2">
                    <button type="button"
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-outline-variant text-on-surface transition hover:bg-surface-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 lg:hidden"
                            aria-label="Buka menu navigasi"
                            aria-controls="admin-sidebar"
                            :aria-expanded="sidebarOpen.toString()"
                            @click="sidebarOpen = true">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
                    </button>
                    <p class="truncate font-display text-title-md font-semibold text-on-surface">Portal Admin</p>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-label-lg leading-tight text-on-surface">{{ $user?->name }}</p>
                        <p class="text-label-md text-outline">{{ $roleLabel }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-container text-label-lg font-semibold text-on-primary-container" aria-hidden="true">
                        {{ strtoupper(mb_substr($user?->name ?? 'U', 0, 1)) }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-md border border-outline-variant px-3 text-label-lg text-on-surface transition hover:border-error hover:bg-error-container hover:text-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-6">
                <div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
                    @if (session('success'))
                        <div class="flex items-start gap-2 rounded-lg border border-success/30 bg-success-container px-4 py-3 text-body-md text-success" role="status">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="flex items-start gap-2 rounded-lg border border-error/30 bg-error-container px-4 py-3 text-body-md text-error" role="alert">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="flex items-start gap-2 rounded-lg border border-primary/30 bg-primary-container px-4 py-3 text-body-md text-on-primary-container" role="status">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">info</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="flex items-start gap-2 rounded-lg border border-error/30 bg-error-container px-4 py-3 text-body-md text-error" role="alert">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
                            <ul class="list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (isset($slot))
                        {{ $slot }}
                    @else
                        @yield('content')
                    @endif
                </div>
            </main>
        </div>
    </div>
</body>
</html>
