<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['customer', 'details.product'])->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('transactions.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_produk'    => 'required|array',
            'jumlah'       => 'required|array',
            'status_pembayaran' => 'required',
        ]);

        $total = 0;
        foreach ($request->id_produk as $index => $produkId) {
            $produk = Product::findOrFail($produkId);
            $subtotal = $produk->harga * $request->jumlah[$index];
            $total += $subtotal;
        }

        $transaction = Transaction::create([
            'id_pelanggan'      => $request->id_pelanggan,
            'id_pegawai'        => Auth::id() ?? 1, // fallback ke 1 kalau belum login
            'total'             => $total,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        foreach ($request->id_produk as $index => $produkId) {
            $produk = Product::findOrFail($produkId);
            $subtotal = $produk->harga * $request->jumlah[$index];
            DetailTransaksi::create([
                'id_transaksi' => $transaction->id_transaksi,
                'id_produk'    => $produkId,
                'jumlah'       => $request->jumlah[$index],
                'subtotal'     => $subtotal,
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'pegawai', 'details.product'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    public function edit($id)
    {
        $transaction = Transaction::with(['details'])->findOrFail($id);
        $customers = Customer::all();
        $products = Product::all();
        return view('transactions.edit', compact('transaction', 'customers', 'products'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'id_pelanggan' => 'required',
            'id_produk'    => 'required|array',
            'jumlah'       => 'required|array',
            'status_pembayaran' => 'required',
        ]);

        $total = 0;
        foreach ($request->id_produk as $index => $produkId) {
            $produk = Product::findOrFail($produkId);
            $subtotal = $produk->harga * $request->jumlah[$index];
            $total += $subtotal;
        }

        $transaction->update([
            'id_pelanggan'      => $request->id_pelanggan,
            'id_pegawai'        => Auth::id() ?? 1,
            'total'             => $total,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        $transaction->details()->delete();

        foreach ($request->id_produk as $index => $produkId) {
            $produk = Product::findOrFail($produkId);
            $subtotal = $produk->harga * $request->jumlah[$index];
            DetailTransaksi::create([
                'id_transaksi' => $transaction->id_transaksi,
                'id_produk'    => $produkId,
                'jumlah'       => $request->jumlah[$index],
                'subtotal'     => $subtotal,
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }
}
