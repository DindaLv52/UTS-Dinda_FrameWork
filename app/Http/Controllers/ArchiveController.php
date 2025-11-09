<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Commission;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function index()
    {
        $archives = Archive::with('commission')->orderBy('archived_at', 'desc')->paginate(10);
        return view('archives.index', compact('archives'));
    }

    public function create()
    {
        $commissions = Commission::all();
        return view('archives.create', compact('commissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commission_id' => 'required|exists:commissions,id',
            'final_artwork' => 'nullable|file|mimes:jpg,jpeg,png,pdf,zip|max:4096',
        ]);

        $filePath = null;
        if ($request->hasFile('final_artwork')) {
            $filePath = $request->file('final_artwork')->store('archives', 'public');
        }

        Archive::create([
            'commission_id' => $request->commission_id,
            'final_artwork' => $filePath,
        ]);

        return redirect()->route('archives.index')->with('success', 'Arsip baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $archive = Archive::findOrFail($id);
        $commissions = Commission::all();
        return view('archives.edit', compact('archive', 'commissions'));
    }

    public function update(Request $request, $id)
    {
        $archive = Archive::findOrFail($id);

        $request->validate([
            'commission_id' => 'required|exists:commissions,id',
            'final_artwork' => 'nullable|file|mimes:jpg,jpeg,png,pdf,zip|max:4096',
        ]);

        $archive = Archive::findOrFail($id);
        $archive->update($request->all());

        return redirect()->route('commissions.index')
            ->with('success', 'Data komisi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $archive = Archive::findOrFail($id);
        $archive->delete();

        return redirect()->route('commissions.index')
            ->with('success', 'Data komisi berhasil dihapus!');
    }
}
