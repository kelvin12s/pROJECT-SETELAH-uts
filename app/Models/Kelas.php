<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    // 1. Definisikan nama tabel secara eksplisit
    protected $table = 'kelas';

    // 2. Daftarkan semua kolom yang bisa diisi saat Kelas::create()
    protected $fillable = [
        'kode_kelas',
        'kode_mata_kuliah',
        'kode_dosen',
        'hari',
        'jam',
        'tahun_ajaran',
        'ruang_kelas',
        'jumlah_max',
        'jumlah_mahasiswa',
        'semester'
    ];

    /**
     * Relasi ke Model Dosen
     * Menghubungkan kolom 'kode_dosen' di tabel kelas ke 'id' di table_dosen
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'kode_dosen', 'id');
    }

    /**
     * Relasi ke Model Mata Kuliah
     * Menghubungkan kolom 'kode_mata_kuliah' di tabel kelas ke 'id' di table_mata_kuliah
     */
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mata_kuliah', 'id');
    }
}