<?php

namespace App\Http\Controllers;

use App\Models\Topik;
use Illuminate\Http\Request;

class TopikController extends Controller
{
    
public function index(Request $request)
{
    $query = Topik::query();

    if ($request->filled('cari')) {
        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {
            $q->where('nama_topik', 'like', "%{$cari}%")
                ->orWhere('rumpun_ilmu', 'like', "%{$cari}%")
                ->orWhere('kata_kunci', 'like', "%{$cari}%")
                ->orWhere('fokus_penelitian', 'like', "%{$cari}%");
        });
    }

    $daftarTopik = $query->latest()->get();

    return view('topik.index', compact('daftarTopik'));
}


    public function create()
    {
        return view('topik.create');
    }
     public function store(Request $request)
{
    $request->validate([
        'nama_topik' => 'required|string|max:255|unique:topik,nama_topik',
        'rumpun_ilmu' => 'required',
        'kata_kunci' => 'required',
        'fokus_penelitian' => 'required',
    ], [
        'nama_topik.required' => 'Nama topik wajib diisi.',
        'nama_topik.unique' => 'Nama topik sudah terdaftar. Silakan gunakan nama lain.',
        'rumpun_ilmu.required' => 'Rumpun ilmu wajib dipilih.',
        'kata_kunci.required' => 'Kata kunci wajib diisi.',
        'fokus_penelitian.required' => 'Fokus penelitian wajib diisi.',
    ]);

    Topik::create($request->all());

    return redirect()->route('topik.index')
        ->with('success', 'Topik berhasil ditambahkan.');
}
     public function edit(Topik $topik)
    {
        return view('topik.edit', compact('topik'));
    }

    // Menyimpan perubahan topik
    public function update(Request $request, Topik $topik)
    {
        $data = $request->validate([
            'nama_topik' => 'required|string|max:255',
            'rumpun_ilmu' => 'required|string|max:255',
            'kata_kunci' => 'nullable|string',
            'fokus_penelitian' => 'nullable|string',
        ]);

        $topik->update($data);

        return redirect()->route('topik.index')
            ->with('success', 'Topik berhasil diperbarui!');
    }

    public function destroy(Topik $topik)
{
    $topik->delete();

    return redirect()->route('topik.index')
        ->with('success', 'Topik berhasil dihapus.');
}
}
