<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventKita') — EventKita</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, #142B49 0%, #0D1F36 100%);
        }

        .nav-link {
            transition: all .2s ease;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.09);
            color: white;
            transform: translateX(3px);
        }

        .nav-active {
            background: linear-gradient(90deg, #3568B8, #2855A0);
            color: white !important;
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
        }

        .main-content {
            min-width: 0;
        }

        @media (max-width: 767px) {
            .sidebar {
                position: fixed;
                z-index: 50;
                top: 0;
                bottom: 0;
                left: 0;
                width: 260px;
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(15,23,42,.55);
            }

            .mobile-overlay.show {
                display: block;
            }
        }
    </style>
</head>

<body class="bg-[#F5F7FB] text-slate-800 antialiased">

<div class="min-h-screen flex">

    <!-- Overlay Mobile -->
    <div id="mobileOverlay" class="mobile-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar w-64 min-h-screen flex flex-col shrink-0">

        <!-- Logo -->
        <div class="h-20 px-6 flex items-center gap-3 border-b border-white/10">
            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-calendar-check text-[#193B68] text-xl"></i>
            </div>

            <div>
                <h1 class="text-white text-xl font-extrabold tracking-wide">EventKita</h1>
                <p class="text-blue-200 text-[10px] tracking-widest uppercase">Event Management</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-7 space-y-2">

            <p class="px-3 mb-3 text-[10px] font-bold tracking-[2px] text-blue-300/60 uppercase">
                Menu Utama
            </p>

            <a href="{{ route('dashboard') }}"
               class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm
               {{ request()->routeIs('dashboard') ? 'nav-active font-semibold' : 'text-blue-100' }}">
                <i class="fa-solid fa-house w-5 text-center"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm
               {{ request()->routeIs('categories.*') ? 'nav-active font-semibold' : 'text-blue-100' }}">
                <i class="fa-solid fa-layer-group w-5 text-center"></i>
                <span>Kategori</span>
            </a>

            <a href="{{ route('workshops.index') }}"
               class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm
               {{ request()->routeIs('workshops.*') ? 'nav-active font-semibold' : 'text-blue-100' }}">
                <i class="fa-solid fa-calendar-days w-5 text-center"></i>
                <span>Workshop</span>
            </a>

            <a href="{{ route('participants.index') }}"
               class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm
               {{ request()->routeIs('participants.*') ? 'nav-active font-semibold' : 'text-blue-100' }}">
                <i class="fa-solid fa-users w-5 text-center"></i>
                <span>Peserta</span>
            </a>

            <a href="{{ route('registrations.index') }}"
               class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm
               {{ request()->routeIs('registrations.*') ? 'nav-active font-semibold' : 'text-blue-100' }}">
                <i class="fa-solid fa-clipboard-list w-5 text-center"></i>
                <span>Pendaftaran</span>
            </a>

            <div class="pt-7">
                <p class="px-3 mb-3 text-[10px] font-bold tracking-[2px] text-blue-300/60 uppercase">
                    Informasi
                </p>

                <div class="px-4 py-4 rounded-xl bg-white/5 border border-white/10">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-circle-info text-blue-300"></i>
                        <span class="text-xs text-white font-semibold">EventKita</span>
                    </div>
                    <p class="text-[11px] leading-relaxed text-blue-200/70">
                        Sistem manajemen workshop dan pelatihan kampus.
                    </p>
                </div>
            </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="px-6 py-5 border-t border-white/10">
            <p class="text-[10px] text-blue-200/50 text-center">
                © {{ date('Y') }} EventKita
            </p>
            <p class="text-[10px] text-blue-200/40 text-center mt-1">
                Sistem Manajemen Workshop
            </p>
        </div>

    </aside>

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col min-h-screen">

        <!-- Header -->
        <header class="h-20 bg-white border-b border-slate-200/80 px-5 md:px-8 flex items-center justify-between sticky top-0 z-30">

            <div class="flex items-center gap-4">

                <button type="button"
                        onclick="toggleSidebar()"
                        class="md:hidden w-10 h-10 rounded-xl bg-slate-100 text-[#193B68]">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <h2 class="text-sm md:text-base font-bold text-[#193B68]">
                        @yield('title', 'Dashboard')
                    </h2>
                </div>

            </div>

            <div class="flex items-center gap-3 md:gap-5">

                <a href="{{ route('registrations.create') }}"
                   class="flex items-center gap-2 px-3 md:px-4 py-2.5 rounded-xl bg-[#193B68] hover:bg-[#2855A0] text-white text-xs font-semibold shadow-md shadow-blue-900/10 transition">
                    <i class="fa-solid fa-plus"></i>
                    <span class="hidden sm:inline">Daftar Workshop</span>
                    <span class="sm:hidden">Daftar</span>
                </a>

                <div class="hidden sm:block w-px h-9 bg-slate-200"></div>

                <div class="flex items-center gap-2 md:gap-3">

                    <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-[#193B68]">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-xs font-bold text-slate-700">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-[10px] text-slate-400">Administrator</p>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            title="Logout"
                            class="w-9 h-9 rounded-xl border border-slate-200 text-slate-500 hover:bg-red-50 hover:text-red-600 transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>

            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-5 md:p-8 w-full max-w-[1600px] mx-auto">

            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="px-5 md:px-8 py-5 border-t border-slate-200 bg-white">
            <p class="text-[11px] text-slate-400 text-center">
                EventKita — Sistem Manajemen Workshop dan Pelatihan Kampus
            </p>
        </footer>

    </div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('sidebar-open');
        document.getElementById('mobileOverlay').classList.toggle('show');
    }
</script>

</body>
</html>