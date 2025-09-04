@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-lg shadow max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">
        {{ isset($customer) ? 'Edit Customer' : 'Tambah Customer' }}
    </h1>

    <form action="{{ isset($customer) ? route('customers.update', $customer->id) : route('customers.store') }}" method="POST" class="space-y-4">
        @csrf
        @if(isset($customer))
            @method('PUT')
        @endif

        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $customer->nama ?? '') }}" 
                   class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div>
            <label class="block font-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" 
                   class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label class="block font-semibold">Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon', $customer->telepon ?? '') }}" 
                   class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label class="block font-semibold">Alamat</label>
            <textarea name="alamat" class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-blue-400">{{ old('alamat', $customer->alamat ?? '') }}</textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('customers.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                {{ isset($customer) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection
