<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Minat extends Model
{
     protected $table = 'minat_bakat';

    protected $fillable = ['nis', 'minat_utama', 'bakat', 'hobi', 'organisasi', 'cita_cita'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
