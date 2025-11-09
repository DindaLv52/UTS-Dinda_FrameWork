<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\Revision;
use Illuminate\Http\Request;

class RevisionController extends Controller
{
    public function index()
    {
        $revisions = Revision::with('commission')->orderBy('created_at', 'desc')->paginate(10);
        return view('revisions.index', compact('revisions'));
    }

    public function create()
    {
        $commissions = Commission::all();
        return view('revisions.create', compact('commissions'));
    }

    public function edit($id)
    {
        $revision = Revision::findOrFail($id);
        $commissions = Commission::all();
        return view('revisions.edit', compact('revision', 'commissions'));
    }

    public function update(Request $request, $id)
    {
        $revision = Revision::findOrFail($id);

        $request->validate([
            'commission_id' => 'required|exists:commissions,id',
            'feedback' => 'required|string',
            'revision_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,zip|max:2048',
            'status' => 'required|in:requested,approved,rejected',
        ]);

        $filePath = $revision->revision_file;

        if ($request->hasFile('revision_file')) {
            $filePath = $request->file('revision_file')->store('revisions', 'public');
        }

        $revision->update([
            'commission_id' => $request->commission_id,
            'feedback' => $request->feedback,
            'revision_file' => $filePath,
            'status' => $request->status,
        ]);

        return redirect()->route('revisions.index')->with('success', 'Data revisi berhasil diperbarui.');
    }


    public function store(Request $request)
    {
        $request->validate([
            'commission_id' => 'required|exists:commissions,id',
            'feedback' => 'required|string',
            'revision_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,zip|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('revision_file')) {
            $filePath = $request->file('revision_file')->store('revisions', 'public');
        }

        Revision::create([
            'commission_id' => $request->commission_id,
            'feedback' => $request->feedback,
            'revision_file' => $filePath,
            'status' => 'requested',
        ]);

        return redirect()->route('revisions.index')->with('success', 'Revisi baru berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $revisions = Revision::findOrFail($id);
        $revisions->delete();

        return redirect()->route('revisions.index')
            ->with('success', 'Data komisi berhasil dihapus!');
    }

}
