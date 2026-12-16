<?php
class PetaniController extends Controller {

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Pastikan Petani sudah login
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        $model = $this->model('LahanModel');
        $user_id = $_SESSION['user_id'];

        // dashboard
        $data = [
            'nama' => $_SESSION['nama_lengkap'] ?? 'Petani',
            'total_panen' => $model->getTotalPanen($user_id), 
            'agenda_dekat' => $model->getAgendaTerdekat($user_id) 
        ];

        $this->view('petani/dashboard', $data);
    }
    
    // PERBAIKAN: Nama method diubah dari 'lahan' menjadi 'data_lahan' agar sesuai URL
    public function data_lahan() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Proteksi Login
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }
        
        $model = $this->model('LahanModel');
        $user_id = $_SESSION['user_id'] ?? 0;
        
        $data = [
            'nama' => $_SESSION['nama_lengkap'] ?? 'Petani',
            'riwayat_panen' => $model->getRiwayat($user_id),
            'edit' => ['id' => '', 'tanggal' => '', 'blok' => '', 'berat' => ''],
            'sukses' => '', 'error' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_panen'])) {
            $model->simpan($user_id, $_POST['id_panen'], $_POST['tanggal'], $_POST['blok'], $_POST['berat']);
            header("Location: index.php?url=petani/data_lahan");
            exit;
        }

        if (isset($_GET['edit'])) {
            $data['edit'] = $model->getById($_GET['edit'], $user_id);
        }

        $this->view('petani/data_lahan', $data);
    }

    // PERBAIKAN: Nama method diubah dari 'jadwal' menjadi 'jadwal_rawat' agar sesuai URL
    public function jadwal_rawat() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Proteksi Login
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        $model = $this->model('JadwalModel'); 
        $user_id = $_SESSION['user_id'];

        // --- PROSES ACTION 1: CREATE (TAMBAH JADWAL) ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_jadwal'])) {
            $dataInsert = [
                'user_id'             => $user_id,
                'tanggal_pelaksanaan' => $_POST['tanggal'],
                'kategori'            => $_POST['kategori'],
                'nama_kegiatan'       => $_POST['kegiatan'],
                'deskripsi'           => $_POST['keterangan']
            ];
            if ($model->insertJadwal($dataInsert)) {
                header("Location: index.php?url=petani/jadwal_rawat");
                exit;
            }
        }

        // --- PROSES ACTION 2: UPDATE (EDIT JADWAL) ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_jadwal'])) {
            $dataUpdate = [
                'id'                  => $_POST['id'],
                'user_id'             => $user_id,
                'tanggal_pelaksanaan' => $_POST['tanggal'],
                'kategori'            => $_POST['kategori'],
                'nama_kegiatan'       => $_POST['kegiatan'],
                'deskripsi'           => $_POST['keterangan']
            ];
            if ($model->updateJadwal($dataUpdate)) {
                header("Location: index.php?url=petani/jadwal_rawat");
                exit;
            }
        }

        // --- PROSES ACTION 3: DELETE (HAPUS JADWAL) ---
        if (isset($_GET['hapus'])) {
            $id_hapus = $_GET['hapus'];
            $model->deleteJadwal($id_hapus);
            header("Location: index.php?url=petani/jadwal_rawat");
            exit;
        }

        // Kirim data ke View halaman jadwal_rawat
        $data['nama'] = $_SESSION['nama_lengkap'] ?? 'Petani';
        $data['daftar_jadwal'] = $model->getJadwalByUserId($user_id);        
        $this->view('petani/jadwal_rawat', $data);
    }

    public function ruang_belajar() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Proteksi Login
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        $model = $this->model('LahanModel'); 
        $user_id = $_SESSION['user_id'];

        $data['nama'] = $_SESSION['nama_lengkap'] ?? 'Petani';
        $data['all_materi'] = $model->getAllMateri(); 

        $this->view('petani/ruang_belajar', $data);
    }
}