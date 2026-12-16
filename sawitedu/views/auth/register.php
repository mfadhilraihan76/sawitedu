<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SawitEdu - Registrasi Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #d1e7dd; height: 100vh; display: flex; align-items: center; justify-content: center;">
<div style="width: 450px; padding: 35px; border-radius: 15px; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.05);" class="text-center">
    <h3 class="fw-bold text-success mb-1">Daftar Akun Baru</h3>
    <p class="text-muted small mb-4">Buat akun Hak Akses Perkebunan Anda</p>
    
    <form action="index.php?url=auth/registerProcess" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control py-2" placeholder="Nama Anda" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label text-muted small fw-bold">Username</label>
            <input type="text" name="username" class="form-control py-2" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label text-muted small fw-bold">Password</label>
            <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password" required>
        </div>
        <div class="mb-4 text-start">
            <label class="form-label text-muted small fw-bold">Daftar Sebagai</label>
            <select name="role" class="form-select py-2" required>
                <option value="petani">Petani / Pengelola Kebun</option>
                <option value="admin">Administrator (Admin)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success w-100 py-2 fw-bold text-white mb-3" style="background-color: #15803d; border:none;">Daftar Akun</button>
    </form>
    <small class="text-muted">Sudah punya akun? <a href="index.php?url=auth" class="text-success fw-bold text-decoration-none">Masuk</a></small>
</div>
</body>
</html>