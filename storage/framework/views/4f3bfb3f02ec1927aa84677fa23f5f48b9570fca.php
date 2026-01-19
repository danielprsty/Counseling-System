
<?php $__env->startSection('title', 'Master'); ?>
<?php $__env->startSection('subtitle', 'Siswa'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-dark border-0 pb-0 d-flex justify-content-between align-items-center">
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
        + Tambah Siswa
        </button>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportSiswa">
    <i class="bi bi-upload"></i> Import Excel
</button>

    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="table-siswa" class="table table-hover table-borderless align-middle">
          <thead class="table-light text-center">
            <tr>
              <th></th>
              <th>NIS</th>
              <th>NISN</th>
              <th>Nama</th>
              <th>Nama Panggilan</th>
              <th>Kelas</th>
              <th>Kelamin</th>
              <th>Tmp Lahir</th>
              <th>Tgl Lahir</th>
              <th>Agama</th>
              <th>Kewarganegaraan</th>
              <th>Anak Ke</th>
              <th>Jumlah saudara</th>
              <th>Bahasa Sehari-hari</th>
              <th>Alamat</th>
              <th>Link Gmaps</th>
              <th>No Hp</th>
              <th>Email</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php echo $__env->make('pages.siswa.add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('pages.siswa.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('pages.siswa.detail', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('pages.siswa.import', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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

<script>
    $(document).ready(function() {
      $('#table-siswa').DataTable({
        processing: true,
        ajax: '<?php echo e(route('siswa.data')); ?>',
        columns: [
          {
            data: 'nis',
            className: 'text-center',
            orderable: false,
            searchable: false,
           render: function(data, type, row) {
               return `
                  <div class="dropdown text-center">
                    <button 
                      class="btn btn-sm btn-dark dropdown-toggle" 
                      type="button" 
                      data-bs-toggle="dropdown" 
                      aria-expanded="false">
                      <i class="bi bi-gear"></i> Aksi
                    </button>
                    <ul class="dropdown-menu text-sm">
                     <li>
                        <a class="dropdown-item text-success" href="javascript:void(0)" onclick="btnDetail('${row.nis}')">
                          <i class="bi bi-eye"></i> Detail
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item text-warning" href="javascript:void(0)" onclick="btnEdit('${row.nis}')">
                          <i class="bi bi-pencil-square"></i> Edit
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="btnDelete('${row.nis}')">
                          <i class="bi bi-trash"></i> Hapus
                        </a>
                      </li>
                    </ul>
                  </div>
                `;
            }
          },
          { data: 'nis_siswa', className: 'text-start ps-3' },
          { data: 'nisn', className: 'text-start ps-3' },
          { data: 'nama_siswa', className: 'text-start ps-3' },
          { data: 'nama_panggilan', visible: false },
          { data: 'kelas', className: 'text-start ps-3' },
          { data: 'jk', className: 'text-start ps-3' },
           { data: 'tempat_lahir', visible: false },
            { data: 'tanggal_lahir', visible: false },
            { data: 'agama', visible: false },
            { data: 'kewarganegaraan', visible: false },
            { data: 'anak_ke', visible: false },
            { data: 'jumlah_saudara', visible: false },
            { data: 'bahasa_sehari_hari', visible: false },
            { data: 'alamat', visible: false },
            { data: 'link_gmaps', visible: false },
            { data: 'no_hp', visible: false },
            { data: 'email', visible: false },
          
        ],
        dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 text-end'Bf>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
          {
            extend: 'excelHtml5',
            text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
            className: 'btn btn-success btn-sm text-white',
             filename: 'Data_Siswa_' + new Date().toISOString().slice(0, 10), // custom nama file
            exportOptions: {
            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], // index kolom (0 = nis, 2 = nama_siswa, 3 = kelas)
                rows: function (idx, data, node) {
                // Jika baris bukan header tambahan, ekspor
                return $(node).closest('tr').find('th').length === 0;
             }
            },
            title: null // ✅ Hilangkan judul default di bagian atas file Excel
          }
        ],
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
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

  function btnEdit(nis) {
    
    $.ajax({
      url: `./siswa/${nis}/edit`, // pastikan route ini mengarah ke controller yang mengembalikan data siswa
      type: 'GET',
      success: function(response) {
        if (response.status === 'success') {
          let data = response.data;

          // tab siswa
          $('#edit_nis').val(data.nis);
          $('#edit_nisn').val(data.nisn);
          $('#edit_nama_siswa').val(data.nama_siswa);
           $('#edit_nama_panggilan').val(data.nama_siswa);
          $('#edit_kelas').val(data.kelas);
          $('#edit_jk').val(data.jenis_kelamin);
          $('#edit_tmp_lahir').val(data.tempat_lahir);
          $('#edit_tgl_lahir').val(data.tanggal_lahir);
          $('#edit_agama').val(data.agama);
          $('#edit_alamat').val(data.alamat);
          $('#edit_anak_ke').val(data.anak_ke);
          $('#edit_jml_saudara').val(data.jumlah_saudara);
          $('#edit_negara').val(data.kewarganegaraan);
          $('#edit_bahasa').val(data.bahasa_sehari_hari);
          $('#edit_no_hp').val(data.no_hp);
          $('#edit_email').val(data.email);
          $('#edit_gmaps').val(data.link_gmaps);
          //tab keluarga
          $('#edit_ayah').val(data.nama_ayah);
          $('#edit_pendidikan_ayah').val(data.pendidikan_ayah);
          $('#edit_pekerjaan_ayah').val(data.pekerjaan_ayah);
          $('#edit_penghasilan_ayah').val(data.penghasilan_ayah);
          $('#edit_nama_ibu').val(data.nama_ibu);
          $('#edit_pendidikan_ibu').val(data.pendidikan_ibu);
          $('#edit_pekerjaan_ibu').val(data.pekerjaan_ibu);
          $('#edit_penghasilan_ibu').val(data.penghasilan_ibu);
          $('#edit_nama_wali').val(data.nama_wali);
          $('#edit_hubungan_dengan_wali').val(data.hubungan_dengan_wali);
          $('#edit_status_orangtua').val(data.status_orangtua);
           $('#edit_jumlah_keluarga_serumah').val(data.jumlah_keluarga_serumah);
           $('#edit_pola_asuh_orangtua').val(data.pola_asuh_orangtua);
          $('#edit_suasana_rumah').val(data.suasana_rumah);
          //tab sosial
          $('#edit_kondisi').val(data.kondisi_rumah);
          $('#edit_fasilitas_belajar_dirumah').val(data.fasilitas_belajar_dirumah);
          $('#edit_dukungan_orangtua').val(data.dukungan_orangtua);
          $('#edit_lingkungan_tempat_tinggal').val(data.lingkungan_tempat_tinggal);
          $('#edit_teman_sebaya').val(data.teman_sebaya);
          //tab pendidikan
          $('#edit_asal_sekolah').val(data.asal_sdi);
          $('#edit_prestasi_akademi').val(data.prestasi_akademi);
          $('#edit_prestasi_non_akademi').val(data.prestasi_non_akademi);
          $('#edit_kesulitan_belajar').val(data.kesulitan_belajar);
          $('#edit_mata_pelajaran_disukai').val(data.mata_pelajaran_disukai);
          $('#edit_mata_pelajaran_kurang_disukai').val(data.mata_pelajaran_kurang_disukai);
          //tab kesehatan
          $('#edit_goldar').val(data.golongan_darah);
          $('#edit_tinggi_badan').val(data.tinggi_badan);
          $('#edit_berat_badan').val(data.berat_badan);
          $('#edit_riwayat_penyakit').val(data.riwayat_penyakit);
          $('#edit_kebutuhan_khusus').val(data.kebutuhan_khusus);
          $('#edit_kesehatan_mental').val(data.kesehatan_mental);
          $('#edit_kebiasaan_hidup_sehat').val(data.kebiasaan_hidup_sehat);
          //tab minat
          $('#edit_minat_utama').val(data.minat_utama);
          $('#edit_bakat').val(data.bakat);
          $('#edit_hobi').val(data.hobi);
          $('#edit_organisasi').val(data.organisasi);
          $('#edit_cita_cita').val(data.cita_cita);
          //tab kepribadian
          $('#edit_sikap_keguru').val(data.sikap_keguru);
          $('#edit_sikap_keteman').val(data.sikap_keteman);
          $('#edit_percaya_diri').val(data.percaya_diri);
          $('#edit_gaya_belajar').val(data.gaya_belajar);
          $('#edit_kemandirian').val(data.kemandirian);
          $('#edit_kedisiplinan').val(data.kedisiplinan);
          

          // Tampilkan modal edit
          $('#modalEdit').modal('show');
        } else {
          Swal.fire('Gagal', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr) {
        Swal.fire('Error', 'Terjadi kesalahan saat mengambil data siswa', 'error');
        console.error(xhr.responseText);
      }
    });
  }

    function btnDetail(nis) {
    
    $.ajax({
      url: `./siswa/${nis}/detail`, // pastikan route ini mengarah ke controller yang mengembalikan data siswa
      type: 'GET',
      success: function(response) {
        if (response.status === 'success') {
          let data = response.data;

          // tab siswa
          $('#detail_nis').val(data.nis);
          $('#detail_nisn').val(data.nisn);
          $('#detail_nama_siswa').val(data.nama_siswa);
           $('#detail_nama_panggilan').val(data.nama_siswa);
          $('#detail_kelas').val(data.kelas);
          $('#detail_jk').val(data.jenis_kelamin);
          $('#detail_tmp_lahir').val(data.tempat_lahir);
          $('#detail_tgl_lahir').val(data.tanggal_lahir);
          $('#detail_agama').val(data.agama);
          $('#detail_alamat').val(data.alamat);
          $('#detail_anak_ke').val(data.anak_ke);
          $('#detail_jml_saudara').val(data.jumlah_saudara);
          $('#detail_negara').val(data.kewarganegaraan);
          $('#detail_bahasa').val(data.bahasa_sehari_hari);
          $('#detail_no_hp').val(data.no_hp);
          $('#detail_email').val(data.email);
          $('#detail_gmaps').val(data.link_gmaps);
          //tab keluarga
          $('#detail_ayah').val(data.nama_ayah);
          $('#detail_pendidikan_ayah').val(data.pendidikan_ayah);
          $('#detail_pekerjaan_ayah').val(data.pekerjaan_ayah);
          $('#detail_penghasilan_ayah').val(data.penghasilan_ayah);
          $('#detail_nama_ibu').val(data.nama_ibu);
          $('#detail_pendidikan_ibu').val(data.pendidikan_ibu);
          $('#detail_pekerjaan_ibu').val(data.pekerjaan_ibu);
          $('#detail_penghasilan_ibu').val(data.penghasilan_ibu);
          $('#detail_nama_wali').val(data.nama_wali);
          $('#detail_hubungan_dengan_wali').val(data.hubungan_dengan_wali);
          $('#detail_status_orangtua').val(data.status_orangtua);
           $('#detail_jumlah_keluarga_serumah').val(data.jumlah_keluarga_serumah);
           $('#detail_pola_asuh_orangtua').val(data.pola_asuh_orangtua);
          $('#detail_suasana_rumah').val(data.suasana_rumah);
          //tab sosial
          $('#detail_kondisi').val(data.kondisi_rumah);
          $('#detail_fasilitas_belajar_dirumah').val(data.fasilitas_belajar_dirumah);
          $('#detail_dukungan_orangtua').val(data.dukungan_orangtua);
          $('#detail_lingkungan_tempat_tinggal').val(data.lingkungan_tempat_tinggal);
          $('#detail_teman_sebaya').val(data.teman_sebaya);
          //tab pendidikan
          $('#detail_asal_sekolah').val(data.asal_sdi);
          $('#detail_prestasi_akademi').val(data.prestasi_akademi);
          $('#detail_prestasi_non_akademi').val(data.prestasi_non_akademi);
          $('#detail_kesulitan_belajar').val(data.kesulitan_belajar);
          $('#detail_mata_pelajaran_disukai').val(data.mata_pelajaran_disukai);
          $('#detail_mata_pelajaran_kurang_disukai').val(data.mata_pelajaran_kurang_disukai);
          //tab kesehatan
          $('#detail_goldar').val(data.golongan_darah);
          $('#detail_tinggi_badan').val(data.tinggi_badan);
          $('#detail_berat_badan').val(data.berat_badan);
          $('#detail_riwayat_penyakit').val(data.riwayat_penyakit);
          $('#detail_kebutuhan_khusus').val(data.kebutuhan_khusus);
          $('#detail_kesehatan_mental').val(data.kesehatan_mental);
          $('#detail_kebiasaan_hidup_sehat').val(data.kebiasaan_hidup_sehat);
          //tab minat
          $('#detail_minat_utama').val(data.minat_utama);
          $('#detail_bakat').val(data.bakat);
          $('#detail_hobi').val(data.hobi);
          $('#detail_organisasi').val(data.organisasi);
          $('#detail_cita_cita').val(data.cita_cita);
          //tab kepribadian
          $('#detail_sikap_keguru').val(data.sikap_keguru);
          $('#detail_sikap_keteman').val(data.sikap_keteman);
          $('#detail_percaya_diri').val(data.percaya_diri);
          $('#detail_gaya_belajar').val(data.gaya_belajar);
          $('#detail_kemandirian').val(data.kemandirian);
          $('#detail_kedisiplinan').val(data.kedisiplinan);
          

          // Tampilkan modal edit
          $('#modalDetail').modal('show');
        } else {
          Swal.fire('Gagal', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr) {
        Swal.fire('Error', 'Terjadi kesalahan saat mengambil data siswa', 'error');
        console.error(xhr.responseText);
      }
    });
  }


  function btnDelete(nis) {
    Swal.fire({
      title: 'Yakin ingin menghapus?',
      text: "Data siswa ini akan dihapus secara permanen.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#e11d48',
      cancelButtonColor: '#6b7280',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
       $.ajax({
          url: `./siswa/delete/${nis}`,  // route update
          type: 'PUT', // method update
          data: {
             nis: nis
          },
          success: function(response) {
            console.log('Response:', response);

            if (response.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data berhasil dihapus'
              });
              
              $('#table-siswa').DataTable().ajax.reload(); // refresh datatable
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: response.message || 'Gagal menghapus data'
              });
            }
          },
          error: function(xhr) {
            console.error(xhr.responseText);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Terjadi kesalahan server!'
            });
          }
        });
      }
    });
  };



    $(document).ready(function () {
        // Setup CSRF untuk semua AJAX
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Reset error saat mengetik
        $(document).on('input change', '.is-invalid', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        });

        $("#formTambahSiswa").on("submit", function (e) {
            e.preventDefault();

            // Hapus pesan error lama
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            let formData = $(this).serialize();

            $.ajax({
                url: "<?php echo e(route('siswa.store')); ?>",
                method: "POST",
                data: formData,
                beforeSend: function () {
                    Swal.fire({
                        title: 'Menyimpan data...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function (response) {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data siswa berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#modalTambahSiswa').modal('hide');
                    $('#formTambahSiswa')[0].reset();
                    $('#table-siswa').DataTable().ajax.reload();
                },
                error: function (xhr) {
                    Swal.close();

                    // Jika validasi gagal (422)
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function (field, messages) {
                            let input = $('[name="'+ field +'"]');
                            input.addClass('is-invalid');

                            // Tambahkan pesan error tepat di bawah input
                            input.after('<div class="invalid-feedback">'+ messages[0] +'</div>');
                        });

                        Swal.fire({
                            icon: 'warning',
                            title: 'Periksa Kembali!',
                            text: 'Beberapa field belum diisi dengan benar.'
                        });

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan server.'
                        });
                    }
                }
            });
        });
    });

    // ============================
