<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Jadwal Perawatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f4f7f6; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
        }
        
        /* Navbar Atas Premium Styling */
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

        /* Card Form & Timeline Container */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            background-color: #ffffff;
            padding: 24px;
        }
        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #55606c;
            margin-bottom: 8px;
        }
        .form-control-custom {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            background-color: #f8fafc;
            transition: all 0.2s;
        }
        .form-control-custom:focus {
            background-color: #fff;
            border-color: #198754;
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
            outline: none;
        }

        /* TIMELINE STYLING (Garis Waktu Agenda) */
        .timeline-container {
            position: relative;
            padding-left: 32px;
            margin-top: 20px;
        }
        .timeline-container::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 10px;
            bottom: 10px;
            width: 2px;
            background-color: #cbd5e1;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 24px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -32px;
            top: 6px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background-color: #ffffff;
            border: 3px solid #198754;
            z-index: 2;
        }
        .timeline-card {
            background-color: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #edf2f7;
        }
        .badge-kategori {
            background-color: #e2f0d9;
            color: #385723;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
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
                        <a class="nav-link text-white" href="index.php?url=petani/data_lahan">
                            <i class="bi bi-file-earmark-plus me-1"></i> Catat Data Lahan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?url=petani/jadwal_rawat">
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
                    <i class="bi bi-calendar-check-fill fs-3"></i>
                </div>
                <h3 class="fw-bold text-dark m-0">Jadwal Perawatan Aktual Lahan</h3>
            </div>
            <span class="badge bg-success px-3 py-2 rounded-pill fw-semibold" style="font-size: 12px;">Manajemen Agenda</span>
        </div>

        <div class="card card-custom mb-5">
            <h5 class="fw-bold mb-4 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill text-success fs-5"></i> Tambah Agenda Perawatan Baru
            </h5>
            
            <form action="index.php?url=petani/jadwal_rawat" method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['edit_jadwal']['id'] ?? '') ?>">

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label form-label-custom">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" class="form-control form-control-custom" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label form-label-custom">Kategori Perawatan</label>
                        <select name="kategori" class="form-select form-control-custom" required>
                            <option value="Pemupukan">Pemupukan</option>
                            <option value="Penyemprotan">Penyemprotan Hama</option>
                            <option value="Pembersihan">Pembersihan Lahan</option>
                            <option value="Pruning">Pruning (Pelepah)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label form-label-custom">Nama Kegiatan Perawatan</label>
                        <input type="text" name="kegiatan" class="form-control form-control-custom" 
                               placeholder="Contoh: Penaburan Pupuk Urea Lahan Utara" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label form-label-custom">Rincian Deskripsi Panduan Kerja</label>
                        <textarea name="keterangan" rows="3" class="form-control form-control-custom" 
                                  placeholder="Tulis instruksi atau catatan teknis pelaksanaan perawatan lapangan harian..." required></textarea>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" name="tambah_jadwal" class="btn btn-success px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-calendar-plus me-1"></i> Simpan ke Kalender
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card card-custom">
            <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-success fs-5"></i> Garis Waktu Agenda Perawatan Kebun
            </h5>

            <div class="timeline-container">
                <?php if (!empty($data['daftar_jadwal'])): ?>
                    <?php foreach ($data['daftar_jadwal'] as $row): ?>
                        <div class="timeline-item">
                            <div class="timeline-card">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                    <div>
                                        <span class="badge-kategori mb-2 d-inline-block">
                                            Kategori: <?= htmlspecialchars($row['kategori']) ?>
                                        </span>
                                        <h5 class="fw-bold text-dark m-0 mt-1"><?= htmlspecialchars($row['nama_kegiatan']) ?></h5>
                                    </div>
                                    <span class="text-muted small fw-semibold">
                                        <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($row['tanggal_pelaksanaan'])) ?>
                                    </span>
                                </div>
                                
                                <p class="text-secondary small mb-3 lh-base">
                                    <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
                                </p>
                                
                                <div class="d-flex gap-3 pt-2 border-top border-light">
                                    <a href="index.php?url=petani/jadwal_rawat&edit=<?= $row['id'] ?>" class="text-warning text-decoration-none small fw-bold">
                                        <i class="bi bi-pencil-square me-1"></i> Ubah
                                    </a>
                                    <a href="index.php?url=petani/jadwal_rawat&hapus=<?= $row['id'] ?>" class="text-danger text-decoration-none small fw-bold" onclick="return confirm('Apakah Anda yakin ingin menghapus agenda ini?')">
                                        <i class="bi bi-trash3-fill me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2 text-black-50"></i>
                        Belum ada riwayat atau rencana jadwal perawatan.
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>