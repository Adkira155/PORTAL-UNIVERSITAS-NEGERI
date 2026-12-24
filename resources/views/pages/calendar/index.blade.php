@extends('layouts.public')

@section('title', 'Kalender Akademik — Universitas Negeri')

@section('content')
    <section class="border-b border-outline-variant bg-surface-low">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 lg:px-6 lg:py-14">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="flex flex-wrap items-center gap-1 text-body-sm text-outline">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md px-2 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="text-on-surface-variant">Kalender Akademik</li>
                </ol>
            </nav>

            <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Kalender Akademik</h1>
            <p class="mt-3 max-w-2xl text-body-lg text-on-surface-variant">
                Jadwal kegiatan akademik Universitas Negeri per tahun akademik dan semester. Gunakan filter untuk menampilkan kegiatan yang relevan.
            </p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-8 px-4 py-10 lg:px-6 lg:py-14">
            <form method="GET" action="{{ route('kalender-akademik') }}" class="rounded-2xl border border-outline-variant bg-surface p-4 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="font-display text-headline-sm text-on-surface">Filter Jadwal Akademik</h2>
                    <p class="mt-1 text-body-md text-on-surface-variant">Pilih tahun akademik dan semester untuk melihat daftar kegiatan.</p>
                </div>

                <input type="hidden" name="semester" value="{{ $semester }}">

                <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
                    <div class="flex min-w-0 flex-col gap-1.5">
                        <label for="tahun" class="text-label-lg text-on-surface">Tahun Akademik</label>
                        <select id="tahun"
                                name="tahun"
                                onchange="this.form.submit()"
                                class="min-h-11 w-full rounded-md border border-outline-variant bg-surface px-3 text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 sm:min-w-64">
                            @foreach ($years as $value => $label)
                                <option value="{{ $value }}" @selected($year === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex min-w-0 flex-col gap-1.5">
                        <span class="text-label-lg text-on-surface">Semester</span>
                        <div class="inline-flex w-fit rounded-lg border border-outline-variant bg-surface-low p-1" role="group" aria-label="Pilih semester">
                            @foreach ($semesters as $key => $label)
                                <a href="{{ route('kalender-akademik', ['tahun' => $year, 'semester' => $key]) }}"
                                   @if ($semester === $key) aria-current="true" @endif
                                   class="inline-flex min-h-11 min-w-24 items-center justify-center rounded-md px-4 text-label-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 {{ $semester === $key ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row xl:justify-end">
                        <a href="{{ route('kalender-akademik', ['tahun' => '2024/2025', 'semester' => 'ganjil']) }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-outline-variant px-4 text-label-lg text-on-surface-variant transition hover:bg-surface-low hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            Simulasi Data Kosong
                        </a>
                        <a href="{{ route('kalender-akademik') }}" class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-md px-4 text-label-lg text-primary transition hover:bg-primary-container/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                            Atur Ulang Filter
                        </a>
                    </div>
                </div>
            </form>

            <div class="flex flex-col gap-4">
                <p class="text-body-md text-on-surface-variant">
                    Menampilkan <span class="font-semibold text-on-surface">{{ count($events) }}</span> kegiatan pada Tahun Akademik
                    <span class="font-semibold text-on-surface">{{ $year }}</span> Semester
                    <span class="font-semibold text-on-surface">{{ $semesters[$semester] }}</span>.
                </p>

                @if (empty($events))
                    <div class="flex flex-col items-center gap-3 rounded-2xl border border-dashed border-outline-variant bg-surface-low px-4 py-12 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-primary-container text-primary">
                            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">event_busy</span>
                        </span>
                        <h2 class="font-display text-headline-sm text-on-surface">Belum Ada Kegiatan Akademik</h2>
                        <p class="max-w-md text-body-md text-on-surface-variant">
                            Tidak ada kegiatan untuk tahun akademik dan semester yang dipilih. Silakan atur ulang filter atau pilih periode lain.
                        </p>
                        <a href="{{ route('kalender-akademik') }}" class="mt-2 inline-flex min-h-11 items-center justify-center rounded-md bg-primary px-5 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            Atur Ulang Filter
                        </a>
                    </div>
                @else
                    <div class="flex flex-col gap-4">
                        @foreach ($events as $event)
                            <x-event-card
                                :title="$event['title']"
                                :start-date="$event['start_date']"
                                :end-date="$event['end_date']"
                                :category="$event['category_label']"
                                :category-color="$event['category_color']"
                                :academic-year="$event['academic_year']"
                                :semester="$event['semester']"
                                :description="$event['description']"
                                :location="$event['location']"
                            />
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