// 📝 UPDATE DATA SISWA (AJAX)
// ============================
// === UPDATE SISWA BERDASARKAN NIS ===
// === UPDATE SISWA BERDASARKAN NIS ===
  $('#btnUpdate').on('click', function() {
    let nis = $('#edit_nis').val();

    let formData = {
      nisn: $('#edit_nisn').val(),
      nama_siswa: $('#edit_nama_siswa').val(),
      nama_panggilan: $('#edit_nama_panggilan').val(),
      kelas: $('#edit_kelas').val(),
      jenis_kelamin: $('#edit_jk').val(),
      tempat_lahir: $('#edit_tmp_lahir').val(),
      tanggal_lahir: $('#edit_tgl_lahir').val(),
      agama: $('#edit_agama').val(),
      alamat: $('#edit_alamat').val(),
      anak_ke: $('#edit_anak_ke').val(),
      jumlah_saudara: $('#edit_jml_saudara').val(),
      kewarganegaraan: $('#edit_negara').val(),
      bahasa_sehari_hari: $('#edit_bahasa').val(),
      no_hp: $('#edit_no_hp').val(),
      email: $('#edit_email').val(),
      link_gmaps: $('#edit_gmaps').val(),

      // Keluarga
      nama_ayah: $('#edit_ayah').val(),
      pendidikan_ayah: $('#edit_pendidikan_ayah').val(),
      pekerjaan_ayah: $('#edit_pekerjaan_ayah').val(),
      penghasilan_ayah: $('#edit_penghasilan_ayah').val(),
      nama_ibu: $('#edit_nama_ibu').val(),
      pendidikan_ibu: $('#edit_pendidikan_ibu').val(),
      pekerjaan_ibu: $('#edit_pekerjaan_ibu').val(),
      penghasilan_ibu: $('#edit_penghasilan_ibu').val(),
      nama_wali: $('#edit_nama_wali').val(),
      hubungan_dengan_wali: $('#edit_hubungan_dengan_wali').val(),
      status_orangtua: $('#edit_status_orangtua').val(),
      jumlah_keluarga_serumah: $('#edit_jumlah_keluarga_serumah').val(),
      pola_asuh_orangtua: $('#edit_pola_asuh_orangtua').val(),
      suasana_rumah: $('#edit_suasana_rumah').val(),

      // Sosial-Ekonomi
      kondisi_rumah: $('#edit_kondisi').val(),
      fasilitas_belajar_dirumah: $('#edit_fasilitas_belajar_dirumah').val(),
      dukungan_orangtua: $('#edit_dukungan_orangtua').val(),
      lingkungan_tempat_tinggal: $('#edit_lingkungan_tempat_tinggal').val(),
      teman_sebaya: $('#edit_teman_sebaya').val(),

      // Pendidikan
      asal_sdi: $('#edit_asal_sekolah').val(),
      prestasi_akademi: $('#edit_prestasi_akademi').val(),
      prestasi_non_akademi: $('#edit_prestasi_non_akademi').val(),
      kesulitan_belajar: $('#edit_kesulitan_belajar').val(),
      mata_pelajaran_disukai: $('#edit_mata_pelajaran_disukai').val(),
      mata_pelajaran_kurang_disukai: $('#edit_mata_pelajaran_kurang_disukai').val(),

      // Kesehatan
      golongan_darah: $('#edit_goldar').val(),
      tinggi_badan: $('#edit_tinggi_badan').val(),
      berat_badan: $('#edit_berat_badan').val(),
      riwayat_penyakit: $('#edit_riwayat_penyakit').val(),
      kebutuhan_khusus: $('#edit_kebutuhan_khusus').val(),
      kesehatan_mental: $('#edit_kesehatan_mental').val(),
      kebiasaan_hidup_sehat: $('#edit_kebiasaan_hidup_sehat').val(),

      // Minat & Bakat
      minat_utama: $('#edit_minat_utama').val(),
      bakat: $('#edit_bakat').val(),
      hobi: $('#edit_hobi').val(),
      organisasi: $('#edit_organisasi').val(),
      cita_cita: $('#edit_cita_cita').val(),

      // Kepribadian
      sikap_keguru: $('#edit_sikap_keguru').val(),
      sikap_keteman: $('#edit_sikap_keteman').val(),
      percaya_diri: $('#edit_percaya_diri').val(),
      gaya_belajar: $('#edit_gaya_belajar').val(),
      kemandirian: $('#edit_kemandirian').val(),
      kedisiplinan: $('#edit_kedisiplinan').val()
    };

    console.log('Mengirim data update:', formData); // debug

    $.ajax({
      url: `./siswa/${nis}`,  // route update
      type: 'PUT', // method update
      data: formData,
      success: function(response) {
        console.log('Response:', response);

        if (response.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data berhasil diperbarui'
          });
          $('#modalEdit').modal('hide');
          $('#table-siswa').DataTable().ajax.reload(); // refresh datatable
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: response.message || 'Gagal memperbarui data'
          });
        }
      },
      error: function(xhr) {
        console.error(xhr.responseText);
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Terjadi kesalahan server!'
        });
      }
    });
  });

  $('#formImportSiswa').on('submit', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "<?php echo e(route('siswa.import')); ?>",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            Swal.fire({
                title: 'Mengimpor data...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
        },
        success: function (res) {
            Swal.close();
            Swal.fire('Berhasil', res.message, 'success');
            $('#modalImportSiswa').modal('hide');
            $('#table-siswa').DataTable().ajax.reload();
        },
        error: function (xhr) {
            Swal.close();
            Swal.fire(
                'Gagal',
                xhr.responseJSON?.message || 'Import gagal',
                'error'
            );
        }
    });
});



