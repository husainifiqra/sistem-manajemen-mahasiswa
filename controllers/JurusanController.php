<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Jurusan.php';

class JurusanController {
    private $jurusan;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->jurusan = new Jurusan($db);
    }

    public function index() {
        $result = $this->jurusan->read();
        include '../views/jurusan/index.php';
    }

    public function create() {
        include '../views/jurusan/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->jurusan->nama = $_POST['nama'];

            if ($this->jurusan->create()) {
                $_SESSION['success'] = "Data jurusan berhasil ditambahkan";
                header("Location: index.php?page=jurusan");
                exit();
            } else {
                $_SESSION['error'] = "Gagal menambahkan data jurusan";
                header("Location: index.php?page=jurusan&action=create");
                exit();
            }
        }
    }

    public function edit($id) {
        $this->jurusan->id = $id;
        $data = $this->jurusan->readOne();
        include '../views/jurusan/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->jurusan->id = $id;
            $this->jurusan->nama = $_POST['nama'];

            if ($this->jurusan->update()) {
                $_SESSION['success'] = "Data jurusan berhasil diupdate";
                header("Location: index.php?page=jurusan");
                exit();
            } else {
                $_SESSION['error'] = "Gagal mengupdate data jurusan";
                header("Location: index.php?page=jurusan&action=edit&id=" . $id);
                exit();
            }
        }
    }

    public function delete($id) {
        $this->jurusan->id = $id;
        if ($this->jurusan->delete()) {
            $_SESSION['success'] = "Data jurusan berhasil dihapus";
        } else {
            $_SESSION['error'] = "Gagal menghapus data jurusan";
        }
        header("Location: index.php?page=jurusan");
        exit();
    }
}
?>
