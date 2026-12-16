<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SawitEdu Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #d1e7dd; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 400px; padding: 35px; border-radius: 15px; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<div class="login-card text-center">
    <h3 class="fw-bold text-success mb-1"><i class="fa-solid fa-tree me-2"></i>SawitEdu</h3>
    <p class="text-muted small mb-4">Akses Dashboard & Manajemen Digital</p>
    
    <form action="index.php?url=auth/loginProcess" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label text-muted small fw-bold">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label text-muted small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-success w-100 py-2 fw-bold text-white mb-3" style="background-color: #0f766e; border:none;">Masuk Aplikasi</button>
    </form>
    <small class="text-muted">Belum terdaftar? <a href="index.php?url=auth/register" class="text-success fw-bold text-decoration-none">Registrasi Akun Baru</a></small>
</div>
</body>
</html>