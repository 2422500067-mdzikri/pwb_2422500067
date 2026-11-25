<div class="card">
  <div class="card-header">Tambah Kategori</div>
  <div class="card-body">
    <form method="post">
      <div class="form-group"><label>Nama Kategori</label><input type="text" name="nama_kategori" class="form-control" required></div>
      <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="4"></textarea></div>
      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
      <a href="<?= site_url('administrator/kategori'); ?>" class="btn btn-secondary btn-sm">Kembali</a>
    </form>
  </div>
</div>