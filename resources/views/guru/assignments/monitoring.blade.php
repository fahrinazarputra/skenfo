@extends('layouts.app')

@section('title', 'Monitoring Pengumpulan — SKENFO')
@section('topbar_title', 'Monitoring Pengumpulan')

@section('content')
<div class="space-y-6">
    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('guru.dashboard') }}" class="hover:text-[#0A1931]">Dashboard</a>
        <span>&rsaquo;</span>
        <a href="{{ route('guru.content.index', ['tab' => 'tugas']) }}" class="hover:text-[#0A1931]">Materi &amp; Tugas</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">Monitoring</span>
    </div>

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">{{ $assignment->judul }}</h2>
        <div class="mt-1.5 flex flex-wrap items-center gap-4 text-xs text-slate-500">
            <span>{{ $assignment->teacherAssignment->schoolClass->nama_kelas }}</span>
            <span>{{ $assignment->teacherAssignment->subject->nama_mapel }}</span>
            <span class="font-tabular">Deadline: {{ \App\Support\FormatHelper::dateTime($assignment->deadline_at) }}</span>
        </div>
    </div>

    {{-- 3 Stat Cards --}}
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card label="Total Siswa" :value="$totalSiswa" iconBg="bg-sky-50 text-sky-700">
            <x-slot:icon>
                @include('layouts.partials.nav-icon', ['icon' => 'users'])
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Sudah Mengumpulkan" :value="$sudahMengumpulkan" valueClass="text-emerald-700" iconBg="bg-emerald-50 text-emerald-700">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Belum Mengumpulkan" :value="$belumMengumpulkan" valueClass="text-rose-600" iconBg="bg-rose-50 text-rose-600">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('guru.assignments.monitoring', $assignment) }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="relative flex-1 sm:max-w-xs">
            <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa atau NIS..." class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none">
        </div>

        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
            <option value="">Semua Status</option>
            <option value="submitted" @selected($statusFilter === 'submitted')>Sudah Mengumpulkan</option>
            <option value="not_submitted" @selected($statusFilter === 'not_submitted')>Belum Mengumpulkan</option>
        </select>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Siswa</th>
                        <th class="px-5 py-3">NIS</th>
                        <th class="px-5 py-3">Waktu Pengumpulan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $idx => $row)
                        @php
                            $student = $row['student'];
                            $submission = $row['submission'];
                            $isSubmitted = $row['is_submitted'];
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $idx + 1 }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $student?->nama_lengkap }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $student?->nis_nip ?? '—' }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">
                                {{ $isSubmitted ? \App\Support\FormatHelper::dateTime($submission->submitted_at) : '—' }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if($isSubmitted)
                                    <x-badge variant="green">Sudah Mengumpulkan</x-badge>
                                @else
                                    <x-badge variant="red">Belum Mengumpulkan</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="relative inline-block text-left">
                                    <button type="button" data-dropdown-trigger="mon-menu-{{ $student->id }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                                        Aksi &rsaquo;
                                    </button>
                                    <div id="mon-menu-{{ $student->id }}" data-dropdown-menu class="absolute right-0 z-20 mt-1.5 hidden w-44 overflow-hidden rounded-xl border border-[#E2EBF3] bg-white py-1 text-left shadow-lg">
                                        @if($isSubmitted)
                                            <button type="button" data-modal-open="view-answer-{{ $student->id }}" class="block w-full px-4 py-2 text-left text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                Lihat Jawaban
                                            </button>
                                            @if($submission->file_path)
                                                <a href="{{ route('files.submissions', $submission) }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                    Buka Lampiran
                                                </a>
                                            @elseif($submission->link_jawaban)
                                                <a href="{{ $submission->link_jawaban }}" target="_blank" rel="noopener noreferrer" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                    Buka Lampiran
                                                </a>
                                            @endif
                                        @endif
                                        <a href="{{ route('guru.grading.submissions', [$assignment->teacherAssignment, $assignment]) }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-500">Tidak ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- View Answer Modals --}}
@foreach($rows as $row)
    @if($row['is_submitted'])
        @php
            $student = $row['student'];
            $submission = $row['submission'];
        @endphp
        <div id="view-answer-{{ $student->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-bold text-[#0A1931]">Jawaban Siswa</h3>
                        <p class="text-xs text-slate-500">{{ $student->nama_lengkap }} ({{ $student->nis_nip }})</p>
                    </div>
                    <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
                </div>
                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <p class="font-semibold text-slate-500">Jawaban Teks</p>
                        <div class="mt-1 rounded-lg border border-slate-200 bg-slate-50 p-3 text-[#0A1931]">
                            {{ $submission->jawaban_teks ?: 'Tidak ada jawaban teks.' }}
                        </div>
                    </div>
                    @if($submission->link_jawaban)
                        <div>
                            <p class="font-semibold text-slate-500">Link Jawaban</p>
                            <a href="{{ $submission->link_jawaban }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block font-medium text-sky-700 hover:underline">
                                {{ $submission->link_jawaban }}
                            </a>
                        </div>
                    @endif
                    @if($submission->file_path)
                        <div>
                            <p class="font-semibold text-slate-500">File Lampiran</p>
                            <a href="{{ route('files.submissions', $submission) }}" class="mt-1 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 font-semibold text-[#0A1931] hover:bg-slate-50">
                                Unduh {{ basename($submission->file_path) }}
                            </a>
                        </div>
                    @endif
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Tutup</button>
                    <a href="{{ route('guru.grading.submissions', [$assignment->teacherAssignment, $assignment]) }}" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Beri Nilai</a>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
