<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ekspedisi</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .main-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #212529;
        }
        .btn-tambah {
            background-color: #007bff;
            color: #fff;
            font-weight: 500;
            border-radius: 4px;
            padding: 6px 16px;
            margin-bottom: 20px;
        }
        .btn-tambah:hover {
            color: #fff;
            background-color: #0069d9;
        }
        .card-custom {
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            background: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.05);
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #e3e6f0;
            font-weight: bold;
            color: #212529;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
            font-size: 13px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 4px;
            border: none;
        }
        .btn-edit:hover {
            background-color: #e0a800;
            color: #212529;
            text-decoration: none;
        }
        .btn-hapus {
            background-color: #dc3545;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 4px;
            border: none;
        }
        .btn-hapus:hover {
            background-color: #c82333;
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <h1 class="main-title">Data Ekspedisi</h1>
    
    <a href="<?= site_url('administrator/Ekspedisi/tambah'); ?>" class="btn btn-tambah">Tambah Ekspedisi</a>

    <div class="card card-custom p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-items-center mb-0">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th>Nama Ekspedisi</th>
                        <th>Jenis Layanan</th>
                        <th>Tarif / KG</th>
                        <th>Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($ekspedisi)): ?>
                        <?php foreach ($ekspedisi as $row): ?>
                        <tr>
                            <td><?= $row['id_ekspedisi067']; ?></td>
                            <td><?= $row['nama_ekspedisi067']; ?></td>
                            <td><?= $row['jenis_layanan067']; ?></td>
                            <td>Rp <?= number_format($row['tarif_per_kg067'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge badge-<?= ($row['status067'] == 'Aktif') ? 'success' : 'secondary'; ?>">
                                    <?= $row['status067']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= site_url('administrator/Ekspedisi/ubah/' . $row['id_ekspedisi067']); ?>" class="btn btn-edit">Edit</a>
                                <a href="<?= site_url('administrator/Ekspedisi/hapus/' . $row['id_ekspedisi067']); ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Data Ekspedisi belum ada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>