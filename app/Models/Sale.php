<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $table = 'sales'; 

    protected $fillable = [
        'tanggal',
        'id_transaksi',
        'brand',
        'model',
        'varian',
        'tahun_produk',
        'warna',
        'harga_unit',
        'jumlah_unit',
        'total_penjualan',
        'pembayaran',
        'sales_name',
        'cabang_penjualan',
    ];
}
