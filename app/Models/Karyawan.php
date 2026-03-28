<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan'; // nama tabel tunggal
    protected $primaryKey = 'id_karyawan';

    protected $fillable = [
        'nama_karyawan',
        'no_telp',
        'alamat',
        'jabatan',
    ];
}
