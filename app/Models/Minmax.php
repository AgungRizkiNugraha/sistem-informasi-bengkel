<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Minmax extends Model
{
    use HasFactory;
    protected $table = 'min_max';
    protected $primaryKey = 'id_minmax'; // Tentukan primary key
    protected $guarded = [];



    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'id_sparepart');
    }

}
