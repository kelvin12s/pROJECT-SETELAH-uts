<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
      protected $table = 'table_mata_kuliah';

     protected $fillable = [
        'jurusan_id',
        'kode_mata_kuliah',
        'nama_mata_kuliah',
        'sks',
        'dosen_id'
    ];
}
