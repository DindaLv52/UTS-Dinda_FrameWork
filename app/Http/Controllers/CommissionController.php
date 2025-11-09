<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
     public function index()
    {
        $commissions = Commission::orderBy('created_at', 'desc')->paginate(10);
        return view('commissions.index', compact('commissions'));
    }

    public function create()
    {
        return view('commissions.create');
    }

        public function edit($id)
    {
        $commission = Commission::findOrFail($id);
        return view('commissions.edit', compact('commission'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_klien' => 'required|string|max:255',
            'art_style' => 'required|string',
            'kontak' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $commission = Commission::findOrFail($id);
        $commission->update($request->all());

        return redirect()->route('commissions.index')
            ->with('success', 'Data komisi berhasil diperbarui!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_klien' => 'required|string|max:255',
            'art_style' => 'required|string',
            'kontak' => 'required|string',
            'price' => 'required|numeric',
        ]);

        Commission::create( [
            'nama_klien' => $request->nama_klien,
            'art_style' => $request->art_style,
            'kontak' => $request->kontak,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
            'reference_image' => $request->reference_image,
        ]);

        return redirect()->route('commissions.index')->with('success', 'Komisi berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $commission = Commission::findOrFail($id);
        $commission->delete();

        return redirect()->route('commissions.index')
            ->with('success', 'Data komisi berhasil dihapus!');
    }

}
