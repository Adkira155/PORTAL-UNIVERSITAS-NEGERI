@props([
    'title',
    'date' => null,
    'category' => null,
    'excerpt' => null,
    'href' => '#',
])

<article>
    <a href="{{ $href }}" class="group flex min-h-11 items-start gap-3 rounded-xl border border-outline-variant bg-surface p-4 transition hover:border-primary/40 hover:bg-surface-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
        <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-container text-primary">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
        </span>

        <span class="flex min-w-0 flex-1 flex-col gap-1">
            @if ($category || $date)
                <span class="flex flex-wrap items-center gap-x-2 gap-y-1 text-label-md text-outline">
                    @if ($category)
                        <span class="uppercase tracking-wider text-primary">{{ $category }}</span>
                    @endif
                    @if ($date)
                        <time>{{ $date }}</time>
                    @endif
                </span>
            @endif

            <span class="font-display text-title-md text-on-surface transition group-hover:text-primary">{{ $title }}</span>

            @if ($excerpt)
                <span class="line-clamp-2 text-body-md text-on-surface-variant">{{ $excerpt }}</span>
            @endif
        </span>

        <span class="material-symbols-outlined mt-1 shrink-0 text-[20px] text-outline transition group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">chevron_right</span>
    </a>
</article>
