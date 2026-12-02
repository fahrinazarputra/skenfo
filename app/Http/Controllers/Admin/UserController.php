<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\StudentClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $roleFilter = (string) $request->string('role');
        $statusFilter = (string) $request->string('status');

        $users = User::query()
            ->with('studentClass.schoolClass')
            ->whereIn('role', [UserRole::Guru, UserRole::Siswa])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('nis_nip', 'like', "%{$search}%");
                });
            })
            ->when(in_array($roleFilter, [UserRole::Guru->value, UserRole::Siswa->value], true), function ($query) use ($roleFilter): void {
                $query->where('role', $roleFilter);
            })
            ->when($statusFilter === 'aktif', fn ($query) => $query->where('status_aktif', true))
            ->when($statusFilter === 'nonaktif', fn ($query) => $query->where('status_aktif', false))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create(): View
    {
        $classes = SchoolClass::query()
            ->where('status_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.users.create', [
            'classes' => $classes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'nis_nip' => ['required', 'string', 'max:30', 'unique:users,nis_nip'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in([UserRole::Guru->value, UserRole::Siswa->value])],
            'class_id' => [
                Rule::requiredIf(fn (): bool => $request->input('role') === UserRole::Siswa->value),
                'nullable',
                'exists:classes,id',
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'nis_nip.required' => 'NIS / NIP wajib diisi.',
            'nis_nip.unique' => 'NIS / NIP sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password.',
            'class_id.required' => 'Kelas wajib dipilih untuk akun siswa.',
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'nama_lengkap' => $validated['nama_lengkap'],
                'username' => $validated['username'],
                'nis_nip' => $validated['nis_nip'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'status_aktif' => true,
            ]);

            if ($validated['role'] === UserRole::Siswa->value && ! empty($validated['class_id'])) {
                StudentClass::create([
                    'student_id' => $user->id,
                    'class_id' => $validated['class_id'],
                ]);
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        if ($user->isAdminTu()) {
            abort(403);
        }

        $user->load('studentClass');

        $classes = SchoolClass::query()
            ->where('status_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.users.edit', [
            'user' => $user,
            'classes' => $classes,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdminTu()) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
            'nis_nip' => ['required', 'string', 'max:30', Rule::unique('users', 'nis_nip')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in([UserRole::Guru->value, UserRole::Siswa->value])],
            'status_aktif' => ['nullable', 'boolean'],
            'class_id' => [
                Rule::requiredIf(fn (): bool => $request->input('role') === UserRole::Siswa->value),
                'nullable',
                'exists:classes,id',
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'nis_nip.required' => 'NIS / NIP wajib diisi.',
            'nis_nip.unique' => 'NIS / NIP sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'class_id.required' => 'Kelas wajib dipilih untuk akun siswa.',
        ]);

        DB::transaction(function () use ($validated, $request, $user): void {
            $payload = [
                'nama_lengkap' => $validated['nama_lengkap'],
                'username' => $validated['username'],
                'nis_nip' => $validated['nis_nip'],
                'role' => $validated['role'],
                'status_aktif' => $request->boolean('status_aktif'),
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $user->update($payload);

            if ($validated['role'] === UserRole::Siswa->value && ! empty($validated['class_id'])) {
                StudentClass::updateOrCreate(
                    ['student_id' => $user->id],
                    ['class_id' => $validated['class_id']]
                );
            } else {
                $user->studentClass()->delete();
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdminTu()) {
            abort(403);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', "Password akun {$user->nama_lengkap} berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdminTu() || $user->id === $request->user()->id) {
            abort(403);
        }

        $nama = $user->nama_lengkap;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$nama} berhasil dihapus.");
    }
}
