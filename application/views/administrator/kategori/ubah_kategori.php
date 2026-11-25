<div class="card">
<div class="card-header">Ubah Kategori</div>
<div class="card-body">
<form method="post">
<div class="form-group"><label>Nama Kategori</label><input type="text" name="nama_kategori" value="<?= $kategori['nama_kategori']; ?>" class="form-control"></div>
<div class="form-group"><label>Deskripsi</label><textarea name="deskripsi_kategori" class="form-control" rows="5"><?= $kategori['deskripsi_kategori']; ?></textarea></div>
<button type="submit" class="btn btn-primary btn-sm">Ubah</button>
<a href="<?= site_url('administrator/kategori'); ?>" class="btn btn-danger btn-sm">Kembali</a>
</form>
</div>
</div>