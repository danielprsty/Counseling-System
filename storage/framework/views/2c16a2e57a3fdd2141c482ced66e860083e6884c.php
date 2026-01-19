<div class="modal fade" id="modalEdit" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalTambahLabel">
          <i class="bi bi-person-plus text-white"></i> Update Komponen Layanan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formEdit">
        <div class="modal-body">
               <div class="mb-3">
                  <label for="nama" class="form-label">Nama Komponen Layanan</label>
                  <input type="hidden" name="edit_id" id="edit_id">
                  <input name="edit_nama" id="edit_nama" class="form-control" placeholder="Masukkan Nama Komponen Layanan">
                </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="button" id="btnUpdate" class="btn btn-pink text-white">SIMPAN PERUBAHAN</button>
        </div>
      </form>
    </div>
  </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/komponen-layanan/edit.blade.php ENDPATH**/ ?>