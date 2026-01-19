
<?php $__env->startSection('title', 'Master'); ?>
<?php $__env->startSection('subtitle', 'Guru BK'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-dark border-0 pb-0 d-flex justify-content-between align-items-center">
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
        + Tambah Guru BK
        </button>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="table-guru" class="table table-hover table-borderless align-middle">
          <thead class="table-light text-center">
            <tr>
               <th></th>
              <th>NIP</th>
              <th>Nama</th>
              <th>Jenis Kelamin</th>
              <th>Alamat</th>
              <th>No Telepon</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php echo $__env->make('pages.guru-bk.add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('pages.guru-bk.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
      $('#table-guru').DataTable({
        processing: true,
        ajax: '<?php echo e(route('guru.data')); ?>',
        columns: [
           {
            data: 'nip',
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
                        <a class="dropdown-item text-warning" href="javascript:void(0)" onclick="btnEdit('${row.nip}')">
                          <i class="bi bi-pencil-square"></i> Edit
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="btnDelete('${row.nip}')">
                          <i class="bi bi-trash"></i> Hapus
                        </a>
                      </li>
                    </ul>
                  </div>
          `;
            }
          },
          { data: 'nip', className: 'text-start ps-3' },
          { data: 'nama', className: 'text-start ps-3' },
          { data: 'jenis_kelamin', className: 'text-start ps-3' },
          { data: 'alamat', className: 'text-start ps-3' },
          { data: 'no_telpon', className: 'text-start ps-3' }
        ],
        dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 text-end'Bf>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
          {
            extend: 'excelHtml5',
            text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
            className: 'btn btn-success btn-sm text-white',
             filename: 'Data_Guru_BK_' + new Date().toISOString().slice(0, 10), // custom nama file
            exportOptions: {
            columns: [1, 2, 3, 4, 5], // index kolom (0 = nis, 2 = nama_siswa, 3 = kelas)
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
          searchPlaceholder: "Cari guru bk...",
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

  function btnEdit(nip) {
  $.ajax({
    url: `./guru/${nip}/edit`, // Pastikan route ini mengarah ke DaftarKonselingController@edit
    type: 'GET',
    dataType: 'json',
    beforeSend: function() {
      // Bisa tampilkan loading atau spinner
      console.log('Mengambil data...');
    },
    success: function(response) {
      if (response.status === 'success') {
        let data = response.data;
        

        // 🔹 Isi data ke form
       
          // isi nilai form
          $('#edit_nip').val(data.nip);
          $('#edit_nama').val(data.nama);
          $('#edit_jk').val(data.jenis_kelamin);
          $('#edit_no_telpon').val(data.no_telpon);
          $('#edit_alamat').val(data.alamat);

          // tampilkan modal setelah semuanya siap
          $('#modalEdit').modal('show');
      
      } else {
        Swal.fire('Gagal', response.message || 'Data tidak ditemukan', 'error');
      }
    },
    error: function(xhr, status, error) {
      console.error(xhr.responseText);
      Swal.fire('Error', 'Terjadi kesalahan saat mengambil data.', 'error');
    }
  });
}


    function btnDelete(nip) {
        Swal.fire({
          title: 'Yakin ingin menghapus?',
          text: "Data guru bk ini akan dihapus secara permanen.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#e11d48',
          cancelButtonColor: '#6b7280',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
          $.ajax({
              url: `./guru/delete/${nip}`,  // route update
              type: 'PUT', // method update
              data: {
                nip: nip
              },
              success: function(response) {
                console.log('Response:', response);

                if (response.status === 'success') {
                  Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data berhasil dihapus'
                  });
                  
                  $('#table-guru').DataTable().ajax.reload(); // refresh datatable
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

        $("#formTambahGuru").on("submit", function (e) {
            e.preventDefault();

            // Hapus pesan error lama
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            let formData = $(this).serialize();
          

            $.ajax({
                url: "<?php echo e(route('guru.store')); ?>",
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
                        text: response.message || 'Data guru bk berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#modalTambahGuru').modal('hide');
                    $('#formTambahGuru')[0].reset();
                    $('#table-guru').DataTable().ajax.reload();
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
$('#btnUpdate').on('click', function() {
  let nip = $('#edit_nip').val();

  let formData = {
    nip: $('#edit_nip').val(),
    nama: $('#edit_nama').val(),
    jenis_kelamin: $('#edit_jk').val(),
    no_telpon: $('#edit_no_telpon').val(),
    alamat: $('#edit_alamat').val(),
    
  };

  console.log('Mengirim data update:', formData); // debug

  $.ajax({
    url: `./guru/${nip}`,  // route update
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
        $('#table-guru').DataTable().ajax.reload(); // refresh datatable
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


</script>

<style>
          /* Tabs style */
      #modalTambahGuru .nav-tabs .nav-link {
        border: none;
        color: #777;
        font-weight: 600;
        transition: 0.3s;
      }
      #modalTambahGuru .nav-tabs .nav-link.active {
        background-color: #e91e63;
        color: #fff;
        border-radius: 10px 10px 0 0;
      }

      /* Kolom input berwarna */
      #modalTambahGuru .form-control,
      #modalTambahGuru .form-select {
        background-color: #fff;
        border: 2px solid #f48fb1;
        border-radius: 10px;
        color: #333;
          padding: 6px 14px;
      }
      #modalTambahGuru .form-control:focus,
      #modalTambahGuru .form-select:focus {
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/guru-bk/index.blade.php ENDPATH**/ ?>