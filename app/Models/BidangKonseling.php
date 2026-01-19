<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidangKonseling extends Model
{
    protected $table = 'bidang_konseling';

    protected $fillable = ['id', 'nama', 'flg_aktif'];

    public $timestamps = false;
}
