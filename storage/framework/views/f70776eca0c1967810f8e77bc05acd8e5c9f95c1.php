 <div class="tab-pane fade show active" id="dataUtama" role="tabpanel">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" class="form-control" id="nis" name="nis" placeholder="Masukkan NIS">
        </div>
        <div class="col-md-6 mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="nisn" name="nisn" placeholder="Masukkan NISN">
        </div>
    </div>
    <div class="mb-3">
    <label for="nama_siswa" class="form-label">Nama Siswa</label>
    <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" placeholder="Masukkan Nama Siswa">
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
    <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
    <input type="text" class="form-control" id="nama_panggilan" name="nama_panggilan" placeholder="Masukkan Nama Panggilan">
    </div>
    <div class="col-md-6 mb-3">
        <label for="kelas" class="form-label">Kelas</label>
        <select name="kelas" id="kelas" class="form-control">
            <option value="">--Pilih Kelas--</option>
            <option value="VII">VII</option>
            <option value="VIII">VIII</option>
            <option value="IX">IX</option>
        </select>
    </div> 
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="tmp_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" class="form-control" id="tmp_lahir" name="tmp_lahir" placeholder="Masukkan Tempat Lahir">
    </div>
        <div class="col-md-6 mb-3">
        <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="jk" class="form-label">Jenis Kelamin</label>
        <select name="jk" id="jk" class="form-control">
            <option value="">--Pilih Jenis Kelamin--</option>
            <option value="L">LAKI-LAKI</option>
            <option value="P">PEREMPUAN</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="agama" class="form-label">Agama</label>
        <select name="agama" id="agama" class="form-control">
            <option value="">--Pilih Agama--</option>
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
    <textarea type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat"></textarea>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="anak_ke" class="form-label">Anak Ke</label>
        <input type="number" class="form-control" name="anak_ke" id="anak_ke" placeholder="Masukkan Anak Ke">
    </div>
    <div class="col-md-6 mb-3">
        <label for="jml_saudara" class="form-label">Jumlah Saudara</label>
        <input type="number" class="form-control" name="jml_saudara" id="jml_saudara" placeholder="Masukkan Jumlah Saudara">
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="negara" class="form-label">Kewarganegaraan</label>
        <input type="text" class="form-control" name="negara" id="negara" placeholder="Masukkan Kewarganegaraan">
    </div>
    <div class="col-md-6 mb-3">
        <label for="bahasa" class="form-label">Bahasa</label>
        <input type="text" class="form-control" name="bahasa" id="bahasa"  placeholder="Masukkan Bahasa">
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">No Hp</label>
        <input type="text" class="form-control" name="no_hp" id="no_hp" placeholder="Masukkan No Hp">
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" class="form-control" name="email" id="email" placeholder="Masukkan Email">
    </div>
    </div>
    <div class="mb-3">
    <label for="gmaps" class="form-label">Link Gmaps</label>
    <input type="text" class="form-control" id="gmaps" name="gmaps" placeholder="Masukkan Link Gmaps">
    </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/add/identitas.blade.php ENDPATH**/ ?>