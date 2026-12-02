<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TingkatKelas;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $tingkatFilter = (string) $request->string('tingkat');

        $classes = SchoolClass::query()
            ->withCount(['studentClasses', 'teacherAssignments'])
            ->when($search !== '', fn ($query) => $query->where('nama_kelas', 'like', "%{$search}%"))
            ->when(in_array($tingkatFilter, ['X', 'XI', 'XII'], true), fn ($query) => $query->where('tingkat', $tingkatFilter))
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        return view('admin.classes.index', [
            'classes' => $classes,
            'search' => $search,
            'tingkatFilter' => $tingkatFilter,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50'],
            'tingkat' => ['required', Rule::in(array_column(TingkatKelas::cases(), 'value'))],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
        ]);

        SchoolClass::create([
            'nama_kelas' => $validated['nama_kelas'],
            'tingkat' => $validated['tingkat'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'status_aktif' => $request->boolean('status_aktif', true),
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas baru berhasil ditambahkan.');
    }

    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50'],
            'tingkat' => ['required', Rule::in(array_column(TingkatKelas::cases(), 'value'))],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
        ]);

        $schoolClass->update([
            'nama_kelas' => $validated['nama_kelas'],
            'tingkat' => $validated['tingkat'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'status_aktif' => $request->boolean('status_aktif'),
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', "Data kelas {$schoolClass->nama_kelas} berhasil diperbarui.");
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $nama = $schoolClass->nama_kelas;
        $schoolClass->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', "Kelas {$nama} berhasil dihapus.");
    }
}
