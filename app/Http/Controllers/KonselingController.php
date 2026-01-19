<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataKonseling;
use App\Models\Siswa;
use App\Models\BidangKonseling;
use App\Models\JenisLayanan;
use App\Models\KomponenLayanan;
use App\Models\FungsiLayanan;
use App\Models\TindakLanjut;
use App\Models\GuruBk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class KonselingController extends Controller
{
     public function index()
    {
        
        return view('pages.daftar-konseling.index');
    }

    // Endpoint untuk DataTable AJAX
    public function getData()
    {   
        $nis = Session::get('session')[0]['nis'];
        
       if(Session::get('session')[0]['role'] == 'siswa'){
            $data = DB::select("SELECT a.*,
                                        b.*,
                                        a.`no_hp` as no_tlp,
                                        c.`nama` as nama_bidang,
                                        d.`nama` as nama_komponen,
                                        e.`nama` as nama_jenis,
                                        f.`nama` as nama_fungsi,
                                        g.`nama` as nama_tindak,
                                         CASE 
                                            WHEN status_layanan = '0' THEN 'WAITING'
                                            WHEN status_layanan = '1' THEN 'DONE'
                                            ELSE 'WAITING'
                                        END AS status_konseling
                                    FROM konseling a 
                                    LEFT JOIN data_siswa b ON a.`nis` = b.`nis`
                                    LEFT JOIN bidang_konseling c ON a.`bidang_konseling` = c.`id`
                                    LEFT JOIN komponen_layanan d ON a.`komponen_layanan` = d.`id`
                                    LEFT JOIN jenis_layanan e ON a.`jenis_layanan` = e.`id`
                                    LEFT JOIN fungsi_layanan f ON a.`fungsi_layanan` = f.`id`
                                    LEFT JOIN tindak_lanjut g ON a.`tindak_lanjut` = g.`id`
                                    WHERE a.`nis` = '$nis' AND a.`flg_aktif` = '1' ORDER BY tgl_buat DESC");
        }else{
             $data = DB::select("SELECT a.*,
                                        b.*,
                                        a.`no_hp` as no_tlp,
                                        c.`nama` as nama_bidang,
                                        d.`nama` as nama_komponen,
                                        e.`nama` as nama_jenis,
                                        f.`nama` as nama_fungsi,
                                        g.`nama` as nama_tindak,
                                         CASE 
                                            WHEN status_layanan = '0' THEN 'WAITING'
                                            WHEN status_layanan = '1' THEN 'DONE'
                                            ELSE 'WAITING'
                                        END AS status_konseling
                                    FROM konseling a 
                                    LEFT JOIN data_siswa b ON a.`nis` = b.`nis`
                                    LEFT JOIN bidang_konseling c ON a.`bidang_konseling` = c.`id`
                                    LEFT JOIN komponen_layanan d ON a.`komponen_layanan` = d.`id`
                                    LEFT JOIN jenis_layanan e ON a.`jenis_layanan` = e.`id`
                                    LEFT JOIN fungsi_layanan f ON a.`fungsi_layanan` = f.`id`
                                    LEFT JOIN tindak_lanjut g ON a.`tindak_lanjut` = g.`id`
                                    WHERE a.`flg_aktif` = '1' ORDER BY tgl_buat DESC");
        }
        
        // Ubah hasil query (array) menjadi format JSON yang DataTables pahami
        return response()->json([
            'data' => $data
        ]);
    }

    
    public function formData()
{
    $nis = Session::get('session')[0]['nis'];
    return response()->json([
        'siswa' => Siswa::select('nis', 'nama_siswa', 'kelas')->get(),
        'bidang' => BidangKonseling::select('id', 'nama')->get(),
        'jenis' => JenisLayanan::select('id', 'nama')->get(),
        'komponen' => KomponenLayanan::select('id', 'nama')->get(),
        'fungsi' => FungsiLayanan::select('id', 'nama')->get(),
        'tindak' => TindakLanjut::select('id', 'nama')->get(),
        'guru'  => GuruBk::select('nip', 'nama')->get(),
        'session' => Session::get('session')[0],
        'no_tlp' => DB::select("SELECT no_hp FROM data_siswa WHERE `nis` = '$nis'")
    ]);
}

 public function formEdit()
{
    
    return response()->json([
        'siswa' => Siswa::select('nis', 'nama_siswa', 'kelas')->get(),
        'bidang' => BidangKonseling::select('id', 'nama')->get(),
        'jenis' => JenisLayanan::select('id', 'nama')->get(),
        'komponen' => KomponenLayanan::select('id', 'nama')->get(),
        'fungsi' => FungsiLayanan::select('id', 'nama')->get(),
        'tindak' => TindakLanjut::select('id', 'nama')->get(),
        'guru'  => GuruBk::select('nip', 'nama')->get()
    ]);
}



public function store(Request $request)
{
    DB::beginTransaction();
    try {
        // === 1️⃣ Simpan Data Konseling ===
        $data = DataKonseling::create([
            'nis' => Session::get('session')[0]['role'] === 'siswa'
                ? $request->input('siswa_hidden')
                : $request->input('siswa'),
            'bidang_konseling' => $request->bidang,
            'tgl_pelaksanaan' => $request->tgl_pelaksanaan,
            'isi_perasaan' => $request->perasaan,
            'tingkat_urgensi' => $request->urgensi,
            'nip' => $request->guru_bk,
            'tgl_layanan' => $request->tgl_layanan,
            'komponen_layanan' => $request->komponen,
            'jenis_layanan' => $request->jenis,
            'fungsi_layanan' => $request->fungsi,
            'tindak_lanjut' => $request->tindak,
            'status_layanan' => '0',
            'catatan_khusus' => $request->catatan,
            'flg_aktif' => '1',
            'no_hp' => $request->no_hp,
            'tgl_buat' => date('Y-m-d'),
        ]);

        $siswa = Siswa::where('nis', $data->nis)->first();
        $namaSiswa = $siswa ? $siswa->nama_siswa : '-';

        $guruBk = GuruBk::where('nip', $data->nip)->first();
        $emailGuruBk = $guruBk ? $guruBk->email : null;
        

       DB::commit();

       
    try {
            Mail::html(
            '
            <p>Dear Bapak/Ibu Guru Bimbingan Konseling,</p>

            <p>Telah diterima pengajuan konseling baru dengan detail berikut:</p>

            <table cellpadding="6" cellspacing="0" style="border-collapse: collapse;">
                <tr>
                    <td style="font-weight:bold; width:120px;">NIS</td>
                    <td style="width:10px;">:</td>
                    <td>'.$data->nis.'</td>
                </tr>
                <tr>
                    <td style="font-weight:bold;">Nama Siswa</td>
                    <td>:</td>
                    <td>'.$namaSiswa.'</td>
                </tr>
                <tr>
                    <td style="font-weight:bold;">Isi Perasaan</td>
                    <td>:</td>
                    <td>'.$data->isi_perasaan.'</td>
                </tr>

            </table>

            <p>Mohon dapat ditindaklanjuti.</p>

            <p>Terimakasih.</p>

            <p>
                Salam Hangat,<br>
            </p>

            <p><strong>Halo BeKa</strong></p>
            ',
            function ($message) use ($emailGuruBk) {
                $message->to($emailGuruBk)
                        ->subject('PENGAJUAN HALOBEKA');
            }
        );

    } catch (\Exception $e) {
        \Log::error('EMAIL ERROR: ' . $e->getMessage());
    }

        return response()->json([
            'status' => 'success',
            'message' => 'Data Konseling Berhasil Diajukan.',
            'data' => $data
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status' => 'error',
            'message' => 'Data Konseling Gagal Diajukan.',
            'error' => $e->getMessage()
        ], 500);
    }
}


    public function edit($id)
    {
        try {
            // Cari data siswa berdasarkan NIS
            $data = DB::select("SELECT a.*,
                                        b.*
                                    FROM konseling a 
                                    LEFT JOIN data_siswa b ON a.`nis` = b.`nis` 
                                    WHERE a.`id` = '$id'");
   
            
            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data siswa tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $data[0],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
{
    try {
        
        if(Session::get('session')[0]['role'] == 'siswa'){
            $status = '0';
        }else{
            $status = '1';
        }
        $data = DataKonseling::findOrFail($id);

        $data->nis = $request->input('siswa');
        $data->bidang_konseling = $request->input('bidang');
        $data->tgl_pelaksanaan = $request->input('tgl_pelaksanaan');
        $data->isi_perasaan = $request->input('perasaan');
        $data->nip = $request->input('guru_bk');
        $data->tingkat_urgensi = $request->input('urgensi');
        $data->tgl_layanan = $request->input('tgl_layanan');
        $data->komponen_layanan = $request->input('komponen');
        $data->jenis_layanan = $request->input('jenis');
        $data->fungsi_layanan = $request->input('fungsi');
        $data->tindak_lanjut = $request->input('tindak');
        $data->catatan_khusus = $request->input('catatan');
        $data->no_hp = $request->input('no_hp');
        $data->status_layanan = $status;
        $data->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil diperbarui',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ]);
    }
}

public function delete(Request $request, $id)
    {
        try {
        
            // === 1️⃣ Update Data Siswa ===
            $data = DataKonseling::findOrFail($id);
            $data->flg_aktif = '0';
            $data->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Data Konseling Berhasil Di Hapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function bulkDelete(Request $request)
    {
        try {
            $ids = $request->ids;

            if (empty($ids) || !is_array($ids)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data kosong'
                ]);
            }

            DataKonseling::whereIn('id', $ids)
                ->update(['flg_aktif' => '0']);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }





}




