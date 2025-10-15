@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-dark border-0 pb-0 d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-white mb-2">Master Siswa</h5>
     <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah Siswa
        </button>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table id="table-siswa" class="table table-hover table-borderless align-middle">
          <thead class="table-light text-center">
            <tr>
              <th>NIS</th>
              <th>NISN</th>
              <th>Nama</th>
              <th>Kelas</th>
              <th>Kelamin</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true" width="100%">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down" style="margin: 0vh auto 0px auto;" role="document">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalTambahLabel">
          <i class="bi bi-person-plus text-white"></i> Tambah Siswa
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formTambahSiswa">
        <div class="modal-body">

          <!-- Nav Tabs -->
          <ul class="nav nav-tabs" id="siswaTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-utama" data-bs-toggle="tab" data-bs-target="#dataUtama" type="button" role="tab">
                🙎‍♂️ Identitas Diri
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataSekolah" type="button" role="tab">
                🏫 Keluarga
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataSekolah" type="button" role="tab">
                🏫 Sosial-Ekonomi
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataSekolah" type="button" role="tab">
                🏫 Kesehatan
              </button>
            </li>
              <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataSekolah" type="button" role="tab">
                🏫 Minat
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataSekolah" type="button" role="tab">
                🏫 Kepribadian
              </button>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content mt-3" id="siswaTabsContent">

            <!-- Tab 1 -->
            <div class="tab-pane fade show active" id="dataUtama" role="tabpanel">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nis" class="form-label">NIS</label>
                        <input type="text" class="form-control" id="nis" name="nis" placeholder="Masukkan NIS">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nisn" class="form-label">NISN</label>
                        <input type="text" class="form-control" id="nisn" name="nisn" placeholder="Masukkan NISN">
                    </div>
                </div>
              <div class="mb-3">
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" placeholder="Masukkan Nama Siswa">
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
                <input type="text" class="form-control" id="nama_panggilan" name="nama_panggilan" placeholder="Masukkan Nama Panggilan">
              </div>
                <div class="col-md-6 mb-3">
                    <label for="kelas" class="form-label">Kelas</label>
                    <select name="kelas" id="kelas" class="form-control">
                        <option value="">--Pilih Kelas--</option>
                        <option value="VII">VII</option>
                        <option value="VIII">VIII</option>
                        <option value="IX">IX</option>
                    </select>
                </div> 
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tmp_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" id="tmp_lahir" name="tmp_lahir" placeholder="Masukkan Tempat Lahir">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jk" class="form-label">Jenis Kelamin</label>
                    <select name="jk" id="jk" class="form-control">
                        <option value="">--Pilih Jenis Kelamin--</option>
                        <option value="LAKI-LAKI">LAKI-LAKI</option>
                        <option value="PEREMPUAN">PEREMPUAN</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="agama" class="form-label">Agama</label>
                    <select name="agama" id="agama" class="form-control">
                        <option value="">--Pilih Agama--</option>
                        <option value="Islam">ISLAM</option>
                        <option value="Kristen">KRISTEN</option>
                        <option value="Hindu">HINDU</option>
                        <option value="Budha">BUDHA</option>
                        <option value="Konghucu">KONGHUCU</option>
                    </select>
                </div>
              </div>
               <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat"></textarea>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="anak_ke" class="form-label">Anak Ke</label>
                    <input type="number" class="form-control" name="anak_ke" id="anak_ke" placeholder="Masukkan Anak Ke">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jml_saudara" class="form-label">Jumlah Saudara</label>
                    <input type="number" class="form-control" name="jml_saudara" id="jml_saudara" placeholder="Masukkan Jumlah Saudara">
                </div>
              </div>
               <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="negara" class="form-label">Kewarganegaraan</label>
                    <input type="text" class="form-control" name="negara" id="negara" placeholder="Masukkan Kewarganegaraan">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="bahasa" class="form-label">Bahasa</label>
                    <input type="text" class="form-control" name="bahasa" id="bahasa"  placeholder="Masukkan Bahasa">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">No Hp</label>
                    <input type="text" class="form-control" name="no_hp" id="no_hp" placeholder="Masukkan No Hp">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" name="email" id="email" placeholder="Masukkan Email">
                </div>
              </div>
              <div class="mb-3">
                <label for="gmaps" class="form-label">Link Gmaps</label>
                <input type="text" class="form-control" id="gmaps" name="gmaps" placeholder="Masukkan Link Gmaps">
              </div>
            </div>

            <!-- Tab 2 -->
            <div class="tab-pane fade" id="dataSekolah" role="tabpanel">
              <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Masukkan Kelas">
              </div>
              <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                  <option value="">-- Pilih --</option>
                  <option value="Pria">Pria</option>
                  <option value="Wanita">Wanita</option>
                </select>
              </div>
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="submit" class="btn btn-pink text-white">SIMPAN</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- ✅ DataTables & Buttons CDN lengkap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Buttons plugin -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<style>
    /* Tabs style */
