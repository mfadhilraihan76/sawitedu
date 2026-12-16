<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Kelola Pengguna</title>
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
        .stat-card { border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.01); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        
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
                        <li class="nav-item"><a class="nav-link active" href="index.php?url=admin/pengguna"><i class="bi bi-people me-2"></i> Kelola Pengguna</a></li>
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
            <h2 class="fw-bold h4 text-dark mb-0 d-flex align-items-center"><i class="bi bi-people-fill text-primary me-2"></i>Kelola Data Pengguna</h2>
            
            <div class="top-profile-box d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <h6 class="mb-0 text-dark fw-bold small" style="font-size: 13px;"><?= htmlspecialchars($data['daftar_users'][0]['nama_lengkap'] ?? 'Admin Pusat') ?> <i class="bi bi-pencil-square text-warning ms-1" style="font-size: 11px;"></i></h6>
                    <span class="text-muted d-block" style="font-size: 10px;">Pusat Administrator</span>
                </div>
                <div class="profile-avatar-top text-uppercase">AD</div>
            </div>
        </div>

        <?php if(!empty($data['sukses'])): ?> <div class="alert alert-success border-0 shadow-sm mb-4 alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i><?= $data['sukses'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php endif; ?>
        <?php if(!empty($data['error'])): ?> <div class="alert alert-danger border-0 shadow-sm mb-4 alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card stat-card p-4 bg-white border-start border-dark border-4 shadow-sm">
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">TOTAL TERDAFTAR</small>
                    <h2 class="fw-bold text-dark mb-0 mt-1"><?= (int)$data['total_pengguna'] ?> <span class="h5 text-muted fw-normal">Akun</span></h2>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card stat-card p-4 bg-white border-start border-primary border-4 shadow-sm">
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">HAK AKSES PETANI</small>
                    <h2 class="fw-bold text-primary mb-0 mt-1"><?= (int)$data['total_petani'] ?> <span class="h5 text-muted fw-normal">User</span></h2>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card stat-card p-4 bg-white border-start border-danger border-4 shadow-sm">
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">HAK AKSES ADMINISTRATOR</small>
                    <h2 class="fw-bold text-danger mb-0 mt-1"><?= (int)$data['total_admin'] ?> <span class="h5 text-muted fw-normal">Admin</span></h2>
                </div>
            </div>
        </div>

        <div class="card card-custom overflow-hidden shadow-sm">
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-secondary" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">
                            <th class="ps-3 py-3">Nama Pengguna</th>
                            <th class="py-3">Username</th>
                            <th class="py-3">Otorisasi Hak Akses</th>
                            <th class="py-3">Tanggal Registrasi</th>
                            <th class="text-center py-3">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13px; font-weight: 500;">
                        <?php if(!empty($data['daftar_users'])): foreach($data['daftar_users'] as $index => $user): ?>
                            <tr class="bg-white">
                                <td class="ps-3 fw-bold text-dark"><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                <td class="font-monospace text-muted small"><?= htmlspecialchars($user['username']) ?></td>
                                <td>
                                    <?php if($user['role'] === 'admin'): ?>
                                        <span class="badge px-3 py-2 rounded-pill bg-danger bg-opacity-10 text-danger fw-bold shadow-sm" style="font-size: 10px;"><i class="bi bi-shield-lock-fill me-1"></i>ADMIN</span>
                                    <?php else: ?>
                                        <span class="badge px-3 py-2 rounded-pill bg-primary bg-opacity-10 text-primary fw-bold shadow-sm" style="font-size: 10px;"><i class="bi bi-person-fill me-1"></i>PETANI</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-secondary small"><i class="bi bi-calendar-event me-1"></i><?= date('d M Y') ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button class="btn btn-sm btn-light border text-warning rounded-3 px-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $index ?>" title="Ubah Otorisasi"><i class="bi bi-pencil-square"></i></button>
                                        <a href="index.php?url=admin/pengguna&hapus=<?= $user['id'] ?>" class="btn btn-sm btn-light border text-danger rounded-3 px-2 shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini dari sistem SawitEdu?')" title="Hapus Akun"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $index ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header bg-dark text-white py-3 px-4">
                                            <h5 class="modal-title fw-bold small"><i class="bi bi-pencil-square me-2 text-warning"></i>Ubah Otorisasi Pengguna</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="index.php?url=admin/pengguna" method="POST">
                                            <div class="modal-body p-4">
                                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required style="border-radius: 10px;">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-secondary">Username</label>
                                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required style="border-radius: 10px;">
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label small fw-bold text-secondary">Hak Akses Sistem</label>
                                                    <select name="role" class="form-select" style="border-radius: 10px;">
                                                        <option value="petani" <?= $user['role'] === 'petani' ? 'selected' : '' ?>>Petani Sawit (Akses Input Lahan)</option>
                                                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrator (Akses Sistem Pusat)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-0 py-2 px-4">
                                                <button type="button" class="btn btn-secondary btn-sm rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="update_user" class="btn btn-warning btn-sm text-dark fw-bold rounded-3 px-3">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada data pengguna.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>