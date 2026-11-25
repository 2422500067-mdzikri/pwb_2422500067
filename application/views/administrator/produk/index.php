<div class="card">
  <div class="card-header">Produk<br><a href="<?= site_url('administrator/produk/tambah'); ?>" class="btn btn-primary btn-sm mt-2">+ Produk</a></div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Deskripsi</th><th>Action</th></tr>
      <?php $no=1; foreach($list_produk as $p){ ?>
      <tr>
        <td><?= $no++; ?></td><td><?= $p['nama_produk']; ?></td><td><?= $p['nama_kategori']; ?></td>
        <td>Rp. <?= number_format($p['harga']); ?></td><td><?= $p['stok']; ?></td><td><?= substr($p['deskripsi'],0,50); ?></td>
        <td>
          <a href="<?= site_url('administrator/produk/ubah/'.$p['id_produk']); ?>"><span class="badge bg-success">Ubah</span></a>
          <a href="<?= site_url('administrator/produk/hapus/'.$p['id_produk']); ?>"><span class="badge bg-danger">Hapus</span></a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</div>