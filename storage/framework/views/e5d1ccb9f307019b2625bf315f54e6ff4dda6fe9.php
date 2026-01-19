<div class="modal fade" id="modalTambahSiswa" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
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
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataKeluarga" type="button" role="tab">
                🏠 Keluarga
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataSosial" type="button" role="tab">
                💼 Sosial-Ekonomi
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataPendidikan" type="button" role="tab">
                📚 Pendidikan
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataKesehatan" type="button" role="tab">
                🏥 Kesehatan
              </button>
            </li>
              <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataMinat" type="button" role="tab">
                🎯 Minat
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-sekolah" data-bs-toggle="tab" data-bs-target="#dataKepribadian" type="button" role="tab">
                💬 Kepribadian
              </button>
            </li>
          </ul>
          <!-- Tab Content -->
          <div class="tab-content mt-3" id="siswaTabsContent">
            <!-- Tab 1 -->
            <?php echo $__env->make('pages.siswa.add.identitas', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 2 -->
            <?php echo $__env->make('pages.siswa.add.keluarga', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 3 -->
            <?php echo $__env->make('pages.siswa.add.sosial', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 4 -->
            <?php echo $__env->make('pages.siswa.add.pendidikan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 5 -->
            <?php echo $__env->make('pages.siswa.add.kesehatan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
             <!-- Tab 6 -->
            <?php echo $__env->make('pages.siswa.add.minat', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 7 -->
            <?php echo $__env->make('pages.siswa.add.kepribadian', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="submit" class="btn btn-pink text-white">SIMPAN</button>
        </div>
      </form>
    </div>
  </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/add.blade.php ENDPATH**/ ?>