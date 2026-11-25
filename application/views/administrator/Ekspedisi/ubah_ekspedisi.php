<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Ekspedisi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6f9; padding: 20px; }
        .card-custom { border-radius: 6px; border: 1px solid #e3e6f0; }
    </style>
</head>
<body>

<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Edit Ekspedisi</h1>

    <div class="card card-custom p-4 col-md-6 bg-white">
        <form action="" method="post">
            <div class="form-group">
                <label>Nama Ekspedisi</label>
                <input type="text" name="nama_ekspedisi067" class="form-control" value="<?= $ekspedisi['nama_ekspedisi067']; ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis Layanan</label>
                <input type="text" name="jenis_layanan067" class="form-control" value="<?= $ekspedisi['jenis_layanan067']; ?>" required>
            </div>
            <div class="form-group">
                <label>Tarif Per KG</label>
                <input type="number" name="tarif_per_kg067" class="form-control" value="<?= $ekspedisi['tarif_per_kg067']; ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status067" class="form-control" required>
                    <option value="Aktif" <?= ($ekspedisi['status067'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="Tidak Aktif" <?= ($ekspedisi['status067'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= site_url('administrator/Ekspedisi'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

</body>
</html>