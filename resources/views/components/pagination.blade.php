@props([
    'paginator' => null,
])

@if ($paginator && method_exists($paginator, 'linkCollection') && $paginator->hasPages())
    @php
        $links = $paginator->linkCollection();
        $links->shift();
        $links->pop();

        $baseClass = 'inline-flex min-h-11 min-w-11 items-center justify-center gap-1 rounded-md border px-3 text-label-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2';
        $activeClass = 'border-primary bg-primary text-on-primary';
        $idleClass = 'border-outline-variant bg-surface text-on-surface hover:border-primary/40 hover:bg-surface-low hover:text-primary';
        $disabledClass = 'cursor-not-allowed border-outline-variant bg-surface text-outline opacity-50';
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center gap-3">
        <ul class="flex flex-wrap items-center justify-center gap-2">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $baseClass }} {{ $disabledClass }}" aria-disabled="true" aria-label="Halaman sebelumnya">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $baseClass }} {{ $idleClass }}" aria-label="Halaman sebelumnya">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </a>
                @endif
            </li>

            @foreach ($links as $link)
                <li>
                    @if (is_null($link['url']))
                        <span class="inline-flex min-h-11 min-w-11 items-center justify-center px-1 text-label-lg text-outline" aria-hidden="true">&hellip;</span>
                    @else
                        <a href="{{ $link['url'] }}"
                           @if ($link['active']) aria-current="page" @endif
                           class="{{ $baseClass }} {{ $link['active'] ? $activeClass : $idleClass }}">
                            {{ $link['label'] }}
                        </a>
                    @endif
                </li>
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $baseClass }} {{ $idleClass }}" aria-label="Halaman berikutnya">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span class="{{ $baseClass }} {{ $disabledClass }}" aria-disabled="true" aria-label="Halaman berikutnya">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </span>
                @endif
            </li>
        </ul>

        <p class="text-body-sm text-outline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>
    </nav>
@endif
