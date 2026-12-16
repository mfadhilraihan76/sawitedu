<?php
class JadwalController extends Controller {
    public function store() {
        session_start();
        $jadwalM = $this->model('JadwalModel');
        $data = [
            'user_id' => $_SESSION['user_id'],
            'tanggal_pelaksanaan' => $_POST['tanggal_pelaksanaan'],
            'kategori' => $_POST['kategori'],
            'nama_kegiatan' => $_POST['nama_kegiatan'],
            'deskripsi' => $_POST['deskripsi']
        ];
        $jadwalM->insertJadwal($data);
        header('Location: ../' . $_SESSION['role'] . '/jadwal');
    }

    public function delete($id) {
        session_start();
        $jadwalM = $this->model('JadwalModel');
        $jadwalM->deleteJadwal($id);
        header('Location: ../../' . $_SESSION['role'] . '/jadwal');
    }
}