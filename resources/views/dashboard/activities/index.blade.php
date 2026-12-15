

@extends('layouts.dashboard')

@section('content')
<div class="journal-page relative isolate space-y-9 pb-10">

    {{-- Background atmosphere --}}
    <div class="journal-orb journal-orb-one"></div>
    <div class="journal-orb journal-orb-two"></div>
    <div class="journal-orb journal-orb-three"></div>

    {{-- Floating decorations --}}
    <div class="journal-decoration decor-star-one">✦</div>
    <div class="journal-decoration decor-heart-one">♡</div>
    <div class="journal-decoration decor-star-two">✧</div>
    <div class="journal-decoration decor-heart-two">♥</div>
    <div class="journal-decoration decor-star-three">✦</div>
    <div class="journal-decoration decor-sparkle">✳</div>

    {{-- HERO SECTION --}}
    <section data-reveal class="relative overflow-hidden rounded-[36px] border border-white/80 bg-gradient-to-br from-[#FCEEF1] via-[#FFFDFC] to-[#E8C4CE] px-7 py-9 shadow-[0_20px_60px_rgba(185,130,145,0.10)] md:px-11 md:py-12">

        {{-- Hero decorative circles --}}
        <div class="hero-ring hero-ring-one"></div>
        <div class="hero-ring hero-ring-two"></div>

        <div class="relative z-10 grid items-center gap-8 lg:grid-cols-[1.35fr_0.65fr]">

            <div class="max-w-2xl">

                <div class="inline-flex items-center gap-2 rounded-full border border-white/80 bg-white/70 px-4 py-2 shadow-sm backdrop-blur-md">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-[#B98291]"></span>
                    <span class="text-[10px] font-extrabold tracking-[0.25em] text-[#B98291]">
                        A LITTLE SPACE FOR YOUR GROWTH
                    </span>
                </div>

                <p class="mt-7 font-serif text-lg italic text-[#B98291]">
                    Hello, little achiever...
                </p>

                <h1 class="mt-2 text-4xl font-black leading-[1.13] tracking-tight text-[#49383E] md:text-6xl">
                    Your journey,
                    <span class="relative inline-block text-[#B98291]">
                        your story.
                        <svg class="absolute -bottom-3 left-0 w-full" viewBox="0 0 240 15" fill="none">
                            <path d="M3 10C60 1 164 1 237 9" stroke="#D9AAB7" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h1>

                <p class="mt-7 max-w-lg text-sm leading-8 text-[#927D84] md:text-base">
                    Setiap hal kecil yang kamu pelajari hari ini akan menjadi
                    bagian dari cerita besar tentang pertumbuhanmu.
                    Yuk, abadikan perjalanan PKL-mu!
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('activities.create') }}"
                       class="group inline-flex items-center gap-3 rounded-2xl bg-[#B98291] px-6 py-4 text-sm font-bold text-white shadow-[0_12px_25px_rgba(185,130,145,0.25)] transition-all duration-300 hover:-translate-y-1 hover:bg-[#A66F7E] hover:shadow-[0_18px_30px_rgba(185,130,145,0.30)]">
                        <span class="text-xl transition-transform duration-300 group-hover:rotate-90">+</span>
                        Write a new memory
                        <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                    </a>

                    <span class="rounded-2xl border border-white/80 bg-white/60 px-5 py-4 text-xs font-semibold text-[#927D84] backdrop-blur-sm">
                        Made with love ♡
                    </span>
                </div>

            </div>

            {{-- Decorative hero illustration --}}
            <div class="relative mx-auto hidden h-64 w-full max-w-xs items-center justify-center lg:flex">

                <div class="hero-illustration-backdrop absolute h-52 w-52 rounded-full bg-white/50"></div>

                <div class="hero-floating-card absolute left-2 top-7 z-20 rotate-[-12deg] rounded-2xl border border-white bg-white/80 p-4 shadow-xl backdrop-blur-md">
                    <div class="text-2xl">🌷</div>
                    <p class="mt-2 text-[10px] font-bold text-[#B98291]">Keep growing</p>
                </div>

                <div class="hero-main-heart relative z-10 flex h-36 w-36 items-center justify-center rounded-[42px] border border-white/80 bg-gradient-to-br from-white to-[#FCEEF1] text-7xl text-[#B98291] shadow-[0_25px_50px_rgba(185,130,145,0.20)]">
                    ♡
                </div>

                <div class="hero-floating-note absolute bottom-5 right-0 z-20 rotate-[9deg] rounded-2xl border border-white bg-white/80 px-4 py-3 shadow-xl backdrop-blur-md">
                    <div class="text-lg">✦ ✧</div>
                    <p class="mt-1 text-[10px] font-bold text-[#927D84]">One day at a time</p>
                </div>

                <span class="absolute right-8 top-2 animate-pulse text-3xl text-[#B98291]">✦</span>
                <span class="absolute bottom-8 left-10 animate-bounce text-xl text-[#D9AAB7]">♡</span>
            </div>

        </div>

        <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-transparent via-[#B98291]/50 to-transparent"></div>
    </section>


    {{-- WELCOME STRIP --}}
    <section data-reveal class="relative grid gap-4 md:grid-cols-[1fr_auto] md:items-center">

        <div>
            <p class="text-[10px] font-extrabold tracking-[0.25em] text-[#B98291]">
                YOUR PERSONAL JOURNAL
            </p>
            <h2 class="mt-2 text-2xl font-black tracking-tight text-[#49383E]">
                A collection of little victories <span class="text-[#B98291]">✿</span>
            </h2>
        </div>

        <div class="flex items-center gap-2 rounded-2xl border border-[#F3E3E7] bg-white/80 px-4 py-3 shadow-sm backdrop-blur-sm">
            <span class="text-xl">🕊️</span>
            <div>
                <p class="text-[10px] font-bold tracking-wider text-[#B98291]">KEEP THIS IN MIND</p>
                <p class="text-xs font-medium text-[#927D84]">Progress over perfection.</p>
            </div>
        </div>

    </section>


    {{-- STATISTICS --}}
    <section data-reveal class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="stat-card stat-card-pink group">
            <div class="relative z-10 flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold tracking-wider text-[#927D84]">TOTAL MEMORIES</p>
                    <h3 class="mt-4 text-4xl font-black text-[#49383E]">
                        {{ $activities->total() }}
                    </h3>
                    <p class="mt-2 text-xs text-[#B98291]">Activities recorded ♡</p>
                </div>
                <div class="stat-icon">📔</div>
            </div>
            <span class="stat-watermark">✿</span>
        </div>

        <div class="stat-card stat-card-cream group">
            <div class="relative z-10 flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold tracking-wider text-[#927D84]">PHOTO COLLECTION</p>
                    <h3 class="mt-4 text-4xl font-black text-[#49383E]">
                        {{ $activities->getCollection()->sum(fn($activity) => $activity->photos->count()) }}
                    </h3>
                    <p class="mt-2 text-xs text-[#B98291]">Photos on this page ✧</p>
                </div>
                <div class="stat-icon">📷</div>
            </div>
            <span class="stat-watermark">♡</span>
        </div>

        <div class="stat-card stat-card-lilac group sm:col-span-2 xl:col-span-1">
            <div class="relative z-10 flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold tracking-wider text-[#927D84]">JOURNAL PAGE</p>
                    <h3 class="mt-4 text-4xl font-black text-[#49383E]">
                        {{ $activities->currentPage() }}
                        <span class="text-lg font-semibold text-[#B98291]">/ {{ $activities->lastPage() }}</span>
                    </h3>
                    <p class="mt-2 text-xs text-[#B98291]">Keep turning the pages ✦</p>
                </div>
                <div class="stat-icon">🌸</div>
            </div>
            <span class="stat-watermark">✧</span>
        </div>

    </section>


    {{-- DECORATIVE QUOTE --}}
    <section data-reveal class="relative overflow-hidden rounded-[28px] border border-white bg-[#F7E9ED] px-7 py-7 md:px-10">

        <span class="absolute -right-3 -top-10 font-serif text-[170px] leading-none text-white/50">“</span>

        <div class="relative z-10 flex items-center gap-5">
            <div class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/80 text-2xl text-[#B98291] shadow-sm sm:flex">
                ✨
            </div>

            <div>
                <p class="font-serif text-lg italic leading-relaxed text-[#72565F] md:text-xl">
                    "Small steps every day lead to beautiful destinations."
                </p>
                <p class="mt-2 text-[10px] font-bold tracking-[0.2em] text-[#B98291]">
                    A LITTLE REMINDER FOR YOU
                </p>
            </div>
        </div>

    </section>


    {{-- ACTIVITY COLLECTION --}}
    <section data-reveal class="space-y-6">

        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

            <div>
                <p class="text-[10px] font-extrabold tracking-[0.25em] text-[#B98291]">
                    THE MEMORY ARCHIVE
                </p>

                <h2 class="mt-2 text-3xl font-black tracking-tight text-[#49383E]">
                    Your activities<span class="text-[#B98291]">.</span>
                </h2>

                <p class="mt-2 text-sm text-[#927D84]">
                    All the moments, lessons, and experiences you've collected.
                </p>
            </div>

            <div class="relative w-full lg:max-w-sm">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-[#B98291]">⌕</span>

                <input
                    id="activitySearch"
                    type="search"
                    placeholder="Find a memory..."
                    class="w-full rounded-2xl border border-[#F0DEE3] bg-white/90 py-3.5 pl-11 pr-4 text-sm text-[#49383E] shadow-sm outline-none transition-all duration-300 placeholder:text-[#C3AAB2] focus:border-[#B98291] focus:ring-4 focus:ring-[#E8C4CE]/30"
                >
            </div>

        </div>


        {{-- FILTER BUTTONS --}}
        <div class="flex flex-wrap items-center gap-2">

            <button type="button" data-filter="all" class="activity-filter active-filter">
                All memories
            </button>

            <button type="button" data-filter="photos" class="activity-filter">
                📷 With photos
            </button>

            <button type="button" data-filter="no-photos" class="activity-filter">
                ♡ Without photos
            </button>

            <span class="ml-auto hidden text-xs text-[#B98291] sm:inline">
                {{ $activities->total() }} entries in total ✦
            </span>

        </div>


        {{-- ACTIVITY LIST --}}
        <div id="activityList" class="grid gap-6">

            @forelse($activities as $activity)

                <article
                    data-activity-card
                    data-title="{{ strtolower($activity->title) }}"
                    data-description="{{ strtolower($activity->description) }}"
                    data-photo-count="{{ $activity->photos->count() }}"
                    class="activity-journal-card group relative overflow-hidden rounded-[30px] border border-[#F0E2E6] bg-white shadow-[0_10px_35px_rgba(185,130,145,0.06)] transition-all duration-500 hover:-translate-y-1 hover:border-[#DDBBC5] hover:shadow-[0_22px_50px_rgba(185,130,145,0.14)]">

                    {{-- Card color strip --}}
                    <div class="h-1.5 bg-gradient-to-r from-[#FCEEF1] via-[#D9AAB7] to-[#E8C4CE]"></div>

                    <div class="relative p-6 md:p-8">

                        {{-- Decorative corner --}}
                        <div class="pointer-events-none absolute -right-12 -top-14 h-36 w-36 rounded-full bg-[#FCEEF1]/70 transition-transform duration-700 group-hover:scale-150"></div>

                        <div class="relative z-10">

                            <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">

                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <span class="rounded-full bg-[#FCEEF1] px-3 py-1.5 text-[10px] font-extrabold tracking-widest text-[#B98291]">
                                            JOURNAL ENTRY
                                        </span>

                                        <span class="text-xs font-medium text-[#A58E96]">
                                            {{ $activity->activity_date->format('d F Y') }}
                                        </span>

                                    </div>

                                    <h3 class="mt-4 text-xl font-extrabold text-[#49383E] transition-colors duration-300 group-hover:text-[#A66F7E] md:text-2xl">
                                        {{ $activity->title }}
                                    </h3>

                                    <p class="mt-3 max-w-3xl text-sm leading-7 text-[#927D84]">
                                        {{ Str::limit($activity->description, 230) }}
                                    </p>

                                </div>

                                <a href="{{ route('activities.show', $activity) }}"
                                   class="inline-flex shrink-0 items-center justify-center gap-3 rounded-2xl border border-[#E8C4CE] bg-[#FFF9FA] px-5 py-3 text-xs font-bold text-[#A66F7E] transition-all duration-300 hover:border-[#B98291] hover:bg-[#B98291] hover:text-white">
                                    Explore memory
                                    <span class="transition-transform duration-300 group-hover:translate-x-1">↗</span>
                                </a>

                            </div>


                            {{-- Photo Gallery --}}
                            @if($activity->photos->isNotEmpty())

                                <div class="mt-7">

                                    <div class="mb-3 flex items-center justify-between">
                                        <p class="text-[10px] font-extrabold tracking-[0.2em] text-[#B98291]">
                                            LITTLE MOMENTS
                                        </p>

                                        <span class="rounded-full bg-[#FFF5F7] px-3 py-1 text-[10px] font-bold text-[#B98291]">
                                            {{ $activity->photos->count() }} photos
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">

                                        @foreach($activity->photos as $photo)

                                            <a href="{{ asset('storage/' . $photo->image_path) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="journal-photo group/photo relative block overflow-hidden rounded-2xl bg-[#FCEEF1]">

                                                <img
                                                    src="{{ asset('storage/' . $photo->image_path) }}"
                                                    alt="Dokumentasi {{ $activity->title }}"
                                                    loading="lazy"
                                                    class="h-32 w-full object-cover transition duration-700 group-hover/photo:scale-110"
                                                >

                                                <div class="absolute inset-0 flex items-center justify-center bg-[#49383E]/30 opacity-0 transition duration-300 group-hover/photo:opacity-100">
                                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-lg text-[#B98291] shadow-lg">
                                                        ↗
                                                    </span>
                                                </div>

                                            </a>

                                        @endforeach

                                    </div>

                                </div>

                            @else

                                <div class="mt-6 inline-flex items-center gap-2 rounded-xl border border-dashed border-[#E8C4CE] bg-[#FFFAFB] px-4 py-3 text-xs text-[#B98291]">
                                    <span>♡</span>
                                    A memory waiting for its photographs.
                                </div>

                            @endif


                            {{-- Footer --}}
                            <div class="mt-7 flex items-center justify-between border-t border-[#F5EDEF] pt-5">
                                <p class="text-[10px] font-medium text-[#B9A5AC]">
                                    Added on {{ $activity->created_at->format('d M Y') }}
                                </p>

                                <span class="text-lg text-[#D9AAB7] transition-all duration-300 group-hover:scale-125 group-hover:rotate-12">
                                    ♡
                                </span>
                            </div>

                        </div>
                    </div>
                </article>

            @empty

                <div class="rounded-[32px] border border-dashed border-[#E8C4CE] bg-white/90 px-6 py-16 text-center shadow-sm">

                    <div class="empty-heart mx-auto flex h-24 w-24 items-center justify-center rounded-[32px] bg-[#FCEEF1] text-5xl text-[#B98291]">
                        ♡
                    </div>

                    <p class="mt-7 text-[10px] font-extrabold tracking-[0.25em] text-[#B98291]">
                        A BRAND NEW BEGINNING
                    </p>

                    <h3 class="mt-3 text-2xl font-black text-[#49383E]">
                        Your story is waiting.
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-[#927D84]">
                        Belum ada aktivitas yang tercatat. Mulai isi jurnalmu
                        dengan pengalaman PKL pertama yang berkesan!
                    </p>

                    <a href="{{ route('activities.create') }}"
                       class="mt-7 inline-flex items-center gap-3 rounded-2xl bg-[#B98291] px-6 py-4 text-sm font-bold text-white shadow-lg shadow-[#B98291]/20 transition-all duration-300 hover:-translate-y-1 hover:bg-[#A66F7E]">
                        <span>+</span>
                        Create your first memory
                    </a>

                    <div class="mt-7 text-xl tracking-[0.6em] text-[#D9AAB7]">✦ ♡ ✧</div>

                </div>

            @endforelse

            <div id="noSearchResult" class="hidden rounded-3xl border border-[#F0E2E6] bg-white p-12 text-center">
                <div class="text-4xl">🔎</div>
                <h3 class="mt-4 font-bold text-[#49383E]">No memories found</h3>
                <p class="mt-2 text-sm text-[#927D84]">Try another keyword or change your filter.</p>
            </div>

        </div>


        {{-- PAGINATION --}}
        @if($activities->hasPages())
            <div class="rounded-2xl border border-[#F0E2E6] bg-white/90 p-5 shadow-sm">
                {{ $activities->links() }}
            </div>
        @endif

    </section>


    {{-- FINAL SECTION --}}
    <section data-reveal class="relative overflow-hidden rounded-[32px] border border-white bg-gradient-to-r from-[#FCEEF1] via-[#FFFDFC] to-[#E8C4CE] px-7 py-10 text-center">

        <span class="absolute left-8 top-5 animate-float text-2xl text-[#B98291]">✦</span>
        <span class="absolute right-10 top-8 animate-float-delayed text-2xl text-[#B98291]">♡</span>
        <span class="absolute bottom-5 left-[20%] animate-float-delayed text-xl text-[#D9AAB7]">✧</span>

        <div class="relative z-10">
            <div class="text-3xl text-[#B98291]">✿</div>

            <h3 class="mt-4 font-serif text-2xl italic text-[#49383E] md:text-3xl">
                Keep your memories close.
            </h3>

            <p class="mt-3 text-xs leading-6 text-[#927D84]">
                One experience, one lesson, one beautiful memory at a time.
            </p>

            <p class="mt-5 text-xs font-bold tracking-[0.2em] text-[#B98291]">
                WITH LOVE, PKL JOURNAL ♡
            </p>
        </div>

    </section>

</div>


{{-- SEARCH, FILTER & REVEAL INTERACTIONS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('activitySearch');
    const cards = [...document.querySelectorAll('[data-activity-card]')];
    const filterButtons = document.querySelectorAll('[data-filter]');
    const noResult = document.getElementById('noSearchResult');

    let currentFilter = 'all';

    function updateCards() {
        const keyword = search ? search.value.toLowerCase().trim() : '';
        let visibleCount = 0;

        cards.forEach(card => {
            const title = card.dataset.title || '';
            const description = card.dataset.description || '';
            const photoCount = Number(card.dataset.photoCount || 0);

            const matchesSearch =
                title.includes(keyword) || description.includes(keyword);

            const matchesFilter =
                currentFilter === 'all' ||
                (currentFilter === 'photos' && photoCount > 0) ||
                (currentFilter === 'no-photos' && photoCount === 0);

            const visible = matchesSearch && matchesFilter;

            card.classList.toggle('hidden', !visible);

            if (visible) visibleCount++;
        });

        if (noResult) {
            noResult.classList.toggle('hidden', visibleCount !== 0);
        }
    }

    if (search) {
        search.addEventListener('input', updateCards);
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            currentFilter = this.dataset.filter;

            filterButtons.forEach(item => {
                item.classList.remove('active-filter');
            });

            this.classList.add('active-filter');
            updateCards();
        });
    });


    // Reveal sections on scroll
    const revealElements = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });

        revealElements.forEach(element => {
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach(element => {
            element.classList.add('is-revealed');
        });
    }

});
</script>
@endsection