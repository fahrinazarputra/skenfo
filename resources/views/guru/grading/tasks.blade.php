@extends('layouts.app')

@section('title', "Penilaian — {$teacherAssignment->schoolClass->nama_kelas} — SKENFO")
@section('topbar_title', "Penilaian — {$teacherAssignment->schoolClass->nama_kelas}")

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('guru.grading.index') }}" class="hover:text-[#0A1931]">Penilaian</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">{{ $teacherAssignment->schoolClass->nama_kelas }}</span>
    </div>

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">{{ $teacherAssignment->schoolClass->nama_kelas }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                Mata Pelajaran: {{ $teacherAssignment->subject->nama_mapel }} &middot; {{ $teacherAssignment->schoolClass->student_classes_count }} Siswa
            </p>
        </div>

        <form method="GET" action="{{ route('guru.grading.tasks', $teacherAssignment) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative">
                <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul tugas..." class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none sm:w-52">
            </div>

            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="pending" @selected($statusFilter === 'pending')>Menunggu Penilaian</option>
                <option value="graded" @selected($statusFilter === 'graded')>Selesai Dinilai</option>
            </select>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[740px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Judul Tugas</th>
                        <th class="px-5 py-3">Tanggal Dibuat</th>
                        <th class="px-5 py-3">Deadline</th>
                        <th class="px-5 py-3">Total Pengumpulan</th>
                        <th class="px-5 py-3">Menunggu Penilaian</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tasks as $idx => $task)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $idx + 1 }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $task->judul }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ \App\Support\FormatHelper::shortDate($task->created_at) }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ \App\Support\FormatHelper::dateTime($task->deadline_at, false) }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-700">
                                {{ $task->submitted_count }} / {{ $teacherAssignment->schoolClass->student_classes_count }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if($task->pending_count > 0)
                                    <x-badge variant="amber" class="font-tabular">{{ $task->pending_count }} Belum Dinilai</x-badge>
                                @else
                                    <x-badge variant="green">Selesai Dinilai</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('guru.grading.submissions', [$teacherAssignment, $task]) }}" class="inline-flex rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0A1931] transition hover:bg-slate-50">
                                    Lihat Daftar Siswa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-xs text-slate-500">Belum ada tugas pada kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
