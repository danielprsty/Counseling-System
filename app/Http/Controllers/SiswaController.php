<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Keluarga;
use App\Models\Kesehatan;
use App\Models\Minat;
use App\Models\Pendidikan;
use App\Models\Sosial;
use App\Models\Kepribadian;
use App\Models\User;
use Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;

class SiswaController extends Controller
{
   public function index()
    {
        
        return view('pages.siswa.index');
    }

    // Endpoint untuk DataTable AJAX
    public function getData()
    {
        $siswas = DB::select("SELECT a.*,b.*,c.*,d.*,e.*,f.*,g.*,
                                    a.`nis` as 'nis_siswa',
                                    CASE
                                        WHEN a.jenis_kelamin = 'P' THEN 'Perempuan'
                                        WHEN a.jenis_kelamin = 'L' THEN 'Laki-Laki'
                                        ELSE 'Tidak Diketahui'
                                        END AS 'jk' 
                                        FROM data_siswa a 
                                        LEFT JOIN keluarga b ON b.`nis` = a.`nis`
                                        LEFT JOIN sosial_ekonomi c ON c.`nis` = a.`nis`
                                        LEFT JOIN pendidikan d ON d.`nis` = a.`nis`
                                        LEFT JOIN kesehatan e ON e.`nis` = a.`nis`
                                        LEFT JOIN minat_bakat f ON f.`nis` = a.`nis`
                                        LEFT JOIN kepribadian g ON g.`nis` = a.`nis`
                                        WHERE a.`flg_aktif` = '1'");

        // Ubah hasil query (array) menjadi format JSON yang DataTables pahami
        return response()->json([
            'data' => $siswas
        ]);
    }

    public function create()
    {
        return view('pages.siswa.create')->with('title', 'Tambah Siswa');
    }

    public function store(Request $request)
    {
        // ✅ Validasi input
        // $validator = Validator::make($request->all(), [
        //     'nis' => 'required|unique:data_siswa,nis',
        //     'nisn' => 'required|unique:data_siswa,nisn',
        //     'nama_siswa' => 'required',
        //     'nama_panggilan' => 'required',
        //     'kelas' => 'required',
        //     'tmp_lahir' => 'required',
        //     'tgl_lahir' => 'required',
        //     'jk' => 'required|in:L,P',
        //     'agama' => 'required|in:Islam,Kristen,Budha,Hindu,Konghucu',
        //     'alamat' => 'required',
        //     'anak_ke' => 'required|numeric|min:1',
        //     'jml_saudara' => 'required|numeric|min:0',
        //     'negara' => 'required',
        //     'bahasa' => 'required',
        //     'no_hp' => 'required',
        //     'email' => 'required',
        //     'gmaps' => 'required',

        //     'ayah' => 'required',
        //     'pendidikan_ayah' => 'required',
        //     'pekerjaan_ayah' => 'required',
        //     'penghasilan_ayah' => 'required',
        //     'nama_ibu' => 'required',
        //     'pendidikan_ibu' => 'required',
        //     'pekerjaan_ibu' => 'required',
        //     'penghasilan_ibu' => 'required',
        //     'nama_wali' => 'required',
        //     'hubungan_dengan_wali' => 'required',
        //     'status_orangtua' => 'required',
        //     'jumlah_keluarga_serumah' => 'required|integer|min:1',
        //     'pola_asuh_orangtua' => 'required',
        //     'suasana_rumah' => 'required',

        //     'kondisi' => 'required',
        //     'fasilitas_belajar_dirumah' => 'required',
        //     'dukungan_orangtua' => 'required',
        //     'lingkungan_tempat_tinggal' => 'required',
        //     'teman_sebaya' => 'required',

        //      'asal_sekolah' => 'required',
        //     'prestasi_akademi' => 'required',
        //     'prestasi_non_akademi' => 'required',
        //     'kesulitan_belajar' => 'required',
        //     'mata_pelajaran_disukai' => 'required',
        //     'mata_pelajaran_kurang_disukai' => 'required',

        //      'goldar' => 'required',
        //     'tinggi_badan' => 'required|numeric|min:1',
        //     'berat_badan' => 'required|numeric|min:1',
        //     'riwayat_penyakit' => 'required',
        //     'kebutuhan_khusus' => 'required',
        //     'kesehatan_mental' => 'required',
        //     'kebiasaan_hidup_sehat' => 'required',

        //      'minat_utama' => 'required',
        //     'bakat' => 'required',
        //     'hobi' => 'required',
        //     'organisasi' => 'required',
        //     'cita_cita' => 'required',

        //      'sikap_keguru' => 'required',
        //     'sikap_keteman' => 'required',
        //     'percaya_diri' => 'required',
        //     'gaya_belajar' => 'required',
        //     'kemandirian' => 'required',
        //     'kedisiplinan' => 'required',
        // ], [
        //     'nis.required' => 'NIS wajib diisi.',
        //     'nisn.required' => 'NISN wajib diisi.',
        //     'nis.unique' => 'NIS sudah terdaftar.',
        //     'nisn.unique' => 'NISN sudah terdaftar.',
        //     'nama_siswa.required' => 'Nama siswa wajib diisi.',
        //     'kelas.required' => 'Kelas harus dipilih.',
        //     'jk.required' => 'Jenis kelamin wajib dipilih.',
        //     'nama_panggilan.required' => 'Nama panggilan wajib diisi.',
        //     'tmp_lahir.required' => 'Tempat lahir wajib dipilih.',
        //     'tgl_lahir.required' => 'Tgl Lahir wajib diisi.',
        //     'agama.required'=> 'Agama wajib dipilih.',
        //     'alamat.required'=>'Alamat wajib dipilih.',
        //     'anak_ke.required'=>'Anak ke wajib diisi.',
        //     'jml_saudara.required'=>'Jumlah Saudara harus diisi.',
        //     'negara.required'=>'Negara wajib diisi.',
        //     'bahasa.required'=>'Bahasa wajib diisi.',
        //     'no_hp.required'=>'No HP wajib diisi.',
        //     'email.required'=>'Email wajib diisi.',
        //     'gmaps.required'=>'Gmaps wajib diisi.',

        //     'ayah.required' => 'Nama Ayah wajib diisi.',
        //     'pendidikan_ayah.required' => 'Pendidikan Ayah wajib diisi.',
        //     'pekerjaan_ayah.required' => 'Pekerjaan Ayah wajib diisi.',
        //     'penghasilan_ayah.required' => 'Penghasilan Ayah wajib diisi.',
        //     'nama_ibu.required' => 'Nama Ibu wajib diisi.',
        //     'pendidikan_ibu.required' => 'Pendidikan Ibu wajib diisi.',
        //     'pekerjaan_ibu.required' => 'Pekerjaan Ibu wajib diisi.',
        //     'penghasilan_ibu.required' => 'Penghasilan Ibu wajib diisi.',
        //     'nama_wali.required' => 'Nama Wali wajib diisi.',
        //     'hubungan_dengan_wali.required' => 'Hubungan dengan Wali wajib diisi.',
        //     'status_orangtua.required' => 'Status Orangtua wajib diisi.',
        //     'jumlah_keluarga_serumah.required' => 'Jumlah keluarga serumah wajib diisi.',
        //     'jumlah_keluarga_serumah.integer' => 'Jumlah keluarga serumah harus berupa angka.',
        //     'jumlah_keluarga_serumah.min' => 'Jumlah keluarga serumah minimal 1.',
        //     'pola_asuh_orangtua.required' => 'Pola asuh orangtua wajib diisi.',
        //     'suasana_rumah.required' => 'Suasana rumah wajib diisi.',

        //      'kondisi.required' => 'Kondisi rumah wajib diisi.',
        //     'fasilitas_belajar_dirumah.required' => 'Fasilitas belajar di rumah wajib diisi.',
        //     'dukungan_orangtua.required' => 'Dukungan orang tua wajib diisi.',
        //     'lingkungan_tempat_tinggal.required' => 'Lingkungan tempat tinggal wajib diisi.',
        //     'teman_sebaya.required' => 'Teman sebaya wajib diisi.',

        //     'asal_sekolah.required' => 'Asal SD/MI wajib diisi.',
        //     'prestasi_akademi.required' => 'Prestasi akademik wajib diisi.',
        //     'prestasi_non_akademi.required' => 'Prestasi non akademik wajib diisi.',
        //     'kesulitan_belajar.required' => 'Kesulitan belajar wajib diisi.',
        //     'mata_pelajaran_disukai.required' => 'Mata pelajaran yang disukai wajib diisi.',
        //     'mata_pelajaran_kurang_disukai.required' => 'Mata pelajaran yang kurang disukai wajib diisi.',

        //     'goldar.required' => 'Golongan darah wajib diisi/dipilih.',
        //     'tinggi_badan.required' => 'Tinggi badan wajib diisi.',
        //     'tinggi_badan.numeric' => 'Tinggi badan harus berupa angka.',
        //     'tinggi_badan.min' => 'Tinggi badan tidak boleh kurang dari 1 cm.',
        //     'berat_badan.required' => 'Berat badan wajib diisi.',
        //     'berat_badan.numeric' => 'Berat badan harus berupa angka.',
        //     'berat_badan.min' => 'Berat badan tidak boleh kurang dari 1 kg.',
        //     'riwayat_penyakit.required' => 'Riwayat penyakit wajib diisi (tulis "-" jika tidak ada).',
        //     'kebutuhan_khusus.required' => 'Kebutuhan khusus wajib diisi (tulis "-" jika tidak ada).',
        //     'kesehatan_mental.required' => 'Kesehatan mental wajib diisi.',
        //     'kebiasaan_hidup_sehat.required' => 'Kebiasaan hidup sehat wajib diisi.',

        //       'minat_utama.required' => 'Minat utama wajib diisi.',
        //     'bakat.required' => 'Bakat wajib diisi.',
        //     'hobi.required' => 'Hobi wajib diisi.',
        //     'organisasi.required' => 'Organisasi wajib diisi (tulis "-" jika tidak ada).',
        //     'cita_cita.required' => 'Cita-cita wajib diisi.',

        //     'sikap_keguru.required' => 'Sikap terhadap guru wajib diisi.',
        //     'sikap_keteman.required' => 'Sikap terhadap teman wajib diisi.',
        //     'percaya_diri.required' => 'Percaya diri wajib diisi.',
        //     'gaya_belajar.required' => 'Gaya belajar wajib diisi.',
        //     'kemandirian.required' => 'Kemandirian wajib diisi.',
        //     'kedisiplinan.required' => 'Kedisiplinan wajib diisi.',

        // ]);

        // // ✅ Jika validasi gagal
        //   if ($validator->fails()) {
        //     return response()->json([
        //         'status' => 'error',
        //         'errors' => $validator->errors()
        //     ], 422);
        // }

        // dd(date('dmY', strtotime($request->tgl_lahir)));
         DB::beginTransaction();
        try {
            // === 1️⃣ Simpan Data Siswa (Tabel: data_siswa) ===
            $siswa = Siswa::create([
                'nis' => $request->nis,
                'nisn' => $request->nisn,
                'nama_siswa' => $request->nama_siswa,
                'nama_panggilan' => $request->nama_panggilan,
                'kelas' => $request->kelas,
                'tempat_lahir' => $request->tmp_lahir,
                'tanggal_lahir' => $request->tgl_lahir,
                'jenis_kelamin' => $request->jk,
                'agama' => $request->agama,
                'alamat' => $request->alamat,
                'anak_ke' => $request->anak_ke,
                'jumlah_saudara' => $request->jml_saudara,
                'kewarganegaraan' => $request->negara,
                'bahasa_sehari_hari' => $request->bahasa,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'link_gmaps' => $request->gmaps,
                'flg_aktif' => '1'
            ]);

            // === 2️⃣ Simpan Data Keluarga ===
            $keluarga = Keluarga::create([
                'nis' => $request->nis,
                'nama_ayah' => $request->ayah,
                'pendidikan_ayah' => $request->pendidikan_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'penghasilan_ayah' => $request->penghasilan_ayah,
                'nama_ibu' => $request->nama_ibu,
                'pendidikan_ibu' => $request->pendidikan_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'penghasilan_ibu' => $request->penghasilan_ibu,
                'nama_wali' => $request->nama_wali,
                'hubungan_dengan_wali' => $request->hubungan_dengan_wali,
                'status_orangtua' => $request->status_orangtua,
                'jumlah_keluarga_serumah' => $request->jumlah_keluarga_serumah,
                'pola_asuh_orangtua' => $request->pola_asuh_orangtua,
                'suasana_rumah' => $request->suasana_rumah,
            ]);

            // === 3️⃣ Simpan Data Sosial ===
            $sosial = Sosial::create([
                'nis' => $request->nis,
                'kondisi_rumah' => $request->kondisi,
                'fasilitas_belajar_dirumah' => $request->fasilitas_belajar_dirumah,
                'dukungan_orangtua' => $request->dukungan_orangtua,
                'lingkungan_tempat_tinggal' => $request->lingkungan_tempat_tinggal,
                'teman_sebaya' => $request->teman_sebaya,
            ]);

            // === 4️⃣ Simpan Data Pendidikan ===
            $pendidikan = Pendidikan::create([
                'nis' => $request->nis,
                'asal_sdi' => $request->asal_sekolah,
                'prestasi_akademi' => $request->prestasi_akademi,
                'prestasi_non_akademi' => $request->prestasi_non_akademi,
                'kesulitan_belajar' => $request->kesulitan_belajar,
                'mata_pelajaran_disukai' => $request->mata_pelajaran_disukai,
                'mata_pelajaran_kurang_disukai' => $request->mata_pelajaran_kurang_disukai,
            ]);

            // === 5️⃣ Simpan Data Kesehatan ===
            $kesehatan = Kesehatan::create([
                'nis' => $request->nis,
                'golongan_darah' => $request->goldar,
                'tinggi_badan' => $request->tinggi_badan,
                'berat_badan' => $request->berat_badan,
                'riwayat_penyakit' => $request->riwayat_penyakit,
                'kebutuhan_khusus' => $request->kebutuhan_khusus,
                'kesehatan_mental' => $request->kesehatan_mental,
                'kebiasaan_hidup_sehat' => $request->kebiasaan_hidup_sehat,
            ]);

            // === 6️⃣ Simpan Data Minat & Bakat ===
            $minat = Minat::create([
                'nis' => $request->nis,
                'minat_utama' => $request->minat_utama,
                'bakat' => $request->bakat,
                'hobi' => $request->hobi,
                'organisasi' => $request->organisasi,
                'cita_cita' => $request->cita_cita,
            ]);

            // === 7️⃣ Simpan Data Kepribadian ===
            $kepribadian = Kepribadian::create([
                'nis' => $request->nis,
                'sikap_keguru' => $request->sikap_keguru,
                'sikap_keteman' => $request->sikap_keteman,
                'percaya_diri' => $request->percaya_diri,
                'gaya_belajar' => $request->gaya_belajar,
                'kemandirian' => $request->kemandirian,
                'kedisiplinan' => $request->kedisiplinan,
            ]);

            $user = User::create([
                'nis' => $request->nis,
                'nama' => $request->nama_siswa,
                'password' => Hash::make(date('dmY', strtotime($request->tgl_lahir))),
                'role' => 'siswa',
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data siswa dan semua detail berhasil disimpan.',
                'data' => [
                    'siswa' => $siswa,
                    'keluarga' => $keluarga,
                    'sosial' => $sosial,
                    'pendidikan' => $pendidikan,
                    'kesehatan' => $kesehatan,
                    'minat' => $minat,
                    'kepribadian' => $kepribadian,
                    'user' => $user,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls'
    ]);

    Excel::import(new SiswaImport, $request->file('file'));

    return response()->json([
        'status' => 'success',
        'message' => 'Data siswa berhasil diimport'
    ]);
}




    public function edit($nis)
    {
        try {
            
            // Cari data siswa berdasarkan NIS
           $data = DB::table('data_siswa')
            ->leftJoin('keluarga', 'keluarga.nis', '=', 'data_siswa.nis')
            ->leftJoin('kesehatan', 'kesehatan.nis', '=', 'data_siswa.nis')
            ->leftJoin('kepribadian', 'kepribadian.nis', '=', 'data_siswa.nis')
            ->leftJoin('minat_bakat', 'minat_bakat.nis', '=', 'data_siswa.nis')
            ->leftJoin('sosial_ekonomi', 'sosial_ekonomi.nis', '=', 'data_siswa.nis')
            ->leftJoin('pendidikan', 'pendidikan.nis', '=', 'data_siswa.nis')
            ->select('data_siswa.*', 'keluarga.*', 'kesehatan.*', 'kepribadian.*', 'minat_bakat.*', 'sosial_ekonomi.*', 'pendidikan.*')
            ->where('data_siswa.nis', $nis)
            ->first();
            
         
            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data siswa tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function detail($nis)
    {
        try {
            
            // Cari data siswa berdasarkan NIS
           $data = DB::table('data_siswa')
            ->leftJoin('keluarga', 'keluarga.nis', '=', 'data_siswa.nis')
            ->leftJoin('kesehatan', 'kesehatan.nis', '=', 'data_siswa.nis')
            ->leftJoin('kepribadian', 'kepribadian.nis', '=', 'data_siswa.nis')
            ->leftJoin('minat_bakat', 'minat_bakat.nis', '=', 'data_siswa.nis')
            ->leftJoin('sosial_ekonomi', 'sosial_ekonomi.nis', '=', 'data_siswa.nis')
            ->leftJoin('pendidikan', 'pendidikan.nis', '=', 'data_siswa.nis')
            ->select('data_siswa.*', 'keluarga.*', 'kesehatan.*', 'kepribadian.*', 'minat_bakat.*', 'sosial_ekonomi.*', 'pendidikan.*')
            ->where('data_siswa.nis', $nis)
            ->first();
            
         
            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data siswa tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function update(Request $request, $nis)
    {
        try {
            
             // === 1️⃣ Update Data Siswa ===
            $siswa = Siswa::findOrFail($nis);
            $siswa->nisn = $request->input('nisn');
            $siswa->nama_siswa = $request->input('nama_siswa');
            $siswa->nama_panggilan = $request->input('nama_panggilan');
            $siswa->kelas = $request->input('kelas');
            $siswa->tempat_lahir = $request->input('tempat_lahir');
            $siswa->tanggal_lahir = $request->input('tanggal_lahir');
            $siswa->jenis_kelamin = $request->input('jenis_kelamin');
            $siswa->agama = $request->input('agama');
            $siswa->alamat = $request->input('alamat');
            $siswa->anak_ke = $request->input('anak_ke');
            $siswa->jumlah_saudara = $request->input('jumlah_saudara');
            $siswa->kewarganegaraan = $request->input('kewarganegaraan');
            $siswa->bahasa_sehari_hari = $request->input('bahasa_sehari_hari');
            $siswa->no_hp = $request->input('no_hp');
            $siswa->email = $request->input('email');
            $siswa->link_gmaps = $request->input('link_gmaps');
            $siswa->save();

            // === 2️⃣ Update Data Keluarga ===
            $keluarga = Keluarga::where('nis', $nis)->firstOrFail();
            $keluarga->nama_ayah = $request->input('nama_ayah');
            $keluarga->pendidikan_ayah = $request->input('pendidikan_ayah');
            $keluarga->pekerjaan_ayah = $request->input('pekerjaan_ayah');
            $keluarga->penghasilan_ayah = $request->input('penghasilan_ayah');
            $keluarga->nama_ibu = $request->input('nama_ibu');
            $keluarga->pendidikan_ibu = $request->input('pendidikan_ibu');
            $keluarga->pekerjaan_ibu = $request->input('pekerjaan_ibu');
            $keluarga->penghasilan_ibu = $request->input('penghasilan_ibu');
            $keluarga->nama_wali = $request->input('nama_wali');
            $keluarga->hubungan_dengan_wali = $request->input('hubungan_dengan_wali');
            $keluarga->status_orangtua = $request->input('status_orangtua');
            $keluarga->jumlah_keluarga_serumah = $request->input('jumlah_keluarga_serumah');
            $keluarga->pola_asuh_orangtua = $request->input('pola_asuh_orangtua');
            $keluarga->suasana_rumah = $request->input('suasana_rumah');
            $keluarga->save();

            // === 3️⃣ Update Data Sosial ===
            $sosial = Sosial::where('nis', $nis)->firstOrFail();
            $sosial->kondisi_rumah = $request->input('kondisi_rumah');
            $sosial->fasilitas_belajar_dirumah = $request->input('fasilitas_belajar_dirumah');
            $sosial->dukungan_orangtua = $request->input('dukungan_orangtua');
            $sosial->lingkungan_tempat_tinggal = $request->input('lingkungan_tempat_tinggal');
            $sosial->teman_sebaya = $request->input('teman_sebaya');
            $sosial->save();

            // === 4️⃣ Update Data Pendidikan ===
            $pendidikan = Pendidikan::where('nis', $nis)->firstOrFail();
            $pendidikan->asal_sdi = $request->input('asal_sdi');
            $pendidikan->prestasi_akademi = $request->input('prestasi_akademi');
            $pendidikan->prestasi_non_akademi = $request->input('prestasi_non_akademi');
            $pendidikan->kesulitan_belajar = $request->input('kesulitan_belajar');
            $pendidikan->mata_pelajaran_disukai = $request->input('mata_pelajaran_disukai');
            $pendidikan->mata_pelajaran_kurang_disukai = $request->input('mata_pelajaran_kurang_disukai');
            $pendidikan->save();

            // === 5️⃣ Update Data Kesehatan ===
            $kesehatan = Kesehatan::where('nis', $nis)->firstOrFail();
            $kesehatan->golongan_darah = $request->input('golongan_darah');
            $kesehatan->tinggi_badan = $request->input('tinggi_badan');
            $kesehatan->berat_badan = $request->input('berat_badan');
            $kesehatan->riwayat_penyakit = $request->input('riwayat_penyakit');
            $kesehatan->kebutuhan_khusus = $request->input('kebutuhan_khusus');
            $kesehatan->kesehatan_mental = $request->input('kesehatan_mental');
            $kesehatan->kebiasaan_hidup_sehat = $request->input('kebiasaan_hidup_sehat');
            $kesehatan->save();

            // === 6️⃣ Update Data Minat & Bakat ===
            $minat = Minat::where('nis', $nis)->firstOrFail();
            $minat->minat_utama = $request->input('minat_utama');
            $minat->bakat = $request->input('bakat');
            $minat->hobi = $request->input('hobi');
            $minat->organisasi = $request->input('organisasi');
            $minat->cita_cita = $request->input('cita_cita');
            $minat->save();

            // === 7️⃣ Update Data Kepribadian ===
            $kepribadian = Kepribadian::where('nis', $nis)->firstOrFail();
            $kepribadian->sikap_keguru = $request->input('sikap_keguru');
            $kepribadian->sikap_keteman = $request->input('sikap_keteman');
            $kepribadian->percaya_diri = $request->input('percaya_diri');
            $kepribadian->gaya_belajar = $request->input('gaya_belajar');
            $kepribadian->kemandirian = $request->input('kemandirian');
            $kepribadian->kedisiplinan = $request->input('kedisiplinan');
            $kepribadian->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Data Siswa Berhasil Di Perbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

     public function delete(Request $request, $nis)
    {
        try {
           
             // === 1️⃣ Update Data Siswa ===
            $siswa = Siswa::findOrFail($nis);
            $siswa->flg_aktif = '0';
            $siswa->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Data Siswa Berhasil Di Hapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
