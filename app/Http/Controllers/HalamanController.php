<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Guru;
use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $gurus = Guru::query()
            ->when($search, fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$search}%");
            }))
            ->orderBy('nama_guru')->get();
        return view('pengunjung.index', compact('gurus', 'search'));
    }

    public function about()
    {
        $about = About::first() ?? new About([
            'nama_pembuat' => 'Dini Anggraeni',
            'kelas' => 'XI PPLG 3',
            'nama_aplikasi' => 'Website Informasi Jurusan PPLG',
            'deskripsi' => 'Website ini dibuat untuk menyajikan informasi jurusan PPLG dan daftar guru secara sederhana, informatif, serta mudah diakses.',
        ]);
        return view('about.show', compact('about'));
    }

    public function editAbout()
    {
        $about = About::first() ?? new About([
            'nama_pembuat' => 'Dini Anggraeni', 'kelas' => 'XI PPLG 3',
            'nama_aplikasi' => 'Website Informasi Jurusan PPLG',
            'deskripsi' => 'Website informasi jurusan PPLG.',
        ]);
        return view('admin.about', compact('about'));
    }

    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'nama_pembuat' => ['required', 'string', 'max:150'],
            'kelas' => ['nullable', 'string', 'max:100'],
            'nama_aplikasi' => ['required', 'string', 'max:180'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ]);
        About::updateOrCreate(['id' => 1], $validated);
        return redirect()->route('about')->with('success', 'Informasi About berhasil diperbarui.');
    }
}
