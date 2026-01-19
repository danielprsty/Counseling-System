
<?php $__env->startSection('title', 'Daftar'); ?>
<?php $__env->startSection('subtitle', 'Konseling'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-dark border-0 pb-0 d-flex gap-2">
      <button class="btn btn-primary btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalTambah"
        id="btnTambahKonseling">
        + Pengajuan Konseling
      </button>

      <?php if(Auth::user()->role == 'admin'): ?>
      <button class="btn btn-danger btn-sm" id="btnDeleteSelected">
        <i class="bi bi-trash"></i> Hapus Terpilih
      </button>
      <?php endif; ?>
    </div>

    
    <div class="card-body">
      <div class="table-responsive">
        <table id="table-daftar-konseling"
          class="table table-hover table-borderless align-middle w-100">

          <thead class="table-light text-center">
            <tr>
              <th width="30">
                <input type="checkbox" id="checkAll">
              </th>
              <th>Aksi</th>
              <th>NIS</th>
              <th>Nama</th>
              <th>Bidang Konseling</th>
              <th>Komponen</th>
              <th>Jenis</th>
              <th>Fungsi</th>
              <th>Tindak Lanjut</th>
              <th>Urgensi</th>
              <th>No HP</th>
              <th>Tgl Pelaksanaan</th>
              <th>Tgl Pengajuan</th>
              <th>Tgl Layanan</th>
              <th>Status</th>
            </tr>
          </thead>

          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php echo $__env->make('pages.daftar-konseling.add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('pages.daftar-konseling.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- ✅ DataTables & Buttons CDN lengkap -->

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">


<!-- Select2 JS -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  $(document).ready(function() {
    $('#siswa').select2({
      placeholder: "Pilih atau cari siswa...",
      allowClear: true,
      width: '100%',
      dropdownParent: $('#modalTambah') 
    });
  });
</script>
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
        $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  window.table = $('#table-daftar-konseling').DataTable({
    processing: true,
    ajax: "<?php echo e(route('daftar-konseling.data')); ?>",
    responsive: true,

    columns: [
          {
            data: 'id',
            orderable: false,
            searchable: false,
            className: 'text-center',
            render: data =>
              `<input type="checkbox" class="row-check" value="${data}">`
          },
          {
            data: 'id',
            className: 'text-center',
            orderable: false,
            searchable: false,
           render: function(data, type, row) {
             let buttons = `
              <div class="dropdown text-center">
                <button class="btn btn-sm btn-dark dropdown-toggle px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="bi bi-gear"></i> Aksi
                </button>
                <ul class="dropdown-menu text-small shadow">
            `;

            // Role-based menu item
            <?php if(Auth::user()->role == 'admin'): ?>
              buttons += `
                  <li>
                    <a class="dropdown-item" href="javascript:void(0)" onclick="btnEdit('${row.id}')">
                      <i class="bi bi-arrow-repeat me-2 text-info"></i> Proses
                    </a>
                  </li>
              `;
            <?php elseif(Auth::user()->role == 'siswa'): ?>
              buttons += `
                  <li>
                    <a class="dropdown-item" href="javascript:void(0)" onclick="btnEdit('${row.id}')">
                      <i class="bi bi-eye me-2 text-warning"></i> Detail
                    </a>
                  </li>
              `;
            <?php endif; ?>

            // Tombol hapus
            buttons += `
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="btnDelete('${row.id}')">
                      <i class="bi bi-trash me-2"></i> Hapus
                    </a>
                  </li>
                </ul>
              </div>
            `;

            return buttons;

            }
          },
          { data: 'nis', className: 'text-start ps-3' },
          { data: 'nama_siswa', className: 'text-start ps-3' },
           { data: 'nama_bidang', className: 'text-start ps-3' },
           { data: 'nama_komponen', visible: false },
            { data: 'nama_jenis', visible: false },
             { data: 'nama_fungsi', visible: false },
              { data: 'nama_tindak', visible: false },
               { data: 'tingkat_urgensi', visible: false },
               { data: 'no_tlp', visible: false },
           { 
        data: 'tgl_pelaksanaan', 
        className: 'text-start ps-3',
        render: function(data) {
          if (!data) return '-';
          const date = new Date(data);
          const day = String(date.getDate()).padStart(2, '0');
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const year = date.getFullYear();
          return `${day}-${month}-${year}`;
        }
      },
      { 
        data: 'tgl_buat', 
        className: 'text-start ps-3',
        render: function(data) {
          if (!data) return '-';
          const date = new Date(data);
          const day = String(date.getDate()).padStart(2, '0');
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const year = date.getFullYear();
          return `${day}-${month}-${year}`;
        }
      },
      { 
        data: 'tgl_layanan', 
        className: 'text-start ps-3',
        render: function(data) {
          if (!data) return '-';
          const date = new Date(data);
          const day = String(date.getDate()).padStart(2, '0');
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const year = date.getFullYear();
          return `${day}-${month}-${year}`;
        }
      },
          { 
            data: 'status_konseling', 
            className: 'text-start ps-3 text-center',
            render: function(data, type, row) {
              let badgeClass = '';
              let label = '';

              switch (data?.toLowerCase()) {
                case 'waiting':
                  badgeClass = 'bg-gradient-warning';
                  label = 'Waiting';
                  break;
                case 'done':
                  badgeClass = 'bg-gradient-success';
                  label = 'Done';
                  break;
                default:
                  badgeClass = 'bg-gradient-secondary';
                  label = data ?? 'Unknown';
              }

              return `<span class="badge ${badgeClass} text-white px-3 py-2">${label}</span>`;
            }
          }
        ],
        dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 text-end'Bf>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
          {
             extend: 'excelHtml5',
            text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
            className: 'btn btn-success btn-sm text-white',
             filename: 'Data_Konseling_' + new Date().toISOString().slice(0, 10), // custom nama file
            exportOptions: {
            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13], // index kolom (0 = nis, 2 = nama_siswa, 3 = kelas)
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
          searchPlaceholder: "Cari data...",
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

    function loadDropdowns(callback) {
  $.ajax({
    url: './daftar-konseling/form-edit', // endpoint yang return semua data master
    type: 'GET',
    success: function(res) {
      // kosongkan dulu semua select
      $('#siswa_edit').empty().append('<option value="">Pilih Siswa</option>');
      $('#bidang_edit').empty().append('<option value="">Pilih Bidang Konseling</option>');
      $('#guru_bk_edit').empty().append('<option value="">Pilih Guru BK</option>');
      $('#komponen_edit').empty().append('<option value="">Pilih Komponen Layanan</option>');
      $('#jenis_edit').empty().append('<option value="">Pilih Jenis Layanan</option>');
      $('#fungsi_edit').empty().append('<option value="">Pilih Fungsi Layanan</option>');
      $('#tindak_edit').empty().append('<option value="">Pilih Tindak Lanjut</option>');

      // isi dropdown dari response
      $.each(res.siswa, function(i, s) {
        $('#siswa_edit').append(`<option value="${s.nis}">${s.nis} - ${s.nama_siswa} - ${s.kelas}</option>`);
      });
      
      $.each(res.bidang, function(i, b) {
        $('#bidang_edit').append(`<option value="${b.id}">${b.nama}</option>`);
      });
      $.each(res.guru, function(i, g) {
        $('#guru_bk_edit').append(`<option value="${g.nip}">${g.nama}</option>`);
      });
      $.each(res.komponen, function(i, k) {
        $('#komponen_edit').append(`<option value="${k.id}">${k.nama}</option>`);
      });
      $.each(res.jenis, function(i, j) {
        $('#jenis_edit').append(`<option value="${j.id}">${j.nama}</option>`);
      });
      $.each(res.fungsi, function(i, f) {
        $('#fungsi_edit').append(`<option value="${f.id}">${f.nama}</option>`);
      });
      $.each(res.tindak, function(i, t) {
        $('#tindak_edit').append(`<option value="${t.id}">${t.nama}</option>`);
      });

      // panggil callback setelah dropdown selesai diisi
      if (callback) callback();
    },
    error: function() {
      Swal.fire('Error', 'Gagal memuat data dropdown.', 'error');
    }
  });
}

// ================= CHECK ALL =================
  $('#checkAll').on('change', function () {
    $('.row-check').prop('checked', this.checked);
  });

  $(document).on('change', '.row-check', function () {
    $('#checkAll').prop(
      'checked',
      $('.row-check:checked').length === $('.row-check').length
    );
  });

  // ================= BULK DELETE =================
  $('#btnDeleteSelected').on('click', function () {

    let ids = $('.row-check:checked').map(function () {
      return this.value;
    }).get();

    if (ids.length === 0) {
      Swal.fire('Info', 'Pilih minimal satu data', 'info');
      return;
    }

    Swal.fire({
      title: 'Yakin hapus?',
      text: `${ids.length} data akan dihapus`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#e11d48',
      confirmButtonText: 'Ya, hapus'
    }).then(result => {
      if (result.isConfirmed) {
        $.post("<?php echo e(route('daftar-konseling.bulk-delete')); ?>", { ids })
          .done(() => {
            Swal.fire('Berhasil', 'Data dihapus', 'success');
            table.ajax.reload();
            $('#checkAll').prop('checked', false);
          })
          .fail(() => Swal.fire('Error', 'Gagal menghapus', 'error'));
      }
    });
  });


  function btnEdit(id) {
  $.ajax({
    url: `./daftar-konseling/${id}/edit`, // Pastikan route ini mengarah ke DaftarKonselingController@edit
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
        loadDropdowns(() => {
          // isi nilai form
          
          $('#id_konseling').val(data.id);
          $('#siswa_edit').val(data.nis);
          $('#no_hp_edit').val(data.no_tlp);
          $('#tgl_pelaksanaan_edit').val(data.tgl_pelaksanaan);
          $('#bidang_edit').val(data.bidang_konseling);
          $('#perasaan_edit').val(data.isi_perasaan);
          $('#guru_bk_edit').val(data.nip);
          $('#urgensi_edit').val(data.tingkat_urgensi);
          $('#tgl_layanan_edit').val(data.tgl_layanan);
          $('#komponen_edit').val(data.komponen_layanan);
          $('#jenis_edit').val(data.jenis_layanan);
          $('#fungsi_edit').val(data.fungsi_layanan);
          $('#tindak_edit').val(data.tindak_lanjut);
          $('#catatan_edit').val(data.catatan_khusus);

          // tampilkan modal setelah semuanya siap
          $('#modalEdit').modal('show');
        });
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


    function btnDelete(id) {
        Swal.fire({
          title: 'Yakin ingin menghapus?',
          text: "Data konseling ini akan dihapus secara permanen.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#e11d48',
          cancelButtonColor: '#6b7280',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
          $.ajax({
              url: `./daftar-konseling/delete/${id}`,  // route update
              type: 'PUT', // method update
              data: {
                id: id
              },
              success: function(response) {
                console.log('Response:', response);

                if (response.status === 'success') {
                  Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data berhasil dihapus'
                  });
                  
                  $('#table-daftar-konseling').DataTable().ajax.reload(); // refresh datatable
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


  // Ketika tombol tambah diklik
$('#btnTambahKonseling').on('click', function() {

    // Kosongkan dulu semua dropdown dan tampilkan "Memuat..."
    const dropdowns = ['#siswa', '#bidang', '#jenis', '#komponen', '#fungsi', '#tindak', '#guru_bk'];
    dropdowns.forEach(id => {
        $(id).empty().append('<option value="">Memuat...</option>');
    });

    // Panggil data via AJAX
    $.ajax({
        url: "<?php echo e(route('daftar-konseling.form-data')); ?>",
        type: "GET",
        success: function(res) {
            const role = res.session.role || ''; 
            const siswaSession = res.session || null;
           
            // === DROPDOWN SISWA ===
            if (role === 'siswa') {
                // Jika login sebagai siswa, ambil data dari session
                $('#siswa').append('<option value="">--Pilih Siswa--</option>');
                  $.each(res.siswa, function(i, s) {
                      $('#siswa').append(`<option value="${s.nis}">${s.nis} - ${s.nama_siswa} - ${s.kelas}</option>`);
                  });
                  $('#no_hp').val(res.no_tlp[0].no_hp);

                  // isi dari session (jika ada)
                  if (siswaSession && siswaSession.nis) {
                      $('#siswa').val(siswaSession.nis).prop('disabled', true);

                      // tambahkan hidden input agar nilai tetap terkirim
                      if ($('#siswa_hidden').length === 0) {
                          $('#formTambah').append(`
                              <input type="hidden" id="siswa_hidden" name="siswa_hidden" value="${siswaSession.nis}">
                          `);
                      } else {
                          $('#siswa_hidden').val(siswaSession.nis);
                      }
                  } else {
                      // jika tidak ada session, pastikan dropdown aktif
                      $('#siswa').prop('disabled', false);
                  }
            } else {
                $('#siswa').append('<option value="">--Pilih Siswa--</option>');
                $.each(res.siswa, function(i, s) {
                    $('#siswa').append(`<option value="${s.nis}">${s.nis} - ${s.nama_siswa} - ${s.kelas}</option>`);
                });
            }

            // === BIDANG KONSELING ===
            $('#bidang').empty().append('<option value="">--Pilih Bidang Konseling--</option>');
            (res.bidang || []).forEach(b => {
                $('#bidang').append(`<option value="${b.id}">${b.nama}</option>`);
            });
            

            // === JENIS LAYANAN ===
            $('#jenis').empty().append('<option value="">--Pilih Jenis Layanan--</option>');
            (res.jenis || []).forEach(j => {
                $('#jenis').append(`<option value="${j.id}">${j.nama}</option>`);
            });

            // === KOMPONEN LAYANAN ===
            $('#komponen').empty().append('<option value="">--Pilih Komponen Layanan--</option>');
            (res.komponen || []).forEach(k => {
                $('#komponen').append(`<option value="${k.id}">${k.nama}</option>`);
            });

            // === FUNGSI LAYANAN ===
            $('#fungsi').empty().append('<option value="">--Pilih Fungsi Layanan--</option>');
            (res.fungsi || []).forEach(f => {
                $('#fungsi').append(`<option value="${f.id}">${f.nama}</option>`);
            });

            // === TINDAK LANJUT ===
            $('#tindak').empty().append('<option value="">--Pilih Tindak Lanjut--</option>');
            (res.tindak || []).forEach(t => {
                $('#tindak').append(`<option value="${t.id}">${t.nama}</option>`);
            });

            // === GURU BK ===
            $('#guru_bk').empty().append('<option value="">--Pilih Guru BK--</option>');
            (res.guru || []).forEach(g => {
                $('#guru_bk').append(`<option value="${g.nip}">${g.nama}</option>`);
            });
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            Swal.fire('Gagal!', 'Tidak dapat memuat data form', 'error');
        }
    });
});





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

        $("#formTambah").on("submit", function (e) {
            e.preventDefault();

            // Hapus pesan error lama
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            let formData = $(this).serialize();

            $.ajax({
                url: "<?php echo e(route('daftar-konseling.store')); ?>",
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
                        text: response.message || 'Data Konseling berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#modalTambah').modal('hide');
                    $('#formTambah')[0].reset();
                    $('#table-daftar-konseling').DataTable().ajax.reload();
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
  let id = $('#id_konseling').val();

  let formData = {
    siswa: $('#siswa_edit').val(),
    bidang: $('#bidang_edit').val(),
    no_hp: $('#no_hp_edit').val(),
    tgl_pelaksanaan: $('#tgl_pelaksanaan_edit').val(),
    perasaan: $('#perasaan_edit').val(),
    guru_bk: $('#guru_bk_edit').val(),
    urgensi: $('#urgensi_edit').val(),
    tgl_layanan: $('#tgl_layanan_edit').val(),
    komponen: $('#komponen_edit').val(),
    jenis: $('#jenis_edit').val(),
    fungsi: $('#fungsi_edit').val(),
    tindak: $('#tindak_edit').val(),
    catatan: $('#catatan_edit').val(),
  };

  console.log('Mengirim data update:', formData); // debug

  $.ajax({
    url: `./daftar-konseling/${id}`,  // route update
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
        $('#table-daftar-konseling').DataTable().ajax.reload(); // refresh datatable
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/daftar-konseling/index.blade.php ENDPATH**/ ?>