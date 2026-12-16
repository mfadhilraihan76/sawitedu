<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Dashboard Petani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f4f7f6; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
        }
        
        /* Navbar Atas */
        .navbar-custom {
            background-color: #06331e;
            padding: 12px 0;
        }
        .navbar-custom .navbar-brand {
            color: #ffc107 !important;
            font-weight: 700;
            font-size: 20px;
        }
        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            opacity: 0.85;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .navbar-custom .nav-link:hover, 
        .navbar-custom .nav-link.active {
            opacity: 1;
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* BANNER GRADIENT */
        .banner-premium {
            background: linear-gradient(135deg, #137333 0%, #ff9800 100%);
            border-radius: 24px;
            padding: 40px;
            color: white;
            position: relative;
            box-shadow: 0 10px 30px rgba(19, 115, 51, 0.15);
            margin-bottom: 40px;
            overflow: hidden; /* Mengunci potongan bawah baju kakek agar presisi di dalam lengkungan banner */
        }
        
        .search-box-premium {
            max-width: 450px;
            background: #ffffff;
            border-radius: 12px;
            padding: 5px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            margin-top: 24px;
        }
        .search-box-premium input {
            border: none;
            padding: 10px 16px;
            width: 100%;
            outline: none;
            font-size: 14px;
            color: #334155;
        }
        .search-box-premium button {
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            background-color: #137333;
            border: none;
            color: white;
            transition: background 0.2s;
        }

        /* KONTAINER UNTUK FOTO KAKEK DI DALAM BANNER */
        .banner-image-container {
            position: absolute;
            right: 20px;       /* Jarak aman dari sisi kanan banner */
            bottom: 0;         /* Menempel pas di batas bawah banner */
            width: 300px;      /* Ukuran lebar gambar kakek */
            height: 100%;      /* Mengikuti tinggi banner agar kepalanya tidak terpotong */
            display: flex;
            align-items: flex-end; /* Memaksa gambar duduk tegak dari bawah */
            z-index: 10;
        }
        
        .banner-image-container img {
            width: 100%;
            height: auto;
            max-height: 110%;  /* Memberikan ruang vertikal agar seluruh tubuh & wajah terakomodasi */
            display: block;
            object-fit: contain;
            object-position: bottom;
        }

        /* Card Monitoring Lahan */
        .card-stat {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            background-color: #ffffff;
            padding: 24px;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        .icon-box-stat {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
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
                        <a class="nav-link active" href="index.php?url=petani/dashboard">
                            <i class="bi bi-house-door-fill me-1"></i> Beranda Utama
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?url=petani/data_lahan">
                            <i class="bi bi-file-earmark-plus me-1"></i> Catat Data Lahan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?url=petani/jadwal_rawat">
                            <i class="bi bi-calendar3 me-1"></i> Jadwal Perawatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?url=petani/ruang_belajar">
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
        
        <div class="banner-premium">
            <div class="row align-items-center h-100 g-4">
                <div class="col-lg-7" style="position: relative; z-index: 12;">
                    <h1 class="fw-bold mb-2">Selamat Datang Kembali, <?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Febay') ?>!</h1>
                    <p class="text-white-50 mb-0 lh-base" style="max-width: 500px;">
                        Sistem memantau kondisi ringkasan perkembangan lahan perkebunan Anda hari ini. Tetap pantau dan optimalkan hasil panen bersama SawitEdu.
                    </p>
                    
                    <form action="index.php?url=petani/ruang_belajar" method="GET" class="search-box-premium">
                        <input type="hidden" name="url" value="petani/ruang_belajar">
                        <input type="text" name="cari" placeholder="Cari info edukasi kelapa sawit..." required>
                        <button type="submit">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="banner-image-container d-none d-lg-flex">
                <img src="fotopetani2.png" alt="Kakek Petani">
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 mb-4">
            <div class="text-success d-flex align-items-center justify-content-center" style="font-size: 24px;">
                <i class="bi bi-grid-1x2-fill"></i>
            </div>
            <h4 class="fw-bold text-dark m-0">Dashboard Monitoring Lahan</h4>
        </div>

        <div class="row g-4">
            <div class="col-xl-3 col-md-6">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Total Produksi Kebun Anda</span>
                            <h3 class="fw-bold text-dark m-0">20 Kg TBS</h3>
                        </div>
                        <div class="icon-box-stat bg-success bg-opacity-10 text-success">
                            <i class="bi bi-tree-fill"></i>
                        </div>
                    </div>
                    <span class="text-muted small">Update akumulasi bulan ini</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Agenda Terdekat</span>
                            <h5 class="fw-bold text-secondary m-0 mt-1" style="font-size: 16px;">Belum Ada Agenda</h5>
                        </div>
                        <div class="icon-box-stat bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-calendar-event-fill"></i>
                        </div>
                    </div>
                    <a href="index.php?url=petani/jadwal_rawat" class="text-success text-decoration-none small fw-bold d-inline-flex align-items-center gap-1 mt-2">
                        Silakan buat jadwal <i class="bi bi-arrow-right small"></i>
                    </a>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Materi Ruang Belajar</span>
                            <h3 class="fw-bold text-dark m-0">12 Kelas</h3>
                        </div>
                        <div class="icon-box-stat bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-book-half"></i>
                        </div>
                    </div>
                    <a href="index.php?url=petani/ruang_belajar" class="text-success text-decoration-none small fw-bold d-inline-flex align-items-center gap-1">
                        Buka materi <i class="bi bi-arrow-right small"></i>
                    </a>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Status Lahan Anda</span>
                            <h3 class="fw-bold text-success m-0">Optimal</h3>
                        </div>
                        <div class="icon-box-stat bg-success text-white">
                            <i class="bi bi-check-lg"></i>
                        </div>
                    </div>
                    <span class="text-muted small">Kondisi hara &amp; pH terpantau baik</span>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>