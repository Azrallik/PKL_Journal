
@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

@php
    $hour = now()->hour;

    $greeting = $hour < 11
        ? 'Good Morning'
        : ($hour < 15
            ? 'Good Afternoon'
            : ($hour < 19 ? 'Good Evening' : 'Good Night'));

    // Data statistik dari database
    $totalActivities = $totalActivities ?? 0;
    $totalPhotos = $totalPhotos ?? 0;

    // Dashboard menerima Collection, bukan Paginator
    $activities = $activities ?? collect();

    // Aktivitas terbaru
    $latestActivity = $activities->first();

    // Jumlah aktivitas yang memiliki dokumentasi
    $activitiesWithPhotos = $activities->filter(
        fn ($activity) => $activity->photos->isNotEmpty()
    )->count();

    // Data grafik dikirim langsung dari route Dashboard
    $weeklyActivity = $weeklyActivity ?? collect();

    // Nilai maksimum untuk skala grafik
    $maxWeeklyActivity = max(1, $weeklyActivity->max('value') ?? 0);

    // Statistik Dashboard
    $statistics = [
        [
            'title' => 'Total Activities',
            'value' => $totalActivities,
            'description' => 'All recorded activities',
            'icon' => 'book',
            'accent' => 'bg-[#FCEEF1]',
        ],
        [
            'title' => 'Documentation',
            'value' => $totalPhotos,
            'description' => 'Photos uploaded',
            'icon' => 'image',
            'accent' => 'bg-[#F7EEF5]',
        ],
        [
            'title' => 'Latest Activities',
            'value' => $activities->count(),
            'description' => 'Displayed on this page',
            'icon' => 'clock',
            'accent' => 'bg-[#EEF5F0]',
        ],
        [
            'title' => 'With Documentation',
            'value' => $activitiesWithPhotos,
            'description' => 'Among latest activities',
            'icon' => 'check',
            'accent' => 'bg-[#FBF3E9]',
        ],
    ];
@endphp

