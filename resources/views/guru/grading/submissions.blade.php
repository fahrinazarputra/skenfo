@extends('layouts.app')

@section('title', 'Koreksi & Nilai Siswa — SKENFO')
@section('topbar_title', 'Koreksi & Nilai Siswa')

@section('content')
<div class="space-y-5">
    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('guru.grading.index') }}" class="hover:text-[#0A1931]">Penilaian</a>
        <span>&rsaquo;</span>
        <a href="{{ route('guru.grading.tasks', $teacherAssignment) }}" class="hover:text-[#0A1931]">{{ $teacherAssignment->schoolClass->nama_kelas }}</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">{{ $assignment->judul }}</span>
    </div>

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">{{ $assignment->judul }}</h2>
            <div class="mt-1.5 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                <span>{{ $teacherAssignment->schoolClass->nama_kelas }}</span>
                <span>{{ $teacherAssignment->subject->nama_mapel }}</span>
                <span class="font-tabular">Deadline: {{ \App\Support\FormatHelper::dateTime($assignment->deadline_at) }}</span>
            </div>
        </div>

        <form method="GET" action="{{ route('guru.grading.submissions', [$teacherAssignment, $assignment]) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative">
                <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa atau NIS..." class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none sm:w-52">
            </div>

            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="pending" @selected($statusFilter === 'pending')>Menunggu Penilaian</option>
                <option value="graded" @selected($statusFilter === 'graded')>Sudah Dinilai</option>
                <option value="not_submitted" @selected($statusFilter === 'not_submitted')>Belum Mengumpulkan</option>
            </select>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Siswa</th>
                        <th class="px-5 py-3">NIS</th>
                        <th class="px-5 py-3">Status Pengumpulan</th>
                        <th class="px-5 py-3">Nilai</th>
                        <th class="px-5 py-3">Status Penilaian</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $idx => $row)
                        @php
                            $student = $row['student'];
                            $submission = $row['submission'];
                            $isSubmitted = $row['is_submitted'];
                            $isGraded = $row['is_graded'];
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $idx + 1 }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $student?->nama_lengkap }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $student?->nis_nip ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                @if($isSubmitted)
                                    <x-badge variant="blue">Sudah Mengumpulkan</x-badge>
                                @else
                                    <x-badge variant="red">Belum Mengumpulkan</x-badge>
                                @endif
                            </td>
                            <td class="font-tabular px-5 py-3.5 text-xs font-bold text-[#0A1931]">
                                {{ $isGraded ? $submission->nilai : '—' }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if(! $isSubmitted)
                                    <span class="text-xs text-slate-400">—</span>
                                @elseif($isGraded)
                                    <x-badge variant="green">Sudah Dinilai</x-badge>
                                @else
                                    <x-badge variant="amber">Menunggu Penilaian</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($isSubmitted)
                                    <button
                                        type="button"
                                        data-modal-open="grade-modal-{{ $submission->id }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $isGraded ? 'border border-slate-200 bg-white text-[#0A1931] hover:bg-slate-50' : 'bg-[#0A1931] text-white hover:bg-[#162E52]' }}"
                                    >
                                        Periksa
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">Belum ada kiriman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-xs text-slate-500">Tidak ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Grading Modals --}}
@foreach($rows as $row)
    @if($row['is_submitted'])
        @php
            $student = $row['student'];
            $submission = $row['submission'];
        @endphp
        <div id="grade-modal-{{ $submission->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-bold text-[#0A1931]">Koreksi &amp; Nilai Siswa</h3>
                        <p class="text-xs text-slate-500">
                            {{ $student->nama_lengkap }} &middot; <span class="font-tabular">NIS {{ $student->nis_nip }}</span> &middot; Dikumpulkan {{ \App\Support\FormatHelper::dateTime($submission->submitted_at) }}
                        </p>
                    </div>
                    <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <p class="font-semibold text-slate-500">Jawaban Teks</p>
                        <div class="mt-1 whitespace-pre-line rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm text-[#0A1931]">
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

                <form method="POST" action="{{ route('guru.grading.grade', $submission) }}" class="mt-5 space-y-4 border-t border-slate-100 pt-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-[#0A1931]">Nilai (0–100) *</label>
                        <input type="number" name="nilai" min="0" max="100" required value="{{ $submission->nilai }}" placeholder="Contoh: 92" class="font-tabular mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#0A1931]">Catatan Guru (opsional)</label>
                        <textarea name="catatan_guru" rows="3" placeholder="Berikan masukan atau apresiasi untuk siswa..." class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">{{ $submission->catatan_guru }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#0A1931] px-5 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Simpan Penilaian</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach
@endsection
