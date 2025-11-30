<?php
namespace Models;

use Config\Database;
use Interfaces\IRepository;
use Exceptions\DataNotFoundException;
use PDO;

class Pelanggan implements IRepository {
    private $id;
    private $nama;
    private $noHp;
    private $alamat;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getNoHp() { return $this->noHp; }
    public function getAlamat() { return $this->alamat; }

    public function setId($id) { $this->id = $id; }
    public function setNama($nama) { $this->nama = $nama; }
    public function setNoHp($noHp) { $this->noHp = $noHp; }
    public function setAlamat($alamat) { $this->alamat = $alamat; }

    public function findById($id) {
        $query = "SELECT * FROM pelanggan WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        if (!$row) {
            throw new DataNotFoundException("Pelanggan dengan ID $id tidak ditemukan");
        }

        $this->id = $row['id'];
        $this->nama = $row['nama'];
        $this->noHp = $row['no_hp'];
        $this->alamat = $row['alamat'];

        return $this;
    }

    public function findAll() {
        $query = "SELECT * FROM pelanggan ORDER BY nama ASC";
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

    private function insert($data) {
        $query = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (:nama, :no_hp, :alamat)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nama', $data['nama']);
        $stmt->bindParam(':no_hp', $data['no_hp']);
        $stmt->bindParam(':alamat', $data['alamat']);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    private function update($data) {
        $query = "UPDATE pelanggan SET nama = :nama, no_hp = :no_hp, alamat = :alamat WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
        $stmt->bindParam(':nama', $data['nama']);
        $stmt->bindParam(':no_hp', $data['no_hp']);
        $stmt->bindParam(':alamat', $data['alamat']);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM pelanggan WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
