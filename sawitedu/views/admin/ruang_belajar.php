<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SawitEdu - Kelola Edukasi (AJAX)</title>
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
        .materi-card { border: none; border-radius: 16px; transition: all 0.25s ease; border-top: 4px solid #198754; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .materi-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(25, 135, 84, 0.08); border-top-color: #fd7e14; }
        
        .form-control { border-radius: 10px; padding: 10px 15px; border: 1px solid #e2e8f0; }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.15); border-color: #198754; }
        .badge-kategori { background-color: rgba(25, 135, 84, 0.08); color: #198754; font-weight: 600; padding: 6px 12px; border-radius: 8px; font-size: 11px; }
        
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
                        <li class="nav-item"><a class="nav-link active" href="index.php?url=admin/edukasi"><i class="bi bi-file-earmark-text me-2"></i> Kelola Edukasi</a></li>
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
            <h2 class="fw-bold h4 text-dark mb-0 d-flex align-items-center"><i class="bi bi-file-earmark-medical-fill text-success me-2"></i>Kelola Konten Materi Edukasi</h2>
            
            <div class="top-profile-box d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <h6 class="mb-0 text-dark fw-bold small" style="font-size: 13px;"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']) ?> <i class="bi bi-pencil-square text-warning ms-1" style="font-size: 11px;"></i></h6>
                    <span class="text-muted d-block" style="font-size: 10px;">Pusat Penerbitan Konten</span>
                </div>
                <div class="profile-avatar-top text-uppercase"><?= substr(htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']), 0, 2) ?></div>
            </div>
        </div>
        
        <div id="responseMessage">
            <?php if(!empty($data['error'])): ?> <div class="alert alert-danger border-0 shadow-sm mb-4 alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php endif; ?>
            <?php if(!empty($data['sukses'])): ?> <div class="alert alert-success border-0 shadow-sm mb-4 alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i><?= $data['sukses'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php endif; ?>
        </div>

        <div class="card card-custom border-0 shadow-sm rounded-4 mb-5 p-4">
            <form id="formTerbitMateri" class="row g-3">
                <input type="hidden" name="ajax_terbit_materi" value="1">
                
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Kategori Konten</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Contoh: Pemupukan" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-secondary">Judul Pembelajaran</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul materi edukasi" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold text-secondary">Isi Ringkasan Materi Teknis Budidaya</label>
                    <textarea name="isi" class="form-control" rows="4" placeholder="Tulis panduan lengkap teknik budidaya..." required></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" id="btnSubmit" class="btn btn-success px-4 fw-bold py-2 rounded-3 shadow-sm">
                        <i class="bi bi-send-check-fill me-1"></i> Terbitkan Materi
                    </button>
                </div>
            </form>
        </div>

        <h5 class="fw-bold text-dark mb-4" style="font-size: 16px;"><i class="bi bi-grid-3x3-gap-fill text-success me-2"></i>Daftar Materi Edukasi Aktif</h5>
        
        <div class="row row-cols-1 row-cols-md-2 g-4" id="materiGrid">
            <?php if (empty($data['daftar_materi'])): ?>
                <div class="col-12 w-100" id="emptyState">
                    <div class="card p-5 text-center text-muted border-0 shadow-sm rounded-4">
                        <i class="bi bi-folder-x display-4 mb-3 text-secondary"></i>
                        <h6>Belum ada materi pembelajaran yang dibuat sistem.</h6>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach($data['daftar_materi'] as $materi): ?>
                    <div class="col">
                        <div class="card materi-card h-100 p-4 d-flex flex-column justify-content-between shadow-sm">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge-kategori text-uppercase"><?= htmlspecialchars($materi['kategori']) ?></span>
                                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-1 px-2 small">
                                        <i class="bi bi-book"></i> Modul
                                    </div>
                                </div>
                                <h5 class="fw-bold text-dark mb-2 lh-sm text-truncate"><?= htmlspecialchars($materi['judul']) ?></h5>
                                <p class="text-muted small mb-0 lh-base" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars($materi['isi']) ?>
                                </p>
                            </div>
                            <div class="d-flex justify-content-end align-items-center border-top pt-3 mt-3">
                                <a href="index.php?url=admin/edukasi&hapus_materi=<?= $materi['id'] ?>" class="btn btn-sm btn-outline-danger border-0 rounded-3 px-2 py-1" onclick="return confirm('Apakah anda yakin ingin menghapus materi ini dari sistem?')" title="Hapus Konten">
                                    <i class="bi bi-trash-fill me-1"></i> Hapus Materi
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('formTerbitMateri').addEventListener('submit', function(e) {
            e.preventDefault(); 

            const form = this;
            const btnSubmit = document.getElementById('btnSubmit');
            const responseMsg = document.getElementById('responseMessage');
            const formData = new FormData(form);

            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
            btnSubmit.disabled = true;

            // Kirim data asynchronous murni diarahkan ke rute admin/edukasi
            fetch('index.php?url=admin/edukasi', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json()) 
            .then(data => {
                btnSubmit.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Terbitkan Materi';
                btnSubmit.disabled = false;

                if (data.status === 'success') {
                    responseMsg.innerHTML = `
                        <div class="alert alert-success border-0 shadow-sm mb-4 alert-dismissible fade show">
                            <i class="bi bi-check-circle-fill me-2"></i> ${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                    form.reset(); 
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    responseMsg.innerHTML = `
                        <div class="alert alert-danger border-0 shadow-sm mb-4 alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> ${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                }
            })
            .catch(error => {
                btnSubmit.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Terbitkan Materi';
                btnSubmit.disabled = false;
                responseMsg.innerHTML = `
                    <div class="alert alert-danger border-0 shadow-sm mb-4 alert-dismissible fade show">
                        <i class="bi bi-bug-fill me-2"></i> Terjadi kesalahan koneksi sistem.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                console.error('Error:', error);
            });
        });
    </script>
</body>
</html>