<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Database & Keamanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Menggunakan Background Abu-Abu Soft Konsisten Penuh */
        body { overflow-x: hidden; background-color: #e9ecef; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        /* Layout Grid Sidebar Fixed */
        .sidebar-container { width: 260px; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; }
        .sidebar { height: 100vh; background-color: #1a1d20; color: white; box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 25px 20px 10px 20px; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); font-weight: 500; border-radius: 10px; margin-bottom: 6px; padding: 12px 15px; transition: all 0.2s ease; display: block; text-decoration: none; }
        .sidebar .nav-link:hover { color: white; background-color: rgba(255,255,255,0.08); }
        .sidebar .nav-link.active { color: white !important; background-color: #343a40; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        
        /* Area Konten Kanan - Melebar Sempurna Pas Sisi Layar */
        .main-content-container { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        
        /* Card Stylings Modern Premium */
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.02); background: #ffffff; }
        .metric-card { border: none; border-radius: 16px; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.01); transition: transform 0.2s; }
        .metric-card:hover { transform: translateY(-3px); }
        .circle-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        
        /* Top Profile Box Header */
        .top-profile-box { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 6px 14px; transition: all 0.2s ease; cursor: pointer; }
        .top-profile-box:hover { background-color: #f8f9fa; border-color: #ffc107; }
        .profile-avatar-top { width: 36px; height: 36px; background-color: #ffc107; color: #212529; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; }
    </style>
</head>
<body>

    <div class="sidebar-container">
        <div class="sidebar p-3 d-flex flex-column justify-content-between">
            <div>
                <div class="sidebar-brand mb-3">
                    <h3 class="fw-bold mb-0 text-warning d-flex align-items-center" style="font-size: 22px;"><i class="bi bi-shield-lock-fill me-2"></i>Admin Panel</h3>
                    <small class="text-white-50 small" style="font-size: 11px;">SawitEdu Control Pusat</small>
                </div>
                <hr class="text-white-50 opacity-25 mx-2">
                <div class="px-2">
                    <p class="text-white-50 small text-uppercase fw-bold tracking-wider mb-3" style="font-size: 10px;">Manajemen Kontrol</p>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/dashboard"><i class="bi bi-speedometer2 me-2"></i> Beranda Utama</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/jadwal"><i class="bi bi-calendar3 me-2"></i> Pantau Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/pengguna"><i class="bi bi-people me-2"></i> Kelola Pengguna</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/edukasi"><i class="bi bi-file-earmark-text me-2"></i> Kelola Edukasi</a></li>
                        <li class="nav-item"><a class="nav-link active" href="index.php?url=admin/keamanan"><i class="bi bi-hdd-network me-2"></i> Database & Keamanan</a></li>
                    </ul>
                </div>
            </div>
            <div class="px-2 mb-2">
                <a href="index.php?url=auth/logout" class="btn btn-sm btn-danger w-100 fw-bold rounded-3 py-2 shadow-sm"><i class="bi bi-box-arrow-left me-1"></i> Keluar</a>
            </div>
        </div>
    </div>

    <div class="main-content-container">
        
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom flex-wrap gap-3">
            <h2 class="fw-bold h4 text-dark mb-0 d-flex align-items-center"><i class="bi bi-hdd-network-fill text-danger me-2"></i>Manajemen Database & Keamanan</h2>
            
            <div class="top-profile-box d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <h6 class="mb-0 text-dark fw-bold small" style="font-size: 13px;"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']) ?> <i class="bi bi-pencil-square text-warning ms-1" style="font-size: 11px;"></i></h6>
                    <span class="text-muted d-block" style="font-size: 10px;">Pusat Administrator</span>
                </div>
                <div class="profile-avatar-top text-uppercase"><?= substr(htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']), 0, 2) ?></div>
            </div>
        </div>

        <h5 class="fw-bold text-secondary mb-3" style="font-size: 12px; letter-spacing: 0.05em;">STATUS BASIS DATA GLOBAL</h5>
        <div class="row g-4 mb-5">
            <div class="col-12 col-md-4">
                <div class="card metric-card p-4 shadow-sm border-start border-primary border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase" style="font-size: 10px;">Total Akun Pengguna</span>
                            <h3 class="fw-bold text-dark mb-0 mt-1"><?= (int)$data['count_user']; ?> <span class="h6 text-muted fw-normal">Record</span></h3>
                        </div>
                        <div class="circle-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4">
                <div class="card metric-card p-4 shadow-sm border-start border-success border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase" style="font-size: 10px;">Rekam Panen Lahan</span>
                            <h3 class="fw-bold text-dark mb-0 mt-1"><?= (int)$data['count_lahan']; ?> <span class="h6 text-muted fw-normal">Log Riwayat</span></h3>
                        </div>
                        <div class="circle-icon bg-success bg-opacity-10 text-success"><i class="bi bi-activity"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card metric-card p-4 shadow-sm border-start border-warning border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase" style="font-size: 10px;">Modul Edukasi Aktif</span>
                            <h3 class="fw-bold text-dark mb-0 mt-1"><?= (int)$data['count_materi']; ?> <span class="h6 text-muted fw-normal">Artikel</span></h3>
                        </div>
                        <div class="circle-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-file-earmark-text-fill"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom p-4 shadow-sm">
            <h5 class="fw-bold text-dark mb-3 d-flex align-items-center" style="font-size: 15px;"><i class="bi bi-shield-check text-success me-2 fs-4"></i>Integritas Enkripsi & Proteksi Sistem</h5>
            <div class="list-group list-group-flush">
                <div class="list-group-item px-0 py-3 d-flex align-items-start gap-3 border-0">
                    <div class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Algoritma Enkripsi Kata Sandi</h6>
                        <p class="text-muted small mb-0" style="font-size: 12.5px;">Autentikasi menggunakan metode pengamanan <strong>Bcrypt Hash Engine</strong> untuk menjaga kerahasiaan password pengguna dari risiko kebocoran data.</p>
                    </div>
                </div>
                <div class="list-group-item px-0 py-3 d-flex align-items-start gap-3 border-0 border-top">
                    <div class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Keamanan Transaksi Query Database</h6>
                        <p class="text-muted small mb-0" style="font-size: 12.5px;">Koneksi basis data mengimplementasikan arsitektur <strong>PHP Data Objects (PDO) Prepared Statements</strong> yang secara otomatis kebal terhadap serangan celah bahaya SQL Injection.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>