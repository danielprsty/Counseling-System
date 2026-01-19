<div class="modal fade" id="modalEdit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalEditLabel">
          <i class="bi bi-pencil-square text-white"></i> Edit Siswa
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formEditSiswa">
        <div class="modal-body">

          <!-- Nav Tabs -->
          <ul class="nav nav-tabs" id="editSiswaTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-edit-identitas" data-bs-toggle="tab" data-bs-target="#editDataUtama" type="button" role="tab">
                🙎‍♂️ Identitas Diri
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-edit-keluarga" data-bs-toggle="tab" data-bs-target="#editDataKeluarga" type="button" role="tab">
                🏠 Keluarga
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-edit-sosial" data-bs-toggle="tab" data-bs-target="#editDataSosial" type="button" role="tab">
                💼 Sosial-Ekonomi
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-edit-pendidikan" data-bs-toggle="tab" data-bs-target="#editDataPendidikan" type="button" role="tab">
                📚 Pendidikan
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-edit-kesehatan" data-bs-toggle="tab" data-bs-target="#editDataKesehatan" type="button" role="tab">
                🏥 Kesehatan
              </button>
            </li>
              <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-edit-minat" data-bs-toggle="tab" data-bs-target="#editDataMinat" type="button" role="tab">
                🎯 Minat
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-edit-kepribadian" data-bs-toggle="tab" data-bs-target="#editDataKepribadian" type="button" role="tab">
                💬 Kepribadian
              </button>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content mt-3" id="editSiswaTabsContent">
              <!-- Tab 1 -->
            <?php echo $__env->make('pages.siswa.edit.identitas', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 2 -->
            <?php echo $__env->make('pages.siswa.edit.keluarga', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 3 -->
            <?php echo $__env->make('pages.siswa.edit.sosial', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 4 -->
            <?php echo $__env->make('pages.siswa.edit.pendidikan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 5 -->
            <?php echo $__env->make('pages.siswa.edit.kesehatan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
             <!-- Tab 6 -->
            <?php echo $__env->make('pages.siswa.edit.minat', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 7 -->
            <?php echo $__env->make('pages.siswa.edit.kepribadian', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
         
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="button" id="btnUpdate" class="btn btn-pink text-white">SIMPAN PERUBAHAN</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/edit.blade.php ENDPATH**/ ?>