<?php
class Restoran {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM restoran");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM restoran WHERE id=$id");
    }

    public function create($nama, $lokasi) {
        return $this->conn->query("INSERT INTO restoran (nama, lokasi) VALUES ('$nama', '$lokasi')");
    }

    public function update($id, $nama, $lokasi) {
        return $this->conn->query("UPDATE restoran SET nama='$nama', lokasi='$lokasi' WHERE id=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM restoran WHERE id=$id");
    }
}
?>