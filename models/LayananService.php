<?php
namespace Models;

use Config\Database;
use PDO;

class LayananService {
    private $id;
    private $namaLayanan;
    private $deskripsi;
    private $hargaDasar;
    private $status;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getId() { return $this->id; }
    public function getNamaLayanan() { return $this->namaLayanan; }
    public function getDeskripsi() { return $this->deskripsi; }
    public function getHargaDasar() { return $this->hargaDasar; }
    public function getStatus() { return $this->status; }

    public function setId($id) { $this->id = $id; }
    public function setNamaLayanan($namaLayanan) { $this->namaLayanan = $namaLayanan; }
    public function setDeskripsi($deskripsi) { $this->deskripsi = $deskripsi; }
    public function setHargaDasar($hargaDasar) { $this->hargaDasar = $hargaDasar; }
    public function setStatus($status) { $this->status = $status; }

    public function findAll() {
        $query = "SELECT * FROM layanan_service WHERE status = 'aktif' ORDER BY nama_layanan ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $query = "SELECT * FROM layanan_service WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function hitungBiayaLayanan($qty = 1) {
        return $this->hargaDasar * $qty;
    }

    public function aktifkan() {
        $this->status = 'aktif';
        return "Layanan {$this->namaLayanan} diaktifkan";
    }

    public function nonaktifkan() {
        $this->status = 'nonaktif';
        return "Layanan {$this->namaLayanan} dinonaktifkan";
    }
}
