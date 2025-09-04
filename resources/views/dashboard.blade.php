@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">🏠 Dashboard</h1>

    <div class="row">
        <!-- Card Customers -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">Customers</h5>
                    <h2>{{ $totalCustomers }}</h2>
                    <p class="card-text">Jumlah pelanggan terdaftar.</p>
                    <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Products -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <h2>{{ $totalProducts }}</h2>
                    <p class="card-text">Jumlah produk tersedia.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Transactions -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5 class="card-title">Transactions</h5>
                    <h2>{{ $totalTransactions }}</h2>
                    <p class="card-text">Jumlah transaksi tercatat.</p>
                    <a href="{{ route('transactions.index') }}" class="btn btn-light btn-sm">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Users (hanya terlihat jika bukan Kasir) -->
        @if($currentUser->jabatan !== 'Kasir')
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <h2>{{ $totalUsers }}</h2>
                    <p class="card-text">Jumlah pengguna sistem.</p>
                    <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Lihat</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
