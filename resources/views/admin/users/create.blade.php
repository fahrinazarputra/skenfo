@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru — SKENFO')
@section('topbar_title', 'Manajemen Pengguna')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 font-medium text-slate-600 hover:text-[#0A1931]">
            <span>&larr;</span>
            <span>Manajemen Pengguna</span>
        </a>
        <span>/</span>
        <span class="font-semibold text-[#0A1931]">Tambah Pengguna Baru</span>
    </div>

    <div>
        <h2 class="text-2xl font-bold tracking-tight text-[#0A1931]">Tambah Pengguna Baru</h2>
        <p class="mt-1 text-sm text-slate-500">Masukkan informasi pengguna untuk membuat akun SKENFO.</p>
    </div>

    <div class="rounded-2xl border border-[#E2EBF3] bg-white p-6 shadow-2xs sm:p-7">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="nama_lengkap" class="block text-xs font-semibold text-[#0A1931]">
                    Nama Lengkap <span class="text-rose-600">*</span>
                </label>
                <input
                    id="nama_lengkap"
                    name="nama_lengkap"
                    type="text"
                    value="{{ old('nama_lengkap') }}"
                    required
                    placeholder="Contoh: Ahmad Fauzi"
                    class="mt-1.5 block w-full rounded-lg border {{ $errors->has('nama_lengkap') ? 'border-rose-500' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                >
                @error('nama_lengkap')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="username" class="block text-xs font-semibold text-[#0A1931]">
                        Username <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        placeholder="Contoh: ahmad.fauzi"
                        class="mt-1.5 block w-full rounded-lg border {{ $errors->has('username') ? 'border-rose-500' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                    >
                    @error('username')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nis_nip" class="block text-xs font-semibold text-[#0A1931]">
                        NIS / NIP <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="nis_nip"
                        name="nis_nip"
                        type="text"
                        value="{{ old('nis_nip') }}"
                        required
                        placeholder="Contoh: 202410112"
                        class="font-tabular mt-1.5 block w-full rounded-lg border {{ $errors->has('nis_nip') ? 'border-rose-500' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                    >
                    @error('nis_nip')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-xs font-semibold text-[#0A1931]">
                        Password <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Minimal 6 karakter"
                        class="mt-1.5 block w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#0A1931]">
                        Konfirmasi Password <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        placeholder="Ulangi password"
                        class="mt-1.5 block w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-[#0A1931] placeholder:text-slate-400 focus:border-[#0A1931] focus:outline-none"
                    >
                </div>
            </div>

            {{-- Role Pengguna --}}
            @php $selectedRole = old('role', 'siswa'); @endphp
            <div>
                <span class="block text-xs font-semibold text-[#0A1931]">
                    Role Pengguna <span class="text-rose-600">*</span>
                </span>
                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 transition has-[:checked]:border-[#0A1931] has-[:checked]:bg-sky-50/40">
                        <input type="radio" name="role" value="siswa" @checked($selectedRole === 'siswa') class="mt-0.5 h-4 w-4 text-[#0A1931] focus:ring-[#0A1931]">
                        <span>
                            <span class="block text-xs font-bold text-[#0A1931]">Siswa</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">Memerlukan pilihan kelas</span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 transition has-[:checked]:border-[#0A1931] has-[:checked]:bg-sky-50/40">
                        <input type="radio" name="role" value="guru" @checked($selectedRole === 'guru') class="mt-0.5 h-4 w-4 text-[#0A1931] focus:ring-[#0A1931]">
                        <span>
                            <span class="block text-xs font-bold text-[#0A1931]">Guru</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">Diatur di Plotting Guru &amp; Mapel</span>
                        </span>
                    </label>
                </div>
                @error('role')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kelas (Siswa only) --}}
            <div id="kelas-field-wrapper" class="{{ $selectedRole === 'siswa' ? '' : 'hidden' }}">
                <label for="class_id" class="block text-xs font-semibold text-[#0A1931]">
                    Kelas <span class="text-rose-600">*</span>
                </label>
                <select
                    id="class_id"
                    name="class_id"
                    class="mt-1.5 block w-full rounded-lg border {{ $errors->has('class_id') ? 'border-rose-500' : 'border-slate-200' }} bg-white px-3.5 py-2.5 text-sm text-[#0A1931] focus:border-[#0A1931] focus:outline-none"
                >
                    <option value="">Pilih kelas siswa...</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) old('class_id') === (string) $class->id)>
                            {{ $class->nama_kelas }} ({{ $class->tahun_ajaran }})
                        </option>
                    @endforeach
                </select>
                @error('class_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-[#0A1931] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#162E52]">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const wrapper = document.getElementById('kelas-field-wrapper');
        const classSelect = document.getElementById('class_id');
        const roleInputs = document.querySelectorAll('input[name="role"]');

        const syncClassVisibility = () => {
            const selected = document.querySelector('input[name="role"]:checked')?.value;
            const isSiswa = selected === 'siswa';
            wrapper.classList.toggle('hidden', !isSiswa);
            classSelect.required = isSiswa;
        };

        roleInputs.forEach((input) => input.addEventListener('change', syncClassVisibility));
        syncClassVisibility();
    });
</script>
@endpush
@endsection
