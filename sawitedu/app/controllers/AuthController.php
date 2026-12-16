<?php
class AuthController extends Controller {
    
    public function index() {
        $this->view('auth/login');
    }

    // Menangani URL: index.php?url=auth/login
    public function login() {
        $this->view('auth/login');
    }

    public function register() {
        $this->view('auth/register');
    }

    public function loginProcess() {
        session_start();
        $username = $_POST['username'];
        $password = $_POST['password'];

        // KONEKSI LANGSUNG SECARA MANDIRI (TANPA MEMANGGIL FILE DATABASE.PHP LAGI)
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=sawitedu", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
            $stmt->execute(['username' => $username, 'password' => $password]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];

                header('Location: index.php?url=' . $user['role'] . '/dashboard');
            } else {
                echo "<script>alert('Username atau password salah!'); window.location='index.php?url=auth';</script>";
            }
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    public function registerProcess() {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $nama_lengkap = $_POST['nama_lengkap'];
        $role = $_POST['role'];

        try {
            $pdo = new PDO("mysql:host=localhost;dbname=sawitedu", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (:username, :password, :nama_lengkap, :role)");
            $insert = $stmt->execute([
                'username' => $username,
                'password' => $password,
                'nama_lengkap' => $nama_lengkap,
                'role' => $role
            ]);

            if ($insert) {
                echo "<script>alert('Pendaftaran akun berhasil! Silakan login.'); window.location='index.php?url=auth';</script>";
            } else {
                echo "<script>alert('Pendaftaran gagal!'); window.location='index.php?url=auth/register';</script>";
            }
        } catch (PDOException $e) {
            echo "<script>alert('Terjadi kesalahan database: " . addslashes($e->getMessage()) . "'); window.location='index.php?url=auth/register';</script>";
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: index.php?url=auth');
    }
}