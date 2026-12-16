<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Ruang Belajar</title>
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

        /* Konten Halaman */
        .page-header {
            margin-bottom: 30px;
        }
        
        /* Gaya Kartu Modul */
        .card-modul {
            background: #ffffff;
            border: 2px solid transparent;
            border-top: 5px solid #8d925d;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            max-width: 500px;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-modul:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }
        .avatar-initial {
            width: 32px;
            height: 32px;
            background-color: #eaf5ea;
            color: #137333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 13px;
        }
        .bookmark-icon {
            color: #ffc107;
            font-size: 20px;
            cursor: pointer;
        }
        .btn-modul {
            background: transparent;
            border: 1.5px solid #137333;
            color: #137333;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px;
            width: 100%;
            transition: all 0.2s;
        }
        .btn-modul:hover {
            background: #137333;
            color: #ffffff;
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
                        <a class="nav-link active" href="index.php?url=petani/ruang_belajar">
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
        
        <div class="page-header d-flex justify-content-between align-items-center border-bottom pb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-book-half text-success" style="font-size: 28px;"></i>
                <h3 class="fw-bold text-dark m-0">Materi Edukasi Budidaya Kelapa Sawit</h3>
            </div>
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold" style="font-size: 13px;">
                Modul Terstruktur
            </span>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="card-modul">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="avatar-initial">J</div>
                        <i class="bi bi-bookmark-star-fill bookmark-icon"></i>
                    </div>
                    
                    <h4 class="fw-bold text-dark mb-2">vcghcjghcvghjv</h4>
                    <p class="text-muted mb-4" style="font-size: 15px;">bj,bvjhnbjhkbhjkb</p>
                    
                    <button class="btn btn-modul shadow-sm" type="button">
                        Buka Modul Belajar
                    </button>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>