</script>

<style>
          /* Tabs style */
      #modalTambahSiswa .nav-tabs .nav-link {
        border: none;
        color: #777;
        font-weight: 600;
        transition: 0.3s;
      }
      #modalTambahSiswa .nav-tabs .nav-link.active {
        background-color: #e91e63;
        color: #fff;
        border-radius: 10px 10px 0 0;
      }

      /* Kolom input berwarna */
      #modalTambahSiswa .form-control,
      #modalTambahSiswa .form-select {
        background-color: #fff;
        border: 2px solid #f48fb1;
        border-radius: 10px;
        color: #333;
          padding: 6px 14px;
      }
      #modalTambahSiswa .form-control:focus,
      #modalTambahSiswa .form-select:focus {
        background-color: #fff;
        border-color: #e91e63;
        box-shadow: 0 0 6px rgba(233, 30, 99, 0.3);
      }

      

       #modalEdit .nav-tabs .nav-link {
        border: none;
        color: #777;
        font-weight: 600;
        transition: 0.3s;
      }
      #modalEdit .nav-tabs .nav-link.active {
        background-color: #e91e63;
        color: #fff;
        border-radius: 10px 10px 0 0;
      }

      /* Kolom input berwarna */
      #modalEdit .form-control,
      #modalEdit .form-select {
        background-color: #fff;
        border: 2px solid #f48fb1;
        border-radius: 10px;
        color: #333;
          padding: 6px 14px;
      }
      #modalEdit .form-control:focus,
      #modalEdit .form-select:focus {
        background-color: #fff;
        border-color: #e91e63;
        box-shadow: 0 0 6px rgba(233, 30, 99, 0.3);
      }

      #modalDetail .nav-tabs .nav-link {
        border: none;
        color: #777;
        font-weight: 600;
        transition: 0.3s;
      }
      #modalDetail .nav-tabs .nav-link.active {
        background-color: #e91e63;
        color: #fff;
        border-radius: 10px 10px 0 0;
      }

      /* Kolom input berwarna */
      #modalDetail .form-control,
      #modalDetail .form-select {
        background-color: #fff;
        border: 2px solid #f48fb1;
        border-radius: 10px;
        color: #333;
          padding: 6px 14px;
      }
      #modalDetail .form-control:focus,
      #modalDetail .form-select:focus {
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
      #modalEdit .form-label {
        font-weight: 600;
        color: #555;
      }

      /* Tombol bawah modal */
      #modalEdit .modal-footer .btn-secondary {
        background-color: #777;
        border: none;
      }
      #modalEdit .modal-footer .btn-pink {
        background-color: #e91e63;
        border: none;
      }
      #modalEdit .modal-footer .btn-pink:hover {
        background-color: #d81b60;
      }

      

       #modalDetail .form-label {
        font-weight: 600;
        color: #555;
      }

      /* Tombol bawah modal */
      #modalDetail .modal-footer .btn-secondary {
        background-color: #777;
        border: none;
      }
      #modalDetail .modal-footer .btn-pink {
        background-color: #e91e63;
        border: none;
      }
      #modalDetail .modal-footer .btn-pink:hover {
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
      /* Pastikan modal scrollable di semua ukuran */
      .modal-dialog-scrollable {
        height: calc(100% - 3.5rem);
      }

      .modal-dialog-scrollable .modal-content {
        max-height: calc(100vh - 3.5rem);
      }

      .modal-dialog-scrollable .modal-body {
        overflow-y: auto;
        max-height: calc(100vh - 200px); /* biar scroll muncul di desktop */
      }

      /* Responsif di HP */
      @media (max-width: 576px) {
        .modal-dialog {
          margin: 0;
          height: 100%;
          max-width: 100%;
        }

        .modal-content {
          height: 100%;
          border-radius: 0;
        }

        .modal-body {
          overflow-y: auto;
          max-height: calc(100vh - 140px);
        }

        .nav-tabs {
          flex-wrap: wrap;
          font-size: 0.85rem;
        }
      }

      .btn.dropdown-toggle::after {
          display: none !important;
        }

        
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/index.blade.php ENDPATH**/ ?>