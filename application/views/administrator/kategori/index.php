<h3>Data Kategori</h3>
<a href="<?php echo site_url('administrator/kategori/tambah'); ?>" class="btn btn-primary btn-sm mb-3">Tambah Kategori</a>

<div class="card">
<div class="card-body">
<table class="table table-bordered table-striped">
<tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>
<?php foreach($list_kategori as $k){ ?>
<tr>
  <td><?php echo $k['id_kategori']; ?></td>
  <td><?php echo $k['nama_kategori']; ?></td>
  <td>
    <a href="<?php echo site_url('administrator/kategori/ubah/'.$k['id_kategori']); ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="<?php echo site_url('administrator/kategori/hapus/'.$k['id_kategori']); ?>" class="btn btn-danger btn-sm">Hapus</a>
  </td>
</tr>
<?php } ?>
</table>
</div>
</div>