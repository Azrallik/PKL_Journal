
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PKL Journal') | Internship Workspace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --baby-pink: #FCEEF1;
            --dusty-pink: #E8C4CE;
            --rose: #B98291;
            --white: #FFFEFC;
            --ink: #49383E;
            --muted: #927D84;
            --border: #F1E5E8;
            --rose-dark: #A76F80;
            --rose-light: #F8E7EC;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', 'Segoe UI', sans-serif;
            background:
                radial-gradient(circle at 90% 5%, rgba(232,196,206,.18), transparent 25%),
                linear-gradient(135deg, #FFFDFC 0%, #FFF9FA 50%, #FFF6F8 100%);
            color: var(--ink);
            min-height: 100vh;
        }

        .dashboard-shell {
            min-height: 100vh;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            width: 260px;
            min-width: 260px;
            background: rgba(255,253,252,.96);
            border-right: 1px solid rgba(241,229,232,.9);
            display: flex;
            flex-direction: column;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 50;
            transition: width .3s ease;
            box-shadow: 8px 0 35px rgba(120,75,90,.035);
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-brand {
            min-height: 112px;
            padding: 25px 24px;
            border-bottom: 1px solid #F5EAED;
            background: linear-gradient(
                135deg,
                rgba(252,238,241,.55),
                rgba(255,253,252,.2)
            );
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, #FCEEF1, #E8C4CE);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A76F80;
            box-shadow: 0 7px 18px rgba(185,130,145,.16);
            border: 1px solid rgba(255,255,255,.9);
        }

        .brand-text h1 {
            color: var(--ink);
        }

        .brand-text p {
            color: var(--rose);
        }

        .sidebar-section-label {
            color: #B9A3AA;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 14px;
            color: #927D84;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .1px;
            transition: all .25s ease;
            border: 1px solid transparent;
        }

        .sidebar-link:hover {
            background: linear-gradient(135deg, #FFF5F7, #FCEEF1);
            color: #A76F80;
            border-color: #F5E4E9;
            transform: translateX(3px);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #FCEEF1, #F8E7EC);
            color: #A76F80;
            border-color: #F2DDE3;
            box-shadow: inset 3px 0 #B98291, 0 5px 15px rgba(185,130,145,.07);
        }

        .sidebar-link svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .sidebar-note {
            background: linear-gradient(135deg, #FCEEF1, #F8E7EC);
            border: 1px solid rgba(255,255,255,.9);
            box-shadow: 0 7px 20px rgba(185,130,145,.07);
        }

        .sidebar-footer {
            border-top: 1px solid #F1E5E8;
            background: linear-gradient(180deg, rgba(255,253,252,.2), #FFF9FA);
        }

        .sidebar-avatar,
        .topbar-avatar {
            background: linear-gradient(135deg, #FCEEF1, #E8C4CE);
            color: #A76F80;
            border: 2px solid white;
            box-shadow: 0 5px 14px rgba(185,130,145,.13);
        }

        /* =====================================
           MAIN AREA
        ===================================== */

        .main-area {
            margin-left: 260px;
            min-width: 0;
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .topbar {
            min-height: 88px;
            padding: 17px 38px;
            background: rgba(255,253,252,.88);
            border-bottom: 1px solid rgba(241,229,232,.9);
            backdrop-filter: blur(18px);
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: 0 5px 22px rgba(120,75,90,.025);
        }

        .topbar-heading-marker {
            width: 4px;
            height: 22px;
            border-radius: 999px;
            background: linear-gradient(to bottom, #B98291, #E8C4CE);
            flex-shrink: 0;
        }

        .topbar-date {
            background: #FFF8FA;
            border: 1px solid #F1E5E8;
            box-shadow: 0 3px 10px rgba(120,75,90,.025);
        }

        /* =====================================
           PAGE CONTENT
        ===================================== */

        .page-content {
            padding: 32px 38px 45px;
            min-height: calc(100vh - 88px);
            position: relative;
            isolation: isolate;
        }

        .page-content::before {
            content: "";
            position: fixed;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(232,196,206,.12);
            top: 170px;
            right: -160px;
            pointer-events: none;
            z-index: -1;
        }

        .page-content::after {
            content: "";
            position: fixed;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            border: 30px solid rgba(252,238,241,.45);
            bottom: -80px;
            left: 280px;
            pointer-events: none;
            z-index: -1;
        }

        /* =====================================
           SHARED DASHBOARD COMPONENTS
        ===================================== */

        .soft-shadow {
            box-shadow: 0 8px 28px rgba(120,75,90,.055);
        }

        .dashboard-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(120,75,90,.10);
        }

        .float-decoration {
            animation: floatDecoration 6s ease-in-out infinite;
        }

        .float-decoration-delay {
            animation: floatDecoration 7s ease-in-out infinite;
            animation-delay: 1.5s;
        }

        @keyframes floatDecoration {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-9px);
            }
        }

        /* =====================================
           FOOTER
        ===================================== */

        .main-footer {
            border-top: 1px solid #F1E5E8;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .main-area {
                margin-left: 220px;
            }

            .topbar {
                padding-left: 25px;
                padding-right: 25px;
            }

            .page-content {
                padding: 25px;
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                width: 74px;
                min-width: 74px;
            }

            .sidebar-brand {
                padding: 20px 15px;
                min-height: 85px;
                display: flex;
                justify-content: center;
            }

            .brand-text,
            .sidebar-label,
            .sidebar-link span,
            .sidebar-section-label,
            .sidebar-footer-text {
                display: none !important;
            }

            .sidebar-link {
                justify-content: center;
                padding: 14px 10px;
                margin-left: 9px;
                margin-right: 9px;
            }

            .sidebar-link svg {
                width: 21px;
                height: 21px;
            }

            .sidebar-note {
                display: none;
            }

            .sidebar-footer {
                padding: 12px 8px;
            }

            .sidebar-footer .flex.items-center {
                justify-content: center;
                padding: 0;
            }

            .sidebar-footer form button {
                justify-content: center;
                padding: 14px 10px;
            }

            .main-area {
                margin-left: 74px;
            }

            .topbar {
                min-height: 75px;
                padding: 14px 18px;
            }

            .page-content {
                padding: 20px 16px 35px;
            }

            .topbar-user-details {
                display: none;
            }

            .page-content::after {
                left: 90px;
            }
        }

        @media (max-width: 480px) {
            .topbar {
                padding: 13px 14px;
            }

            .page-content {
                padding: 16px 12px 30px;
            }

            .topbar h2 {
                font-size: 16px;
            }

            .topbar-date {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .float-decoration,
            .float-decoration-delay {
                animation: none;
            }

            .dashboard-card,
            .sidebar-link {
                transition: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="dashboard-shell">

    {{-- =====================================
         SIDEBAR
    ====================================== --}}
    <aside class="sidebar">

        {{-- BRAND --}}
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3">

                <div class="brand-icon">
                    <svg class="w-6 h-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 21s-8-4.5-8-11a4.5 4.5 0 018-2.8A4.5 4.5 0 0120 10c0 6.5-8 11-8 11z"/>
                    </svg>
                </div>

                <div class="brand-text">
                    <h1 class="text-[17px] font-extrabold tracking-tight">
                        PKL Journal
                    </h1>

                    <p class="text-[9px] tracking-[1.5px] uppercase font-extrabold">
                        Your Little Journey
                    </p>
                </div>

            </a>
        </div>


        {{-- NAVIGATION --}}
        <div class="px-4 pt-8 flex-1">

            <p class="sidebar-section-label px-3 mb-4 text-[9px] font-extrabold uppercase tracking-[2px]">
                Workspace
            </p>

            <nav>

                {{-- DASHBOARD --}}
                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="8" height="8" rx="2" stroke-width="1.7"/>
                        <rect x="13" y="3" width="8" height="5" rx="2" stroke-width="1.7"/>
                        <rect x="13" y="10" width="8" height="11" rx="2" stroke-width="1.7"/>
                        <rect x="3" y="13" width="8" height="8" rx="2" stroke-width="1.7"/>
                    </svg>

                    <span>Dashboard</span>
                </a>


                {{-- ACTIVITIES --}}
                <a href="{{ route('activities.index') }}"
                   title="My Activities"
                   class="sidebar-link {{ request()->routeIs('activities.index', 'activities.show') ? 'active' : '' }}">

                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>

                    <span>My Activities</span>
                </a>


                {{-- CREATE ACTIVITY --}}
                <a href="{{ route('activities.create') }}"
                   title="Write Activity"
                   class="sidebar-link {{ request()->routeIs('activities.create') ? 'active' : '' }}">

                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4 11.5-11.5z"/>
                    </svg>

                    <span>Write Activity</span>
                </a>

            </nav>


            {{-- DECORATIVE NOTE --}}
            <div class="sidebar-label sidebar-note mt-10 p-4 rounded-[20px]">

                <div class="text-xl text-[#B98291]">✦</div>

                <p class="mt-2 text-[10px] font-extrabold text-[#8D5D6D]">
                    Keep Growing!
                </p>

                <p class="mt-1 text-[9px] leading-relaxed text-[#927D84]">
                    Every little experience is part of your story.
                </p>

                <div class="mt-3 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#B98291]"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E8C4CE]"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F3E3E7]"></span>
                </div>

            </div>

        </div>


        {{-- SIDEBAR FOOTER --}}
        <div class="sidebar-footer p-4">

            <div class="flex items-center gap-3 px-2 mb-4">

                <div class="sidebar-avatar w-9 h-9 shrink-0 rounded-full flex items-center justify-center font-extrabold text-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                </div>

                <div class="sidebar-footer-text min-w-0">
                    <p class="text-[10px] font-extrabold text-[#49383E] truncate">
                        {{ auth()->user()->name ?? 'Participant' }}
                    </p>

                    <p class="text-[9px] text-[#B9A3AA]">
                        Internship Participant
                    </p>
                </div>

            </div>


            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        title="Logout"
                        class="sidebar-link w-full hover:bg-[#FCEEF1] hover:text-[#A76F80]">

                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4m7 14 5-5-5-5m5 5H9"/>
                    </svg>

                    <span>Logout</span>

                </button>
            </form>

        </div>

    </aside>


    {{-- =====================================
         MAIN AREA
    ====================================== --}}
    <div class="main-area">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="flex items-center justify-between gap-4 h-full">

                {{-- PAGE TITLE --}}
                <div class="min-w-0">

                    <div class="flex items-center gap-2">

                        <span class="topbar-heading-marker"></span>

                        <h2 class="text-lg font-extrabold tracking-tight text-[#49383E] truncate">
                            @yield('page-heading', 'Dashboard')
                        </h2>

                    </div>

                    <p class="text-[10px] text-[#B09AA1] mt-1 ml-3">
                        Welcome to your personal internship space.
                    </p>

                </div>


                {{-- RIGHT SIDE --}}
                <div class="flex items-center gap-4 shrink-0">

                    {{-- DATE --}}
                    <div class="topbar-date hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl">

                        <svg class="w-4 h-4 text-[#B98291]"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.6"/>
                            <path stroke-width="1.6"
                                  stroke-linecap="round"
                                  d="M16 2v4M8 2v4M3 9h18"/>
                        </svg>

                        <span class="text-[10px] font-bold text-[#927D84]">
                            {{ now()->translatedFormat('d F Y') }}
                        </span>

                    </div>


                    {{-- USER --}}
                    <div class="flex items-center gap-3">

                        <div class="topbar-user-details text-right">

                            <p class="text-[11px] font-extrabold text-[#49383E]">
                                {{ auth()->user()->name ?? 'Participant' }}
                            </p>

                            <p class="text-[9px] text-[#B09AA1]">
                                My Workspace
                            </p>

                        </div>

                        <div class="topbar-avatar w-10 h-10 rounded-full flex items-center justify-center font-extrabold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                        </div>

                    </div>

                </div>

            </div>

        </header>


        {{-- =====================================
             PAGE CONTENT
        ====================================== --}}
        <main class="page-content">

            @yield('content')


            {{-- FOOTER --}}
            <footer class="main-footer mt-10 pt-5 flex flex-wrap justify-between items-center gap-2">

                <p class="text-[9px] text-[#B9A3AA]">
                    © {{ date('Y') }} PKL Journal. Made with ♡
                </p>

                <p class="text-[9px] text-[#B9A3AA]">
                    Your Internship Journey
                </p>

            </footer>

        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
