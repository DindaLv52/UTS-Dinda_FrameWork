<?php

namespace App\Http\Controllers;

use App\Models\CashBank;

class CashBankController extends Controller
{
    public function index()
    {
        $cashbanks = CashBank::with(['commission', 'payment'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);

        $totalMasuk = CashBank::where('type', 'cash_in')->sum('amount');
        $totalKeluar = CashBank::where('type', 'cash_out')->sum('amount');
        $totalSaldo = $totalMasuk - $totalKeluar;

        return view('cashbank.index', compact('cashbanks'));
    }
}
