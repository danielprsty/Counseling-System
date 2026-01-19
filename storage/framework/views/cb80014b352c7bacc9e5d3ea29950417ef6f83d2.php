<div class="modal fade" id="modalImportSiswa" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="formImportSiswa" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="modal-header">
          <h5 class="modal-title">Import Data Siswa (Excel)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">File Excel (.xlsx)</label>
            <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
          </div>
          <small class="text-muted">
            Format kolom harus sesuai template.
          </small>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-upload"></i> Import
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/siswa/import.blade.php ENDPATH**/ ?>