<div class="max-w-[1550px] mx-auto space-y-8">

    {{-- WELCOME BANNER --}}
    <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#FFFEFC] via-[#FFF9FA] to-[#F8E7EC] border border-white soft-shadow">

        <div class="absolute -right-20 -top-28 w-80 h-80 rounded-full bg-[#E8C4CE]/25 float-decoration"></div>

        <div class="absolute right-44 -bottom-28 w-56 h-56 rounded-full border-[35px] border-white/50 float-decoration-delay"></div>

        <div class="absolute right-[35%] top-8 w-3 h-3 rounded-full bg-[#E8C4CE]/70"></div>

        <div class="absolute right-[28%] bottom-10 w-5 h-5 rounded-full bg-[#B98291]/20"></div>

        <div class="relative z-10 p-6 md:p-9 xl:p-11 flex items-center justify-between gap-8">

            <div class="max-w-2xl">

                <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-white/80 border border-[#F3E3E7] text-[9px] font-extrabold uppercase tracking-[1.5px] text-[#A76F80]">

                    <span class="w-2 h-2 rounded-full bg-[#B98291] animate-pulse"></span>

                    Your Internship Workspace

                </span>

                <h1 class="mt-5 text-[27px] sm:text-3xl xl:text-[42px] leading-[1.2] font-extrabold tracking-tight text-[#49383E]">

                    {{ $greeting }},

                    <span class="text-[#B98291]">
                        {{ auth()->user()->name ?? 'Participant' }}!
                    </span>

                </h1>

                <p class="mt-4 max-w-xl text-xs md:text-sm leading-7 text-[#927D84]">

                    Welcome back to your personal internship journal.

                    Capture your daily experiences, celebrate your progress,
                    and turn every learning moment into something meaningful.

                </p>

                <div class="mt-7 flex flex-wrap gap-3">

                    <a href="{{ route('activities.create') }}"
                       class="inline-flex items-center gap-2.5 px-5 py-3.5 rounded-xl bg-[#B98291] hover:bg-[#A76F80] text-white text-[11px] font-extrabold shadow-lg shadow-[#B98291]/20 hover:-translate-y-1 transition duration-300">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                        </svg>

                        Add New Activity

                    </a>

                    <a href="#recent-activities"
                       class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/80 border border-[#F0DDE2] hover:bg-white text-[#927D84] text-[11px] font-bold transition duration-300">

                        Explore Journal

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 18 6-6-6-6"/>
                        </svg>

                    </a>

                </div>
            </div>

            {{-- JOURNAL ILLUSTRATION --}}
            <div class="hidden md:flex relative shrink-0 w-44 h-44 xl:w-52 xl:h-52 items-center justify-center float-decoration">

                <div class="absolute inset-0 rounded-full bg-white/50 border border-white"></div>

                <div class="absolute inset-5 rounded-full bg-gradient-to-br from-[#FCEEF1] to-[#E8C4CE] shadow-inner"></div>

                <div class="relative w-24 h-28 rounded-2xl bg-[#FFFEFC] shadow-xl shadow-[#B98291]/15 rotate-[-8deg] flex flex-col items-center justify-center">

                    <div class="w-12 h-12 rounded-full bg-[#FCEEF1] flex items-center justify-center">

                        <svg class="w-7 h-7 text-[#B98291]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="1.5"
                                d="M12 21s-8-4.5-8-11a4.5 4.5 0 018-2.8A4.5 4.5 0 0120 10c0 6.5-8 11-8 11z"/>
                        </svg>

                    </div>

                    <div class="mt-3 space-y-1.5">
                        <div class="w-12 h-1 rounded-full bg-[#E8C4CE]"></div>
                        <div class="w-8 h-1 rounded-full bg-[#F3E3E7]"></div>
                    </div>

                </div>

                <div class="absolute top-5 right-1 w-9 h-9 rounded-xl bg-white shadow-lg flex items-center justify-center rotate-12">
                    <span class="text-[#B98291] text-lg">✦</span>
                </div>

                <div class="absolute bottom-7 left-0 w-9 h-9 rounded-xl bg-white shadow-lg flex items-center justify-center -rotate-12">
                    <span class="text-[#B98291] text-lg">♡</span>
                </div>

            </div>

        </div>
    </section>


    {{-- STATISTICS --}}
    <section>

        <div class="flex flex-wrap items-end justify-between gap-3 mb-5">

            <div>
                <div class="flex items-center gap-2">
                    <span class="w-1 h-5 rounded-full bg-[#B98291]"></span>
                    <h2 class="text-lg font-extrabold tracking-tight">Your Overview</h2>
                </div>

                <p class="text-[11px] text-[#927D84] mt-1.5 ml-3">
                    A quick look at your internship achievements.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 bg-white border border-[#F1E5E8] px-3.5 py-2 rounded-xl text-[10px] font-bold text-[#927D84]">

                <svg class="w-3.5 h-3.5 text-[#B98291]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path stroke-linecap="round" stroke-width="1.5" d="M16 2v4M8 2v4M3 9h18"/>
                </svg>

                {{ now()->translatedFormat('F Y') }}

            </span>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            @foreach($statistics as $stat)

                <article class="dashboard-card relative overflow-hidden bg-[#FFFEFC] border border-[#F1E5E8] rounded-2xl p-5 soft-shadow">

                    <div class="absolute -right-7 -top-7 w-24 h-24 rounded-full {{ $stat['accent'] }} opacity-50"></div>

                    <div class="relative flex items-start justify-between gap-3">

                        <div>

                            <p class="text-[11px] font-semibold text-[#927D84]">
                                {{ $stat['title'] }}
                            </p>

                            <h3 class="mt-3 text-[32px] leading-none font-extrabold tracking-tight text-[#49383E]">
                                {{ $stat['value'] }}
                            </h3>

                        </div>

                        <div class="w-11 h-11 rounded-xl {{ $stat['accent'] }} flex items-center justify-center text-[#B98291]">

                            @if($stat['icon'] === 'book')

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-width="1.8" d="M4 5.5A2.5 2.5 0 016.5 3H20v16H6.5A2.5 2.5 0 014 16.5v-11zM4 16.5A2.5 2.5 0 016.5 14H20"/>
                                </svg>

                            @elseif($stat['icon'] === 'image')

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path stroke-linecap="round" stroke-width="1.8" d="m21 15-5-5L5 21"/>
                                </svg>

                            @elseif($stat['icon'] === 'clock')

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-width="1.8" d="M12 7v5l3 2"/>
                                </svg>

                            @else

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                </svg>

                            @endif

                        </div>

                    </div>

                    <div class="relative mt-6 pt-4 border-t border-[#F3E9EB]">

                        <span class="text-[9px] text-[#B9A3AA]">
                            {{ $stat['description'] }}
                        </span>

                    </div>

                </article>

            @endforeach

        </div>

    </section>


    {{-- ANALYTICS --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- ACTIVITY OVERVIEW --}}
        <div class="xl:col-span-2 bg-[#FFFEFC] rounded-2xl border border-[#F1E5E8] p-5 md:p-7 soft-shadow">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-8">

                <div>

                    <div class="flex items-center gap-2">
                        <span class="w-1 h-5 rounded-full bg-[#B98291]"></span>
                        <h2 class="font-extrabold text-sm">Recent Activity Overview</h2>
                    </div>

                    <p class="text-[10px] text-[#927D84] mt-1.5 ml-3">
                        Activity entries from the latest seven days.
                    </p>

                </div>

                <span class="px-3 py-2 rounded-xl bg-[#FCEEF1] text-[#A76F80] text-[9px] font-extrabold">
                    LAST 7 DAYS
                </span>

            </div>

            <div class="relative h-48">

                <div class="absolute inset-0 flex flex-col justify-between pb-7">

                    @foreach([3, 2, 1, 0] as $line)
                        <div class="border-t border-dashed border-[#F0E6E9] w-full"></div>
                    @endforeach

                </div>

                <div class="relative h-full flex items-end justify-around gap-3 px-2 pb-7">

                    @foreach($weeklyActivity as $item)

                        @php
                            $barHeight = $item['value'] > 0
                                ? max(8, ($item['value'] / $maxWeeklyActivity) * 100)
                                : 0;
                        @endphp

                        <div class="flex-1 h-full flex flex-col justify-end items-center group">

                            <div class="w-full flex-1 flex items-end justify-center">

                                <div class="relative w-full max-w-[42px] rounded-t-xl overflow-hidden bg-[#F8EEF1] h-full flex items-end">

                                    <div
                                        class="w-full rounded-t-xl bg-gradient-to-t from-[#B98291] to-[#E8C4CE] group-hover:from-[#A76F80] group-hover:to-[#D9AAB8] transition-all duration-500"
                                        style="height: {{ $barHeight }}%">
                                    </div>

                                    <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 bg-[#49383E] text-white text-[9px] px-2 py-1 rounded-lg whitespace-nowrap transition">
                                        {{ $item['value'] }} entries
                                    </span>

                                </div>

                            </div>

                            <span class="absolute text-[9px] font-semibold text-[#927D84] mt-3"
                                  style="transform: translateY(27px)">
                                {{ $item['day'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

            <div class="mt-5 pt-4 border-t border-[#F1E5E8] flex items-center justify-between gap-3">

                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#B98291]"></span>
                    <span class="text-[9px] text-[#927D84]">Recorded activities</span>
                </div>

                <span class="text-[9px] text-[#B9A3AA]">
                    Based on database records
                </span>

            </div>

        </div>


        {{-- JOURNAL PROGRESS --}}
        <div class="relative overflow-hidden bg-[#FFFEFC] rounded-2xl border border-[#F1E5E8] p-5 md:p-7 soft-shadow">

            <div class="absolute -right-12 -top-12 w-36 h-36 rounded-full bg-[#FCEEF1]/70"></div>

            <div class="relative">

                <h2 class="font-extrabold text-sm">Your Journal</h2>

                <p class="text-[10px] text-[#927D84] mt-1">
                    A little collection of your experiences.
                </p>

            </div>

            <div class="relative flex flex-col items-center py-7">

                <div class="w-36 h-36 rounded-full flex items-center justify-center shadow-inner bg-gradient-to-br from-[#FCEEF1] to-[#E8C4CE]">

                    <div class="w-[116px] h-[116px] rounded-full bg-[#FFFEFC] flex flex-col items-center justify-center">

                        <span class="text-[34px] font-extrabold tracking-tight text-[#49383E]">
                            {{ $totalActivities }}
                        </span>

                        <span class="text-[9px] font-bold tracking-wide text-[#927D84] uppercase">
                            Entries
                        </span>

                    </div>

                </div>

                <p class="mt-5 text-sm font-extrabold text-[#49383E]">
                    Every Day Matters ♡
                </p>

                <p class="max-w-[210px] text-[10px] text-[#927D84] text-center mt-2 leading-relaxed">
                    Every activity you record becomes part of your internship journey.
                </p>

            </div>

            <div class="relative space-y-3 pt-4 border-t border-[#F1E5E8]">

                <div class="flex justify-between text-[10px]">
                    <span class="text-[#927D84]">Total Activities</span>
                    <span class="font-bold text-[#49383E]">
                        {{ $totalActivities }}
                    </span>
                </div>

                <div class="flex justify-between text-[10px]">
                    <span class="text-[#927D84]">Photo Documentation</span>
                    <span class="font-bold text-[#49383E]">
                        {{ $totalPhotos }}
                    </span>
                </div>

                <div class="flex justify-between text-[10px]">
                    <span class="text-[#927D84]">Latest Entry</span>
                    <span class="font-extrabold text-[#B98291]">
                        {{ $latestActivity
                            ? $latestActivity->activity_date->format('d M Y')
                            : 'No entries yet' }}
                    </span>
                </div>

            </div>

        </div>

    </section>


    {{-- RECENT ACTIVITIES --}}
    <section id="recent-activities">

        <div class="flex flex-wrap justify-between items-end gap-3 mb-5">

            <div>

                <div class="flex items-center gap-2">
                    <span class="w-1 h-5 rounded-full bg-[#B98291]"></span>
                    <h2 class="text-lg font-extrabold tracking-tight">Recent Activities</h2>
                </div>

                <p class="text-[10px] text-[#927D84] mt-1.5 ml-3">
                    Your latest internship memories and experiences.
                </p>

            </div>

            <a href="{{ route('activities.index') }}"
               class="inline-flex items-center gap-2 text-[10px] font-extrabold text-[#B98291] hover:text-[#8D5D6D] transition">

                View All Activities

                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 18 6-6-6-6"/>
                </svg>

            </a>

        </div>


        @if($activities->isNotEmpty())

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                @foreach($activities as $activity)

                    @php
                        $firstPhoto = $activity->photos->first();
                    @endphp

                    <article class="dashboard-card group bg-[#FFFEFC] border border-[#F1E5E8] rounded-2xl overflow-hidden soft-shadow">

                        {{-- VISUAL HEADER --}}
                        <div class="relative h-44 overflow-hidden bg-gradient-to-br from-[#F4DDE4] to-[#E8C4CE]">

                            @if($firstPhoto)

                                <img
                                    src="{{ asset('storage/' . $firstPhoto->image_path) }}"
                                    alt="Documentation for {{ $activity->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                >

                                <div class="absolute inset-0 bg-gradient-to-t from-[#49383E]/30 to-transparent"></div>

                            @else

                                <div class="absolute -right-8 -top-14 w-44 h-44 rounded-full bg-white/25"></div>

                                <div class="absolute -left-10 -bottom-20 w-48 h-48 rounded-full border-[25px] border-white/20"></div>

                                <div class="relative z-10 h-full flex items-center justify-center">

                                    <div class="w-20 h-20 rounded-[25px] bg-white/55 backdrop-blur-sm border border-white/60 flex items-center justify-center shadow-lg shadow-[#A76F80]/10 group-hover:scale-110 group-hover:rotate-3 transition duration-500">

                                        <svg class="w-10 h-10 text-[#A76F80]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-width="1.5"
                                                d="M4 5h16M4 10h16M4 15h10M4 20h7"/>
                                        </svg>

                                    </div>

                                </div>

                            @endif

                            <span class="absolute top-4 left-4 z-10 px-3 py-1.5 rounded-full bg-white/85 backdrop-blur text-[8px] font-extrabold uppercase tracking-wider text-[#8D5D6D]">

                                Journal Entry

                            </span>

                            @if($activity->photos->count() > 0)

                                <span class="absolute bottom-4 right-4 z-10 px-3 py-1.5 rounded-full bg-white/85 backdrop-blur text-[8px] font-extrabold text-[#8D5D6D]">

                                    <span class="inline-flex items-center gap-1">

                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-width="1.8" d="m21 15-5-5L5 21"/>
                                        </svg>

                                        {{ $activity->photos->count() }} Photos

                                    </span>

                                </span>

                            @endif

                        </div>


                        {{-- CARD CONTENT --}}
                        <div class="p-5">

                            <div class="flex items-center justify-between gap-2">

                                <span class="text-[9px] text-[#B9A3AA] font-medium">

                                    {{ $activity->activity_date->format('d M Y') }}

                                </span>

                                <span class="inline-flex items-center gap-1.5 text-[8px] font-extrabold text-[#A76F80] bg-[#FCEEF1] px-2.5 py-1.5 rounded-full">

                                    <span class="w-1.5 h-1.5 rounded-full bg-[#B98291]"></span>

                                    Recorded

                                </span>

                            </div>

                            <h3 class="mt-3 text-sm font-extrabold tracking-tight text-[#49383E]">

                                {{ $activity->title }}

                            </h3>

                            <p class="mt-2 text-[10px] leading-relaxed text-[#927D84] min-h-[36px]">

                                {{ \Illuminate\Support\Str::limit($activity->description, 110) }}

                            </p>

                            <div class="mt-5 pt-4 border-t border-[#F1E5E8] flex items-center justify-between">

                                <span class="inline-flex items-center gap-1.5 text-[9px] text-[#B9A3AA]">

                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-width="1.5" d="M12 7v5l3 2"/>
                                    </svg>

                                    {{ $activity->created_at->format('H:i') }}

                                </span>

                                <a href="{{ route('activities.show', $activity) }}"
                                   class="text-[9px] font-extrabold text-[#B98291] hover:text-[#8D5D6D] transition">

                                    View Details

                                    <span class="ml-1">→</span>

                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="bg-[#FFFEFC] border border-dashed border-[#E8C4CE] rounded-[24px] px-6 py-14 text-center soft-shadow">

                <div class="w-20 h-20 mx-auto rounded-full bg-[#FCEEF1] flex items-center justify-center">

                    <svg class="w-9 h-9 text-[#B98291]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>

                </div>

                <h3 class="mt-5 text-base font-extrabold text-[#49383E]">
                    Your journal is waiting for its first story!
                </h3>

                <p class="mt-2 max-w-md mx-auto text-[11px] leading-6 text-[#927D84]">
                    You haven't recorded any internship activities yet.
                    Start documenting your daily experiences.
                </p>

                <a href="{{ route('activities.create') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-[#B98291] hover:bg-[#A76F80] text-white text-[10px] font-extrabold transition duration-300 hover:-translate-y-1">

                    <span>+</span>
                    Create Your First Activity

                </a>

            </div>

        @endif

    </section>


    {{-- MOTIVATION FOOTER --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#F5E2E7] via-[#FCEEF1] to-[#F7E9EC] border border-[#EEDCE1] px-6 py-7 text-center">

        <div class="absolute left-8 top-4 text-2xl text-[#B98291]/30">✦</div>

        <div class="absolute right-8 bottom-3 text-2xl text-[#B98291]/30">♡</div>

        <p class="relative text-sm font-extrabold text-[#49383E]">
            "Small steps every day lead to beautiful achievements."
        </p>

        <p class="relative mt-2 text-[8px] font-extrabold tracking-[2.5px] uppercase text-[#A76F80]">
            Your Internship Journey
        </p>

    </section>

</div>

@endsection