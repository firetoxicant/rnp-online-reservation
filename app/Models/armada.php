<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class armada extends Model
{
    protected $table = 'armadas';

    protected $fillable = [
        'nama_mobil',
        'plat_nomor',
        'nomor_lambung',
        'kapasitas_penumpang',
        'status'
    ];
}
