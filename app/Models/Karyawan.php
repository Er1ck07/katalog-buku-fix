<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'jenis_kelamin',
        'no_telp',
    ];

    protected $casts = [
        'jenis_kelamin' => 'string',
    ];
}
