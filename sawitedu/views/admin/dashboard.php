<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Admin Dashboard Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { overflow-x: hidden; background-color: #e9ecef; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        /* Layout Grid Sidebar Fixed */
        .sidebar-container { width: 260px; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; }
        .sidebar { height: 100vh; background-color: #1a1d20; color: white; box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 25px 20px 10px 20px; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); font-weight: 500; border-radius: 10px; margin-bottom: 6px; padding: 12px 15px; transition: all 0.2s ease; display: block; text-decoration: none; }
        .sidebar .nav-link:hover { color: white; background-color: rgba(255,255,255,0.08); }
        .sidebar .nav-link.active { color: white !important; background-color: #343a40; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        
        /* BUNGKUS KONTEN KANAN: Presisi Seimbang Sisi Monitor */
        .main-content-container { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        
        /* Banner & Card Stylings */
        .admin-banner { background: linear-gradient(135deg, #212529, #fd7e14, #ffc107); color: white; border-radius: 20px; padding: 40px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(253, 126, 20, 0.12); }
        .banner-shield-icon { position: absolute; right: 50px; top: 50%; transform: translateY(-50%); font-size: 80px; opacity: 0.15; color: #fff; }
        .stat-card { border: 1px solid #0dcaf0; border-radius: 18px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); background: #ffffff; }
        .icon-box-info { width: 44px; height: 44px; background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .chart-card { border: none; border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.02); background: #ffffff; padding: 30px; }
        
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
                        <li class="nav-item"><a class="nav-link active" href="index.php?url=admin/dashboard"><i class="bi bi-speedometer2 me-2"></i> Beranda Utama</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/jadwal"><i class="bi bi-calendar3 me-2"></i> Pantau Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/pengguna"><i class="bi bi-people me-2"></i> Kelola Pengguna</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/edukasi"><i class="bi bi-file-earmark-text me-2"></i> Kelola Edukasi</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=admin/keamanan"><i class="bi bi-hdd-network me-2"></i> Database & Keamanan</a></li>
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
            <h2 class="fw-bold h4 text-dark mb-0 d-flex align-items-center"><i class="bi bi-speedometer2 text-warning me-2"></i>Admin Control Center</h2>
            
            <div class="top-profile-box d-flex align-items-center gap-3" data-bs-toggle="modal" data-bs-target="#editProfilAdminModal">
                <div class="text-end d-none d-sm-block">
                    <h6 class="mb-0 text-dark fw-bold small" style="font-size: 13px;"><?= htmlspecialchars($data['nama_user'] ?? 'Administrator') ?> <i class="bi bi-pencil-square text-warning ms-1" style="font-size: 11px;"></i></h6>
                    <span class="text-muted d-block" style="font-size: 10px;">Pusat Administrator</span>
                </div>
                <div class="profile-avatar-top text-uppercase"><?= substr(htmlspecialchars($data['nama_user'] ?? 'AD'), 0, 2) ?></div>
            </div>
        </div>

        <?php if(!empty($data['sukses'])): ?> <div class="alert alert-success border-0 shadow-sm mb-4 alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i><?= $data['sukses'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php endif; ?>
        <?php if(!empty($data['error'])): ?> <div class="alert alert-danger border-0 shadow-sm mb-4 alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php endif; ?>

        <div class="admin-banner mb-4">
            <span class="badge bg-dark bg-opacity-40 text-white mb-2 px-3 py-1.5 rounded-pill fw-bold" style="font-size: 10px;">Sistem Kontrol</span>
            <h2 class="fw-bold m-0 display-6">Selamat Datang, <?= htmlspecialchars($data['nama_user'] ?? 'Administrator') ?>!</h2>
            <p class="m-0 mt-2 opacity-90 small">Sistem memantau rangkuman aktivitas data perkebunan para pengguna secara real-time.</p>
            <i class="bi bi-shield-check banner-shield-icon"></i>
        </div>

        <div class="card stat-card p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-bold text-uppercase tracking-wider" style="font-size: 10px; opacity: 0.8;">Volume Produksi Lahan Sistem Global</small>
                    <h2 class="text-dark fw-bold display-6 mt-1 mb-0" style="color: #0dcaf0 !important;">
                        <?= number_format($data['total_global'] ?? 0, 0, ',', '.') ?> <span class="h5 text-muted font-monospace fw-normal ms-1">Kg TBS Terkumpul</span>
                    </h2>
                </div>
                <div class="icon-box-info"><i class="bi bi-pulse fs-5"></i></div>
            </div>
        </div>

        <div class="card chart-card shadow-sm mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-graph-up-arrow text-success me-2"></i>Diagram Tren Produksi Sawit</h6>
            <div style="position: relative; height: 260px; width: 100%;">
                <canvas id="produksiChart"></canvas>
            </div>
        </div>

    </div>

    <div class="modal fade" id="editProfilAdminModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header bg-dark text-white py-3 px-4">
                    <h5 class="modal-title fw-bold small"><i class="bi bi-shield-lock text-warning me-2"></i>Pengaturan Akun Admin</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="index.php?url=admin/updateProfil" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap Administrator</label>
                            <input type="text" name="nama_profil" class="form-control" value="<?= htmlspecialchars($data['nama_user'] ?? '') ?>" required style="border-radius: 10px;">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold text-secondary">Kata Sandi Baru (Opsional)</label>
                            <input type="password" name="password_profil" class="form-control" placeholder="Kosongkan jika tidak ingin ganti password" style="border-radius: 10px;">
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 py-2 px-4">
                        <button type="submit" name="update_profil" class="btn btn-warning btn-sm text-dark fw-bold rounded-3 px-3">Perbarui Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('produksiChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($data['chart_labels'] ?? ['Belum Ada Data']) ?>,
                datasets: [{
                    label: 'Produksi TBS (Kg)',
                    data: <?= json_encode($data['chart_values'] ?? [0]) ?>,
                    borderColor: '#000000',
                    backgroundColor: 'rgba(0, 0, 0, 0.02)',
                    borderWidth: 3,
                    pointBackgroundColor: '#000000',
                    pointBorderColor: '#000000',
                    pointRadius: 5,
                    tension: 0.1,
                    fill: true
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' }
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>