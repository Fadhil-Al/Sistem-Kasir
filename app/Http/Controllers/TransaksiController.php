<?php

namespace App\Http\Controllers;

use App\Models\TransaksiDetail;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function checkout(Request $request)
{
    $cart = $request->cart;

    $total = 0;
    foreach($cart as $item){
        $total += $item['harga'] * $item['qty'];
    }

    $transaksi = Transaksi::create([
        'kode_transaksi' => 'TRX-'.time(),
        'total' => $total
    ]);

    foreach($cart as $item){
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $item['id'],
            'qty' => $item['qty'],
            'harga' => $item['harga'],
            'subtotal' => $item['harga'] * $item['qty']
        ]);
    }

    return response()->json(['success'=>true]);
}

public function index()
{
    $transaksi = Transaksi::latest()->get();
    return view('products.transaksi', compact('transaksi'));
}
}
