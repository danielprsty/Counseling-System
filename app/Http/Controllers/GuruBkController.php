<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GuruBk;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class GuruBkController extends Controller
{
   public function index()
    {
        return view('pages.guru-bk.index');
    }

    // Endpoint untuk DataTable AJAX
    public function getData()
    {
        $guru = DB::select("SELECT * FROM guru_bk WHERE flg_aktif = '1'");

        // Ubah hasil query (array) menjadi format JSON yang DataTables pahami
        return response()->json([
            'data' => $guru
        ]);
    }

    public function create()
    {
        return view('pages.siswa.create')->with('title', 'Tambah Siswa');
    }

    public function store(Request $request)
    {
        // ✅ Validasi input

        $validator = Validator::make($request->all(), [
            'nip' => 'required|unique:guru_bk,nip',
            'nama' => 'required',
            'jk' => 'required|in:Pria,Wanita',
            'alamat' => 'required',
            'no_telpon' => 'required',
            
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'jk.required' => 'Jenis kelamin wajib dipilih.',
            'alamat.required'=>'Alamat wajib dipilih.',
            'no_telpon.required'=>'No Telepon wajib diisi.',
        ]);

        // ✅ Jika validasi gagal
          if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }


         DB::beginTransaction();
        try {
            // === 1️⃣ Simpan Data Siswa (Tabel: data_siswa) ===
            $data = GuruBk::create([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jk,
                'alamat' => $request->alamat,
                'no_telpon' => $request->no_telpon,
                'flg_aktif' => '1',
            ]);

            $user = User::create([
                'nis' => $request->nip,
                'nama' => $request->nama,
                'password' => Hash::make('guru123'),
                'role' => 'siswa',
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data guru bk berhasil disimpan.',
                'data' => [
                    'data' => $data,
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




    public function edit($nip)
    {
        try {
            // Cari data siswa berdasarkan NIS
            $data = GuruBk::where('nip', $nip)->first();
   
         
            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data guru bk tidak ditemukan',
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

    



      public function update(Request $request, $nip)
        {
            try {
                
                $data = GuruBk::findOrFail($nip);

                $data->nip = $request->input('nip');
                $data->nama = $request->input('nama');
                $data->jenis_kelamin = $request->input('jenis_kelamin');
                $data->alamat = $request->input('alamat');
                $data->no_telpon = $request->input('no_telpon');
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

          public function delete(Request $request, $nip)
            {
                try {
                
                    // === 1️⃣ Update Data Siswa ===
                    $siswa = GuruBk::findOrFail($nip);
                    $siswa->flg_aktif = '0';
                    $siswa->save();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Guru BK Berhasil Di Hapus',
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
