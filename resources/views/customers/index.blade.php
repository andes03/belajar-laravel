@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Customers</h1>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">Tambah Customer</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($customers as $c)
        <tr>
            <td>{{ $c->id_pelanggan }}</td>
            <td>{{ $c->nama }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->telepon }}</td>
            <td>{{ $c->alamat }}</td>
            <td>
                <a href="{{ route('customers.edit', $c->id_pelanggan) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('customers.destroy', $c->id_pelanggan) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
