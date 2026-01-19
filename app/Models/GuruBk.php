<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuruBk extends Model
{
    protected $table = 'guru_bk';

    protected $fillable = ['nip', 'nama', 'jenis_kelamin', 'alamat', 'no_telpon', 'flg_aktif'];

    public $timestamps = false;

    protected $primaryKey = 'nip';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
