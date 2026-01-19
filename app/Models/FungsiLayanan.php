<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FungsiLayanan extends Model
{
     protected $table = 'fungsi_layanan';

    protected $fillable = ['id', 'nama', 'flg_aktif'];

    public $timestamps = false;
}
