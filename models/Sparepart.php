<?php
namespace Models;

use Config\Database;
use PDO;

class Sparepart {
    private $id;
    private $nama;
    private $stok;
    private $harga;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getStok() { return $this->stok; }
    public function getHarga() { return $this->harga; }

    public function setId($id) { $this->id = $id; }
    public function setNama($nama) { $this->nama = $nama; }
    public function setStok($stok) { $this->stok = $stok; }
    public function setHarga($harga) { $this->harga = $harga; }

    public function findAll() {
        $query = "SELECT * FROM sparepart ORDER BY nama ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $query = "SELECT * FROM sparepart WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        if ($row) {
            $this->id = $row['id'];
            $this->nama = $row['nama'];
            $this->stok = $row['stok'];
            $this->harga = $row['harga'];
        }
        return $row;
    }

    public function kurangiStok($qty) {
        if ($this->isStokCukup($qty)) {
            $newStok = $this->stok - $qty;
            $query = "UPDATE sparepart SET stok = :stok WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':stok', $newStok, PDO::PARAM_INT);
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            return $stmt->execute();
        }
        return false;
    }

    public function tambahStok($qty) {
        $newStok = $this->stok + $qty;
        $query = "UPDATE sparepart SET stok = :stok WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':stok', $newStok, PDO::PARAM_INT);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function isStokCukup($qty) {
        return $this->stok >= $qty;
    }
}
