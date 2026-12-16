<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Catat Data Lahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f4f7f6; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
        }
        
        /* Navbar Atas Premium */
        .navbar-custom {
            background-color: #0a3622;
            padding: 12px 0;
        }
        .navbar-custom .navbar-brand {
            color: #ffc107 !important;
            font-weight: 700;
            font-size: 22px;
        }
        .navbar-custom .nav-link {
            color: #b2c7bd !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .navbar-custom .nav-link:hover, 
        .navbar-custom .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08);
        }

        /* Form Card Styling */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
        }
        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 8px;
        }
        .form-control-custom {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 15px;
            background-color: #f8fafc;
            transition: all 0.2s;
        }
        .form-control-custom:focus {
            background-color: #fff;
            border-color: #198754;
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
            outline: none;
        }

        /* Table Styling */
        .table-custom {
            margin-bottom: 0;
        }
        .table-custom thead th {
            background-color: #f8fafc;
            color: #334155;
            font-weight: 700;
            text-uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-custom tbody td {
            padding: 16px;
            vertical-align: middle;
            color: #334155;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Badge Blok */
        .badge-blok {
            background-color: #e6f4ea;
            color: #137333;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php?url=petani/dashboard">
                <i class="bi bi-tree-fill text-warning"></i> SawitEdu
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?url=petani/dashboard">
                            <i class="bi bi-house-door-fill me-1"></i> Beranda Utama
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?url=petani/data_lahan">
                            <i class="bi bi-file-earmark-plus me-1"></i> Catat Data Lahan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?url=petani/jadwal_rawat">
                            <i class="bi bi-calendar3 me-1"></i> Jadwal Perawatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?url=petani/ruang_belajar">
                            <i class="bi bi-book-half me-1"></i> Ruang Belajar
                        </a>
                    </li>
                </ul>
                <div class="ms-lg-4 pt-2 pt-lg-0">
                    <a href="index.php?url=auth/logout" class="btn btn-danger btn-sm px-4 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-box-arrow-left me-1"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 bg-success bg-opacity-10 rounded-3 text-success">
                    <i class="bi bi-file-earmark-plus-fill fs-3"></i>
                </div>
                <h3 class="fw-bold text-dark m-0">Pencatatan Data Kebun Digital</h3>
            </div>
            <span class="badge bg-success px-3 py-2 rounded-pill fw-semibold" style="font-size: 12px;">Sub-Fitur CRUD</span>
        </div>

        <div class="card card-custom p-4 mb-4">
            <form action="index.php?url=petani/data_lahan" method="POST">
                <input type="hidden" name="id_panen" value="<?= htmlspecialchars($data['edit']['id'] ?? '') ?>">

                <div class="row g-4 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label form-label-custom">Tanggal Aktivitas/Panen</label>
                        <input type="date" name="tanggal" class="form-control form-control-custom" 
                               value="<?= htmlspecialchars($data['edit']['tanggal'] ?? '') ?>" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label form-label-custom">Identitas Blok Lahan</label>
                        <input type="text" name="blok" class="form-control form-control-custom" 
                               placeholder="Contoh: Blok A-01" value="<?= htmlspecialchars($data['edit']['blok'] ?? '') ?>" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label form-label-custom">Hasil Produksi TBS (Kg)</label>
                        <input type="number" step="0.01" name="berat" class="form-control form-control-custom" 
                               placeholder="Isi Berat Kg" value="<?= htmlspecialchars($data['edit']['berat'] ?? '') ?>" required>
                    </div>
                    
                    <div class="col-md-2">
                        <button type="submit" name="simpan_panen" class="btn btn-success w-100 py-2.5 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal Kerja</th>
                            <th scope="col">Blok Kebun</th>
                            <th scope="col">Hasil Panen</th>
                            <th scope="col" class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['riwayat_panen'])): ?>
                            <?php foreach ($data['riwayat_panen'] as $row): ?>
                                <tr>
                                    <td class="fw-semibold text-secondary">
                                        <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                    </td>
                                    <td>
                                        <span class="badge-blok"><?= htmlspecialchars($row['blok']) ?></span>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?= htmlspecialchars($row['berat']) ?> Kg
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="index.php?url=petani/data_lahan&edit=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-2 px-2.5 py-1.5" title="Ubah Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="index.php?url=petani/data_lahan&hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-2 px-2.5 py-1.5" onclick="return confirm('Hapus data ini?')" title="Hapus Data">
                                                <i class="bi bi-trash3-fill"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-black-50"></i>
                                    Belum ada data riwayat lahan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>