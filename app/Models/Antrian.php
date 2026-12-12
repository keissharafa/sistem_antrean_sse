<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $table = 'antrian';

    protected $fillable = [
        'nomor',
        'nama',
        'status',
        'loket',
        'called_at',
    ];

    protected $casts = [
        'called_at' => 'datetime',
    ];
}