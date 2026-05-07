<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang_masuk extends Model
{
    use HasFactory;
    protected $table = 'barang_masuk';
    protected $primaryKey = 'id_masuk';
    protected $guarded = [];

    protected $fillable = [
        'id_pembelian',
        'nama_supplier',
        'harga_beli',
        'jumlah',
        'created_at',
    ];

     // Relasi ke tabel Pembelian
     public function pembelian()
     {
         return $this->belongsTo(Pembelian::class, 'id_pembelian', 'id_pembelian');
     }







}
