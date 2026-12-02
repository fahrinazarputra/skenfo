@extends('layouts.app')

@section('title', 'Plotting Guru & Mapel — SKENFO')
@section('topbar_title', 'Plotting Guru & Mapel')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Plotting Guru &amp; Mata Pelajaran</h2>
            <p class="mt-1 text-sm text-slate-500">Atur guru pengampu dan mata pelajaran setiap kelas.</p>
        </div>
        <button type="button" data-modal-open="create-subject-modal" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2EBF3] bg-white px-4 py-2 text-xs font-semibold text-[#0A1931] transition hover:bg-slate-50">
            <span>+ Tambah Mata Pelajaran</span>
        </button>
    </div>

    {{-- Tambah Penugasan Baru Card --}}
    <div class="rounded-xl border border-[#E2EBF3] bg-white p-5 shadow-2xs">
        <div class="flex flex-col justify-between gap-1 border-b border-slate-100 pb-3 sm:flex-row sm:items-center">
            <h3 class="text-sm font-bold text-[#0A1931]">Tambah Penugasan Baru</h3>
            <p class="text-xs text-slate-500">Satu guru dapat mengampu beberapa kelas dan mata pelajaran.</p>
        </div>

        <form method="POST" action="{{ route('admin.plotting-guru.store') }}" class="mt-4 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-12">
            @csrf

            <div class="lg:col-span-2">
                <label for="plot-tingkat" class="block text-xs font-semibold text-[#0A1931]">Tingkat</label>
                <select id="plot-tingkat" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                    <option value="">Semua</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="plot-class" class="block text-xs font-semibold text-[#0A1931]">Kelas</label>
                <select id="plot-class" name="class_id" required class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                    <option value="">Pilih kelas...</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" data-tingkat="{{ $class->tingkat->value }}">{{ $class->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="plot-teacher" class="block text-xs font-semibold text-[#0A1931]">Guru Pengampu</label>
                <select id="plot-teacher" name="teacher_id" required class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                    <option value="">Pilih guru...</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="plot-subject" class="block text-xs font-semibold text-[#0A1931]">Mata Pelajaran</label>
                <select id="plot-subject" name="subject_id" required class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                    <option value="">Pilih mapel...</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <button type="submit" class="w-full rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                    + Tambah Penugasan
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Penugasan Guru --}}
    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <form method="GET" action="{{ route('admin.plotting-guru.index') }}" class="flex flex-col gap-3 border-b border-[#E2EBF3] p-4 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-sm font-bold text-[#0A1931]">Daftar Penugasan Guru</h3>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <div class="relative">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari guru atau mapel..." class="w-full rounded-lg border border-slate-200 py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none sm:w-56">
                </div>

                <select name="class_id" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" @selected($classFilter === $class->id)>{{ $class->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Guru</th>
                        <th class="px-5 py-3">Mata Pelajaran</th>
                        <th class="px-5 py-3">Kelas</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $idx => $assignment)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $assignments->firstItem() + $idx }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $assignment->teacher?->nama_lengkap }}</td>
                            <td class="px-5 py-3.5 text-xs font-medium text-slate-700">{{ $assignment->subject?->nama_mapel }}</td>
                            <td class="px-5 py-3.5">
                                <x-badge variant="blue">{{ $assignment->schoolClass?->nama_kelas }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="relative inline-block text-left">
                                    <button type="button" data-dropdown-trigger="ta-menu-{{ $assignment->id }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">&hellip;</button>
                                    <div id="ta-menu-{{ $assignment->id }}" data-dropdown-menu class="absolute right-0 z-20 mt-1.5 hidden w-36 overflow-hidden rounded-xl border border-[#E2EBF3] bg-white py-1 text-left shadow-lg">
                                        <button type="button" data-modal-open="edit-ta-{{ $assignment->id }}" class="block w-full px-4 py-2 text-left text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.plotting-guru.destroy', $assignment) }}" onsubmit="return confirm('Hapus penugasan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full px-4 py-2 text-left text-xs font-medium text-rose-600 hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-xs text-slate-500">Belum ada penugasan guru &amp; mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$assignments" label="penugasan" />
    </div>
</div>

{{-- Edit Assignment Modals --}}
@foreach($assignments as $assignment)
    <div id="edit-ta-{{ $assignment->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0A1931]">Edit Penugasan Guru</h3>
                <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.plotting-guru.update', $assignment) }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Kelas *</label>
                    <select name="class_id" required class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected($assignment->class_id === $class->id)>{{ $class->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Guru Pengampu *</label>
                    <select name="teacher_id" required class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected($assignment->teacher_id === $teacher->id)>{{ $teacher->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Mata Pelajaran *</label>
                    <select name="subject_id" required class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected($assignment->subject_id === $subject->id)>{{ $subject->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Add Subject Modal --}}
<div id="create-subject-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-[#0A1931]">Tambah Mata Pelajaran</h3>
            <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.subjects.store') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#0A1931]">Kode Mapel (opsional)</label>
                <input type="text" name="kode_mapel" placeholder="Contoh: RPL-PBO" class="font-tabular mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0A1931]">Nama Mata Pelajaran *</label>
                <input type="text" name="nama_mapel" required placeholder="Contoh: Pemrograman Berorientasi Objek" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Simpan Mapel</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tingkatSelect = document.getElementById('plot-tingkat');
        const classSelect = document.getElementById('plot-class');
        if (!tingkatSelect || !classSelect) return;

        const allOptions = Array.from(classSelect.querySelectorAll('option[data-tingkat]'));
        tingkatSelect.addEventListener('change', () => {
            const tingkat = tingkatSelect.value;
            allOptions.forEach((opt) => {
                const visible = !tingkat || opt.dataset.tingkat === tingkat;
                opt.hidden = !visible;
                if (!visible && opt.selected) {
                    classSelect.value = '';
                }
            });
        });
    });
</script>
@endpush
@endsection
