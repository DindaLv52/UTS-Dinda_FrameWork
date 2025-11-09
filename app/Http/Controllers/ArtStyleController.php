<?php

namespace App\Http\Controllers;

use App\Models\ArtStyle;
use App\Models\Commission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ArtStyleController extends Controller
{
    public function index()
    {
        $artstyles = ArtStyle::all();
        return view('artstyles.index', compact('artstyles'));
    }

    public function create()
    {
        return view('artstyles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_style' => 'required|string|max:255',
            'harga_dasar' => 'required|numeric|min:0',
        ]);

        ArtStyle::create($request->all());
        return redirect()->route('artstyles.index')->with('success', 'Data gaya seni berhasil ditambahkan.');
    }

    public function edit(ArtStyle $artstyle)
    {
        return view('artstyles.edit', compact('artstyle'));
    }

    public function update(Request $request, ArtStyle $artstyle)
    {
        $request->validate([
            'nama_style' => 'required|string|max:255',
            'harga_dasar' => 'required|numeric|min:0',
        ]);

        $artstyle->update($request->all());
        return redirect()->route('artstyles.index')->with('success', 'Data gaya seni berhasil diperbarui.');
    }

    public function destroy(ArtStyle $artstyle)
    {
        $artstyle->delete();
        return redirect()->route('artstyles.index')->with('success', 'Data gaya seni berhasil dihapus.');
    }

}