#modalTambah .nav-tabs .nav-link {
  border: none;
  color: #777;
  font-weight: 600;
  transition: 0.3s;
}
#modalTambah .nav-tabs .nav-link.active {
  background-color: #e91e63;
  color: #fff;
  border-radius: 10px 10px 0 0;
}

/* Kolom input berwarna */
#modalTambah .form-control,
#modalTambah .form-select {
  background-color: #fff;
  border: 2px solid #f48fb1;
  border-radius: 10px;
  color: #333;
    padding: 6px 14px;
}
#modalTambah .form-control:focus,
#modalTambah .form-select:focus {
  background-color: #fff;
  border-color: #e91e63;
  box-shadow: 0 0 6px rgba(233, 30, 99, 0.3);
}

/* Tombol */
.btn-pink {
  background-color: #e91e63;
  border: none;
}
.btn-pink:hover {
  background-color: #d81b60;
}
  

/* Label */
#modalTambah .form-label {
  font-weight: 600;
  color: #555;
}

/* Tombol bawah modal */
#modalTambah .modal-footer .btn-secondary {
  background-color: #777;
  border: none;
}
#modalTambah .modal-footer .btn-pink {
  background-color: #e91e63;
  border: none;
}
#modalTambah .modal-footer .btn-pink:hover {
  background-color: #d81b60;
}

.btn-pink {
  background-color: #e91e63 !important;
  border: none;
}
.btn-pink:hover {
  background-color: #d81b60 !important;
}

/* Search box */
.dataTables_filter input {
  border-radius: 25px;
  border: 2px solid #e91e63;
  padding: 6px 14px;
  width: 220px;
  transition: all 0.3s ease;
}
.dataTables_filter input:focus {
  border-color: #ff4da6;
  box-shadow: 0 0 6px rgba(214, 51, 132, 0.3);
}

/* Pagination */
.dataTables_paginate .paginate_button.current {
  background-color: #e91e63 !important;
  color: #fff !important;
  border-radius: 50%;
}
.dataTables_paginate .paginate_button:hover {
  background-color: #d81b60 !important;
  color: #fff !important;
}
</style>

<script>
$(document).ready(function() {
  $('#table-siswa').DataTable({
    processing: true,
    ajax: '{{ route('siswa.data') }}',
    columns: [
      { data: 'nis', className: 'text-start ps-3' },
      { data: 'nisn', className: 'text-start ps-3' },
      { data: 'nama_siswa', className: 'text-start ps-3' },
      { data: 'kelas', className: 'text-start ps-3' },
      { data: 'jenis_kelamin', className: 'text-start ps-3' },
      {
        data: 'nis',
        className: 'text-center',
        orderable: false,
        searchable: false,
        render: function(data) {
          return `
            <div class="d-flex justify-content-center gap-2">
              <a href="/siswa/${data}/edit" class="btn btn-warning btn-sm text-white px-3">EDIT</a>
              <form action="/siswa/${data}" method="POST" style="display:inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm text-white px-3" onclick="return confirm('Yakin hapus siswa ini?')">
                  HAPUS
                </button>
              </form>
            </div>
          `;
        }
      }
    ],
    dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 text-end'Bf>>" +
         "<'row'<'col-sm-12'tr>>" +
         "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
    buttons: [
      {
        extend: 'excelHtml5',
        text: '<i class="bi bi-file-earmark-excel"></i> Excel',
        className: 'btn btn-success btn-sm text-white'
      },
      {
        extend: 'pdfHtml5',
        text: '<i class="bi bi-file-earmark-pdf"></i> PDF',
        className: 'btn btn-danger btn-sm text-white'
      },
      {
        extend: 'print',
        text: '<i class="bi bi-printer"></i> Print',
        className: 'btn btn-secondary btn-sm text-white'
      }
    ],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
      search: "",
      searchPlaceholder: "Cari siswa...",
      paginate: {
        previous: '<i class="bi bi-arrow-left-circle-fill text-pink"></i>',
        next: '<i class="bi bi-arrow-right-circle-fill text-pink"></i>'
      }
    },
    pageLength: 10,
    lengthMenu: [5, 10, 20],
    responsive: true
  });
});
</script>
@endpush
