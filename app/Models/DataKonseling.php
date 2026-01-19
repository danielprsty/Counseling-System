<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKonseling extends Model
{
    protected $table = 'konseling';

    protected $fillable = ['id', 'nis', 'bidang_konseling', 'tgl_pelaksanaan', 'isi_perasaan', 'tingkat_urgensi', 'nip', 'tgl_layanan', 'komponen_layanan', 'jenis_layanan', 'fungsi_layanan', 'tindak_lanjut', 'status_layanan', 'catatan_khusus', 'flg_aktif', 'tgl_buat'];

    public $timestamps = false;
}
