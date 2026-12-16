
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — PKL Management System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 9px;
            transition: all .2s ease;
        }

        .menu-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .menu-link.active {
            background: #1A332D;
            color: #6EE7B7;
            border: 1px solid #285044;
            font-weight: 600;
        }

        .menu-link:not(.active) {
            color: #A7B4AF;
        }

        .menu-link:not(.active):hover {
            background: #1B2925;
            color: white;
        }

        .menu-heading {
            padding: 0 12px;
            margin-bottom: 10px;
            color: #718078;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        @media print {
            .no-print { display: none !important; }
            .print-full { margin-left: 0 !important; padding: 0 !important; }
        }
    </style>
</head>

<body class="min-h-screen bg-[#F6F7F5] text-[#14171A] antialiased">

@php
    $user = auth()->user();

    $roleLabels = [
        'admin' => 'Administrator',
        'mahasiswa' => 'Mahasiswa',
        'pembimbing' => $user?->mentor?->isCompany()
            ? 'Pembimbing Perusahaan'
            : 'Pembimbing Kampus',
    ];

    $roleLabel = $roleLabels[$user->role] ?? ucfirst($user->role);

    $navClass = fn (string $pattern) => request()->routeIs($pattern)
        ? 'menu-link active'
        : 'menu-link';
@endphp

