<?php

class AdminController extends Controller {
    private $adminModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?url=auth/login");
            exit;
        }

        // Memanggil Model Admin murni lewat core framework MVC
        $this->adminModel = $this->model('AdminModel');
    }

    // 1. BERANDA UTAMA (DASHBOARD)
    public function dashboard() {
        $nama_user = $_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? 'Administrator';
        $sukses = $_SESSION['sukses'] ?? '';
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['sukses']); unset($_SESSION['error']);

        // Ambil data melalui perantara Model
        $total_global = $this->adminModel->getTotalGlobal();
        $data_chart = $this->adminModel->getTrenProduksi();

        $chart_labels = []; $chart_values = [];
        foreach ($data_chart as $row) {
            $chart_labels[] = date('d M', strtotime($row['tanggal_panen'] ?? $row['tanggal'] ?? date('Y-m-d')));
            $chart_values[] = (int)$row['total_harian'];
        }

        if (empty($chart_labels)) {
            $chart_labels = [date('d M')]; $chart_values = [70];
        }

        $data = [
            'nama_user' => $nama_user,
            'sukses' => $sukses,
            'error' => $error,
            'total_global' => $total_global,
            'chart_labels' => $chart_labels,
            'chart_values' => $chart_values
        ];

        $this->view('admin/dashboard', $data);
    }

    public function updateProfil() {
        if (isset($_POST['update_profil'])) {
            $user_id = $_SESSION['user_id'];
            $nama_baru = trim($_POST['nama_profil']);
            $password_baru = trim($_POST['password_profil']);

            if ($this->adminModel->updateProfilAdmin($user_id, $nama_baru, $password_baru)) {
                $_SESSION['nama_lengkap'] = $nama_baru;
                $_SESSION['sukses'] = "Profil Administrator berhasil diperbarui!";
            } else {
                $_SESSION['error'] = "Gagal memperbarui profil.";
            }
        }
        header("Location: index.php?url=admin/dashboard");
        exit;
    }

    // 2. PANTAU JADWAL GLOBAL
    public function jadwal() {
        $data = [
            'nama_admin' => $_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? 'Administrator',
            'jadwal_global' => $this->adminModel->getJadwalGlobal()
        ];
        $this->view('admin/jadwal_perawatan', $data);
    }

    // 3. MANAJEMEN DATA PENGGUNA (CRUD USER)
    public function pengguna() {
        $sukses = $_SESSION['sukses'] ?? ''; $error = $_SESSION['error'] ?? '';
        unset($_SESSION['sukses']); unset($_SESSION['error']);

        if (isset($_GET['hapus'])) {
            $id_hapus = $_GET['hapus'];
            $user_hapus = $this->adminModel->getUsernameById($id_hapus);

            if ($user_hapus && $user_hapus['username'] === $_SESSION['username']) {
                $_SESSION['error'] = "Anda tidak dapat menghapus akun Anda sendiri!";
            } else {
                $this->adminModel->deleteUser($id_hapus);
                $_SESSION['sukses'] = "Pengguna berhasil dihapus dari sistem!";
            }
            header("Location: index.php?url=admin/pengguna");
            exit;
        }

        if (isset($_POST['update_user'])) {
            $this->adminModel->updateUser($_POST['id'], trim($_POST['nama']), trim($_POST['username']), $_POST['role']);
            $_SESSION['sukses'] = "Data pengguna berhasil diperbarui!";
            header("Location: index.php?url=admin/pengguna");
            exit;
        }

        $daftar_users = $this->adminModel->getAllUsers();
        $total_admin = 0; $total_petani = 0;
        foreach ($daftar_users as $user) {
            if ($user['role'] === 'admin') { 
                $total_admin++; 
            } else { 
                $total_petani++; 
            }
        }

        $data = [
            'nama_admin_login' => $_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? 'Admin Pusat',
            'sukses' => $sukses,
            'error' => $error,
            'daftar_users' => $daftar_users,
            'total_pengguna' => count($daftar_users),
            'total_petani' => $total_petani,
            'total_admin' => $total_admin
        ];

        $this->view('admin/kelola_user', $data);
    }

    // 4. KELOLA MATERI EDUKASI (AJAX CONTROL)
    public function edukasi() {
        if (isset($_POST['ajax_terbit_materi'])) {
            header('Content-Type: application/json');
            $kategori = trim($_POST['kategori']);
            $judul = trim($_POST['judul']);
            $isi = trim($_POST['isi']);

            if (empty($kategori) || empty($judul) || empty($isi)) {
                echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi!']);
                exit;
            }

            if ($this->adminModel->insertMateri($kategori, $judul, $isi)) {
                echo json_encode(['status' => 'success', 'message' => 'Materi edukasi baru berhasil diterbitkan!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal Basis Data.']);
            }
            exit;
        }

        if (isset($_GET['hapus_materi'])) {
            $this->adminModel->deleteMateri($_GET['hapus_materi']);
            $_SESSION['sukses'] = "Materi edukasi berhasil dihapus!";
            header("Location: index.php?url=admin/edukasi");
            exit;
        }

        $data = [
            'sukses' => $_SESSION['sukses'] ?? '', 'error' => $_SESSION['error'] ?? '',
            'daftar_materi' => $this->adminModel->getAllMateri()
        ];
        unset($_SESSION['sukses']); unset($_SESSION['error']);

        $this->view('admin/ruang_belajar', $data);
    }

    // 5. DATABASE INFRASTRUKTUR & KEAMANAN
    public function keamanan() {
        $counts = $this->adminModel->getCounts();
        $data = [
            'count_user' => $counts['users'],
            'count_lahan' => $counts['lahan'],
            'count_materi' => $counts['materi']
        ];
        $this->view('admin/keamanan_db', $data);
    }
}