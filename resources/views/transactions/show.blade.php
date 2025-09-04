@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Transaksi</h2>
    <p><strong>ID:</strong> {{ $transaction->id_transaksi }}</p>
    <p><strong>Pelanggan:</strong> {{ $transaction->customer->nama }}</p>
    <p><strong>Pegawai:</strong> {{ $transaction->pegawai->nama ?? '-' }}</p>
    <p><strong>Total:</strong> Rp{{ number_format($transaction->total,0,',','.') }}</p>
    <p><strong>Status:</strong> {{ $transaction->status_pembayaran }}</p>

    <h4>Produk</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
            <tr>
                <td>{{ $detail->product->nama }}</td>
                <td>{{ $detail->jumlah }}</td>
                <td>Rp{{ number_format($detail->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
