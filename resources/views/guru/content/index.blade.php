@extends('layouts.app')

@section('title', 'Materi & Tugas — SKENFO')
@section('topbar_title', 'Materi & Tugas')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Materi &amp; Tugas</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola materi pembelajaran dan tugas untuk kelas yang Anda ajar.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('guru.materials.create') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">
                + Bagikan Materi
            </a>
            <a href="{{ route('guru.assignments.create') }}" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">
                + Buat Tugas Baru
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        <div class="flex gap-6 border-b border-[#E2EBF3] px-5">
            <a href="{{ route('guru.content.index', ['tab' => 'materi']) }}" class="border-b-2 py-3.5 text-xs font-semibold transition {{ $tab === 'materi' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
                Daftar Materi ({{ $materials->count() }})
            </a>
            <a href="{{ route('guru.content.index', ['tab' => 'tugas']) }}" class="border-b-2 py-3.5 text-xs font-semibold transition {{ $tab === 'tugas' ? 'border-[#0A1931] text-[#0A1931]' : 'border-transparent text-slate-500 hover:text-[#0A1931]' }}">
                Daftar Tugas ({{ $assignments->count() }})
            </a>
        </div>

        @if($tab === 'materi')
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Judul Materi</th>
                            <th class="px-5 py-3">Kelas &amp; Mapel</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($materials as $material)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $material->judul }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ $material->teacherAssignment->schoolClass->nama_kelas }} &middot; {{ $material->teacherAssignment->subject->nama_mapel }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-badge variant="{{ $material->status->value === 'published' ? 'green' : 'amber' }}">
                                        {{ $material->status->label() }}
                                    </x-badge>
                                </td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">
                                    {{ \App\Support\FormatHelper::shortDate($material->published_at) }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('guru.materials.edit', $material) }}" class="text-xs font-semibold text-[#0A1931] hover:underline">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada materi yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Judul Tugas</th>
                            <th class="px-5 py-3">Kelas &amp; Mapel</th>
                            <th class="px-5 py-3">Deadline</th>
                            <th class="px-5 py-3">Terkumpul</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($assignments as $task)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $task->judul }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ $task->teacherAssignment->schoolClass->nama_kelas }} &middot; {{ $task->teacherAssignment->subject->nama_mapel }}
                                </td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">
                                    {{ \App\Support\FormatHelper::dateTime($task->deadline_at) }}
                                </td>
                                <td class="font-tabular px-5 py-3.5 text-xs text-slate-700">
                                    {{ $task->submitted_count }} / {{ $task->teacherAssignment->schoolClass->student_classes_count }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-badge variant="{{ $task->status->value === 'published' ? 'green' : 'amber' }}">
                                        {{ $task->status->label() }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('guru.assignments.monitoring', $task) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-[#0A1931] hover:bg-slate-50">Monitoring</a>
                                        <a href="{{ route('guru.assignments.edit', $task) }}" class="text-xs font-semibold text-slate-600 hover:underline">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada tugas yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
