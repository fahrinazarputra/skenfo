@extends('layouts.app')

@section('title', 'Plotting Siswa — SKENFO')
@section('topbar_title', 'Plotting Siswa')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Plotting Siswa</h2>
            <p class="mt-1 text-sm text-slate-500">Atur penempatan siswa berdasarkan kelas.</p>
        </div>
        @if($selectedClass)
            <button type="submit" form="assign-students-form" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0A1931] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                <span>Simpan Perubahan</span>
            </button>
        @endif
    </div>

    {{-- Two-panel layout --}}
    <div class="grid gap-5 lg:grid-cols-12">
        {{-- Left: Pilih Kelas --}}
        <div class="rounded-xl border border-[#E2EBF3] bg-white p-5 shadow-2xs lg:col-span-4">
            <h3 class="border-b border-slate-100 pb-3 text-sm font-bold text-[#0A1931]">Pilih Kelas</h3>

            <form method="GET" action="{{ route('admin.plotting-siswa.index') }}" class="mt-4 space-y-4">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="placement" value="{{ $placementFilter }}">

                <div>
                    <label for="tingkat-filter" class="block text-xs font-semibold text-[#0A1931]">Tingkat</label>
                    <select id="tingkat-filter" name="tingkat" onchange="this.form.submit()" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                        @foreach(['X', 'XI', 'XII'] as $tingkat)
                            <option value="{{ $tingkat }}" @selected($selectedTingkat === $tingkat)>Tingkat {{ $tingkat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="class-filter" class="block text-xs font-semibold text-[#0A1931]">Kelas Tujuan</label>
                    <select id="class-filter" name="class_id" onchange="this.form.submit()" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-[#0A1931] focus:border-[#0A1931] focus:outline-none">
                        @forelse($classesInTingkat as $classOption)
                            <option value="{{ $classOption->id }}" @selected($selectedClass?->id === $classOption->id)>
                                {{ $classOption->nama_kelas }}
                            </option>
                        @empty
                            <option value="">Tidak ada kelas aktif pada tingkat ini</option>
                        @endforelse
                    </select>
                </div>
            </form>

            @if($selectedClass)
                <div class="mt-5 flex items-center justify-between rounded-xl border border-[#E2EBF3] bg-[#F8FBFE] p-4">
                    <div>
                        <p class="text-[11px] font-medium text-slate-500">Jumlah Siswa Saat Ini</p>
                        <p class="font-tabular mt-1 text-base font-bold text-[#0A1931]">{{ $enrolledStudents->count() }} Siswa</p>
                    </div>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                        @include('layouts.partials.nav-icon', ['icon' => 'users'])
                    </div>
                </div>
            @endif
        </div>

        {{-- Right: Daftar Siswa --}}
        <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs lg:col-span-8">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center">
                <h3 class="text-sm font-bold text-[#0A1931]">Daftar Siswa</h3>
                @if($selectedClass)
                    <button type="submit" form="assign-students-form" id="add-selected-btn" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0A1931] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                        <span>+ Tambahkan ke Kelas (<span id="selected-count">0</span>)</span>
                    </button>
                @endif
            </div>

            {{-- Filter Bar --}}
            <form method="GET" action="{{ route('admin.plotting-siswa.index') }}" class="flex flex-col gap-3 border-b border-[#E2EBF3] p-4 sm:flex-row sm:items-center sm:justify-between">
                <input type="hidden" name="tingkat" value="{{ $selectedTingkat }}">
                @if($selectedClass)
                    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                @endif

                <div class="relative flex-1 sm:max-w-xs">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau NIS siswa..." class="w-full rounded-lg border border-slate-200 py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <select name="placement" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                        <option value="">Semua Siswa</option>
                        <option value="unassigned" @selected($placementFilter === 'unassigned')>Belum Ada Kelas</option>
                        <option value="assigned" @selected($placementFilter === 'assigned')>Sudah Punya Kelas</option>
                    </select>
                    <button type="submit" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">Cari</button>
                </div>
            </form>

            {{-- Student Checkbox Table --}}
            <form id="assign-students-form" method="POST" action="{{ route('admin.plotting-siswa.assign') }}">
                @csrf
                <input type="hidden" name="class_id" value="{{ $selectedClass?->id }}">

                <div class="max-h-72 overflow-x-auto overflow-y-auto">
                    <table class="w-full min-w-[520px] text-left text-sm">
                        <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="w-10 px-4 py-3">
                                    <input id="select-all-students" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-[#0A1931]">
                                </th>
                                <th class="px-4 py-3">Nama Siswa</th>
                                <th class="px-4 py-3">NIS</th>
                                <th class="px-4 py-3">Status Penempatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($students as $student)
                                @php $currentClass = $student->studentClass?->schoolClass; @endphp
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-4 py-3">
                                        <input
                                            type="checkbox"
                                            name="student_ids[]"
                                            value="{{ $student->id }}"
                                            class="student-checkbox h-4 w-4 rounded border-slate-300 text-[#0A1931]"
                                        >
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-[#0A1931]">{{ $student->nama_lengkap }}</td>
                                    <td class="font-tabular px-4 py-3 text-xs text-slate-600">{{ $student->nis_nip ?? $student->username }}</td>
                                    <td class="px-4 py-3">
                                        @if($currentClass)
                                            <x-badge variant="blue">{{ $currentClass->nama_kelas }}</x-badge>
                                        @else
                                            <x-badge variant="amber">Belum Ada Kelas</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-xs text-slate-500">Tidak ada siswa yang sesuai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    {{-- Bottom: Enrolled Students in Selected Class --}}
    @if($selectedClass)
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-[#0A1931]">Siswa Tergabung di {{ $selectedClass->nama_kelas }}</h3>
                <span class="font-tabular text-xs text-slate-500">Menampilkan {{ $enrolledStudents->count() }} siswa</span>
            </div>

            <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-5 py-3">No.</th>
                                <th class="px-5 py-3">Nama Siswa</th>
                                <th class="px-5 py-3">NIS</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($enrolledStudents as $idx => $placement)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $idx + 1 }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $placement->student?->nama_lengkap }}</td>
                                    <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $placement->student?->nis_nip ?? $placement->student?->username }}</td>
                                    <td class="px-5 py-3.5">
                                        <x-badge variant="green">Terdaftar</x-badge>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form method="POST" action="{{ route('admin.plotting-siswa.remove', $placement) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">
                                                Keluarkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada siswa di kelas {{ $selectedClass->nama_kelas }}.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('select-all-students');
        const checkboxes = Array.from(document.querySelectorAll('.student-checkbox'));
        const countEl = document.getElementById('selected-count');

        const updateCount = () => {
            if (countEl) {
                countEl.textContent = checkboxes.filter((cb) => cb.checked).length;
            }
        };

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                checkboxes.forEach((cb) => {
                    cb.checked = selectAll.checked;
                });
                updateCount();
            });
        }

        checkboxes.forEach((cb) => cb.addEventListener('change', updateCount));
    });
</script>
@endpush
@endsection
