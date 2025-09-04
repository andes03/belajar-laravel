@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Transaksi</h2>
    <form action="{{ route('transactions.update', $transaction->id_transaksi) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Pelanggan</label>
            <select name="id_pelanggan" class="form-control">
                @foreach($customers as $c)
                    <option value="{{ $c->id_pelanggan }}" {{ $transaction->id_pelanggan == $c->id_pelanggan ? 'selected' : '' }}>
                        {{ $c->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="produk-container">
            @foreach($transaction->details as $detail)
            <div class="produk-item mb-3">
                <label>Produk</label>
                <select name="id_produk[]" class="form-control">
                    @foreach($products as $p)
                        <option value="{{ $p->id_produk }}" {{ $detail->id_produk == $p->id_produk ? 'selected' : '' }}>
                            {{ $p->nama }} - Rp{{ number_format($p->harga,0,',','.') }}
                        </option>
                    @endforeach
                </select>
                <label>Jumlah</label>
                <input type="number" name="jumlah[]" class="form-control" value="{{ $detail->jumlah }}" min="1">
            </div>
            @endforeach
        </div>

        <button type="button" onclick="tambahProduk()" class="btn btn-secondary mb-3">Tambah Produk</button>

        <div class="mb-3">
            <label>Status Pembayaran</label>
            <select name="status_pembayaran" class="form-control">
                <option value="Lunas" {{ $transaction->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="Belum Lunas" {{ $transaction->status_pembayaran == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>

<script>
function tambahProduk() {
    let container = document.getElementById('produk-container');
    let item = document.querySelector('.produk-item').cloneNode(true);
    container.appendChild(item);
}
</script>
@endsection
