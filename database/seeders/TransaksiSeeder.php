<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TransaksiPenjualan;
use App\Models\Member;
use App\Models\Product;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Pastikan ada Member dan Produk dulu di database
        $member = Member::first();
        $product = Product::first();

        if ($member && $product) {
            // 2. Buat Transaksi Utama
            $transaksi = TransaksiPenjualan::create([
                'nama_kasir' => 'Sistem Seeder',
                'nama_pembeli' => $member->name,
                'total_harga' => 50000,
                'metode_pembayaran' => 'Cash',
                'member_id' => $member->id,
                'created_at' => now(),
            ]);

            // 3. Buat Detail Barang (Agar di popup muncul itemnya)
            $transaksi->details()->create([
                'id_product' => $product->id,
                'jumlah_pembelian' => 2,
                'subtotal_harga' => 50000,
            ]);

            // 4. Update Poin Member secara manual (karena seeder tidak lewat Controller)
            $member->increment('points', 5); 
        }
    }
}