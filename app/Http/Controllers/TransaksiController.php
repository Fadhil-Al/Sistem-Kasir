<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function transaksi() {
        $transaksi = Transaksi::all();
        return view('products.transaksi', compact('transaksi'));
    }
}
