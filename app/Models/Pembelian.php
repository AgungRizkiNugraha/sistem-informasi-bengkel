<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;
    protected $table = 'pembelian';
    protected $primaryKey = 'id_pembelian'; // Tentukan primary key
    protected $guarded = [];

    protected $fillable = [
        'id_sparepart',
        'id_supplier',
        'harga_beli',
        'jumlah',
        'total_harga',
        'status',
        'created_at',
    ];

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'id_sparepart');
    }




}
