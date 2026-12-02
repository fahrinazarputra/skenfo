@extends('layouts.app')

@section('title', 'Dashboard Admin TU — SKENFO')
@section('topbar_title', 'Dashboard Admin TU')

@section('content')
<div class="space-y-6">
    {{-- Greeting --}}
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Selamat Datang, Admin TU</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola pengguna dan kegiatan pembelajaran SKENFO.</p>
    </div>

    {{-- 3 Metric Cards --}}
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card label="Total Guru" :value="number_format($totalGuru, 0, ',', '.')" subtitle="Tenaga pendidik aktif" iconBg="bg-sky-50 text-sky-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Total Siswa" :value="number_format($totalSiswa, 0, ',', '.')" subtitle="Kelas X, XI, dan XII" iconBg="bg-sky-50 text-sky-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Total Kelas Aktif" :value="number_format($totalKelasAktif, 0, ',', '.')" subtitle="Rombel TA 2026/2027" iconBg="bg-sky-50 text-sky-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Pengguna Terbaru & Aktivitas Terbaru --}}
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#0A1931]">Pengguna Terbaru</h3>
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-[#E2EBF3] bg-white px-3 py-1.5 text-xs font-semibold text-[#0A1931] transition hover:bg-slate-50">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[540px] text-left text-sm">
                        <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Nama</th>
                                <th class="px-5 py-3">Username</th>
                                <th class="px-5 py-3">Role</th>
                                <th class="px-5 py-3">Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($latestUsers as $account)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $account->nama_lengkap }}</td>
                                    <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $account->nis_nip ?? $account->username }}</td>
                                    <td class="px-5 py-3.5">
                                        @if($account->isGuru())
                                            <x-badge variant="blue">Guru</x-badge>
                                        @else
                                            <x-badge variant="green">Siswa</x-badge>
                                        @endif
                                    </td>
                                    <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ \App\Support\FormatHelper::shortDate($account->created_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada data pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <h3 class="mb-3 text-base font-bold text-[#0A1931]">Aktivitas Terbaru</h3>
            <div class="divide-y divide-slate-100 rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
                @forelse($activities as $activity)
                    <div class="flex items-start gap-3 p-4">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                            @include('layouts.partials.nav-icon', ['icon' => $activity['icon']])
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium leading-relaxed text-[#0A1931]">{{ $activity['text'] }}</p>
                            <p class="font-tabular mt-1 text-[11px] text-slate-400">{{ $activity['time'] }}</p>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-500">Belum ada aktivitas terbaru.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
