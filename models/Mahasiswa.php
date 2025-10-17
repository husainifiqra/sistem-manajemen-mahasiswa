<?php
class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    public $id;
    public $nama;
    public $jurusan_id;
    public $umur;
    public $created_at;
    public $updated_at;
    public $deleted_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT m.*, j.nama as nama_jurusan 
                  FROM " . $this->table_name . " m 
                  LEFT JOIN jurusan j ON m.jurusan_id = j.id 
                  WHERE m.deleted_at IS NULL 
                  ORDER BY m.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nama=:nama, jurusan_id=:jurusan_id, umur=:umur, created_at=:created_at";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->jurusan_id = htmlspecialchars(strip_tags($this->jurusan_id));
        $this->umur = htmlspecialchars(strip_tags($this->umur));
        $this->created_at = date('Y-m-d H:i:s');
        
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jurusan_id", $this->jurusan_id);
        $stmt->bindParam(":umur", $this->umur);
        $stmt->bindParam(":created_at", $this->created_at);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? AND deleted_at IS NULL LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama=:nama, jurusan_id=:jurusan_id, umur=:umur, updated_at=:updated_at 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->jurusan_id = htmlspecialchars(strip_tags($this->jurusan_id));
        $this->umur = htmlspecialchars(strip_tags($this->umur));
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->updated_at = date('Y-m-d H:i:s');
        
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':jurusan_id', $this->jurusan_id);
        $stmt->bindParam(':umur', $this->umur);
        $stmt->bindParam(':updated_at', $this->updated_at);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "UPDATE " . $this->table_name . " SET deleted_at = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->deleted_at = date('Y-m-d H:i:s');
        $stmt->bindParam(1, $this->deleted_at);
        $stmt->bindParam(2, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
