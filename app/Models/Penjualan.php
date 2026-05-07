<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;
    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan'; // Tentukan primary key
    protected $guarded = [];

    protected $fillable = [
        'id_transaksi',
        'id_sparepart',
        'nama_konsumen',
        'nama_jasa',
        'harga_jual',
        'jumlah',
        'total_harga',
        'stok',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'items' => 'array' // Mengubah kolom items dari JSON menjadi array otomatis
    ];

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'id_sparepart');
    }




}
