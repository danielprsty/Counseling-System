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
            @include('pages.siswa.detail.identitas')
            <!-- Tab 2 -->
            @include('pages.siswa.detail.keluarga')
            <!-- Tab 3 -->
            @include('pages.siswa.detail.sosial')
            <!-- Tab 4 -->
            @include('pages.siswa.detail.pendidikan')
            <!-- Tab 5 -->
            @include('pages.siswa.detail.kesehatan')
             <!-- Tab 6 -->
            @include('pages.siswa.detail.minat')
            <!-- Tab 7 -->
            @include('pages.siswa.detail.kepribadian')
         
          </div>
        </div>

        <div class="modal-footer">
          
        </div>
      </form>
    </div>
  </div>
</div>
