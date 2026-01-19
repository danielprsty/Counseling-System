<div class="modal fade" id="modalEdit" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title fw-bold text-white" id="modalEditLabel">
          <i class="bi bi-person-plus text-white"></i> Pengajuan Konseling
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formEdit">
        <div class="modal-body">
                <div class="mb-3">
                      <label for="siswa_edit" class="form-label">Nama Siswa</label>
                      <input type="hidden" name="id_konseling" id="id_konseling">
                      <select name="siswa_edit" id="siswa_edit" class="form-control" disabled>
                        <option value="">Pilih Siswa</option>
                      </select>
                </div>
               <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="tgl_pelaksanaan" class="form-label">Tgl Pelaksanaan</label>
                        <input type="date" class="form-control" id="tgl_pelaksanaan_edit" name="tgl_pelaksanaan_edit">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="bidang" class="form-label">Bidang Konseling</label>
                      <select name="bidang_edit" id="bidang_edit" class="form-control">
                        <option value="">Pilih Bidang Konseling</option>
                      </select>
                    </div>
                </div>
                <div class="mb-3">
                      <label for="perasaan" class="form-label">Isi Perasaan</label>
                      <textarea name="perasaan_edit" id="perasaan_edit" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                      <label for="no_telpon" class="form-label">No Telepon</label>
                     <input type="text" id="no_hp_edit" name="no_hp_edit" class="form-control">
                </div>
                
                <div class="mb-3">
                      <label for="guru_bk" class="form-label">Guru BK</label>
                      <select name="guru_bk_edit" id="guru_bk_edit" class="form-control">
                        <option value="">--Pilih Guru BK--</option>
                      </select>
                </div>
                  <?php if(Session::get('session')[0]['role'] == 'admin'): ?>
                 <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="urgensi" class="form-label">Tingkat Urgensi</label>
                        <select name="urgensi_edit" id="urgensi_edit" class="form-control">
                          <option value="">--Pilih Tingkat Urgensi--</option>
                          <option value="Tinggi">Tinggi</option>
                          <option value="Sedang">Sedang</option>
                          <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="tgl_layanan" class="form-label">Tgl Layanan</label>
                        <input type="date" id="tgl_layanan_edit" name="tgl_layanan_edit" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="komponen" class="form-label">Komponen Layanan</label>
                        <select name="komponen_edit" id="komponen_edit" class="form-control">
                          <option value="">--Pilih Komponen Layanan--</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="jenis" class="form-label">Jenis Layanan</label>
                        <select name="jenis_edit" id="jenis_edit" class="form-control">
                          <option value="">--Pilih Jenis Layanan--</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="fungsi" class="form-label">Fungsi Layanan</label>
                        <select name="fungsi_edit" id="fungsi_edit" class="form-control">
                          <option value="">--Pilih Fungsi Layanan--</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="tindak" class="form-label">Tindak Lanjut</label>
                        <select name="tindak_edit" id="tindak_edit" class="form-control">
                          <option value="">--Pilih Tindak Lanjut--</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                      <label for="catatan" class="form-label">Catatan Khusus</label>
                      <textarea name="catatan_edit" id="catatan_edit" class="form-control"></textarea>
                </div>
                <?php endif; ?>
        </div>
        <div class="modal-footer">
          <?php if(Session::get('session')[0]['role'] == 'admin'): ?>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
          <button type="button" id="btnUpdate" class="btn btn-pink text-white">SIMPAN PERUBAHAN</button>
          <?php elseif(Session::get('session')[0]['role'] == 'siswa'): ?>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">KEMBALI</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/daftar-konseling/edit.blade.php ENDPATH**/ ?>