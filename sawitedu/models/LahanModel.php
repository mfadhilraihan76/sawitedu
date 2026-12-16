<?php
class LahanModel {
    private $pdo;
    public function __construct() {
        $this->pdo = new PDO("mysql:host=localhost;dbname=sawitedu", "root", "");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    public function getRiwayat($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM panen WHERE user_id = ? ORDER BY tanggal DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function simpan($user_id, $id, $tgl, $blok, $berat) {
        if (empty($id)) {
            $stmt = $this->pdo->prepare("INSERT INTO panen (user_id, tanggal, blok, berat) VALUES (?,?,?,?)");
            return $stmt->execute([$user_id, $tgl, $blok, $berat]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE panen SET tanggal=?, blok=?, berat=? WHERE id=? AND user_id=?");
            return $stmt->execute([$tgl, $blok, $berat, $id, $user_id]);
        }
    }
    public function getById($id, $user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM panen WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalPanen($user_id) {
    $stmt = $this->pdo->prepare("SELECT SUM(berat) FROM panen WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn() ?? 0;
    }

    public function getAgendaTerdekat($user_id) {
    //'tanggal_pelaksanaan'
    $stmt = $this->pdo->prepare("SELECT * FROM jadwal WHERE user_id = ? AND tanggal_pelaksanaan >= CURDATE() ORDER BY tanggal_pelaksanaan ASC LIMIT 1");
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getJadwal($user_id) {
    // tabel jadwal
    $stmt = $this->pdo->prepare("SELECT * FROM jadwal WHERE user_id = ? ORDER BY tanggal_pelaksanaan ASC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function simpanJadwal($user_id, $tgl, $kat, $nama, $desk) {
        // jumlah dan urutan kolom dengan tabel
        $stmt = $this->pdo->prepare("INSERT INTO jadwal (user_id, tanggal_pelaksanaan, kategori, nama_kegiatan, deskripsi) VALUES (?,?,?,?,?)");
        $stmt->execute([$user_id, $tgl, $kat, $nama, $desk]);
    }

    public function getAllMateri() {
        // Memakai koneksi pdo yang sudah disamakan di sistem kita
        $stmt = $this->pdo->prepare("SELECT * FROM materi ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
}