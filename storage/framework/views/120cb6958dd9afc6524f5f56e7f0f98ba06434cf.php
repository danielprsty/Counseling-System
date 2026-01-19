 <div class="tab-pane fade show active" id="detailDataUtama" role="tabpanel">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" class="form-control" id="detail_nis" name="detail_nis" placeholder="Masukkan NIS" readonly>
        </div>
        <div class="col-md-6 mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="detail_nisn" name="detail_nisn" placeholder="Masukkan NISN" readonly>
        </div>
    </div>
    <div class="mb-3">
    <label for="nama_siswa" class="form-label">Nama Siswa</label>
    <input type="text" class="form-control" id="detail_nama_siswa" name="detail_nama_siswa" placeholder="Masukkan Nama Siswa" readonly>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
    <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
    <input type="text" class="form-control" id="detail_nama_panggilan" name="detail_nama_panggilan" placeholder="Masukkan Nama Panggilan" readonly>
    </div>
    <div class="col-md-6 mb-3">
        <label for="kelas" class="form-label">Kelas</label>
        <select name="detail_kelas" id="detail_kelas" class="form-control" readonly>
           
            <option value="VII">VII</option>
            <option value="VIII">VIII</option>
            <option value="IX">IX</option>
        </select>
    </div> 
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="tmp_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" class="form-control" id="detail_tmp_lahir" name="detail_tmp_lahir" placeholder="Masukkan Tempat Lahir" readonly>
    </div>
        <div class="col-md-6 mb-3">
        <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
        <input type="date" name="detail_tgl_lahir" id="detail_tgl_lahir" class="form-control" readonly>
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="jk" class="form-label">Jenis Kelamin</label>
        <select name="detail_jk" id="detail_jk" class="form-control" readonly>
           
            <option value="L">LAKI-LAKI</option>
            <option value="P">PEREMPUAN</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="agama" class="form-label">Agama</label>
        <select name="detail_agama" id="detail_agama" class="form-control" readonly>
          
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
    <textarea type="text" class="form-control" id="detail_alamat" name="detail_alamat" placeholder="Masukkan Alamat" readonly></textarea>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="anak_ke" class="form-label">Anak Ke</label>
        <input type="number" class="form-control" name="detail_anak_ke" id="detail_anak_ke" placeholder="Masukkan Anak Ke" readonly>
    </div>
    <div class="col-md-6 mb-3">
        <label for="jml_saudara" class="form-label">Jumlah Saudara</label>
        <input type="number" class="form-control" name="detail_jml_saudara" id="detail_jml_saudara" placeholder="Masukkan Jumlah Saudara" readonly>
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="negara" class="form-label">Kewarganegaraan</label>
        <input type="text" class="form-control" name="detail_negara" id="detail_negara" placeholder="Masukkan Kewarganegaraan" readonly>
    </div>
    <div class="col-md-6 mb-3">
        <label for="bahasa" class="form-label">Bahasa</label>
        <input type="text" class="form-control" name="detail_bahasa" id="detail_bahasa"  placeholder="Masukkan Bahasa" readonly>
    </div>
    </div>
    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">No Hp</label>
        <input type="text" class="form-control" name="detail_no_hp" id="detail_no_hp" placeholder="Masukkan No Hp" readonly>
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" class="form-control" name="detail_email" id="detail_email" placeholder="Masukkan Email" readonly>
    </div>
    </div>
    <div class="mb-3">
    <label for="gmaps" class="form-label">Link Gmaps</label>
    <input type="text" class="form-control" id="detail_gmaps" name="detail_gmaps" placeholder="Masukkan Link Gmaps" readonly>
    </div>
</div><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/detail/identitas.blade.php ENDPATH**/ ?>