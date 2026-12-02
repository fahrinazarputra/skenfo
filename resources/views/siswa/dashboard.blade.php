@extends('layouts.app')

@section('title', 'Dashboard Siswa — SKENFO')
@section('topbar_title', 'Dashboard Siswa')

@section('content')
<div class="space-y-6">
    {{-- Greeting Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Halo, {{ $student->nama_lengkap }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                @if($schoolClass)
                    Pantau materi dan tugas terbaru untuk kelas {{ $schoolClass->nama_kelas }}.
                @else
                    Akun Anda belum ditempatkan ke kelas. Hubungi Admin TU untuk penempatan kelas.
                @endif
            </p>
        </div>

        @if($schoolClass)
            <x-badge variant="blue" class="self-start px-3.5 py-1.5 text-xs font-semibold sm:self-auto">
                Kelas {{ $schoolClass->nama_kelas }}
            </x-badge>
        @endif
    </div>

    {{-- 3 Stat Cards --}}
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card label="Belum Dikerjakan" :value="$belumDikerjakan" iconBg="bg-sky-50 text-sky-700">
            <x-slot:icon>
                @include('layouts.partials.nav-icon', ['icon' => 'clock'])
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Terlewat / Deadline" :value="$terlewat" valueClass="text-rose-600" iconBg="bg-rose-50 text-rose-600">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Sudah Dikerjakan" :value="$sudahDikerjakan" valueClass="text-emerald-700" iconBg="bg-emerald-50 text-emerald-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Materi Terbaru & Tugas Terbaru --}}
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Materi Terbaru --}}
        <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs lg:col-span-6">
            <div class="flex items-center justify-between border-b border-[#E2EBF3] px-5 py-4">
                <div class="flex items-center gap-2 text-sm font-bold text-[#0A1931]">
                    @include('layouts.partials.nav-icon', ['icon' => 'book'])
                    <span>Materi Terbaru</span>
                </div>
                <span class="text-xs text-slate-400">{{ $schoolClass?->nama_kelas ?? '—' }}</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($materials as $material)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#0A1931]">{{ $material->judul }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $material->teacherAssignment->subject->nama_mapel }} &middot; {{ $material->teacherAssignment->teacher->nama_lengkap }}
                            </p>
                            <p class="font-tabular mt-1 text-[11px] text-slate-400">
                                Dibagikan {{ \App\Support\FormatHelper::shortDate($material->published_at) }}
                            </p>
                        </div>
                        <button type="button" data-modal-open="material-modal-{{ $material->id }}" class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                            Lihat Materi
                        </button>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-xs text-slate-500">
                        Belum ada materi terbaru untuk kelas Anda.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Tugas Terbaru --}}
        <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs lg:col-span-6">
            <div class="flex items-center justify-between border-b border-[#E2EBF3] px-5 py-4">
                <div class="flex items-center gap-2 text-sm font-bold text-[#0A1931]">
                    @include('layouts.partials.nav-icon', ['icon' => 'clipboard'])
                    <span>Tugas Terbaru</span>
                </div>
                <a href="{{ route('siswa.assignments.new') }}" class="text-xs font-semibold text-sky-700 hover:underline">Lihat Semua Tugas</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($assignments as $task)
                    @php
                        $submission = $submissionsByTask->get($task->id);
                        $isSubmitted = $submission && $submission->status_kumpul === \App\Enums\SubmissionStatus::Submitted;
                        $isPast = $task->isPastDeadline();
                        $isNear = ! $isPast && $task->deadline_at->diffInDays(now(), false) >= -3;
                    @endphp
                    <a href="{{ route('siswa.assignments.show', $task) }}" class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-slate-50/70">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#0A1931]">{{ $task->judul }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $task->teacherAssignment->subject->nama_mapel }} &middot; {{ $task->teacherAssignment->teacher->nama_lengkap }}
                            </p>
                            <p class="font-tabular mt-1 text-[11px] text-slate-400">
                                Deadline: {{ \App\Support\FormatHelper::dateTime($task->deadline_at, false) }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            @if($isSubmitted)
                                <x-badge variant="green">Sudah Dikumpulkan</x-badge>
                            @elseif($isPast)
                                <x-badge variant="red">Terlewat</x-badge>
                            @elseif($isNear)
                                <x-badge variant="amber">Mendekati Deadline</x-badge>
                            @else
                                <x-badge variant="amber">Belum Dikerjakan</x-badge>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-xs text-slate-500">
                        Belum ada tugas terbaru untuk kelas Anda.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Material Detail Modals --}}
@foreach($materials as $material)
    <div id="material-modal-{{ $material->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-lg rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-[#0A1931]">{{ $material->judul }}</h3>
                    <p class="text-xs text-slate-500">
                        {{ $material->teacherAssignment->subject->nama_mapel }} &middot; {{ $material->teacherAssignment->teacher->nama_lengkap }}
                    </p>
                </div>
                <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
            </div>

            <div class="mt-4 space-y-4 text-xs">
                <div>
                    <p class="font-semibold text-slate-500">Deskripsi Materi</p>
                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-[#0A1931]">
                        {{ $material->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
                    </p>
                </div>

                @if($material->file_path)
                    <div>
                        <p class="font-semibold text-slate-500">File Lampiran</p>
                        <a href="{{ route('files.materials', $material) }}" class="mt-1 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 font-semibold text-[#0A1931] hover:bg-slate-50">
                            Unduh {{ basename($material->file_path) }}
                        </a>
                    </div>
                @endif

                @if($material->link_eksternal)
                    <div>
                        <p class="font-semibold text-slate-500">Tautan Materi</p>
                        <a href="{{ $material->link_eksternal }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block font-semibold text-sky-700 hover:underline">
                            {{ $material->link_eksternal }}
                        </a>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" data-modal-close class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Tutup</button>
            </div>
        </div>
    </div>
@endforeach
@endsection
