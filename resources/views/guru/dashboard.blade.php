@extends('layouts.app')

@section('title', 'Dashboard Guru — SKENFO')
@section('topbar_title', 'Dashboard Guru')

@section('content')
<div class="space-y-6">
    {{-- Greeting --}}
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Selamat Datang, {{ $teacher->nama_lengkap }}</h2>
        <p class="mt-1 text-sm text-slate-500">
            {{ \App\Support\FormatHelper::fullDate(now()) }} &middot; Semester Ganjil TA 2026/2027
        </p>
    </div>

    {{-- 2 Stat Cards --}}
    <div class="grid gap-4 md:grid-cols-2">
        <x-stat-card label="Jumlah Kelas yang Diajar" :value="$totalClasses" subtitle="Kelas aktif sesuai plotting" iconBg="bg-sky-50 text-sky-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Tugas Menunggu Penilaian" :value="$pendingTasksCount" subtitle="Perlu dikoreksi" iconBg="bg-amber-50 text-amber-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Main Grid --}}
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Daftar Kelas yang Diajar --}}
        <div class="lg:col-span-7">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#0A1931]">Daftar Kelas yang Diajar</h3>
                <a href="{{ route('guru.classes.index') }}" class="text-xs font-semibold text-sky-700 hover:underline">Semua Kelas</a>
            </div>

            <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm">
                        <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Kelas</th>
                                <th class="px-5 py-3">Mata Pelajaran</th>
                                <th class="px-5 py-3">Jumlah Siswa</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($teacherAssignments as $ta)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5 font-bold text-[#0A1931]">{{ $ta->schoolClass->nama_kelas }}</td>
                                    <td class="px-5 py-3.5 text-xs font-medium text-slate-700">{{ $ta->subject->nama_mapel }}</td>
                                    <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $ta->schoolClass->student_classes_count }} Siswa</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('guru.classes.show', $ta) }}" class="inline-flex rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0A1931] transition hover:bg-slate-50">
                                            Lihat Kelas
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada kelas yang diplot untuk Anda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tugas Menunggu Koreksi --}}
        <div class="lg:col-span-5">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#0A1931]">Tugas Menunggu Koreksi</h3>
                <a href="{{ route('guru.grading.index') }}" class="text-xs font-semibold text-sky-700 hover:underline">Lihat Semua</a>
            </div>

            <div class="divide-y divide-slate-100 rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
                @forelse($pendingTasks->take(5) as $task)
                    <div class="flex items-start justify-between gap-4 p-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#0A1931]">{{ $task->judul }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $task->teacherAssignment->schoolClass->nama_kelas }} &middot; {{ $task->teacherAssignment->subject->nama_mapel }}
                            </p>
                            <div class="mt-2">
                                <x-badge variant="amber" class="font-tabular">
                                    {{ $task->submitted_count }} / {{ $task->teacherAssignment->schoolClass->student_classes_count }} Terkumpul
                                </x-badge>
                            </div>
                        </div>
                        <a href="{{ route('guru.grading.submissions', [$task->teacherAssignment, $task]) }}" class="shrink-0 text-xs font-semibold text-[#0A1931] hover:underline">
                            Periksa
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-500">
                        Tidak ada tugas yang menunggu koreksi saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
