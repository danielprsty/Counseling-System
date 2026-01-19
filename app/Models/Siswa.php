<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'data_siswa';

    protected $fillable = ['nis', 'nama_siswa', 'nama_panggilan', 'nisn', 'kelas', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan', 'anak_ke', 'jumlah_saudara', 'bahasa_sehari_hari', 'alamat', 'link_gmaps', 'no_hp', 'email', 'flg_aktif'];

    public $timestamps = false;

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'int'; // atau 'int' jika NIS berupa angka
}
