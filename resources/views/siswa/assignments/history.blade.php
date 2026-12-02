@extends('layouts.app')

@section('title', 'Riwayat Tugas — SKENFO')
@section('topbar_title', 'Riwayat Tugas')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Riwayat Tugas</h2>
            <p class="mt-1 text-sm text-slate-500">Lihat semua tugas yang sudah dikumpulkan dan yang terlewat.</p>
        </div>

        <form method="GET" action="{{ route('siswa.assignments.history') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">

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
                <option value="newest" @selected($sort === 'newest')>Terbaru</option>
                <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
            </select>
        </form>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-6 border-b border-[#E2EBF3]">
        <a href="{{ route('siswa.assignments.history', array_merge(request()->query(), ['tab' => 'submitted'])) }}" class="border-b-2 pb-3 text-xs font-semibold transition {{ $tab === 'submitted' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
            Sudah Dikerjakan ({{ $submittedItems->count() }})
        </a>
        <a href="{{ route('siswa.assignments.history', array_merge(request()->query(), ['tab' => 'missed'])) }}" class="border-b-2 pb-3 text-xs font-semibold transition {{ $tab === 'missed' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
            Terlewat / Deadline ({{ $missedItems->count() }})
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        @if($tab === 'submitted')
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Judul Tugas</th>
                            <th class="px-5 py-3">Mata Pelajaran</th>
                            <th class="px-5 py-3">Nama Guru</th>
                            <th class="px-5 py-3">Waktu Pengumpulan</th>
                            <th class="px-5 py-3">Nilai</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($submittedItems as $item)
                            @php
                                $task = $item['assignment'];
                                $sub = $item['submission'];
                                $isGraded = $sub->status_nilai === \App\Enums\GradingStatus::Graded;
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-[#0A1931]">
                                    <a href="{{ route('siswa.assignments.show', $task) }}" class="hover:underline">{{ $task->judul }}</a>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $task->teacherAssignment->subject->nama_mapel }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $task->teacherAssignment->teacher->nama_lengkap }}</td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ \App\Support\FormatHelper::dateTime($sub->submitted_at, false) }}</td>
                                <td class="font-tabular px-5 py-3.5 text-xs font-bold text-[#0A1931]">{{ $isGraded ? $sub->nilai : '—' }}</td>
                                <td class="px-5 py-3.5">
                                    @if($isGraded)
                                        <x-badge variant="green">Sudah Dinilai</x-badge>
                                    @else
                                        <x-badge variant="amber">Menunggu Penilaian</x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if($isGraded)
                                        <button type="button" data-modal-open="feedback-modal-{{ $sub->id }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                                            Lihat Catatan
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400">Belum dikoreksi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-xs text-slate-500">Belum ada tugas yang dikumpulkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Judul Tugas</th>
                            <th class="px-5 py-3">Mata Pelajaran</th>
                            <th class="px-5 py-3">Nama Guru</th>
                            <th class="px-5 py-3">Deadline</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($missedItems as $item)
                            @php $task = $item['assignment']; @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $task->judul }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $task->teacherAssignment->subject->nama_mapel }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $task->teacherAssignment->teacher->nama_lengkap }}</td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ \App\Support\FormatHelper::dateTime($task->deadline_at, false) }}</td>
                                <td class="px-5 py-3.5">
                                    <x-badge variant="red">Terlewat</x-badge>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('siswa.assignments.show', $task) }}" class="text-xs font-semibold text-[#0A1931] hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-xs text-slate-500">Tidak ada tugas yang terlewat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Feedback Modals --}}
@foreach($submittedItems as $item)
    @php
        $task = $item['assignment'];
        $sub = $item['submission'];
    @endphp
    @if($sub->status_nilai === \App\Enums\GradingStatus::Graded)
        <div id="feedback-modal-{{ $sub->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-bold text-[#0A1931]">Catatan Penilaian</h3>
                        <p class="text-xs text-slate-500">{{ $task->judul }}</p>
                    </div>
                    <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div class="flex items-center justify-between rounded-xl border border-[#E2EBF3] bg-[#F8FBFE] p-4">
                        <span class="font-semibold text-slate-600">Nilai Akhir</span>
                        <span class="font-tabular text-xl font-bold text-[#0A1931]">{{ $sub->nilai }} / 100</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-500">Catatan Guru</p>
                        <p class="mt-1 whitespace-pre-line rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm text-[#0A1931]">
                            {{ $sub->catatan_guru ?: 'Tidak ada catatan tambahan dari guru.' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" data-modal-close class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Tutup</button>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
