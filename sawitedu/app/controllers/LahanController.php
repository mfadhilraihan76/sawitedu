<?php
class LahanController extends Controller {
    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?url=auth/login"); exit; }
        
        $model = $this->model('LahanModel');
        $user_id = $_SESSION['user_id'];
        $sukses = ''; $error = '';
        $data_edit = ['id' => '', 'tanggal' => '', 'blok' => '', 'berat' => ''];

        if (isset($_POST['simpan_panen'])) {
            $model->simpan($user_id, $_POST['id_panen'], $_POST['tanggal'], $_POST['blok'], $_POST['berat']);
            $sukses = "Data produksi berhasil disimpan!";
        }

        if (isset($_GET['hapus'])) {
            $model->hapus($_GET['hapus'], $user_id);
            header("Location: index.php?url=lahan/index"); exit;
        }

        if (isset($_GET['edit'])) {
            $data_edit = $model->getById($_GET['edit'], $user_id);
        }

        $data = [
            'riwayat_panen' => $model->getRiwayat($user_id) ?? [],
            'edit' => $data_edit,
            'sukses' => $sukses,
            'error' => $error
        ];
        $this->view('petani/catat_lahan', $data);
    }
}