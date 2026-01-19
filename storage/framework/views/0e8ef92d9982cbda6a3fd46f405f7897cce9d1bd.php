<div class="modal fade" id="modalEdit" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalTambahLabel">
          <i class="bi bi-person-plus text-white"></i> Update Guru BK
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formEdit">
        <div class="modal-body">
         
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nis" class="form-label">NIP</label>
                        <input type="text" class="form-control" id="edit_nip" name="edit_nip" placeholder="Masukkan NIP">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="edit_nama" name="edit_nama" placeholder="Masukkan Nama">
                    </div>
                </div>
                <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select name="edit_jk" id="edit_jk" class="form-control">
                      <option value="">--Pilih Jenis Kelamin--</option>
                      <option value="Pria">Pria</option>
                      <option value="Wanita">Wanita</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_telpon" class="form-label">No Telepon</label>
                    <input type="text" class="form-control" name="edit_no_telpon" id="edit_no_telpon" placeholder="Masukkan No Telepon">
                </div> 
                </div>
               <div class="mb-3">
                  <label for="alamat" class="form-label">Alamat</label>
                  <textarea name="edit_alamat" id="edit_alamat" class="form-control" placeholder="Masukkan Alamat"></textarea>
                </div>
           
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="button" id="btnUpdate" class="btn btn-pink text-white">SIMPAN PERUBAHAN</button>
        </div>
      </form>
    </div>
  </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/guru-bk/edit.blade.php ENDPATH**/ ?>