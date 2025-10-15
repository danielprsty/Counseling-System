<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'data_siswa';

    protected $fillable = ['nis', 'nama_siswa', 'nama_panggilan', 'nama_area_kerja', 'initial', 'alamat_kantor', 'kota_kantor', 'kode_area'];
}
