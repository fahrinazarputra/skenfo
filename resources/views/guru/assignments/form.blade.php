@extends('layouts.app')

@section('title', ($assignment ? 'Edit Tugas' : 'Buat Tugas Baru') . ' — SKENFO')
@section('topbar_title', $assignment ? 'Edit Tugas' : 'Buat Tugas Baru')

@section('content')
@php
    $defaultDate = old('deadline_date', $assignment?->deadline_at?->timezone('Asia/Jakarta')->format('Y-m-d') ?? now()->addDays(7)->format('Y-m-d'));
    $defaultTime = old('deadline_time', $assignment?->deadline_at?->timezone('Asia/Jakarta')->format('H:i') ?? '23:59');
@endphp
<div class="mx-auto max-w-3xl space-y-5">
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('guru.content.index', ['tab' => 'tugas']) }}" class="hover:text-[#0A1931]">Materi &amp; Tugas</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">{{ $assignment ? 'Edit Tugas' : 'Buat Tugas Baru' }}</span>
    </div>

    <div>
        <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">{{ $assignment ? 'Edit Tugas' : 'Buat Tugas Baru' }}</h2>
        <p class="mt-1 text-sm text-slate-500">Buat tugas dan tentukan batas waktu pengumpulan siswa.</p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4 text-xs">
            <div class="flex items-center gap-2">
                <span class="text-slate-500">Jenis Postingan:</span>
                <x-badge variant="amber">Tugas</x-badge>
            </div>
            <div class="text-slate-600">
                Dibuat oleh <strong class="text-[#0A1931]">{{ auth()->user()->nama_lengkap }}</strong>
            </div>
        </div>

        <form
            method="POST"
            action="{{ $assignment ? route('guru.assignments.update', $assignment) : route('guru.assignments.store') }}"
            enctype="multipart/form-data"
            class="space-y-5 p-6"
        >
            @csrf
            @if($assignment)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="task-assignment" class="block text-xs font-semibold text-[#0A1931]">
                        Pilih Kelas Tujuan <span class="text-rose-600">*</span>
                    </label>
                    <select id="task-assignment" name="assignment_id" required class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                        @foreach($teacherAssignments as $ta)
                            <option
                                value="{{ $ta->id }}"
                                data-class="{{ $ta->schoolClass->nama_kelas }}"
                                data-subject="{{ $ta->subject->nama_mapel }}"
                                @selected((string) old('assignment_id', $selectedAssignmentId) === (string) $ta->id)
                            >
                                {{ $ta->schoolClass->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-slate-400">Hanya menampilkan kelas yang Anda ampu.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Mata Pelajaran</label>
                    <input id="task-subject-display" type="text" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700" value="">
                    <p class="mt-1 text-[11px] text-slate-400">Otomatis mengikuti penugasan kelas.</p>
                </div>
            </div>

            <div>
                <label for="task-judul" class="block text-xs font-semibold text-[#0A1931]">
                    Judul Tugas <span class="text-rose-600">*</span>
                </label>
                <input id="task-judul" name="judul" type="text" required value="{{ old('judul', $assignment?->judul) }}" placeholder="Contoh: Latihan Integrasi Endpoint REST API" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                @error('judul')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="instruksi" class="block text-xs font-semibold text-[#0A1931]">Instruksi Tugas</label>
                <textarea id="instruksi" name="instruksi" rows="4" placeholder="Tuliskan instruksi lengkap tugas untuk siswa..." class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">{{ old('instruksi', $assignment?->instruksi) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="task-deadline-date" class="block text-xs font-semibold text-[#0A1931]">
                        Tanggal Deadline <span class="text-rose-600">*</span>
                    </label>
                    <input id="task-deadline-date" name="deadline_date" type="date" required value="{{ $defaultDate }}" class="font-tabular mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                </div>
                <div>
                    <label for="task-deadline-time" class="block text-xs font-semibold text-[#0A1931]">
                        Jam Deadline <span class="text-rose-600">*</span>
                    </label>
                    <input id="task-deadline-time" name="deadline_time" type="time" required value="{{ $defaultTime }}" class="font-tabular mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0A1931]">Lampiran File (opsional)</label>
                <div class="mt-1.5 flex flex-col items-start justify-between gap-3 rounded-xl border border-dashed border-slate-300 bg-[#F8FBFE] p-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold text-[#0A1931]">Lampirkan lembar kerja atau panduan</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Format PDF, DOCX, PPTX, atau ZIP (maks. 25 MB)</p>
                    </div>
                    <label class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                        Pilih File
                        <input id="task-file-input" type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" class="hidden">
                    </label>
                </div>
                <p id="task-file-preview" class="font-tabular mt-2 hidden rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700"></p>
                @if($assignment?->file_path)
                    <div class="mt-2 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
                        <a href="{{ route('files.assignments', $assignment) }}" class="font-medium text-sky-700 hover:underline">{{ basename($assignment->file_path) }}</a>
                        <label class="flex items-center gap-1.5 text-rose-600">
                            <input type="checkbox" name="remove_file" value="1" class="rounded border-slate-300">
                            <span>Hapus lampiran</span>
                        </label>
                    </div>
                @endif
            </div>

            <div>
                <label for="link_referensi" class="block text-xs font-semibold text-[#0A1931]">Link Referensi (opsional)</label>
                <input id="link_referensi" name="link_referensi" type="url" value="{{ old('link_referensi', $assignment?->link_referensi) }}" placeholder="https://docs.google.com/forms/..." class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                <p class="mt-1 text-[11px] text-slate-400">Dapat berupa tautan Google Form, Google Docs, atau referensi pendukung.</p>
            </div>

            {{-- Ringkasan Tugas Panel --}}
            <div class="rounded-xl border border-[#E2EBF3] bg-[#F8FBFE] p-4">
                <p class="text-xs font-bold text-[#0A1931]">Ringkasan Tugas</p>
                <div class="mt-3 grid gap-3 text-xs sm:grid-cols-2">
                    <div>
                        <p class="text-[11px] text-slate-500">Kelas &amp; Mata Pelajaran</p>
                        <p id="summary-class-subject" class="mt-0.5 font-semibold text-[#0A1931]">—</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Batas Waktu Pengumpulan</p>
                        <p id="summary-deadline" class="font-tabular mt-0.5 font-semibold text-[#0A1931]">—</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[11px] text-slate-500">Judul Tugas</p>
                        <p id="summary-title" class="mt-0.5 font-semibold text-[#0A1931]">—</p>
                    </div>
                </div>
                <div class="mt-3 rounded-lg border border-sky-200/70 bg-sky-50 px-3.5 py-2.5 text-[11px] text-sky-900">
                    Setelah tugas dipublikasikan, siswa pada kelas tujuan akan mendapatkan tugas tersebut di dashboard mereka.
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <button type="submit" name="action" value="draft" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                    Simpan Draft
                </button>
                <button type="submit" name="action" value="publish" class="rounded-lg bg-[#0A1931] px-5 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">
                    Publikasikan Tugas
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('task-assignment');
        const subjectDisplay = document.getElementById('task-subject-display');
        const titleInput = document.getElementById('task-judul');
        const dateInput = document.getElementById('task-deadline-date');
        const timeInput = document.getElementById('task-deadline-time');
        const summaryClassSubject = document.getElementById('summary-class-subject');
        const summaryDeadline = document.getElementById('summary-deadline');
        const summaryTitle = document.getElementById('summary-title');

        const syncSummary = () => {
            const option = select?.selectedOptions[0];
            const className = option?.dataset.class || '—';
            const subjectName = option?.dataset.subject || '—';
            if (subjectDisplay) subjectDisplay.value = subjectName;
            if (summaryClassSubject) summaryClassSubject.textContent = `${className} · ${subjectName}`;
            if (summaryTitle) summaryTitle.textContent = titleInput?.value.trim() || 'Belum diisi';
            if (summaryDeadline) {
                const d = dateInput?.value || '';
                const t = timeInput?.value || '';
                summaryDeadline.textContent = d && t ? `${d}, ${t} WIB` : '—';
            }
        };

        [select, titleInput, dateInput, timeInput].forEach((el) => el?.addEventListener('input', syncSummary));
        select?.addEventListener('change', syncSummary);
        syncSummary();

        const fileInput = document.getElementById('task-file-input');
        const filePreview = document.getElementById('task-file-preview');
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
@endsection
