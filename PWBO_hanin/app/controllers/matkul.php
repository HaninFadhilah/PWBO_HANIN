<?php
class matkul extends Controller {
    public function index()
    {
        $data['judul'] = 'Daftar Matkul';
        $data['matkul'] = $this->model('Matkul_model')->getAllmatkul();
        $this->view('templates/header', $data);
        $this->view('matkul/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id)
    {
        $data['judul'] = 'Detail Matkul';
        $data['matkul'] = $this->model('Matkul_model')->getmatkulById($id);
        $this->view('templates/header', $data);
        $this->view('matkul/detail', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        // Pastikan data POST dikirim dengan benar
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->model('Matkul_model')->tambahDatamatkul($_POST) > 0) {
                header('Location: ' . BASEURL . '/matkul');
                exit;
            } else {
                echo "Gagal menambah data!";
            }
        } else {
            // Jika tidak lewat POST, tampilkan form tambah
            $data['judul'] = 'Tambah Matkul';
            $this->view('templates/header', $data);
            $this->view('matkul/tambah', $data);
            $this->view('templates/footer');
        }
    }
}
?>
