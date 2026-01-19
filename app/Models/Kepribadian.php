<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kepribadian extends Model
{
     protected $table = 'kepribadian';

    protected $fillable = ['nis', 'sikap_keguru', 'sikap_keteman', 'percaya_diri', 'gaya_belajar', 'kemandirian', 'kedisiplinan'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
