<div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalTambahLabel">
          <i class="bi bi-person-plus text-white"></i> Pengajuan Konseling
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formTambah">
        <div class="modal-body">
                <div class="mb-3">
                      <label for="siswa" class="form-label">Nama Siswa</label>
                      <select name="siswa" id="siswa" class="form-control select2">
                        <option value="">Pilih Siswa</option>
                      </select>
                </div>
               <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="tgl_pelaksanaan" class="form-label">Tgl Pelaksanaan</label>
                        <input type="date" class="form-control" id="tgl_pelaksanaan" name="tgl_pelaksanaan">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="bidang" class="form-label">Bidang Konseling</label>
                      <select name="bidang" id="bidang" class="form-control">
                        <option value="">Pilih Bidang Konseling</option>
                      </select>
                    </div>
                </div>
                <div class="mb-3">
                      <label for="perasaan" class="form-label">Isi Perasaan</label>
                      <textarea name="perasaan" id="perasaan" class="form-control"></textarea>
                </div>
                 <div class="mb-3">
                      <label for="no_telpon" class="form-label">No Telepon</label>
                     <input type="text" id="no_hp" name="no_hp" class="form-control">
                </div>
                <div class="mb-3">
                      <label for="guru_bk" class="form-label">Guru BK</label>
                      <select name="guru_bk" id="guru_bk" class="form-control">
                        <option value="">--Pilih Guru BK--</option>
                      </select>
                </div>
                <?php if(Session::get('session')[0]['role'] == 'admin'): ?>
                
                 <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="urgensi" class="form-label">Tingkat Urgensi</label>
                        <select name="urgensi" id="urgensi" class="form-control">
                          <option value="">--Pilih Tingkat Urgensi--</option>
                          <option value="Tinggi">Tinggi</option>
                          <option value="Sedang">Sedang</option>
                          <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="tgl_layanan" class="form-label">Tgl Layanan</label>
                        <input type="date" id="tgl_layanan" name="tgl_layanan" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="komponen" class="form-label">Komponen Layanan</label>
                        <select name="komponen" id="komponen" class="form-control">
                          <option value="">--Pilih Komponen Layanan--</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="jenis" class="form-label">Jenis Layanan</label>
                        <select name="jenis" id="jenis" class="form-control">
                          <option value="">--Pilih Jenis Layanan--</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="fungsi" class="form-label">Fungsi Layanan</label>
                        <select name="fungsi" id="fungsi" class="form-control">
                          <option value="">--Pilih Fungsi Layanan--</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="tindak" class="form-label">Tindak Lanjut</label>
                        <select name="tindak" id="tindak" class="form-control">
                          <option value="">--Pilih Tindak Lanjut--</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                      <label for="catatan" class="form-label">Catatan Khusus</label>
                      <textarea name="catatan" id="catatan" class="form-control"></textarea>
                </div>
                <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="submit" class="btn btn-pink text-white">AJUKAN</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/daftar-konseling/add.blade.php ENDPATH**/ ?>