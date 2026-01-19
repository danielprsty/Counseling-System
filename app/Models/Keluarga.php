<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
     protected $table = 'keluarga';

    protected $fillable = ['nis', 'nama_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'nama_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'nama_wali', 'hubungan_dengan_wali', 'status_orangtua', 'jumlah_keluarga_serumah', 'pola_asuh_orangtua', 'suasana_rumah'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
