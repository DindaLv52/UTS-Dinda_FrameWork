<?php

namespace App\Http\Controllers;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::orderBy('nis')->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa',
            'nama_siswa' => 'required',
            'alamat' => 'required',
            'handphone' => 'required'
        ]);

        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Akun berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => 'required|unique:siswa',
            'nama_siswa' => 'required',
            'alamat' => 'required',
            'handphone' => 'required'
        ]);

        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Akun berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Akun berhasil dihapus');
    }
}
