<?php
require_once '../config/Database.php';
class JadwalModel extends Database {
    public function getAllJadwal() {
        $stmt = $this->db->query("SELECT * FROM jadwal ORDER BY tanggal_pelaksanaan ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getJadwalByUserId($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM jadwal WHERE user_id = :user_id ORDER BY tanggal_pelaksanaan ASC");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertJadwal($data) {
        $stmt = $this->db->prepare("INSERT INTO jadwal (user_id, tanggal_pelaksanaan, kategori, nama_kegiatan, deskripsi) VALUES (:user_id, :tanggal_pelaksanaan, :kategori, :nama_kegiatan, :deskripsi)");
        return $stmt->execute($data);
    }

    public function deleteJadwal($id) {
        $stmt = $this->db->prepare("DELETE FROM jadwal WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getJadwal($user_id) {
    $stmt = $this->db->prepare("SELECT * FROM jadwal WHERE user_id = :user_id ORDER BY tanggal_pelaksanaan ASC");
    $stmt->execute(['user_id' => $user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateJadwal($data) {
    $stmt = $this->db->prepare("UPDATE jadwal SET tanggal_pelaksanaan = :tanggal_pelaksanaan, kategori = :kategori, nama_kegiatan = :nama_kegiatan, deskripsi = :deskripsi WHERE id = :id AND user_id = :user_id");
    return $stmt->execute($data);
    }
}