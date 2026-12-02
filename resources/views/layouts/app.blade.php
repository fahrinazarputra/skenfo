<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SKENFO — E-Learning SMKN 4 Bojonegoro')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6FAFD] text-[#0A1931] antialiased">
    @php
        $user = $navUser ?? auth()->user();
        $role = $user?->role;
        $unreadCount = $navUnreadCount ?? 0;
        $notifications = $navNotifications ?? collect();
        $guruPendingCount = $navGuruPendingCount ?? 0;
        $siswaNewTaskCount = $navSiswaNewTaskCount ?? 0;
        $siswaClass = $navSiswaClass ?? null;
    @endphp

    <div class="flex min-h-screen">
        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#0A1931] text-white transition-transform duration-200 lg:static lg:translate-x-0">
            {{-- Brand --}}
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route($role->dashboardRoute()) }}" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#162E52] text-sky-300 ring-1 ring-white/10">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold tracking-tight text-white">SKENFO</p>
                        <p class="text-[11px] text-slate-300">SMKN 4 Bojonegoro</p>
                    </div>
                </a>
                <button id="close-sidebar-btn" type="button" class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1 px-3 py-5">
                @if($user->isAdminTu())
                    @php
                        $adminLinks = [
                            ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
                            ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Manajemen Pengguna', 'icon' => 'users'],
                            ['route' => 'admin.classes.index', 'active' => 'admin.classes.*', 'label' => 'Manajemen Kelas', 'icon' => 'layers'],
                            ['route' => 'admin.plotting-siswa.index', 'active' => 'admin.plotting-siswa.*', 'label' => 'Plotting Siswa', 'icon' => 'user-plus'],
                            ['route' => 'admin.plotting-guru.index', 'active' => 'admin.plotting-guru.*', 'label' => 'Plotting Guru & Mapel', 'icon' => 'book'],
                        ];
                    @endphp
                    @foreach($adminLinks as $link)
                        @php $isActive = request()->routeIs($link['active']); @endphp
                        <a href="{{ route($link['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-[#162E52] text-white shadow-2xs ring-1 ring-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            @include('layouts.partials.nav-icon', ['icon' => $link['icon']])
                            <span>{{ $link['label'] }}</span>
                        </a>
                    @endforeach
                @elseif($user->isGuru())
                    @php
                        $guruLinks = [
                            ['route' => 'guru.dashboard', 'active' => 'guru.dashboard', 'label' => 'Dashboard', 'icon' => 'grid', 'badge' => 0],
                            ['route' => 'guru.classes.index', 'active' => 'guru.classes.*', 'label' => 'Kelas Saya', 'icon' => 'layers', 'badge' => 0],
                            ['route' => 'guru.content.index', 'active' => ['guru.content.*', 'guru.materials.*', 'guru.assignments.*'], 'label' => 'Materi & Tugas', 'icon' => 'book', 'badge' => 0],
                            ['route' => 'guru.grading.index', 'active' => 'guru.grading.*', 'label' => 'Penilaian', 'icon' => 'clipboard', 'badge' => $guruPendingCount],
                        ];
                    @endphp
                    @foreach($guruLinks as $link)
                        @php $isActive = request()->routeIs($link['active']); @endphp
                        <a href="{{ route($link['route']) }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-[#162E52] text-white shadow-2xs ring-1 ring-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                @include('layouts.partials.nav-icon', ['icon' => $link['icon']])
                                <span>{{ $link['label'] }}</span>
                            </span>
                            @if($link['badge'] > 0)
                                <span class="font-tabular inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white/15 px-1.5 text-[11px] font-semibold text-white">
                                    {{ $link['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                @elseif($user->isSiswa())
                    @php
                        $siswaLinks = [
                            ['route' => 'siswa.dashboard', 'active' => 'siswa.dashboard', 'label' => 'Dashboard', 'icon' => 'grid', 'badge' => 0],
                            ['route' => 'siswa.assignments.new', 'active' => ['siswa.assignments.new', 'siswa.assignments.show'], 'label' => 'Tugas Baru', 'icon' => 'clipboard', 'badge' => $siswaNewTaskCount],
                            ['route' => 'siswa.assignments.history', 'active' => 'siswa.assignments.history', 'label' => 'Riwayat Tugas', 'icon' => 'clock', 'badge' => 0],
                        ];
                    @endphp
                    @foreach($siswaLinks as $link)
                        @php $isActive = request()->routeIs($link['active']); @endphp
                        <a href="{{ route($link['route']) }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-[#162E52] text-white shadow-2xs ring-1 ring-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                @include('layouts.partials.nav-icon', ['icon' => $link['icon']])
                                <span>{{ $link['label'] }}</span>
                            </span>
                            @if($link['badge'] > 0)
                                <span class="font-tabular inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white/15 px-1.5 text-[11px] font-semibold text-white">
                                    {{ $link['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                @endif
            </nav>

            {{-- Logout --}}
            <div class="border-t border-white/10 p-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E2EBF3] bg-white px-4 sm:px-7">
                <div class="flex items-center gap-3">
                    <button id="open-sidebar-btn" type="button" class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <h1 class="text-base font-bold text-[#0A1931] sm:text-lg">@yield('topbar_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    @if($user->isGuru() || $user->isSiswa())
                        <div class="relative">
                            <button type="button" data-dropdown-trigger="topbar-notifications" class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-[#E2EBF3] bg-white text-slate-600 transition hover:bg-slate-50" aria-label="Notifikasi">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                                @if($unreadCount > 0)
                                    <span class="font-tabular absolute -top-1.5 -right-1.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#0A1931] px-1 text-[10px] font-bold text-white">
                                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <div id="topbar-notifications" data-dropdown-menu class="absolute right-0 mt-2 hidden w-80 overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-lg sm:w-96">
                                <div class="flex items-center justify-between border-b border-[#E2EBF3] px-4 py-3">
                                    <span class="text-sm font-semibold text-[#0A1931]">Notifikasi</span>
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.read-all') }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-medium text-sky-700 hover:underline">Tandai semua dibaca</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
                                    @forelse($notifications as $notif)
                                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                            @csrf
                                            <button type="submit" class="flex w-full items-start gap-3 px-4 py-3 text-left transition hover:bg-slate-50 {{ $notif->is_read ? 'opacity-70' : 'bg-sky-50/40' }}">
                                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notif->is_read ? 'bg-slate-300' : 'bg-sky-600' }}"></span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="block truncate text-xs font-semibold text-[#0A1931]">{{ $notif->judul }}</span>
                                                    <span class="mt-0.5 block text-xs text-slate-600">{{ $notif->pesan }}</span>
                                                    <span class="font-tabular mt-1 block text-[11px] text-slate-400">{{ \App\Support\FormatHelper::dateTime($notif->created_at) }}</span>
                                                </span>
                                            </button>
                                        </form>
                                    @empty
                                        <div class="px-4 py-8 text-center text-xs text-slate-500">
                                            Belum ada notifikasi.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#0A1931] text-xs font-bold text-white">
                            {{ $user->initials() }}
                        </div>
                        <div class="hidden text-left sm:block">
                            <p class="text-xs font-semibold text-[#0A1931]">{{ $user->nama_lengkap }}</p>
                            <p class="text-[11px] text-slate-500">
                                @if($user->isAdminTu())
                                    Administrator SKENFO
                                @elseif($user->isGuru())
                                    Guru Pengajar SKENFO
                                @else
                                    {{ $siswaClass?->nama_kelas ?? 'Belum Terplotting' }}
                                    @if($user->nis_nip)
                                        · <span class="font-tabular">NIS {{ $user->nis_nip }}</span>
                                    @endif
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-7">
                @if(session('success'))
                    <div class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
