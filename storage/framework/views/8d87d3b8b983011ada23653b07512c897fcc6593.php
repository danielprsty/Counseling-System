 <div class="tab-pane fade show active" id="editDataUtama" role="tabpanel">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" class="form-control" id="edit_nis" name="edit_nis" placeholder="Masukkan NIS">
        </div>
        <div class="col-md-6 mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="edit_nisn" name="edit_nisn" placeholder="Masukkan NISN">
        </div>
    </div>
    <div class="mb-3">
    <label for="nama_siswa" class="form-label">Nama Siswa</label>
    <input type="text" class="form-control" id="edit_nama_siswa" name="edit_nama_siswa" placeholder="Masukkan Nama Siswa">
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
    <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
    <input type="text" class="form-control" id="edit_nama_panggilan" name="edit_nama_panggilan" placeholder="Masukkan Nama Panggilan">
    </div>
    <div class="col-md-6 mb-3">
        <label for="kelas" class="form-label">Kelas</label>
        <select name="edit_kelas" id="edit_kelas" class="form-control">
           
            <option value="VII">VII</option>
            <option value="VIII">VIII</option>
            <option value="IX">IX</option>
        </select>
    </div> 
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="tmp_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" class="form-control" id="edit_tmp_lahir" name="edit_tmp_lahir" placeholder="Masukkan Tempat Lahir">
    </div>
        <div class="col-md-6 mb-3">
        <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
        <input type="date" name="edit_tgl_lahir" id="edit_tgl_lahir" class="form-control">
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="jk" class="form-label">Jenis Kelamin</label>
        <select name="edit_jk" id="edit_jk" class="form-control">
           
            <option value="L">LAKI-LAKI</option>
            <option value="P">PEREMPUAN</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="agama" class="form-label">Agama</label>
        <select name="edit_agama" id="edit_agama" class="form-control">
          
            <option value="Islam">ISLAM</option>
            <option value="Kristen">KRISTEN</option>
            <option value="Hindu">HINDU</option>
            <option value="Budha">BUDHA</option>
            <option value="Konghucu">KONGHUCU</option>
        </select>
    </div>
    </div>
    <div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea type="text" class="form-control" id="edit_alamat" name="edit_alamat" placeholder="Masukkan Alamat"></textarea>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="anak_ke" class="form-label">Anak Ke</label>
        <input type="number" class="form-control" name="edit_anak_ke" id="edit_anak_ke" placeholder="Masukkan Anak Ke">
    </div>
    <div class="col-md-6 mb-3">
        <label for="jml_saudara" class="form-label">Jumlah Saudara</label>
        <input type="number" class="form-control" name="edit_jml_saudara" id="edit_jml_saudara" placeholder="Masukkan Jumlah Saudara">
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="negara" class="form-label">Kewarganegaraan</label>
        <input type="text" class="form-control" name="edit_negara" id="edit_negara" placeholder="Masukkan Kewarganegaraan">
    </div>
    <div class="col-md-6 mb-3">
        <label for="bahasa" class="form-label">Bahasa</label>
        <input type="text" class="form-control" name="edit_bahasa" id="edit_bahasa"  placeholder="Masukkan Bahasa">
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">No Hp</label>
        <input type="text" class="form-control" name="edit_no_hp" id="edit_no_hp" placeholder="Masukkan No Hp">
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" class="form-control" name="edit_email" id="edit_email" placeholder="Masukkan Email">
    </div>
    </div>
    <div class="mb-3">
    <label for="gmaps" class="form-label">Link Gmaps</label>
    <input type="text" class="form-control" id="edit_gmaps" name="edit_gmaps" placeholder="Masukkan Link Gmaps">
    </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/edit/identitas.blade.php ENDPATH**/ ?>