@extends('layouts.app')

@section('title', ($material ? 'Edit Materi' : 'Bagikan Materi') . ' — SKENFO')
@section('topbar_title', $material ? 'Edit Materi' : 'Bagikan Materi')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('guru.content.index', ['tab' => 'materi']) }}" class="hover:text-[#0A1931]">Materi &amp; Tugas</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">{{ $material ? 'Edit Materi' : 'Bagikan Materi' }}</span>
    </div>

    <div>
        <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">{{ $material ? 'Edit Materi' : 'Bagikan Materi' }}</h2>
        <p class="mt-1 text-sm text-slate-500">Bagikan materi pembelajaran kepada kelas yang Anda ajar.</p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4 text-xs">
            <div class="flex items-center gap-2">
                <span class="text-slate-500">Jenis Postingan:</span>
                <x-badge variant="blue">Materi</x-badge>
            </div>
            <div class="text-slate-600">
                Dibagikan oleh <strong class="text-[#0A1931]">{{ auth()->user()->nama_lengkap }}</strong>
            </div>
        </div>

        <form
            method="POST"
            action="{{ $material ? route('guru.materials.update', $material) : route('guru.materials.store') }}"
            enctype="multipart/form-data"
            class="space-y-5 p-6"
        >
            @csrf
            @if($material)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="material-assignment" class="block text-xs font-semibold text-[#0A1931]">
                        Pilih Kelas Tujuan <span class="text-rose-600">*</span>
                    </label>
                    <select id="material-assignment" name="assignment_id" required class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                        @foreach($teacherAssignments as $ta)
                            <option
                                value="{{ $ta->id }}"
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
                    <input id="material-subject-display" type="text" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700" value="">
                    <p class="mt-1 text-[11px] text-slate-400">Otomatis mengikuti penugasan kelas.</p>
                </div>
            </div>

            <div>
                <label for="judul" class="block text-xs font-semibold text-[#0A1931]">
                    Judul Materi <span class="text-rose-600">*</span>
                </label>
                <input id="judul" name="judul" type="text" required value="{{ old('judul', $material?->judul) }}" placeholder="Contoh: Konsep REST API & Integrasi JSON dengan Fetch" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                @error('judul')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-[#0A1931]">Deskripsi atau Isi Materi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Tuliskan penjelasan singkat atau ringkasan materi..." class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">{{ old('deskripsi', $material?->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0A1931]">Lampiran File</label>
                <div class="mt-1.5 flex flex-col items-start justify-between gap-3 rounded-xl border border-dashed border-slate-300 bg-[#F8FBFE] p-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold text-[#0A1931]">Pilih file untuk diunggah</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Mendukung PDF, DOCX, PPTX, atau ZIP (maks. 25 MB)</p>
                    </div>
                    <label class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                        Telusuri File
                        <input id="material-file-input" type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" class="hidden">
                    </label>
                </div>
                <p id="material-file-preview" class="font-tabular mt-2 hidden rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700"></p>
                @if($material?->file_path)
                    <div class="mt-2 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
                        <a href="{{ route('files.materials', $material) }}" class="font-medium text-sky-700 hover:underline">{{ basename($material->file_path) }}</a>
                        <label class="flex items-center gap-1.5 text-rose-600">
                            <input type="checkbox" name="remove_file" value="1" class="rounded border-slate-300">
                            <span>Hapus lampiran</span>
                        </label>
                    </div>
                @endif
                @error('file')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="link_eksternal" class="block text-xs font-semibold text-[#0A1931]">Link Materi (opsional)</label>
                <input id="link_eksternal" name="link_eksternal" type="url" value="{{ old('link_eksternal', $material?->link_eksternal) }}" placeholder="https://..." class="mt-1.5 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                <p class="mt-1 text-[11px] text-slate-400">Tambahkan tautan video pembelajaran, dokumentasi, atau referensi eksternal.</p>
                @error('link_eksternal')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <button type="submit" name="action" value="draft" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                    Simpan sebagai Draft
                </button>
                <button type="submit" name="action" value="publish" class="rounded-lg bg-[#0A1931] px-5 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">
                    Publikasikan Materi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('material-assignment');
        const subjectDisplay = document.getElementById('material-subject-display');
        const syncSubject = () => {
            const option = select?.selectedOptions[0];
            if (subjectDisplay && option) {
                subjectDisplay.value = option.dataset.subject || '';
            }
        };
        select?.addEventListener('change', syncSubject);
        syncSubject();

        const fileInput = document.getElementById('material-file-input');
        const filePreview = document.getElementById('material-file-preview');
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
