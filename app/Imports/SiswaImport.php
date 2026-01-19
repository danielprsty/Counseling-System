<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Keluarga;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class SiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        
        try {
             $siswa = Siswa::updateOrCreate(
                ['nis' => $row['nis']],
                [
                   'nisn' => $row['nisn'],
                    'nama_siswa' => $row['nama'],
                    'kelas' => $row['kelas'],
                    'jenis_kelamin' => $row['kelamin'],
                    'tempat_lahir' => $row['tempat_lahir'],
                    'tgl_lahir' => $row['tgl_lahir'],
                    'agama' => $row['agama'],
                    'alamat' => $row['alamat'],
                ]
            );

            // ======================
            // SIMPAN DATA KELUARGA
            // ======================
            Keluarga::updateOrCreate(
                ['nis' => $row['nis']],
                [
                    'nama_ayah'       => $row['nama_ayah'] ?? null,
                    'nama_ibu'        => $row['nama_ibu'] ?? null,
                    'pekerjaan_ayah'  => $row['pekerjaan_ayah'] ?? null,
                ]
            );
             DB::commit();

            return $siswa;
        }
         catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
