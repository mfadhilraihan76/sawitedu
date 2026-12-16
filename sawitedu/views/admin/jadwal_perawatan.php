<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Jadwal Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; background-color: #e9ecef; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar-container { width: 260px; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; }
        .sidebar { height: 100vh; background-color: #1a1d20; color: white; box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 25px 20px 10px 20px; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); font-weight: 500; border-radius: 10px; margin-bottom: 6px; padding: 12px 15px; transition: all 0.2s ease; display: block; text-decoration: none; }
        .sidebar .nav-link:hover { color: white; background-color: rgba(255,255,255,0.08); }
        .sidebar .nav-link.active { color: white !important; background-color: #343a40; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .main-content-container { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .table-card { border: none; border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.02); background: #ffffff; padding: 35px; }
        .badge-pemupukan { background-color: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }
        .badge-pembersihan { background-color: #e8f4fd; color: #0b5ed7; border: 1px solid #b6effb; }
        .badge-default { background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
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
                        <li class="nav-item"><a class="nav-link active" href="index.php?url=admin/jadwal"><i class="bi bi-calendar3 me-2"></i> Pantau Jadwal</a></li>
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
        
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 flex-wrap gap-3">
            <h2 class="fw-bold h4 text-dark mb-0 d-flex align-items-center">Jadwal Kegiatan</h2>
            
            <div class="top-profile-box d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <h6 class="mb-0 text-dark fw-bold small" style="font-size: 13px;"><?= htmlspecialchars($data['nama_admin']) ?> <i class="bi bi-pencil-square text-warning ms-1" style="font-size: 11px;"></i></h6>
                    <span class="text-muted d-block" style="font-size: 10px;">Pusat Administrator</span>
                </div>
                <div class="profile-avatar-top text-uppercase"><?= substr(htmlspecialchars($data['nama_admin']), 0, 2) ?></div>
            </div>
        </div>

        <div class="card table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark m-0 d-flex align-items-center">
                    <i class="bi bi-table text-primary me-2 fs-5"></i> Agenda Perawatan Kebun
                </h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 10px;">Data Global</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle m-0">
                    <thead class="text-uppercase text-muted" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px; border-bottom: 2px solid #f4f7f6;">
                        <tr>
                            <th class="pb-3 ps-2">Nama Petani</th>
                            <th class="pb-3">Tanggal Rencana</th>
                            <th class="pb-3">Kategori Perawatan</th>
                            <th class="pb-3">Nama Kegiatan</th>
                            <th class="pb-3 pe-2">Deskripsi Instruksi Kerja</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13px; font-weight: 500;">
                        <?php if(!empty($data['jadwal_global'])): foreach($data['jadwal_global'] as $row): 
                            
                            $nama_kegiatan = $row['kegiatan'] ?? $row['nama_kegiatan'] ?? $row['kegiatan_perawatan'] ?? '-';
                            $deskripsi = $row['deskripsi'] ?? $row['deskripsi_panduan'] ?? '-';

                            $tanggal_raw = $row['tanggal_pelaksanaan'] ?? $row['tanggal_rencana'] ?? $row['tanggal'] ?? date('Y-m-d');
                            $format_tanggal = (strtotime($tanggal_raw)) ? date('d M Y', strtotime($tanggal_raw)) : $tanggal_raw;

                            $kat = strtolower($row['kategori'] ?? '');
                            $badge_class = 'badge-default';
                            if (strpos($kat, 'pupuk') !== false) { 
                                $badge_class = 'badge-pemupukan'; 
                            } elseif (strpos($kat, 'bersih') !== false || strpos($kat, 'runing') !== false || strpos($kat, 'pangkas') !== false) { 
                                $badge_class = 'badge-pemTail'; 
                                $badge_class = 'badge-pembersihan'; 
                            }
                        ?>
                        <tr class="bg-white" style="border-bottom: 1px solid #f4f7f6;">
                            <td class="py-3 ps-2 fw-bold text-dark"><?= htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                            <td class="py-3 text-secondary"><?= htmlspecialchars($format_tanggal); ?></td>
                            <td class="py-3">
                                <span class="badge <?= $badge_class; ?> px-2 py-1.5 rounded-pill fw-semibold" style="font-size: 11px;">
                                    <?= htmlspecialchars($row['kategori'] ?? '-'); ?>
                                </span>
                            </td>
                            <td class="py-3 text-dark text-capitalize"><?= htmlspecialchars($nama_kegiatan); ?></td>
                            <td class="py-3 text-muted pe-2" style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?= htmlspecialchars($deskripsi); ?>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada rencana kerja masuk dari petani.</td>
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