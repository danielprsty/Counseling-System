<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TindakLanjut extends Model
{
     protected $table = 'tindak_lanjut';

    protected $fillable = ['id', 'nama', 'flg_aktif'];

    public $timestamps = false;
}
