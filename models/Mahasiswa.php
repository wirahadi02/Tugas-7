<?php
class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    public $id;
    public $nama;
    public $nim;
    public $jurusan;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nama, $nim, $jurusan) {
        $sql = "INSERT INTO " . $this->table_name . " (nama, nim, jurusan) VALUES (?, ?, ?)";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$nama, $nim, $jurusan]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function read() {
        $sql = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }
    public function readOne($id) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    public function update($id, $nama, $nim, $jurusan) {
        $sql = "UPDATE " . $this->table_name . " SET nama=?, nim=?, jurusan=? WHERE id=?";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$nama, $nim, $jurusan, $id]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function delete($id) {
        $sql = "DELETE FROM " . $this->table_name . " WHERE id=?";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>