<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
     protected $table = 'pendidikan';

    protected $fillable = ['nis', 'asal_sdi', 'prestasi_akademi', 'prestasi_non_akademi', 'kesulitan_belajar', 'mata_pelajaran_disukai', 'mata_pelajaran_kurang_disukai'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
