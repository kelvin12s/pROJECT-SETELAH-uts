<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'table_mahasiswa';

     protected $fillable = [
        'fullname',
        'nim',
        'nidn',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat'
    ];
}