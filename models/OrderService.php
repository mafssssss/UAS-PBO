<?php
namespace Models;

use Config\Database;
use Exceptions\DataNotFoundException;
use PDO;

class OrderService {
    private $id;
    private $pelangganId;
    private $kendaraanId;
    private $mekanikId;
    private $tanggal;
    private $status;
    private $totalBiaya;
    private $db;
    private $details = [];

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getId() { return $this->id; }
    public function getPelangganId() { return $this->pelangganId; }
    public function getKendaraanId() { return $this->kendaraanId; }
    public function getMekanikId() { return $this->mekanikId; }
    public function getTanggal() { return $this->tanggal; }
    public function getStatus() { return $this->status; }
    public function getTotalBiaya() { return $this->totalBiaya; }

    public function setId($id) { $this->id = $id; }
    public function setPelangganId($pelangganId) { $this->pelangganId = $pelangganId; }
    public function setKendaraanId($kendaraanId) { $this->kendaraanId = $kendaraanId; }
    public function setMekanikId($mekanikId) { $this->mekanikId = $mekanikId; }
    public function setTanggal($tanggal) { $this->tanggal = $tanggal; }
    public function setStatus($status) { $this->status = $status; }
    public function setTotalBiaya($totalBiaya) { $this->totalBiaya = $totalBiaya; }

    public function tambahDetail($detail) {
        $this->details[] = $detail;
    }

    public function hitungTotalBiaya() {
        $total = 0;
        foreach ($this->details as $detail) {
            $total += $detail['subtotal'];
        }
        $this->totalBiaya = $total;
        return $total;
    }

    public function simpan() {
        try {
            $this->db->beginTransaction();

            $query = "INSERT INTO order_service (pelanggan_id, kendaraan_id, mekanik_id, tanggal, status, total_biaya) 
                      VALUES (:pelanggan_id, :kendaraan_id, :mekanik_id, :tanggal, :status, :total_biaya)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':pelanggan_id', $this->pelangganId, PDO::PARAM_INT);
            $stmt->bindParam(':kendaraan_id', $this->kendaraanId, PDO::PARAM_INT);
            $stmt->bindParam(':mekanik_id', $this->mekanikId, PDO::PARAM_INT);
            $stmt->bindParam(':tanggal', $this->tanggal);
            $stmt->bindParam(':status', $this->status);
            $stmt->bindParam(':total_biaya', $this->totalBiaya);
            $stmt->execute();

            $orderId = $this->db->lastInsertId();

            foreach ($this->details as $detail) {
                $queryDetail = "INSERT INTO detail_order_service (order_id, layanan_id, sparepart_id, qty, harga_satuan, subtotal) 
                               VALUES (:order_id, :layanan_id, :sparepart_id, :qty, :harga_satuan, :subtotal)";
                $stmtDetail = $this->db->prepare($queryDetail);
                $stmtDetail->bindParam(':order_id', $orderId, PDO::PARAM_INT);
                $stmtDetail->bindParam(':layanan_id', $detail['layanan_id'], PDO::PARAM_INT);
                $stmtDetail->bindParam(':sparepart_id', $detail['sparepart_id']);
                $stmtDetail->bindParam(':qty', $detail['qty'], PDO::PARAM_INT);
                $stmtDetail->bindParam(':harga_satuan', $detail['harga_satuan']);
                $stmtDetail->bindParam(':subtotal', $detail['subtotal']);
                $stmtDetail->execute();
            }

            $this->db->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function loadById($id) {
        $query = "SELECT o.*, p.nama as nama_pelanggan, k.nomor_polisi, m.nama as nama_mekanik 
                  FROM order_service o 
                  LEFT JOIN pelanggan p ON o.pelanggan_id = p.id 
                  LEFT JOIN kendaraan k ON o.kendaraan_id = k.id 
                  LEFT JOIN mekanik m ON o.mekanik_id = m.id 
                  WHERE o.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        if (!$row) {
            throw new DataNotFoundException("Order dengan ID $id tidak ditemukan");
        }

        $this->id = $row['id'];
        $this->pelangganId = $row['pelanggan_id'];
        $this->kendaraanId = $row['kendaraan_id'];
        $this->mekanikId = $row['mekanik_id'];
        $this->tanggal = $row['tanggal'];
        $this->status = $row['status'];
        $this->totalBiaya = $row['total_biaya'];

        return $row;
    }

    public function findAll() {
        $query = "SELECT o.*, p.nama as nama_pelanggan, k.nomor_polisi, m.nama as nama_mekanik 
                  FROM order_service o 
                  LEFT JOIN pelanggan p ON o.pelanggan_id = p.id 
                  LEFT JOIN kendaraan k ON o.kendaraan_id = k.id 
                  LEFT JOIN mekanik m ON o.mekanik_id = m.id 
                  ORDER BY o.tanggal DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
