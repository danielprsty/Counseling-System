<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kesehatan extends Model
{
     protected $table = 'kesehatan';

    protected $fillable = ['nis', 'golongan_darah', 'tinggi_badan', 'berat_badan', 'riwayat_penyakit', 'kebutuhan_khusus', 'kesehatan_mental', 'kebiasaan_hidup_sehat'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
