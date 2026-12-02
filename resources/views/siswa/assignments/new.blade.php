@extends('layouts.app')

@section('title', 'Tugas Baru — SKENFO')
@section('topbar_title', 'Tugas Baru')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Tugas Baru</h2>
            <p class="mt-1 text-sm text-slate-500">
                @if($schoolClass)
                    Daftar tugas yang perlu kamu kerjakan untuk kelas {{ $schoolClass->nama_kelas }}.
                @else
                    Belum ada kelas yang terdaftar pada akun Anda.
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('siswa.assignments.new') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative">
                <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul tugas..." class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none sm:w-48">
            </div>

            <select name="subject_id" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                <option value="">Semua Mapel</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected($subjectFilter === $subject->id)>{{ $subject->nama_mapel }}</option>
                @endforeach
            </select>

            <select name="sort" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                <option value="deadline_asc" @selected($sort === 'deadline_asc')>Deadline Terdekat</option>
                <option value="deadline_desc" @selected($sort === 'deadline_desc')>Deadline Terjauh</option>
                <option value="newest" @selected($sort === 'newest')>Terbaru Dibagikan</option>
            </select>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Judul Tugas</th>
                        <th class="px-5 py-3">Mata Pelajaran</th>
                        <th class="px-5 py-3">Nama Guru</th>
                        <th class="px-5 py-3">Dibagikan</th>
                        <th class="px-5 py-3">Deadline</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $task)
                        @php
                            $isUrgent = $task->deadline_at->diffInDays(now(), false) >= -3;
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $task->judul }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $task->teacherAssignment->subject->nama_mapel }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $task->teacherAssignment->teacher->nama_lengkap }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ \App\Support\FormatHelper::shortDate($task->created_at) }}</td>
                            <td class="px-5 py-3.5">
                                <x-badge variant="{{ $isUrgent ? 'amber' : 'blue' }}" class="font-tabular">
                                    {{ \App\Support\FormatHelper::dateTime($task->deadline_at, false) }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-badge variant="blue">Belum Dikerjakan</x-badge>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('siswa.assignments.show', $task) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0A1931] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                                    <span>Kerjakan</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="text-sm font-semibold text-[#0A1931]">Belum ada tugas baru saat ini</p>
                                <p class="mt-1 text-xs text-slate-500">Semua tugas aktif sudah selesai atau belum ada tugas baru yang dibagikan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
