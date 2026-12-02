@extends('layouts.app')

@section('title', 'Manajemen Kelas — SKENFO')
@section('topbar_title', 'Manajemen Kelas')

@section('content')
<div class="space-y-5">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Manajemen Kelas</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola daftar kelas yang digunakan dalam pembelajaran.</p>
        </div>
        <button type="button" data-modal-open="create-class-modal" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0A1931] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#162E52]">
            <span>+</span>
            <span>Tambah Kelas</span>
        </button>
    </div>

    {{-- Table Card --}}
    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <form method="GET" action="{{ route('admin.classes.index') }}" class="flex flex-col gap-3 border-b border-[#E2EBF3] p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative flex-1 sm:max-w-xs">
                <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama kelas..."
                    class="w-full rounded-lg border border-slate-200 py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                >
            </div>

            <div class="flex items-center gap-2">
                <select name="tingkat" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                    <option value="">Semua Tingkat</option>
                    <option value="X" @selected($tingkatFilter === 'X')>Tingkat X</option>
                    <option value="XI" @selected($tingkatFilter === 'XI')>Tingkat XI</option>
                    <option value="XII" @selected($tingkatFilter === 'XII')>Tingkat XII</option>
                </select>

                <button type="submit" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    Cari
                </button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Kelas</th>
                        <th class="px-5 py-3">Tingkat</th>
                        <th class="px-5 py-3">Tahun Ajaran</th>
                        <th class="px-5 py-3">Jumlah Siswa</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($classes as $index => $class)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $classes->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $class->nama_kelas }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-700">{{ $class->tingkat->value }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $class->tahun_ajaran }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-700">{{ $class->student_classes_count }} Siswa</td>
                            <td class="px-5 py-3.5">
                                @if($class->status_aktif)
                                    <x-badge variant="green">Aktif</x-badge>
                                @else
                                    <x-badge variant="slate">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="relative inline-block text-left">
                                    <button
                                        type="button"
                                        data-dropdown-trigger="class-menu-{{ $class->id }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"
                                        aria-label="Aksi"
                                    >
                                        &hellip;
                                    </button>
                                    <div id="class-menu-{{ $class->id }}" data-dropdown-menu class="absolute right-0 z-20 mt-1.5 hidden w-40 overflow-hidden rounded-xl border border-[#E2EBF3] bg-white py-1 text-left shadow-lg">
                                        <button type="button" data-modal-open="detail-class-{{ $class->id }}" class="block w-full px-4 py-2 text-left text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Detail
                                        </button>
                                        <button type="button" data-modal-open="edit-class-{{ $class->id }}" class="block w-full px-4 py-2 text-left text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Hapus kelas {{ addslashes($class->nama_kelas) }}?')">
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
                            <td colspan="7" class="px-5 py-10 text-center text-xs text-slate-500">Belum ada kelas terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$classes" label="kelas" />
    </div>
</div>

{{-- Create Modal --}}
<div id="create-class-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-[#0A1931]">Tambah Kelas Baru</h3>
            <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.classes.store') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#0A1931]">Nama Kelas *</label>
                <input type="text" name="nama_kelas" required placeholder="Contoh: XI RPL 2" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Tingkat *</label>
                    <select name="tingkat" required class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" required value="2026/2027" class="font-tabular mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs font-medium text-[#0A1931]">
                <input type="hidden" name="status_aktif" value="0">
                <input type="checkbox" name="status_aktif" value="1" checked class="h-4 w-4 rounded border-slate-300 text-[#0A1931]">
                <span>Kelas Aktif</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Simpan Kelas</button>
            </div>
        </form>
    </div>
</div>

{{-- Detail & Edit Modals --}}
@foreach($classes as $class)
    <div id="detail-class-{{ $class->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0A1931]">Detail Kelas</h3>
                <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
            </div>
            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex justify-between"><dt class="text-slate-500">Nama Kelas</dt><dd class="font-semibold text-[#0A1931]">{{ $class->nama_kelas }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Tingkat</dt><dd class="font-tabular">{{ $class->tingkat->value }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Tahun Ajaran</dt><dd class="font-tabular">{{ $class->tahun_ajaran }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Jumlah Siswa</dt><dd class="font-tabular">{{ $class->student_classes_count }} Siswa</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Penugasan Guru</dt><dd class="font-tabular">{{ $class->teacher_assignments_count }} Mapel</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd>{{ $class->status_aktif ? 'Aktif' : 'Nonaktif' }}</dd></div>
            </dl>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Tutup</button>
                <a href="{{ route('admin.plotting-siswa.index', ['class_id' => $class->id]) }}" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Lihat Siswa</a>
            </div>
        </div>
    </div>

    <div id="edit-class-{{ $class->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0A1931]">Edit Kelas</h3>
                <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.classes.update', $class) }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Nama Kelas *</label>
                    <input type="text" name="nama_kelas" required value="{{ $class->nama_kelas }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#0A1931]">Tingkat *</label>
                        <select name="tingkat" required class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
                            @foreach(['X', 'XI', 'XII'] as $tingkat)
                                <option value="{{ $tingkat }}" @selected($class->tingkat->value === $tingkat)>{{ $tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#0A1931]">Tahun Ajaran *</label>
                        <input type="text" name="tahun_ajaran" required value="{{ $class->tahun_ajaran }}" class="font-tabular mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#0A1931] focus:outline-none">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs font-medium text-[#0A1931]">
                    <input type="hidden" name="status_aktif" value="0">
                    <input type="checkbox" name="status_aktif" value="1" @checked($class->status_aktif) class="h-4 w-4 rounded border-slate-300 text-[#0A1931]">
                    <span>Kelas Aktif</span>
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
