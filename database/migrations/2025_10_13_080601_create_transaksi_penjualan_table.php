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
        Schema::create('transaksi_penjualan', function (Blueprint $table) {
            $table->id(); 
            
            // Tambahkan baris ini untuk menghubungkan ke tabel members
            // nullable() artinya pelanggan umum (bukan member) tetap bisa belanja
            $table->foreignId('member_id')
                  ->nullable() 
                  ->constrained('members')
                  ->onDelete('set null');

            $table->string('nama_kasir', 50);
            $table->text('nama_pembeli')->nullable(); 
            $table->decimal('total_harga', 15, 2); // Ubah ke 15 agar bisa menampung angka jutaan lebih aman
            $table->string('metode_pembayaran', 20)->nullable();
            $table->timestamp('tanggal_transaksi')->useCurrent(); 
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus foreign key dulu sebelum hapus tabel agar tidak error constraint
        Schema::table('transaksi_penjualan', function (Blueprint $table) {
            $table->dropForeign(['member_id']);
        });
        Schema::dropIfExists('transaksi_penjualan');
    }
};