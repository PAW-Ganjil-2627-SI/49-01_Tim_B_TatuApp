<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaTa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemaController extends Controller
{
    public const FAKULTAS = ['FIT', 'FIF', 'FEB', 'FRI', 'FKS', 'FK', 'FTE'];

    public function index()
    {
        $mahasiswa = MahasiswaTa::orderBy('id', 'desc')->get();
        return view('mahasiswa', compact('mahasiswa'));
    }

    public function create()
    {
        return view('form', [
            'is_edit'       => false,
            'mahasiswa'     => new MahasiswaTa(),
            'fakultas_list' => self::FAKULTAS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        MahasiswaTa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil disimpan ke database!');
    }

    public function edit($id)
    {
        $mahasiswa = MahasiswaTa::findOrFail($id);

        return view('form', [
            'is_edit'       => true,
            'mahasiswa'     => $mahasiswa,
            'fakultas_list' => self::FAKULTAS,
        ]);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = MahasiswaTa::findOrFail($id);

        $data = $request->validate($this->rules($id), $this->messages());

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        MahasiswaTa::findOrFail($id)->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    private function rules($id = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'nim'  => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9]+$/',
                Rule::unique('mahasiswa_ta', 'nim')->ignore($id),
            ],
            'fakultas'  => ['required', Rule::in(self::FAKULTAS)],
            'jurusan'   => 'required|string|max:255',
            'angkatan'  => 'required|digits:4|integer',
            'sks_lulus' => 'required|integer|min:100|max:120',
            'status'    => 'required|in:aktif,nonaktif',
            'judul_ta'  => 'required|string|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'required'      => 'Semua kolom form wajib diisi!',
            'nama.regex'    => 'Nama Lengkap hanya boleh diisi huruf dan spasi, tidak boleh angka!',
            'nim.regex'     => 'NIM hanya boleh diisi angka saja, tidak boleh huruf!',
            'nim.unique'    => 'NIM tersebut sudah terdaftar dalam sistem!',
            'fakultas.in'   => 'Fakultas harus dipilih dari daftar: FIT, FIF, FEB, FRI, FKS, FK, FTE!',
            'sks_lulus.min' => 'Jumlah SKS Lulus minimal adalah 100 SKS!',
            'sks_lulus.max' => 'Jumlah SKS Lulus maksimal adalah 120 SKS!',
        ];
    }
}