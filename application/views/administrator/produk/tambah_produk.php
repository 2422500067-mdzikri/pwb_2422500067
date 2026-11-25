<div class="card">
  <div class="card-header">Tambah Produk</div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      
      <div class="form-group">
        <label>Nama produk</label>
        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Baju Koko Dewasa" required>
      </div>

      <div class="form-group">
        <label>Kategori produk</label>
        <select name="id_kategori" class="form-control" required>
          <option value="">-- Pilih Kategori --</option>
          <?php foreach($kategori as $k){ ?>
            <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" placeholder="Rp" required>
      </div>

      <div class="form-group">
        <label>Stok produk</label>
        <input type="number" name="stok" class="form-control" placeholder="10" required>
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Baju koko panjang dan pendek"></textarea>
      </div>

      <div class="form-group">
        <label>Gambar Produk (bisa pilih banyak)</label>
        <input type="file" name="gambar[]" multiple class="form-control">
      </div>

      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
      <a href="<?= site_url('administrator/produk'); ?>" class="btn btn-danger btn-sm">Kembali</a>
    
    </form>
  </div>
</div>