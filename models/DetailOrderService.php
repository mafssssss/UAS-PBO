<?php
namespace Models;

class DetailOrderService {
    private $id;
    private $orderId;
    private $layananId;
    private $sparepartId;
    private $qty;
    private $hargaSatuan;
    private $subtotal;

    public function getId() { return $this->id; }
    public function getOrderId() { return $this->orderId; }
    public function getLayananId() { return $this->layananId; }
    public function getSparepartId() { return $this->sparepartId; }
    public function getQty() { return $this->qty; }
    public function getHargaSatuan() { return $this->hargaSatuan; }
    public function getSubtotal() { return $this->subtotal; }

    public function setId($id) { $this->id = $id; }
    public function setOrderId($orderId) { $this->orderId = $orderId; }
    public function setLayananId($layananId) { $this->layananId = $layananId; }
    public function setSparepartId($sparepartId) { $this->sparepartId = $sparepartId; }
    public function setQty($qty) { $this->qty = $qty; }
    public function setHargaSatuan($hargaSatuan) { $this->hargaSatuan = $hargaSatuan; }

    public function hitungSubtotal() {
        $this->subtotal = $this->qty * $this->hargaSatuan;
        return $this->subtotal;
    }
}
