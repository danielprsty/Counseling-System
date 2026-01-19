<div class="modal fade" id="modalTambahGuru" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalTambahLabel">
          <i class="bi bi-person-plus text-white"></i> Tambah Guru BK
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formTambahGuru">
        <div class="modal-body">
         
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nis" class="form-label">NIP</label>
                        <input type="text" class="form-control" id="nip" name="nip" placeholder="Masukkan NIP">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama">
                    </div>
                </div>
                <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select name="jk" id="jk" class="form-control">
                      <option value="">--Pilih Jenis Kelamin--</option>
                      <option value="Pria">Pria</option>
                      <option value="Wanita">Wanita</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_telpon" class="form-label">No Telepon</label>
                    <input type="text" class="form-control" name="no_telpon" id="no_telpon" placeholder="Masukkan No Telepon">
                </div> 
                </div>
               <div class="mb-3">
                  <label for="alamat" class="form-label">Alamat</label>
                  <textarea name="alamat" id="alamat" class="form-control" placeholder="Masukkan Alamat"></textarea>
                </div>
           
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="submit" class="btn btn-pink text-white">SIMPAN</button>
        </div>
      </form>
    </div>
  </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/guru-bk/add.blade.php ENDPATH**/ ?>