<div class="min-h-screen flex">

    <!-- BACKDROP MOBILE -->
    <div id="sidebar-backdrop"
         onclick="toggleSidebar()"
         class="fixed inset-0 z-30 bg-black/50 hidden lg:hidden no-print">
    </div>

    <!-- SIDEBAR -->
    <aside id="app-sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-[#111C18] text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 border-r border-[#26352E] no-print">

        <!-- LOGO -->
        <div class="px-5 py-5 border-b border-[#26352E] flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#0F6B50] flex items-center justify-center text-white font-extrabold text-sm shadow-lg">
                    PKL
                </div>

                <div>
                    <div class="text-sm font-extrabold tracking-wide text-white">
                        PKL MANAGEMENT
                    </div>
                    <div class="text-[10px] text-[#91A69B] uppercase tracking-widest mt-0.5">
                        Academic Portal
                    </div>
                </div>
            </a>

            <button type="button"
                onclick="toggleSidebar()"
                class="lg:hidden text-gray-400 hover:text-white p-1"
                aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- NAVIGATION -->
        <nav class="flex-1 px-3 py-6 space-y-7 overflow-y-auto text-[12.5px]">

            @if ($user->isAdmin())

                <!-- ADMIN DASHBOARD -->
                <div>
                    <p class="menu-heading">Ringkasan</p>

                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}"
                           class="{{ $navClass('admin.dashboard') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            Dashboard Admin
                        </a>

                        <a href="{{ route('admin.monitoring.index') }}"
                           class="{{ $navClass('admin.monitoring.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                            </svg>
                            Monitoring Progres PKL
                        </a>
                    </div>
                </div>

                <!-- DATA MASTER -->
                <div>
                    <p class="menu-heading">Data Master</p>

                    <div class="space-y-1">
                        <a href="{{ route('admin.students.index') }}"
                           class="{{ $navClass('admin.students.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm12 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                            </svg>
                            Data Mahasiswa
                        </a>

                        <a href="{{ route('admin.companies.index') }}"
                           class="{{ $navClass('admin.companies.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01"/>
                            </svg>
                            Mitra Perusahaan
                        </a>

                        <a href="{{ route('admin.mentors.index') }}"
                           class="{{ $navClass('admin.mentors.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 21v-2a8 8 0 0116 0v2"/>
                            </svg>
                            Pembimbing PKL
                        </a>
                    </div>
                </div>

                <!-- OPERASIONAL -->
                <div>
                    <p class="menu-heading">Operasional PKL</p>

                    <div class="space-y-1">
                        <a href="{{ route('admin.registrations.index') }}"
                           class="{{ $navClass('admin.registrations.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 5H7a2 2 0 00-2 2v13h14V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0H9zm-1 8h8m-8 4h8"/>
                            </svg>
                            Pendaftaran & Verifikasi
                        </a>

                        <a href="{{ route('admin.logbooks.index') }}"
                           class="{{ $navClass('admin.logbooks.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                            Seluruh Logbook
                        </a>

                        <a href="{{ route('admin.evaluations.index') }}"
                           class="{{ $navClass('admin.evaluations.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                            </svg>
                            Penilaian & Riwayat
                        </a>
                    </div>
                </div>

            @elseif ($user->isMahasiswa())

                <div>
                    <p class="menu-heading">Area Mahasiswa</p>

                    <a href="{{ route('mahasiswa.dashboard') }}"
                       class="{{ $navClass('mahasiswa.dashboard') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Dashboard & Progres PKL
                    </a>
                </div>

                <div>
                    <p class="menu-heading">Kegiatan PKL</p>

                    <div class="space-y-1">
                        <a href="{{ route('mahasiswa.registrations.index') }}"
                           class="{{ $navClass('mahasiswa.registrations.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 5H7a2 2 0 00-2 2v13h14V7a2 2 0 00-2-2h-2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 5a3 3 0 006 0H9z"/>
                            </svg>
                            Pendaftaran PKL
                        </a>

                        <a href="{{ route('mahasiswa.logbooks.index') }}"
                           class="{{ $navClass('mahasiswa.logbooks.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                            Logbook Harian
                        </a>

                        <a href="{{ route('mahasiswa.evaluations.index') }}"
                           class="{{ $navClass('mahasiswa.evaluations.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                            </svg>
                            Hasil Penilaian
                        </a>
                    </div>
                </div>

            @else

                <div>
                    <p class="menu-heading">Area Pembimbing</p>

                    <div class="space-y-1">
                        <a href="{{ route('pembimbing.dashboard') }}"
                           class="{{ $navClass('pembimbing.dashboard') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            Dashboard Bimbingan
                        </a>

                        <a href="{{ route('pembimbing.monitoring.index') }}"
                           class="{{ $navClass('pembimbing.monitoring.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                            </svg>
                            Monitoring Progres PKL
                        </a>
                    </div>
                </div>

                <div>
                    <p class="menu-heading">Pembimbingan</p>

                    <div class="space-y-1">
                        <a href="{{ route('pembimbing.students.index') }}"
                           class="{{ $navClass('pembimbing.students.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                            Mahasiswa Bimbingan
                        </a>

                        <a href="{{ route('pembimbing.logbooks.index') }}"
                           class="{{ $navClass('pembimbing.logbooks.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                            Review Logbook
                        </a>

                        <a href="{{ route('pembimbing.evaluations.index') }}"
                           class="{{ $navClass('pembimbing.evaluations.*') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                            </svg>
                            Penilaian Mahasiswa
                        </a>
                    </div>
                </div>

            @endif
        </nav>

        <!-- USER PROFILE -->
        <div class="p-4 border-t border-[#26352E] bg-[#0D1612]">

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-[#1D493B] border border-[#34735C] flex items-center justify-center text-[#A7F3D0] font-bold text-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <div class="text-xs font-bold text-white truncate">
                        {{ $user->name }}
                    </div>
                    <div class="text-[10px] text-[#8FA399] mt-1 truncate">
                        {{ $roleLabel }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2.5 text-xs font-semibold text-[#D1D5DB] bg-[#1A2922] hover:bg-[#293B31] border border-[#34483C] rounded-lg transition-colors cursor-pointer">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>

                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 lg:ml-64 flex flex-col min-w-0 print-full">

        <!-- HEADER -->
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-[#E5E9E5] px-4 sm:px-8 h-16 flex items-center justify-between no-print">

            <div class="flex items-center gap-3">

                <button type="button"
                    onclick="toggleSidebar()"
                    class="lg:hidden p-2 rounded-lg border border-[#DDE4DE] bg-white text-[#26352E]"
                    aria-label="Buka menu">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <h1 class="text-sm sm:text-base font-bold text-[#17251E]">
                        @yield('header', 'Dashboard')
                    </h1>
                    <p class="hidden sm:block text-[10px] text-[#87938B] mt-0.5">
                        PKL Management System
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 text-xs">

                <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#EAF5EF] border border-[#D2E8DA] font-semibold text-[#176447]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#16A36B]"></span>
                    {{ $roleLabel }}
                </span>

                <span class="hidden md:inline text-[#718078] font-medium">
                    {{ $user->email }}
                </span>

                <div class="w-8 h-8 rounded-full bg-[#E2F1E8] text-[#176447] flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 px-4 sm:px-8 py-7 max-w-7xl w-full mx-auto">

            @if (session('status'))
                <div class="mb-5 px-4 py-3 rounded-xl border border-[#BBF7D0] bg-[#F0FDF4] text-sm text-[#166534]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl border border-[#FECACA] bg-[#FEF2F2] text-sm text-[#991B1B]">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>

</body>
</html>
