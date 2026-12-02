@extends('layouts.app')

@section('title', "Detail Kelas {$teacherAssignment->schoolClass->nama_kelas} — SKENFO")
@section('topbar_title', 'Detail Kelas')

@section('content')
<div class="space-y-5">
    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('guru.dashboard') }}" class="hover:text-[#0A1931]">Dashboard</a>
        <span>&rsaquo;</span>
        <a href="{{ route('guru.classes.index') }}" class="hover:text-[#0A1931]">Kelas Saya</a>
        <span>&rsaquo;</span>
        <span class="font-semibold text-[#0A1931]">Detail Kelas</span>
    </div>

    {{-- Class Header Card --}}
    <div class="flex flex-col justify-between gap-4 rounded-xl border border-[#E2EBF3] bg-white p-5 shadow-2xs sm:flex-row sm:items-center">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-[#0A1931]">{{ $teacherAssignment->schoolClass->nama_kelas }}</h2>
                <x-badge variant="{{ $teacherAssignment->schoolClass->status_aktif ? 'blue' : 'slate' }}">
                    {{ $teacherAssignment->schoolClass->status_aktif ? 'Aktif' : 'Nonaktif' }}
                </x-badge>
            </div>
            <p class="mt-1 text-xs text-slate-500">
                {{ $teacherAssignment->subject->nama_mapel }} &middot; {{ $teacherAssignment->teacher->nama_lengkap }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="font-tabular inline-flex items-center gap-1.5 rounded-lg border border-[#E2EBF3] bg-[#F8FBFE] px-3 py-2 text-xs font-semibold text-[#0A1931]">
                @include('layouts.partials.nav-icon', ['icon' => 'users'])
                {{ $students->count() }} Siswa
            </span>
            <a href="{{ route('guru.materials.create', ['assignment_id' => $teacherAssignment->id]) }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                + Bagikan Materi
            </a>
            <a href="{{ route('guru.assignments.create', ['assignment_id' => $teacherAssignment->id]) }}" class="rounded-lg bg-[#0A1931] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">
                + Buat Tugas
            </a>
        </div>
    </div>

    {{-- Tabs Card --}}
    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="flex gap-6 border-b border-[#E2EBF3] px-5">
            <a href="{{ route('guru.classes.show', ['teacherAssignment' => $teacherAssignment, 'tab' => 'siswa']) }}" class="border-b-2 py-3.5 text-xs font-semibold transition {{ $tab === 'siswa' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
                Daftar Siswa
            </a>
            <a href="{{ route('guru.classes.show', ['teacherAssignment' => $teacherAssignment, 'tab' => 'materi']) }}" class="border-b-2 py-3.5 text-xs font-semibold transition {{ $tab === 'materi' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
                Materi ({{ $teacherAssignment->materials->count() }})
            </a>
            <a href="{{ route('guru.classes.show', ['teacherAssignment' => $teacherAssignment, 'tab' => 'tugas']) }}" class="border-b-2 py-3.5 text-xs font-semibold transition {{ $tab === 'tugas' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
                Tugas ({{ $teacherAssignment->assignments->count() }})
            </a>
        </div>

        @if($tab === 'siswa')
            <div class="overflow-x-auto">
                <table class="w-full min-w-[580px] text-left text-sm">
                    <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Nama Siswa</th>
                            <th class="px-5 py-3">NIS</th>
                            <th class="px-5 py-3">Username</th>
                            <th class="px-5 py-3">Status Akun</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($students as $idx => $placement)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $placement->student?->nama_lengkap }}</td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $placement->student?->nis_nip ?? '—' }}</td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $placement->student?->username }}</td>
                                <td class="px-5 py-3.5">
                                    @if($placement->student?->status_aktif)
                                        <x-badge variant="green">Aktif</x-badge>
                                    @else
                                        <x-badge variant="slate">Nonaktif</x-badge>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada siswa terdaftar di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @elseif($tab === 'materi')
            <div class="divide-y divide-slate-100">
                @forelse($teacherAssignment->materials as $material)
                    <div class="flex flex-col justify-between gap-3 p-5 sm:flex-row sm:items-center">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-sm font-bold text-[#0A1931]">{{ $material->judul }}</h4>
                                <x-badge variant="{{ $material->status->value === 'published' ? 'green' : 'amber' }}">
                                    {{ $material->status->label() }}
                                </x-badge>
                            </div>
                            @if($material->deskripsi)
                                <p class="mt-1 line-clamp-2 text-xs text-slate-600">{{ $material->deskripsi }}</p>
                            @endif
                            <div class="mt-2 flex flex-wrap items-center gap-3 text-[11px] text-slate-500">
                                @if($material->published_at)
                                    <span class="font-tabular">Dipublikasikan: {{ \App\Support\FormatHelper::dateTime($material->published_at) }}</span>
                                @endif
                                @if($material->file_path)
                                    <a href="{{ route('files.materials', $material) }}" class="font-semibold text-sky-700 hover:underline">Unduh Lampiran</a>
                                @endif
                                @if($material->link_eksternal)
                                    <a href="{{ $material->link_eksternal }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-700 hover:underline">Buka Tautan</a>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('guru.materials.edit', $material) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">Edit</a>
                            <form method="POST" action="{{ route('guru.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-500">Belum ada materi untuk kelas ini.</div>
                @endforelse
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @forelse($teacherAssignment->assignments as $task)
                    <div class="flex flex-col justify-between gap-3 p-5 sm:flex-row sm:items-center">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-sm font-bold text-[#0A1931]">{{ $task->judul }}</h4>
                                <x-badge variant="{{ $task->status->value === 'published' ? 'green' : 'amber' }}">
                                    {{ $task->status->label() }}
                                </x-badge>
                            </div>
                            <div class="font-tabular mt-1.5 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                                <span>Deadline: {{ \App\Support\FormatHelper::dateTime($task->deadline_at) }}</span>
                                <span>Terkumpul: {{ $task->submitted_count }} / {{ $students->count() }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('guru.assignments.monitoring', $task) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">Monitoring</a>
                            <a href="{{ route('guru.grading.submissions', [$teacherAssignment, $task]) }}" class="rounded-lg bg-[#0A1931] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#162E52]">Penilaian</a>
                            <a href="{{ route('guru.assignments.edit', $task) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                            <form method="POST" action="{{ route('guru.assignments.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-500">Belum ada tugas untuk kelas ini.</div>
                @endforelse
            </div>
        @endif
    </div>
</div>
@endsection
