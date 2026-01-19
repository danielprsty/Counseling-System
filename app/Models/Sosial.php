<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sosial extends Model
{
    protected $table = 'sosial_ekonomi';

    protected $fillable = ['nis', 'kondisi_rumah', 'fasilitas_belajar_dirumah', 'dukungan_orangtua', 'lingkungan_tempat_tinggal', 'teman_sebaya'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
