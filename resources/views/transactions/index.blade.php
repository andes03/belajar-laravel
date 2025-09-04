@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Transaksi</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">Tambah Transaksi</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $trx)
            <tr>
                <td>{{ $trx->id_transaksi }}</td>
                <td>{{ $trx->customer->nama }}</td>
                <td>Rp{{ number_format($trx->total,0,',','.') }}</td>
                <td>{{ $trx->status_pembayaran }}</td>
                <td>
                    <a href="{{ route('transactions.show', $trx->id_transaksi) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('transactions.edit', $trx->id_transaksi) }}" class="btn btn-warning btn-sm">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
