@extends('layouts.guest')

@section('title', 'Masuk — SKENFO SMKN 4 Bojonegoro')

@section('content')
<div class="grid min-h-screen lg:grid-cols-12">
    {{-- Left Brand Panel --}}
    <div class="flex flex-col justify-between bg-[#0A1931] p-7 text-white lg:col-span-5 lg:p-10">
        <a href="{{ route('landing') }}" class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#162E52] text-sky-300 ring-1 ring-white/10">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold">SKENFO</p>
                <p class="text-[11px] text-slate-300">E-Learning SMKN 4 Bojonegoro</p>
            </div>
        </a>

        <div class="my-10 lg:my-0">
            <h1 class="text-2xl font-bold tracking-tight">Selamat Datang Kembali</h1>
            <p class="mt-2.5 max-w-sm text-sm leading-relaxed text-slate-300">
                Akses materi pelajaran, pengumpulan tugas, jadwal kelas, dan hasil evaluasi belajar SMK Negeri 4 Bojonegoro dalam satu portal terpadu.
            </p>

            <div class="mt-8 hidden max-w-xs rounded-2xl border border-white/10 bg-[#102444] p-6 sm:block">
                <div class="flex items-center justify-center gap-4">
                    <div class="flex h-16 w-16 flex-col justify-center gap-1.5 rounded-xl border border-sky-300/30 bg-[#162E52] p-3">
                        <span class="h-1.5 w-8 rounded-full bg-sky-300/70"></span>
                        <span class="h-1.5 w-10 rounded-full bg-sky-400/50"></span>
                        <span class="h-1.5 w-6 rounded-full bg-sky-400/50"></span>
                    </div>
                    <div class="flex h-16 w-16 flex-col justify-between rounded-xl border border-sky-300/20 bg-[#162E52] p-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-sky-300"></span>
                            <span class="h-1.5 w-6 rounded-full bg-sky-400/60"></span>
                        </div>
                        <div class="flex gap-1.5">
                            <span class="h-2.5 w-6 rounded bg-sky-400/60"></span>
                            <span class="h-2.5 w-3 rounded bg-sky-300/40"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="border-t border-white/10 pt-5 text-xs text-slate-400">
            SMK Negeri 4 Bojonegoro &middot; Sistem Pembelajaran Daring Resmi
        </p>
    </div>

    {{-- Right Login Form --}}
    <div class="flex items-center justify-center bg-white p-6 sm:p-10 lg:col-span-7">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-7 shadow-2xs sm:p-8">
            <h2 class="text-xl font-bold text-[#0A1931]">Masuk ke Akun SKENFO</h2>
            <p class="mt-1 text-xs text-slate-500">Silakan gunakan akun yang telah diberikan oleh Admin TU.</p>

            @if($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="login" class="block text-xs font-semibold text-[#0A1931]">Username / NIS / NIP</label>
                    <input
                        id="login"
                        name="login"
                        type="text"
                        value="{{ old('login') }}"
                        required
                        autofocus
                        placeholder="Masukkan Username, NIS, atau NIP"
                        class="mt-1.5 block w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:ring-1 focus:ring-[#0A1931] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#0A1931]">Kata Sandi</label>
                    <div class="relative mt-1.5">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="block w-full rounded-lg border border-slate-200 px-3.5 py-2.5 pr-10 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:ring-1 focus:ring-[#0A1931] focus:outline-none"
                        >
                        <button
                            type="button"
                            data-toggle-password="password"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                        >
                            <svg data-eye-show class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-hide class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#0A1931] focus:ring-[#0A1931]">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full rounded-lg bg-[#0A1931] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#162E52]">
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center text-xs text-slate-500">
                Belum memiliki akun? Hubungi Admin TU.
            </div>
        </div>
    </div>
</div>
@endsection
