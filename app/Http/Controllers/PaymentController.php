<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\CashBank;
use App\Models\Payment;
use App\Models\Commission;
use App\Models\Revision;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['commission', 'revision', 'archive'])
            ->orderBy('paid_at', 'desc')
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $commissions = Commission::orderBy('nama_klien')->get();
        $revisions = Revision::orderBy('id')->get();
        $archives = Archive::orderBy('id')->get();

        return view('payments.create', compact('commissions', 'revisions', 'archives'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commission_id' => 'required|exists:commissions,id',
            'revision_id' => 'nullable|exists:revisions,id',
            'archive_id' => 'nullable|exists:archives,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|string|max:50',
            'status' => 'required|string|in:paid,pending,refused,refunded',
            'paid_at' => 'nullable|date',
        ]);

        // Simpan pembayaran baru
        $payment = Payment::create([
            'commission_id' => $request->commission_id,
            'revision_id' => $request->revision_id ?? null,
            'archive_id' => $request->archive_id ?? null,
            'amount' => $request->amount,
            'method' => $request->method,
            'status' => $request->status,
            'paid_at' => $request->paid_at ?? now(),
        ]);

        // === Tambahkan ke tabel CashBank secara otomatis ===
        if (in_array($payment->status, ['paid', 'refused', 'refunded'])) {
            CashBank::create([
                'payment_id' => $payment->id,
                'commission_id' => $payment->commission_id,
                'archive_id' => $payment->archive_id,
                'description' => $payment->status === 'paid'
                    ? 'Kas Masuk dari pembayaran komisi #' . $payment->commission_id
                    : 'Kas Keluar (Refund) dari pembayaran komisi #' . $payment->commission_id,
                'amount' => $payment->amount,
                'type' => $payment->status === 'paid' ? 'cash_in' : 'cash_out',
                'transaction_date' => now(),
            ]);
        }

        return redirect()->route('payments.index')->with('success', 'Data pembayaran berhasil ditambahkan dan dicatat di kas!');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $commissions = Commission::orderBy('nama_klien')->get();
        $revisions = Revision::orderBy('id')->get();
        $archives = Archive::orderBy('id')->get();

        return view('payments.edit', compact('payment', 'commissions', 'revisions', 'archives'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        // Update status pembayaran
        $payment->update([
            'status' => $request->status,
            'paid_at' => $request->status === 'paid' ? Carbon::now() : null,
        ]);

        // Jika status = paid → catat kas masuk
        if ($request->status === 'paid') {
            CashBank::create([
                'payment_id' => $payment->id,
                'commission_id' => $payment->commission_id,
                'transaction_date' => now(),
                'description' => 'Pembayaran diterima dari klien: ' . ($payment->commission->nama_klien ?? 'Tanpa Nama'),
                'amount' => $payment->amount,
                'type' => 'cash_in',
            ]);
        }

        // Jika status = refused → catat kas keluar
        elseif ($request->status === 'refused') {
            CashBank::create([
                'payment_id' => $payment->id,
                'commission_id' => $payment->commission_id,
                'transaction_date' => now(),
                'description' => 'Dana dikembalikan ke klien: ' . ($payment->commission->nama_klien ?? 'Tanpa Nama'),
                'amount' => $payment->amount,
                'type' => 'cash_out',
            ]);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui dan dicatat di kas.');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        CashBank::where('payment_id', $payment->id)->delete();
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Data pembayaran dan kas terkait berhasil dihapus!');
    }
}
