<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    use HasFactory;
    protected $table = 'satuan';
    protected $primaryKey = 'id_satuan'; // Tentukan primary key
    protected $guarded = [];
    protected $fillable = ['nama_satuan'];
}
