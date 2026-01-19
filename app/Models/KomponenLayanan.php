<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomponenLayanan extends Model
{
    protected $table = 'komponen_layanan';

    protected $fillable = ['id', 'nama', 'flg_aktif'];

    public $timestamps = false;
}
