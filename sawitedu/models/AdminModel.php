<?php

class AdminModel {
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO("mysql:host=localhost;dbname=sawitedu", "root", "");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // --- QUERY DASHBOARD ---
    public function getTotalGlobal() {
        try {
            return $this->pdo->query("SELECT SUM(hasil_panen) FROM lahan")->fetchColumn() ?? 0;
        } catch (Exception $e) {
            try {
                return $this->pdo->query("SELECT SUM(berat) FROM panen")->fetchColumn() ?? 0;
            } catch (Exception $ex) { 
                return 0; 
            }
        }
    }

    public function getTrenProduksi() {
        try {
            return $this->pdo->query("SELECT tanggal_panen, SUM(hasil_panen) as total_harian FROM lahan GROUP BY tanggal_panen ORDER BY tanggal_panen ASC LIMIT 7")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            try {
                return $this->pdo->query("SELECT tanggal, SUM(berat) as total_harian FROM panen GROUP BY tanggal ORDER BY tanggal ASC LIMIT 7")->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $ex) { 
                return []; 
            }
        }
    }

    public function updateProfilAdmin($id, $nama, $password = '') {
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare("UPDATE users SET nama_lengkap = :nama, password = :password WHERE id = :id");
            return $stmt->execute([':nama' => $nama, ':password' => $password_hash, ':id' => $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET nama_lengkap = :nama WHERE id = :id");
            return $stmt->execute([':nama' => $nama, ':id' => $id]);
        }
    }

    // --- QUERY JADWAL PERAWATAN ---
    public function getJadwalGlobal() {
        try {
            return $this->pdo->query("SELECT jadwal.*, users.nama_lengkap FROM jadwal JOIN users ON jadwal.user_id = users.id ORDER BY jadwal.id DESC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) { 
            return []; 
        }
    }

    // --- QUERY KELOLA PENGGUNA ---
    public function getAllUsers() {
        return $this->pdo->query("SELECT id, nama_lengkap, username, role FROM users ORDER BY role ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUser($id, $nama, $username, $role) {
        $stmt = $this->pdo->prepare("UPDATE users SET nama_lengkap = :nama, username = :username, role = :role WHERE id = :id");
        return $stmt->execute([':nama' => $nama, ':username' => $username, ':role' => $role, ':id' => $id]);
    }

    public function deleteUser($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getUsernameById($id) {
        $stmt = $this->pdo->prepare("SELECT username FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // --- QUERY MATERI EDUKASI ---
    public function insertMateri($kategori, $judul, $isi) {
        $stmt = $this->pdo->prepare("INSERT INTO materi (kategori, judul, isi) VALUES (:kategori, :judul, :isi)");
        return $stmt->execute([':kategori' => $kategori, ':judul' => $judul, ':isi' => $isi]);
    }

    public function deleteMateri($id) {
        $stmt = $this->pdo->prepare("DELETE FROM materi WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getAllMateri() {
        try {
            return $this->pdo->query("SELECT * FROM materi ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) { 
            return []; 
        }
    }

    // --- QUERY INFRASTRUKTUR DATA & KEAMANAN ---
    public function getCounts() {
        $count_user = $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $count_materi = $this->pdo->query("SELECT COUNT(*) FROM materi")->fetchColumn();
        try {
            $count_lahan = $this->pdo->query("SELECT COUNT(*) FROM lahan")->fetchColumn();
        } catch(Exception $ex) {
            $count_lahan = $this->pdo->query("SELECT COUNT(*) FROM panen")->fetchColumn();
        }
        return [
            'users' => $count_user, 
            'materi' => $count_materi, 
            'lahan' => $count_lahan
        ];
    }
}