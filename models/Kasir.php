<?php
namespace Models;

class Kasir extends User {
    public function __construct($id = null, $nama = '', $email = '', $password = '') {
        parent::__construct($id, $nama, $email, $password, 'kasir');
    }

    public function hasAccess($feature) {
        $allowedFeatures = ['order', 'pembayaran', 'laporan'];
        return in_array($feature, $allowedFeatures);
    }

    public function buatOrderService() {
        return "Kasir dapat membuat order service";
    }

    public function prosesPembayaran() {
        return "Kasir dapat memproses pembayaran";
    }
}
