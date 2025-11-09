<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Artist;
use App\Models\Commission;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::orderBy('nama_artist')->get();
        return view('artists.index', compact('artists'));
    }

    public function create()
    {
        return view('artists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_artist' => 'required|string|max:255',
            'email' => 'nullable|email|unique:artists,email',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'spesialisasi' => 'nullable|string|max:100',
        ]);

        Artist::create($request->all());
        return redirect()->route('artists.index')->with('success', 'Data artist berhasil ditambahkan.');
    }

    public function edit(Artist $artist)
    {
        return view('artists.edit', compact('artist'));
    }

    public function update(Request $request, Artist $artist)
    {
        $request->validate([
            'nama_artist' => 'required|string|max:255',
            'email' => 'nullable|email|unique:artists,email,' . $artist->id,
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'spesialisasi' => 'nullable|string|max:100',
        ]);

        $artist->update($request->all());
        return redirect()->route('artists.index')->with('success', 'Data artist berhasil diperbarui.');
    }

    public function destroy(Artist $artist)
    {
        $artist->delete();
        return redirect()->route('artists.index')->with('success', 'Data artist berhasil dihapus.');
    }
}
