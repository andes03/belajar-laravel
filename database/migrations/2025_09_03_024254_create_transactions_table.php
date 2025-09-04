<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('transactions', function (Blueprint $table) {
    $table->id('id_transaksi');

    $table->unsignedBigInteger('id_pelanggan');
    $table->unsignedBigInteger('id_pegawai');

    $table->decimal('total', 12, 2);
    $table->enum('status_pembayaran', ['lunas', 'belum_lunas'])->default('belum_lunas');
    $table->timestamps();

    // Foreign keys
    $table->foreign('id_pelanggan')->references('id_pelanggan')->on('customers')->onDelete('cascade');
    $table->foreign('id_pegawai')->references('id_pegawai')->on('users')->onDelete('cascade');
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
