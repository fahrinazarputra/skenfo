@extends('layouts.app')

@section('title', "{$assignment->judul} — SKENFO")
@section('topbar_title', 'Detail Tugas')

@section('content')
@php
    $isSubmitted = $submission && $submission->status_kumpul === \App\Enums\SubmissionStatus::Submitted;
    $isDraft = $submission && $submission->status_kumpul === \App\Enums\SubmissionStatus::Draft;
    $isPastDeadline = $assignment->isPastDeadline();
    $isLocked = $isSubmitted || $isPastDeadline;
@endphp

<div class="mx-auto max-w-4xl space-y-5">
    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('siswa.dashboard') }}" class="hover:text-[#0A1931]">Dashboard</a>
        <span>&rsaquo;</span>
        <a href="{{ route('siswa.assignments.new') }}" class="hover:text-[#0A1931]">Tugas Baru</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">Detail Tugas</span>
    </div>

    {{-- Title Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">{{ $assignment->judul }}</h2>
            <div class="mt-1.5 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                <span>{{ $assignment->teacherAssignment->subject->nama_mapel }}</span>
                <span>{{ $assignment->teacherAssignment->teacher->nama_lengkap }}</span>
                <span>{{ $schoolClass->nama_kelas }}</span>
            </div>
        </div>

        <div>
            @if($isSubmitted)
                <x-badge variant="green">Berhasil Dikumpulkan</x-badge>
            @elseif($isPastDeadline)
                <x-badge variant="red">Terlewat</x-badge>
            @elseif($isDraft)
                <x-badge variant="amber">Draft Tersimpan</x-badge>
            @else
                <x-badge variant="blue">Belum Dikumpulkan</x-badge>
            @endif
        </div>
    </div>

    {{-- Instruction Card --}}
    <div class="rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <p class="text-xs text-slate-600">
                Batas Waktu Pengumpulan:
                <span class="font-tabular font-semibold text-[#0A1931]">{{ \App\Support\FormatHelper::dateTime($assignment->deadline_at) }}</span>
            </p>
            @if($isPastDeadline)
                <x-badge variant="red">Terlewat</x-badge>
            @else
                <x-badge variant="amber">Aktif</x-badge>
            @endif
        </div>

        <div class="mt-4">
            <h3 class="text-xs font-bold text-[#0A1931]">Instruksi Tugas</h3>
            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                {{ $assignment->instruksi ?: 'Tidak ada instruksi tambahan.' }}
            </p>
        </div>

        @if($assignment->file_path || $assignment->link_referensi)
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @if($assignment->file_path)
                    <a href="{{ route('files.assignments', $assignment) }}" class="flex items-center justify-between rounded-xl border border-[#E2EBF3] bg-[#F8FBFE] px-4 py-3 text-xs transition hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-[#0A1931]">{{ basename($assignment->file_path) }}</p>
                            <p class="text-[11px] text-slate-500">Lampiran Guru</p>
                        </div>
                        <span class="font-semibold text-sky-700">Unduh</span>
                    </a>
                @endif

                @if($assignment->link_referensi)
                    <a href="{{ $assignment->link_referensi }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-xl border border-[#E2EBF3] bg-[#F8FBFE] px-4 py-3 text-xs transition hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-[#0A1931]">Tautan Referensi</p>
                            <p class="truncate text-[11px] text-slate-500">Buka tautan referensi</p>
                        </div>
                        <span class="font-semibold text-sky-700">&nearr;</span>
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- Submission Card --}}
    <div class="rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-2xs">
        <h3 class="text-base font-bold text-[#0A1931]">Pengumpulan Jawaban</h3>

        @if($isSubmitted)
            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-900">
                <p class="font-bold">Berhasil Dikumpulkan</p>
                <p class="font-tabular mt-1">Waktu pengumpulan: {{ \App\Support\FormatHelper::dateTime($submission->submitted_at) }}</p>
            </div>

            <div class="mt-5 space-y-4 text-xs">
                @if($submission->jawaban_teks)
                    <div>
                        <p class="font-semibold text-slate-500">Jawaban Teks</p>
                        <div class="mt-1 whitespace-pre-line rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm text-[#0A1931]">
                            {{ $submission->jawaban_teks }}
                        </div>
                    </div>
                @endif
                @if($submission->link_jawaban)
                    <div>
                        <p class="font-semibold text-slate-500">Link Jawaban</p>
                        <a href="{{ $submission->link_jawaban }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block font-semibold text-sky-700 hover:underline">{{ $submission->link_jawaban }}</a>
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

                @if($submission->status_nilai === \App\Enums\GradingStatus::Graded)
                    <div class="rounded-xl border border-[#E2EBF3] bg-[#F8FBFE] p-4">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#0A1931]">Hasil Penilaian Guru</span>
                            <span class="font-tabular rounded-lg bg-[#0A1931] px-3 py-1 text-sm font-bold text-white">Nilai: {{ $submission->nilai }}</span>
                        </div>
                        <p class="mt-2 text-slate-600">{{ $submission->catatan_guru ?: 'Tidak ada catatan guru.' }}</p>
                    </div>
                @endif
            </div>
        @elseif($isPastDeadline)
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
                <p class="font-bold">Batas Waktu Pengumpulan Berakhir (Terlewat)</p>
                <p class="mt-1">Form pengumpulan jawaban telah dikunci otomatis karena melewati tenggat waktu.</p>
            </div>
        @else
            <p class="mt-1 text-xs text-slate-500">Kamu dapat mengisi jawaban teks, mengirimkan tautan, mengunggah file, atau mengombinasikannya.</p>

            <form id="student-submission-form" method="POST" action="{{ route('siswa.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="jawaban_teks" class="block text-xs font-semibold text-[#0A1931]">Jawaban Teks</label>
                    <textarea id="jawaban_teks" name="jawaban_teks" rows="4" placeholder="Tuliskan jawaban kamu di sini..." class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">{{ old('jawaban_teks', $submission?->jawaban_teks) }}</textarea>
                </div>

                <div>
                    <label for="link_jawaban" class="block text-xs font-semibold text-[#0A1931]">Link Jawaban</label>
                    <input id="link_jawaban" name="link_jawaban" type="url" value="{{ old('link_jawaban', $submission?->link_jawaban) }}" placeholder="https://github.com/..." class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                    @error('link_jawaban')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Upload File Lampiran</label>
                    <div class="mt-1.5 flex flex-col items-start justify-between gap-3 rounded-xl border border-dashed border-slate-300 bg-[#F8FBFE] p-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-semibold text-[#0A1931]">Pilih file jawaban</p>
                            <p class="mt-0.5 text-[11px] text-slate-500">PDF, DOCX, ZIP, JPG, atau PNG (maks. 25 MB)</p>
                        </div>
                        <label class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                            Pilih File
                            <input id="submission-file-input" type="file" name="file" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png" class="hidden">
                        </label>
                    </div>
                    <p id="submission-file-preview" class="font-tabular mt-2 hidden rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700"></p>
                    @if($submission?->file_path)
                        <div class="mt-2 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
                            <a href="{{ route('files.submissions', $submission) }}" class="font-medium text-sky-700 hover:underline">{{ basename($submission->file_path) }}</a>
                            <label class="flex items-center gap-1.5 text-rose-600">
                                <input type="checkbox" name="remove_file" value="1" class="rounded border-slate-300">
                                <span>Hapus</span>
                            </label>
                        </div>
                    @endif
                    @error('file')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                    <button type="submit" name="action" value="draft" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                        Simpan Draft
                    </button>
                    <button type="button" data-modal-open="confirm-submit-modal" class="rounded-lg bg-[#0A1931] px-5 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">
                        Kirim Tugas
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

@if(! $isLocked)
    {{-- Confirm Submit Modal --}}
    <div id="confirm-submit-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <h3 class="text-base font-bold text-[#0A1931]">Konfirmasi Pengiriman Tugas</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600">
                Setelah dikirim, jawaban tidak dapat diubah lagi. Pastikan jawaban teks, tautan, atau file lampiran Anda sudah benar.
            </p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Periksa Lagi</button>
                <button type="submit" form="student-submission-form" name="action" value="submit" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Ya, Kirim Tugas</button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('submission-file-input');
            const filePreview = document.getElementById('submission-file-preview');
            fileInput?.addEventListener('change', () => {
                const file = fileInput.files?.[0];
                if (file && filePreview) {
                    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                    filePreview.textContent = `${file.name} (${sizeMb} MB)`;
                    filePreview.classList.remove('hidden');
                }
            });
        });
    </script>
    @endpush
@endif
@endsection
