<?php
namespace Models;

use Config\Database;
use PDO;

class Pembayaran {
    private $id;
    private $orderId;
    private $metode;
    private $jumlahBayar;
    private $tanggalBayar;
    private $status;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getId() { return $this->id; }
    public function getOrderId() { return $this->orderId; }
    public function getMetode() { return $this->metode; }
    public function getJumlahBayar() { return $this->jumlahBayar; }
    public function getTanggalBayar() { return $this->tanggalBayar; }
    public function getStatus() { return $this->status; }

    public function setId($id) { $this->id = $id; }
    public function setOrderId($orderId) { $this->orderId = $orderId; }
    public function setMetode($metode) { $this->metode = $metode; }
    public function setJumlahBayar($jumlahBayar) { $this->jumlahBayar = $jumlahBayar; }
    public function setTanggalBayar($tanggalBayar) { $this->tanggalBayar = $tanggalBayar; }
    public function setStatus($status) { $this->status = $status; }

    public function prosesPembayaran($orderData) {
        $query = "INSERT INTO pembayaran (order_id, metode, jumlah_bayar, tanggal_bayar, status) 
                  VALUES (:order_id, :metode, :jumlah_bayar, :tanggal_bayar, :status)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':order_id', $orderData['order_id'], PDO::PARAM_INT);
        $stmt->bindParam(':metode', $orderData['metode']);
        $stmt->bindParam(':jumlah_bayar', $orderData['jumlah_bayar']);
        $stmt->bindParam(':tanggal_bayar', $orderData['tanggal_bayar']);
        $stmt->bindParam(':status', $orderData['status']);

        if ($stmt->execute()) {
            $updateOrder = "UPDATE order_service SET status = 'selesai' WHERE id = :order_id";
            $stmtUpdate = $this->db->prepare($updateOrder);
            $stmtUpdate->bindParam(':order_id', $orderData['order_id'], PDO::PARAM_INT);
            $stmtUpdate->execute();

            return true;
        }
        return false;
    }

    public function cetakStruk($orderId) {
        return "Struk pembayaran untuk Order ID: {$orderId} berhasil dicetak";
    }
}
