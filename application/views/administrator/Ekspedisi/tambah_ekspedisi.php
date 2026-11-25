<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ekspedisi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6f9; padding: 20px; }
        .card-custom { border-radius: 6px; border: 1px solid #e3e6f0; }
    </style>
</head>
<body>

<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Ekspedisi</h1>

    <div class="card card-custom p-4 col-md-6 bg-white">
        <form action="" method="post">
            <div class="form-group">
                <label>Nama Ekspedisi</label>
                <input type="text" name="nama_ekspedisi067" class="form-control" placeholder="Contoh: JNE / J&T" required>
            </div>
            <div class="form-group">
                <label>Jenis Layanan</label>
                <input type="text" name="jenis_layanan067" class="form-control" placeholder="Contoh: Reguler / Express" required>
            </div>
            <div class="form-group">
                <label>Tarif Per KG</label>
                <input type="number" name="tarif_per_kg067" class="form-control" placeholder="Contoh: 10000" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status067" class="form-control" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('administrator/Ekspedisi'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

</body>
</html>