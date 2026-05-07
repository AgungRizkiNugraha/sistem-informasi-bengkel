<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    use HasFactory;
    protected $table = 'sparepart';
    protected $primaryKey = 'id_sparepart'; // Tentukan primary key
    protected $guarded = [];

    protected $fillable = [
        'kode_sparepart',
        'nama_sparepart',
        'id_kategori',
        'id_supplier',
        'stok',
        'id_satuan',
        'harga_beli',
        'harga_jual',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }

    // Relasi dengan Penjualan
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_sparepart');
    }

    // Relasi dengan Penjualan
    public function minmax()
    {
        return $this->hasMany(Minmax::class, 'id_sparepart');
    }
}
