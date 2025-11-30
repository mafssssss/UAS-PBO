<?php
namespace Models;

use Config\Database;
use Interfaces\IRepository;
use Exceptions\DataNotFoundException;
use PDO;

abstract class Kendaraan implements IRepository {
    protected $id;
    protected $pelangganId;
    protected $nomorPolisi;
    protected $merk;
    protected $model;
    protected $tahun;
    protected $jenis;
    protected $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getPelangganId() { return $this->pelangganId; }
    public function getNomorPolisi() { return $this->nomorPolisi; }
    public function getMerk() { return $this->merk; }
    public function getModel() { return $this->model; }
    public function getTahun() { return $this->tahun; }
    public function getJenis() { return $this->jenis; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setPelangganId($pelangganId) { $this->pelangganId = $pelangganId; }
    public function setNomorPolisi($nomorPolisi) { $this->nomorPolisi = $nomorPolisi; }
    public function setMerk($merk) { $this->merk = $merk; }
    public function setModel($model) { $this->model = $model; }
    public function setTahun($tahun) { $this->tahun = $tahun; }

    abstract public function hitungTarifDasar();

    public function getInfoKendaraan() {
        return "{$this->jenis} {$this->merk} {$this->model} ({$this->tahun}) - {$this->nomorPolisi}";
    }

    public function findById($id) {
        $query = "SELECT * FROM kendaraan WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        if (!$row) {
            throw new DataNotFoundException("Kendaraan dengan ID $id tidak ditemukan");
        }

        $this->id = $row['id'];
        $this->pelangganId = $row['pelanggan_id'];
        $this->nomorPolisi = $row['nomor_polisi'];
        $this->merk = $row['merk'];
        $this->model = $row['model'];
        $this->tahun = $row['tahun'];
        $this->jenis = $row['jenis'];

        return $this;
    }

    public function findAll() {
        $query = "SELECT k.*, p.nama as nama_pelanggan 
                  FROM kendaraan k 
                  LEFT JOIN pelanggan p ON k.pelanggan_id = p.id 
                  ORDER BY k.nomor_polisi ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function save($data) {
        if (isset($data['id']) && $data['id']) {
            return $this->update($data);
        } else {
            return $this->insert($data);
        }
    }

    protected function insert($data) {
        $query = "INSERT INTO kendaraan (pelanggan_id, nomor_polisi, merk, model, tahun, jenis) 
                  VALUES (:pelanggan_id, :nomor_polisi, :merk, :model, :tahun, :jenis)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':pelanggan_id', $data['pelanggan_id'], PDO::PARAM_INT);
        $stmt->bindParam(':nomor_polisi', $data['nomor_polisi']);
        $stmt->bindParam(':merk', $data['merk']);
        $stmt->bindParam(':model', $data['model']);
        $stmt->bindParam(':tahun', $data['tahun'], PDO::PARAM_INT);
        $stmt->bindParam(':jenis', $data['jenis']);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    protected function update($data) {
        $query = "UPDATE kendaraan SET pelanggan_id = :pelanggan_id, nomor_polisi = :nomor_polisi, 
                  merk = :merk, model = :model, tahun = :tahun, jenis = :jenis WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
        $stmt->bindParam(':pelanggan_id', $data['pelanggan_id'], PDO::PARAM_INT);
        $stmt->bindParam(':nomor_polisi', $data['nomor_polisi']);
        $stmt->bindParam(':merk', $data['merk']);
        $stmt->bindParam(':model', $data['model']);
        $stmt->bindParam(':tahun', $data['tahun'], PDO::PARAM_INT);
        $stmt->bindParam(':jenis', $data['jenis']);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM kendaraan WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
