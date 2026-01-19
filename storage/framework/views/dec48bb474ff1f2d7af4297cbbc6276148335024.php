<div class="modal fade" id="modalDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalDetailLabel">
          <i class="bi bi-pencil-square text-white"></i> Detail Siswa
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formEditSiswa">
        <div class="modal-body">

          <!-- Nav Tabs -->
          <ul class="nav nav-tabs" id="detailSiswaTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-detail-identitas" data-bs-toggle="tab" data-bs-target="#detailDataUtama" type="button" role="tab">
                🙎‍♂️ Identitas Diri
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-detail-keluarga" data-bs-toggle="tab" data-bs-target="#detailDataKeluarga" type="button" role="tab">
                🏠 Keluarga
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-detail-sosial" data-bs-toggle="tab" data-bs-target="#detailDataSosial" type="button" role="tab">
                💼 Sosial-Ekonomi
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-detail-pendidikan" data-bs-toggle="tab" data-bs-target="#detailDataPendidikan" type="button" role="tab">
                📚 Pendidikan
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-detail-kesehatan" data-bs-toggle="tab" data-bs-target="#detailDataKesehatan" type="button" role="tab">
                🏥 Kesehatan
              </button>
            </li>
              <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-detail-minat" data-bs-toggle="tab" data-bs-target="#detailDataMinat" type="button" role="tab">
                🎯 Minat
              </button>
            </li>
             <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-detail-kepribadian" data-bs-toggle="tab" data-bs-target="#detailDataKepribadian" type="button" role="tab">
                💬 Kepribadian
              </button>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content mt-3" id="detailSiswaTabsContent">
              <!-- Tab 1 -->
            <?php echo $__env->make('pages.siswa.detail.identitas', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 2 -->
            <?php echo $__env->make('pages.siswa.detail.keluarga', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 3 -->
            <?php echo $__env->make('pages.siswa.detail.sosial', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 4 -->
            <?php echo $__env->make('pages.siswa.detail.pendidikan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 5 -->
            <?php echo $__env->make('pages.siswa.detail.kesehatan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
             <!-- Tab 6 -->
            <?php echo $__env->make('pages.siswa.detail.minat', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Tab 7 -->
            <?php echo $__env->make('pages.siswa.detail.kepribadian', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
         
          </div>
        </div>

        <div class="modal-footer">
          
        </div>
      </form>
    </div>
  </div>
</div>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/detail.blade.php ENDPATH**/ ?>