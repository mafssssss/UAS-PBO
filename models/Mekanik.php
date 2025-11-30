<?php
namespace Models;

use Config\Database;
use PDO;

class Mekanik {
    private $id;
    private $nama;
    private $spesialisasi;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getSpesialisasi() { return $this->spesialisasi; }

    public function setId($id) { $this->id = $id; }
    public function setNama($nama) { $this->nama = $nama; }
    public function setSpesialisasi($spesialisasi) { $this->spesialisasi = $spesialisasi; }

    public function findAll() {
        $query = "SELECT * FROM mekanik ORDER BY nama ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $query = "SELECT * FROM mekanik WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function assignKeOrder($orderId) {
        return "Mekanik {$this->nama} ditugaskan ke order ID: {$orderId}";
    }

    public function getJadwal() {
        $query = "SELECT * FROM order_service WHERE mekanik_id = :mekanik_id AND status != 'selesai' ORDER BY tanggal ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':mekanik_id', $this->id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
