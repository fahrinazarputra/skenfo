@extends('layouts.guest')

@section('title', 'SKENFO — Portal E-Learning SMKN 4 Bojonegoro')

@section('content')
<div class="flex min-h-screen flex-col bg-[#F6FAFD]">
    {{-- Header --}}
    <header class="border-b border-[#E2EBF3] bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#0A1931] text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-[#0A1931]">SKENFO</p>
                    <p class="text-[11px] text-slate-500">E-Learning SMKN 4 Bojonegoro</p>
                </div>
            </a>

            <div class="flex items-center gap-6">
                <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 sm:flex">
                    <a href="#tentang" class="transition hover:text-[#0A1931]">Tentang</a>
                    <a href="#fitur" class="transition hover:text-[#0A1931]">Panduan</a>
                </nav>
                @auth
                    <a href="{{ route(auth()->user()->role->dashboardRoute()) }}" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <main class="flex-1">
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-800 ring-1 ring-sky-200/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0A1931]"></span>
                        SMK Negeri 4 Bojonegoro
                    </span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-[#0A1931] sm:text-4xl">
                        Selamat Datang di Portal E-Learning SKENFO
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        Media pembelajaran digital terpadu untuk siswa dan guru. Belajar, berbagi materi, mengumpulkan tugas, dan memantau hasil belajar dalam satu platform.
                    </p>
                    <div class="mt-7">
                        @auth
                            <a href="{{ route(auth()->user()->role->dashboardRoute()) }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0A1931] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#162E52]">
                                Masuk ke Dashboard
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0A1931] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#162E52]">
                                Masuk ke Akun Saya
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-2xl border border-[#E2EBF3] bg-white shadow-sm">
                        <div class="flex items-center justify-between bg-[#0A1931] px-5 py-3.5 text-white">
                            <div class="flex items-center gap-2 text-xs font-semibold">
                                <svg class="h-4 w-4 text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                                </svg>
                                <span>Portal Akademik SKENFO</span>
                            </div>
                            <span class="font-tabular text-xs text-slate-300">TA 2026/2027</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h2 class="text-sm font-bold text-[#0A1931]">Kelas Digital Terstruktur</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Akses materi, tugas, dan jadwal pelajaran</p>
                                </div>
                                <x-badge variant="green">Aktif</x-badge>
                            </div>

                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-[#E2EBF3] bg-[#F6FAFD] p-4">
                                    <p class="flex items-center gap-2 text-xs font-semibold text-[#0A1931]">
                                        <svg class="h-4 w-4 text-sky-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                        </svg>
                                        Modul Pelajaran
                                    </p>
                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                                        Materi PDF, presentasi, dan tautan praktik tersusun per bab.
                                    </p>
                                </div>
                                <div class="rounded-xl border border-[#E2EBF3] bg-[#F6FAFD] p-4">
                                    <p class="flex items-center gap-2 text-xs font-semibold text-[#0A1931]">
                                        <svg class="h-4 w-4 text-sky-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25" />
                                        </svg>
                                        Penilaian Terpantau
                                    </p>
                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                                        Rekap nilai tugas dan catatan langsung tercatat oleh guru.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur Utama Platform --}}
        <section id="fitur" class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <h2 class="text-xl font-bold text-[#0A1931]">Fitur Utama Platform</h2>
            <p class="mt-1.5 max-w-xl text-sm text-slate-600">
                Dirancang untuk mendukung proses belajar mengajar yang tertib, terukur, dan mudah digunakan oleh seluruh warga sekolah.
            </p>

            <div class="mt-7 grid gap-5 md:grid-cols-3">
                <div class="rounded-xl border border-[#E2EBF3] bg-white p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-sm font-bold text-[#0A1931]">Terintegrasi Penuh</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Akun dikelola Admin TU sehingga data kelas, siswa, dan guru selalu sinkron dengan sistem sekolah.
                    </p>
                </div>

                <div class="rounded-xl border border-[#E2EBF3] bg-white p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-sm font-bold text-[#0A1931]">Manajemen Kelas &amp; Tugas</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Materi dan tugas dalam satu platform yang rapi, lengkap dengan jadwal serta tenggat pengumpulan.
                    </p>
                </div>

                <div class="rounded-xl border border-[#E2EBF3] bg-white p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-sm font-bold text-[#0A1931]">Pantau Nilai</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Siswa dapat melihat hasil penilaian guru secara transparan untuk mengevaluasi perkembangan belajar.
                    </p>
                </div>
            </div>
        </section>

        {{-- Tentang SKENFO --}}
        <section id="tentang" class="mx-auto max-w-6xl px-4 pb-16 pt-4 sm:px-6">
            <div class="grid gap-8 rounded-2xl border border-[#E2EBF3] bg-white p-7 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <p class="text-xs font-semibold text-sky-700">Tentang SKENFO</p>
                    <h2 class="mt-1 text-lg font-bold text-[#0A1931]">Media Pembelajaran Digital Resmi SMKN 4 Bojonegoro</h2>
                    <p class="mt-3 text-xs leading-relaxed text-slate-600 sm:text-sm">
                        SKENFO dikembangkan sebagai sarana pendukung kegiatan belajar mengajar berbasis digital di lingkungan SMK Negeri 4 Bojonegoro. Melalui satu portal terpusat, guru dapat mendistribusikan modul pembelajaran dan evaluasi secara sistematis, sementara siswa dapat mengakses materi serta mengumpulkan tugas dari mana saja dengan mudah.
                    </p>
                </div>
                <div class="space-y-3 border-t border-slate-100 pt-5 text-xs font-medium text-slate-700 lg:col-span-5 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
                    <p class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15" />
                            </svg>
                        </span>
                        Dikelola oleh Tim IT &amp; Kurikulum
                    </p>
                    <p class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z" />
                            </svg>
                        </span>
                        Akses Siswa, Guru, dan Admin TU
                    </p>
                    <p class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        Mendukung Pembelajaran Teori &amp; Praktik
                    </p>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0A1931] text-slate-300">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <div class="flex flex-col justify-between gap-6 border-b border-white/10 pb-8 sm:flex-row">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#162E52] text-sky-300">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">SKENFO</p>
                            <p class="text-[11px] text-slate-300">E-Learning SMKN 4 Bojonegoro</p>
                        </div>
                    </div>
                    <p class="mt-3 max-w-xs text-xs leading-relaxed text-slate-400">
                        Portal pembelajaran daring resmi SMK Negeri 4 Bojonegoro untuk mendukung kegiatan akademik dan kompetensi kejuruan.
                    </p>
                </div>

                <div class="text-xs leading-relaxed text-slate-400">
                    <p class="font-semibold text-white">Informasi Sekolah</p>
                    <p class="mt-2">SMK Negeri 4 Bojonegoro</p>
                    <p>Jl. Raya Surabaya–Bojonegoro, Sukowati, Kapas, Bojonegoro</p>
                    <p>Email: info@smkn4bojonegoro.sch.id</p>
                </div>
            </div>

            <div class="flex flex-col items-center justify-between gap-2 pt-5 text-[11px] text-slate-400 sm:flex-row">
                <p>Copyright &copy; 2026 SKENFO. Seluruh hak cipta dilindungi.</p>
                <p>E-Learning SMKN 4 Bojonegoro</p>
            </div>
        </div>
    </footer>
</div>
@endsection
