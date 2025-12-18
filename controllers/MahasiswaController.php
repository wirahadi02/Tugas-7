<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Mahasiswa.php';

class MahasiswaController {
    private $db;
    private $mahasiswa;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->mahasiswa = new Mahasiswa($this->db);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
            $nama = htmlspecialchars(strip_tags($_POST['nama']));
            $nim = htmlspecialchars(strip_tags($_POST['nim']));
            $jurusan = htmlspecialchars(strip_tags($_POST['jurusan']));

            if ($this->mahasiswa->create($nama, $nim, $jurusan)) {
                header("Location: index.php?message=Data berhasil ditambahkan");
                exit();
            } else {
                header("Location: index.php?error=Gagal menambahkan data");
                exit();
            }
        }
    }

    public function read() {
        return $this->mahasiswa->read();
    }

    public function readOne($id) {
        return $this->mahasiswa->readOne($id);
    }
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
            $id = htmlspecialchars(strip_tags($_POST['id']));
            $nama = htmlspecialchars(strip_tags($_POST['nama']));
            $nim = htmlspecialchars(strip_tags($_POST['nim']));
            $jurusan = htmlspecialchars(strip_tags($_POST['jurusan']));

            if ($this->mahasiswa->update($id, $nama, $nim, $jurusan)) {
                header("Location: index.php?message=Data berhasil diupdate");
                exit();
            } else {
                header("Location: index.php?error=Gagal mengupdate data");
                exit();
            }
        }
    }
    public function delete() {
        if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
            $id = htmlspecialchars(strip_tags($_GET['id']));

            if ($this->mahasiswa->delete($id)) {
                header("Location: index.php?message=Data berhasil dihapus");
                exit();
            } else {
                header("Location: index.php?error=Gagal menghapus data");
                exit();
            }
        }
    }
}
?>