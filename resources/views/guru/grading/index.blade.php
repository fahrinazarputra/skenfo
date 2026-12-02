@extends('layouts.app')

@section('title', 'Penilaian Tugas — SKENFO')
@section('topbar_title', 'Penilaian Tugas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Penilaian Tugas</h2>
            <p class="mt-1 text-sm text-slate-500">Pilih kelas untuk melihat tugas yang perlu dinilai.</p>
        </div>

        <form method="GET" action="{{ route('guru.grading.index') }}" class="relative sm:w-64">
            <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama kelas atau mapel..." class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none">
        </form>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($teacherAssignments as $ta)
            @php $pending = (int) ($pendingCounts[$ta->id] ?? 0); @endphp
            <div class="flex flex-col justify-between rounded-xl border border-[#E2EBF3] bg-white p-5 shadow-2xs">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold text-[#0A1931]">{{ $ta->schoolClass->nama_kelas }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $ta->subject->nama_mapel }}</p>
                        </div>
                        @if($pending > 0)
                            <x-badge variant="amber" class="font-tabular">{{ $pending }} Menunggu</x-badge>
                        @else
                            <x-badge variant="green">Selesai Dinilai</x-badge>
                        @endif
                    </div>

                    <div class="mt-5 grid grid-cols-3 divide-x divide-slate-100 border-y border-slate-100 py-3 text-center">
                        <div>
                            <p class="font-tabular text-base font-bold text-[#0A1931]">{{ $ta->schoolClass->student_classes_count }}</p>
                            <p class="text-[11px] text-slate-500">Siswa</p>
                        </div>
                        <div>
                            <p class="font-tabular text-base font-bold text-[#0A1931]">{{ $ta->assignments_count }}</p>
                            <p class="text-[11px] text-slate-500">Tugas</p>
                        </div>
                        <div>
                            <p class="font-tabular text-base font-bold {{ $pending > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $pending }}</p>
                            <p class="text-[11px] text-slate-500">Perlu Dinilai</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('guru.grading.tasks', $ta) }}" class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0A1931] transition hover:bg-slate-50">
                    <span>Lihat Tugas</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-[#E2EBF3] bg-white p-10 text-center text-xs text-slate-500">
                Belum ada kelas yang diplot untuk Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
