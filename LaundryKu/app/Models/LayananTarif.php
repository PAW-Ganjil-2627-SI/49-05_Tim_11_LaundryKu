<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananTarif extends Model
{
    protected $table = 'layanan_tarif';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'no_telp',
        'paket_cuci',
        'tarif',
    ];

    protected $casts = [
        'tarif' => 'integer',
    ];
}
