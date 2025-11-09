<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentmethods = PaymentMethod::all();
        return view('paymentmethods.index', compact('paymentmethods'));
    }

    public function create()
    {
        return view('paymentmethods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'method_name' => 'required|string|max:255',
        ]);

        PaymentMethod::create($request->all());
        return redirect()->route('paymentmethods.index')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit(PaymentMethod $paymentmethod)
    {
        return view('paymentmethods.edit', compact('paymentmethod'));
    }

    public function update(Request $request, PaymentMethod $paymentmethod)
    {
        $request->validate([
            'method_name' => 'required|string|max:255',
        ]);

        $paymentmethod->update($request->all());
        return redirect()->route('paymentmethods.index')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentmethod)
    {
        $paymentmethod->delete();
        return redirect()->route('paymentmethods.index')->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
