<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPenjualan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nama_kasir',
        'nama_pembeli',
        'member_id',       // Tambahkan ini agar bisa menyimpan ID Member
        'metode_pembayaran',
        'total_harga',
    ];

    /**
     * Nama tabel yang digunakan.
     */
    protected $table = 'transaksi_penjualan';

    /**
     * Relasi ke Member (Many-to-One)
     * Transaksi ini dimiliki oleh satu Member.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /**
     * Relasi one-to-many ke DetailTransaksiPenjualan.
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailTransaksiPenjualan::class, 'id_transaksi_penjualan');
    }
}
