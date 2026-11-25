<div class="content-wrapper">
<div class="card"><div class="card-body">
<form method="post" enctype="multipart/form-data">

<div class="form-group">
<label>Nama Produk</label>
<input type="text" name="nama_produk" value="<?= $produk['nama_produk'] ?>" class="form-control">
</div>

<div class="form-group">
<label>Kategori</label>
<select name="id_kategori" class="form-control">
<?php foreach($kategori as $k): ?>
<option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori']==$produk['id_kategori']?'selected':'' ?>><?= $k['nama_kategori'] ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="form-group">
<label>Harga</label>
<input type="number" name="harga" value="<?= $produk['harga'] ?>" class="form-control">
</div>

<div class="form-group">
<label>Stok</label>
<input type="number" name="stok" value="<?= $produk['stok'] ?>" class="form-control">
</div>

<div class="form-group">
<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control"><?= $produk['deskripsi'] ?></textarea>
</div>

<div class="form-group">
<label>Gambar Produk (bisa pilih banyak)</label>
<input type="file" name="gambar[]" multiple class="form-control">
<small>Kosongkan jika tidak ganti gambar</small>
</div>

<div class="row mt-3">
<?php if(!empty($gambar)): ?>
<?php foreach($gambar as $g): ?>
<div class="col-md-3 mb-3 text-center">
<img src="<?= base_url('uploads/produk/'.$g['nama_gambar']) ?>" class="img-fluid" style="height:150px; object-fit:cover; width:100%;">
<br>
<a href="<?= base_url('administrator/produk/hapus_gambar/'.$g['id_gambar'].'/'.$produk['id_produk']) ?>" class="btn btn-danger btn-sm mt-2" onclick="return confirm('Hapus gambar ini?')">Hapus</a>
</div>
<?php endforeach; ?>
<?php else: ?>
<div class="col-12"><p>Tidak ada gambar</p></div>
<?php endif; ?>
</div>

<button type="submit" class="btn btn-primary mt-3">Ubah</button>
<a href="<?= base_url('administrator/produk') ?>" class="btn btn-secondary mt-3">Kembali</a>

</form>
</div></div>
</div>