<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Mahasiswa.php';
require_once __DIR__ . '/../models/Jurusan.php';

class MahasiswaController {
    private $mahasiswa;
    private $jurusan;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->mahasiswa = new Mahasiswa($db);
        $this->jurusan = new Jurusan($db);
    }

    public function index() {
        $result = $this->mahasiswa->read();
        $jurusan = $this->jurusan->readAll();
        include '../views/mahasiswa/index.php';
    }

    public function create() {
        $jurusan = $this->jurusan->readAll();
        include '../views/mahasiswa/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->mahasiswa->nama = $_POST['nama'];
            $this->mahasiswa->jurusan_id = $_POST['jurusan_id'];
            $this->mahasiswa->umur = $_POST['umur'];

            if ($this->mahasiswa->create()) {
                $_SESSION['success'] = "Data mahasiswa berhasil ditambahkan";
                header("Location: index.php?page=mahasiswa");
                exit();
            } else {
                $_SESSION['error'] = "Gagal menambahkan data mahasiswa";
                header("Location: index.php?page=mahasiswa&action=create");
                exit();
            }
        }
    }

    public function edit($id) {
        $this->mahasiswa->id = $id;
        $data = $this->mahasiswa->readOne();
        $jurusan = $this->jurusan->readAll();
        include '../views/mahasiswa/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->mahasiswa->id = $id;
            $this->mahasiswa->nama = $_POST['nama'];
            $this->mahasiswa->jurusan_id = $_POST['jurusan_id'];
            $this->mahasiswa->umur = $_POST['umur'];

            if ($this->mahasiswa->update()) {
                $_SESSION['success'] = "Data mahasiswa berhasil diupdate";
                header("Location: index.php?page=mahasiswa");
                exit();
            } else {
                $_SESSION['error'] = "Gagal mengupdate data mahasiswa";
                header("Location: index.php?page=mahasiswa&action=edit&id=" . $id);
                exit();
            }
        }
    }

    public function delete($id) {
        $this->mahasiswa->id = $id;
        if ($this->mahasiswa->delete()) {
            $_SESSION['success'] = "Data mahasiswa berhasil dihapus";
        } else {
            $_SESSION['error'] = "Gagal menghapus data mahasiswa";
        }
        header("Location: index.php?page=mahasiswa");
        exit();
    }
}
?>
