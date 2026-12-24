@extends('layouts.public')

@section('title', 'Beranda — Universitas Negeri')

@section('content')
    <section class="border-b border-outline-variant bg-surface-low">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-10 px-4 py-12 lg:grid-cols-2 lg:gap-14 lg:px-6 lg:py-20">
            <div class="flex min-w-0 flex-col items-start gap-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3 py-1.5 text-label-md text-on-primary-container">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    Terakreditasi Unggul — BAN-PT
                </span>

                <h1 class="font-display text-display-lg-mobile text-on-surface text-balance lg:text-display-lg">
                    Membangun Generasi Cendekia, Inovatif, dan Berdaya Saing Global
                </h1>

                <p class="max-w-xl text-body-lg text-on-surface-variant">
                    Universitas Negeri menghadirkan pendidikan berkualitas, riset yang berdampak, serta lingkungan kampus yang mendukung pertumbuhan akademik dan karakter mahasiswa.
                </p>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ route('kalender-akademik') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary px-5 text-label-lg text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2">
                        Lihat Kalender Akademik
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('program-studi') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md border border-outline-variant bg-surface px-5 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        Jelajahi Program Studi
                    </a>
                </div>
            </div>

            <div class="relative min-w-0">
                <div class="overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-xl shadow-primary/10">
                    <img src="https://picsum.photos/seed/kampus-hero/1000/760" alt="Gedung utama kampus Universitas Negeri" class="aspect-[4/3] w-full object-cover">
                </div>

                <div class="relative z-10 mx-4 -mt-10 grid grid-cols-3 gap-2 rounded-xl border border-outline-variant bg-surface p-3 shadow-lg sm:mx-6 sm:p-4">
                    <div class="flex flex-col items-center gap-0.5 text-center">
                        <span class="font-display text-headline-sm font-bold text-primary">12</span>
                        <span class="text-label-md text-outline">Fakultas</span>
                    </div>
                    <div class="flex flex-col items-center gap-0.5 border-x border-outline-variant text-center">
                        <span class="font-display text-headline-sm font-bold text-primary">48</span>
                        <span class="text-label-md text-outline">Program Studi</span>
                    </div>
                    <div class="flex flex-col items-center gap-0.5 text-center">
                        <span class="font-display text-headline-sm font-bold text-primary">25.000+</span>
                        <span class="text-label-md text-outline">Mahasiswa</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-8 px-4 py-12 lg:grid-cols-12 lg:gap-12 lg:px-6 lg:py-16">
            <div class="lg:col-span-5">
                <div class="mx-auto max-w-sm overflow-hidden rounded-2xl border border-outline-variant bg-surface-low">
                    <img src="https://picsum.photos/seed/rektor-universitas/720/900" alt="Foto Rektor Universitas Negeri" class="aspect-[4/3] w-full object-cover sm:aspect-[4/3] lg:aspect-[4/5]">
                </div>
            </div>

            <div class="flex min-w-0 flex-col gap-4 lg:col-span-7">
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary">Sambutan Rektor</span>
                <h2 class="font-display text-headline-md text-on-surface text-balance sm:text-headline-lg">
                    Melangkah Bersama Menuju Kampus Riset Kelas Dunia
                </h2>
                <p class="text-body-lg text-on-surface-variant">
                    Selamat datang di Universitas Negeri. Kami berkomitmen membangun ekosistem akademik yang kolaboratif, inklusif, dan berorientasi pada kebutuhan masyarakat serta perkembangan ilmu pengetahuan.
                </p>
                <p class="text-body-lg text-on-surface-variant">
                    Melalui penguatan Tri Dharma Perguruan Tinggi, kami mengajak seluruh sivitas akademika untuk terus berinovasi dan berkontribusi nyata bagi bangsa.
                </p>
                <div class="mt-2 border-l-4 border-primary pl-4">
                    <p class="font-display text-title-lg text-on-surface">Prof. Dr. Ahmad Fauzi, M.Si.</p>
                    <p class="text-body-md text-outline">Rektor Universitas Negeri</p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-outline-variant bg-surface-low">
        <div class="mx-auto w-full max-w-7xl px-4 py-12 lg:px-6 lg:py-16">
            <x-section-title
                eyebrow="Kabar Kampus"
                title="Berita Terbaru"
                description="Ikuti perkembangan terbaru seputar kegiatan akademik, riset, dan kemahasiswaan."
            >
                <a href="{{ route('berita.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-outline-variant bg-surface px-4 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    Lihat Semua Berita
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </x-section-title>

            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-8 xl:grid-cols-3">
                    @forelse ($news as $item)
                        <x-news-card
                            :title="$item->title"
                            :excerpt="$item->excerpt"
                            :image="$item->image_url"
                            :image-alt="$item->image_alt ?: $item->title"
                            :date="$item->published_at?->locale('id')->translatedFormat('j M Y')"
                            :category="$item->category"
                            :href="route('berita.show', $item->slug)"
                        />
                    @empty
                        <p class="text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                    @endforelse
                </div>

                <aside class="flex min-w-0 flex-col gap-4 lg:col-span-4">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-display text-headline-sm text-on-surface">Pengumuman Resmi</h3>
                        <a href="{{ route('pengumuman.index') }}" class="inline-flex min-h-11 items-center gap-1 text-label-lg text-primary hover:text-primary-hover">
                            Semua
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                        </a>
                    </div>

                    <div class="flex flex-col gap-3">
                        @forelse ($announcements as $announcement)
                            <x-announcement-item
                                :title="$announcement->title"
                                :date="$announcement->published_at?->locale('id')->translatedFormat('j M Y')"
                                :category="$announcement->category"
                                :excerpt="$announcement->excerpt"
                                :href="route('pengumuman.show', $announcement->slug)"
                            />
                        @empty
                            <p class="text-body-md text-on-surface-variant">Belum ada pengumuman yang diterbitkan.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="bg-primary text-on-primary">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-10 px-4 py-12 lg:grid-cols-2 lg:gap-14 lg:px-6 lg:py-16">
            <div class="flex min-w-0 flex-col gap-4">
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary-container">Visi Universitas</span>
                <h2 class="font-display text-headline-md text-balance sm:text-headline-lg">
                    Menjadi perguruan tinggi rujukan nasional yang unggul dalam riset, teknologi, dan pemberdayaan masyarakat pada tahun 2035.
                </h2>
                <p class="text-body-lg text-white/80">
                    Visi ini diwujudkan melalui pembelajaran yang adaptif, penelitian yang relevan, serta layanan yang berpihak pada kebutuhan masyarakat.
                </p>
            </div>

            <div class="flex min-w-0 flex-col gap-4">
                <h3 class="font-display text-headline-sm">Pilar Tri Dharma Perguruan Tinggi</h3>

                <div class="flex flex-col gap-3">
                    <div class="flex items-start gap-3 rounded-xl border border-white/15 bg-white/10 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/15">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                        </span>
                        <div>
                            <h4 class="font-display text-title-md">Pendidikan</h4>
                            <p class="text-body-md text-white/80">Pembelajaran bermutu yang membentuk kompetensi dan karakter mahasiswa.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl border border-white/15 bg-white/10 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/15">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">science</span>
                        </span>
                        <div>
                            <h4 class="font-display text-title-md">Penelitian</h4>
                            <p class="text-body-md text-white/80">Riset yang menjawab tantangan nyata dan memberi manfaat bagi masyarakat.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl border border-white/15 bg-white/10 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/15">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">handshake</span>
                        </span>
                        <div>
                            <h4 class="font-display text-title-md">Pengabdian kepada Masyarakat</h4>
                            <p class="text-body-md text-white/80">Kolaborasi dengan masyarakat untuk mendorong kemandirian dan kesejahteraan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="program-studi" class="scroll-mt-20 bg-surface">
        <div class="mx-auto w-full max-w-7xl px-4 py-12 lg:px-6 lg:py-16">
            <x-section-title
                eyebrow="Akademik"
                title="Program Studi & Fakultas"
                description="Pilih fakultas dan program studi yang sesuai dengan minat serta rencana kariermu."
            />

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($studyPrograms as $program)
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface transition hover:border-primary/40 hover:shadow-md hover:shadow-charcoal/5">
                        @if ($program->image_url)
                            <div class="aspect-[16/10] overflow-hidden bg-surface-low">
                                <img src="{{ $program->image_url }}" alt="{{ $program->name }}" loading="lazy" class="h-full w-full object-cover">
                            </div>
                        @else
                            <div class="flex aspect-[16/10] items-center justify-center bg-gradient-to-br from-primary-container to-surface-default text-primary">
                                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">school</span>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col gap-2 p-5">
                            <div class="flex flex-wrap items-center gap-2 text-label-md">
                                @if ($program->degree)
                                    <span class="rounded-full bg-primary-container px-2.5 py-1 text-on-primary-container">{{ $program->degree }}</span>
                                @endif
                                @if ($program->faculty)
                                    <span class="text-outline">{{ $program->faculty }}</span>
                                @endif
                            </div>
                            <h3 class="font-display text-title-lg text-on-surface">{{ $program->name }}</h3>
                            <p class="line-clamp-3 text-body-md text-on-surface-variant">{{ $program->description }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-body-md text-on-surface-variant">Belum ada program studi yang diterbitkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="fasilitas" class="scroll-mt-20 border-t border-outline-variant bg-surface-low">
        <div class="mx-auto w-full max-w-7xl px-4 py-12 lg:px-6 lg:py-16">
            <x-section-title
                eyebrow="Sarana & Prasarana"
                title="Fasilitas Penunjang Akademik Modern"
                description="Lingkungan kampus dirancang untuk mendukung pembelajaran, riset, dan aktivitas mahasiswa."
            />

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($facilities as $facility)
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface transition hover:border-primary/40 hover:shadow-md hover:shadow-charcoal/5">
                        @if ($facility->image_url)
                            <div class="aspect-[16/10] overflow-hidden bg-surface-low">
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="h-full w-full object-cover">
                            </div>
                        @else
                            <div class="flex aspect-[16/10] items-center justify-center bg-gradient-to-br from-primary-container to-surface-default text-primary">
                                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">{{ $facility->icon ?: 'domain' }}</span>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col gap-2 p-5">
                            <h3 class="font-display text-title-lg text-on-surface">{{ $facility->name }}</h3>
                            <p class="text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-body-md text-on-surface-variant">Belum ada fasilitas yang diterbitkan.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
