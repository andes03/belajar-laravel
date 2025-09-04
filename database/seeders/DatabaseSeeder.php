<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\DetailTransaksi;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // === Seed User (Pegawai) ===
        $user = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'jabatan' => 'Admin',
        ]);

        // === Seed Customer ===
        $customer = Customer::create([
            'nama' => 'John Doe',
            'email' => 'johndoe@example.com',
            'telepon' => '08123456789',
            'alamat' => 'Pontianak',
        ]);

        // === Seed Produk ===
        $product1 = Product::create([
            'nama' => 'Kopi Hitam',
            'deskripsi' => 'Kopi hitam tanpa gula',
            'harga' => 15000,
            'stok' => 100,
        ]);

        $product2 = Product::create([
            'nama' => 'Cappuccino',
            'deskripsi' => 'Kopi susu dengan foam lembut',
            'harga' => 25000,
            'stok' => 50,
        ]);

        // === Seed Transaksi ===
        $transaksi = Transaction::create([
            'id_pelanggan' => $customer->id_pelanggan,
            'id_pegawai' => $user->id_pegawai,
            'total' => 40000,
            'status_pembayaran' => 'Lunas',
        ]);

        // === Seed Detail Transaksi ===
        DetailTransaksi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'id_produk' => $product1->id_produk,
            'jumlah' => 1,
            'subtotal' => $product1->harga,
        ]);

        DetailTransaksi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'id_produk' => $product2->id_produk,
            'jumlah' => 1,
            'subtotal' => $product2->harga,
        ]);
    }
}
