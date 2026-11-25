<style>
.diskon {
    position: absolute;
    top: 8px;
    right: 16px;
}
</style>

<?php if ($this->session->flashdata('message')): ?>
    <div class="container mt-3">
        <?= $this->session->flashdata('message'); ?>
    </div>
<?php endif; ?>

<div class="container mb-3">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
        <?php foreach ($list_produk as $key => $value): ?>
            <div class="col">
                <div class="card shadow-sm h-100">
                    <?php
                    $gambar = $produk_model->get_gambar($value['id_produk']);
                    $nama_gambar = !empty($gambar) ? $gambar[0]['nama_gambar'] : 'default.jpg';
                    $nama_produk = $value['nama_produk'] ?? $value['pd_nama'] ?? $value['nama'] ?? 'Produk';
                    ?>
                    <a href="<?= base_url('produk/') . $value['id_produk'] ?>">
                        <img src="<?= base_url('uploads/produk/') . $nama_gambar ?>" 
                             onerror="this.onerror=null; this.src='https://placehold.co/400x400?text=No+Image';" 
                             class="d-block w-100" alt="<?= $nama_produk ?>" style="height: 250px; object-fit: cover;">
                    </a>
                    <div class="card-body">
                        <a href="<?= base_url('produk/') . $value['id_produk'] ?>">
                            <h5 class="card-title"><?= $nama_produk ?></h5>
                        </a>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="harga d-flex" style="color:dark">
                                <small>Rp</small>
                                <h4><?= number_format($value['harga']) ?></h4>
                            </div>
                            <small>
                                <p>2 terjual</p>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</div>

<div class="container mt-4 text-center">
    <button type="button" class="btn btn-outline-primary">Lihat Semua Produk</button>
</div>