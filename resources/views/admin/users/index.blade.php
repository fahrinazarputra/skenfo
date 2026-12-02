@extends('layouts.app')

@section('title', 'Manajemen Pengguna — SKENFO')
@section('topbar_title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-5">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Manajemen Pengguna</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola akun guru dan siswa SKENFO.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0A1931] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#162E52]">
            <span>+</span>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    {{-- Table Card --}}
    <div class="overflow-hidden rounded-xl border border-[#E2EBF3] bg-white shadow-2xs">
        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 border-b border-[#E2EBF3] p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative flex-1 sm:max-w-xs">
                <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau NIS/NIP/username..."
                    class="w-full rounded-lg border border-slate-200 py-2 pr-3 pl-9 text-xs text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select name="role" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                    <option value="">Semua Role</option>
                    <option value="guru" @selected($roleFilter === 'guru')>Guru</option>
                    <option value="siswa" @selected($roleFilter === 'siswa')>Siswa</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-[#0A1931] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($statusFilter === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($statusFilter === 'nonaktif')>Nonaktif</option>
                </select>

                <button type="submit" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    Cari
                </button>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-[#E2EBF3] bg-[#F8FBFE] text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Lengkap</th>
                        <th class="px-5 py-3">NIS / NIP / Username</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3">Kelas</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $index => $account)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-500">{{ $users->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0A1931]">{{ $account->nama_lengkap }}</td>
                            <td class="font-tabular px-5 py-3.5 text-xs text-slate-600">{{ $account->nis_nip ?: $account->username }}</td>
                            <td class="px-5 py-3.5">
                                @if($account->isGuru())
                                    <x-badge variant="blue">Guru</x-badge>
                                @else
                                    <x-badge variant="green">Siswa</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-slate-700">
                                @if($account->isSiswa())
                                    {{ $account->studentClass?->schoolClass?->nama_kelas ?? 'Belum Ada Kelas' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($account->status_aktif)
                                    <x-badge variant="green">Aktif</x-badge>
                                @else
                                    <x-badge variant="slate">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="relative inline-block text-left">
                                    <button
                                        type="button"
                                        data-dropdown-trigger="user-menu-{{ $account->id }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"
                                        aria-label="Aksi"
                                    >
                                        &hellip;
                                    </button>
                                    <div id="user-menu-{{ $account->id }}" data-dropdown-menu class="absolute right-0 z-20 mt-1.5 hidden w-44 overflow-hidden rounded-xl border border-[#E2EBF3] bg-white py-1 text-left shadow-lg">
                                        <button type="button" data-modal-open="detail-user-{{ $account->id }}" class="block w-full px-4 py-2 text-left text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Detail
                                        </button>
                                        <a href="{{ route('admin.users.edit', $account) }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </a>
                                        <button type="button" data-modal-open="reset-password-{{ $account->id }}" class="block w-full px-4 py-2 text-left text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            Reset Password
                                        </button>
                                        <form method="POST" action="{{ route('admin.users.destroy', $account) }}" onsubmit="return confirm('Hapus akun {{ addslashes($account->nama_lengkap) }}?')">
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
                            <td colspan="7" class="px-5 py-10 text-center text-xs text-slate-500">
                                Tidak ada pengguna yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$users" label="pengguna" />
    </div>
</div>

{{-- Detail & Reset Password Modals --}}
@foreach($users as $account)
    <div id="detail-user-{{ $account->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0A1931]">Detail Pengguna</h3>
                <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
            </div>
            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Nama Lengkap</dt>
                    <dd class="font-semibold text-[#0A1931]">{{ $account->nama_lengkap }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Username</dt>
                    <dd class="font-tabular text-slate-700">{{ $account->username }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">NIS / NIP</dt>
                    <dd class="font-tabular text-slate-700">{{ $account->nis_nip ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Role</dt>
                    <dd class="font-semibold text-[#0A1931]">{{ $account->role->label() }}</dd>
                </div>
                @if($account->isSiswa())
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Kelas</dt>
                        <dd class="font-semibold text-[#0A1931]">{{ $account->studentClass?->schoolClass?->nama_kelas ?? 'Belum Ada Kelas' }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Status</dt>
                    <dd>{{ $account->status_aktif ? 'Aktif' : 'Nonaktif' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Tanggal Dibuat</dt>
                    <dd class="font-tabular text-slate-700">{{ \App\Support\FormatHelper::shortDate($account->created_at) }}</dd>
                </div>
            </dl>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Tutup</button>
                <a href="{{ route('admin.users.edit', $account) }}" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Edit Akun</a>
            </div>
        </div>
    </div>

    <div id="reset-password-{{ $account->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0A1931]">Reset Password</h3>
                <button type="button" data-modal-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
            </div>
            <p class="mt-3 text-xs text-slate-500">Atur ulang kata sandi untuk <strong class="text-[#0A1931]">{{ $account->nama_lengkap }}</strong>.</p>
            <form method="POST" action="{{ route('admin.users.reset-password', $account) }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Password Baru *</label>
                    <input type="password" name="password" required minlength="6" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-xs focus:border-[#0A1931] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0A1931]">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-xs focus:border-[#0A1931] focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#0A1931] px-4 py-2 text-xs font-semibold text-white hover:bg-[#162E52]">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
