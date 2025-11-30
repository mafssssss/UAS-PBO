<?php
namespace Models;

class Mobil extends Kendaraan {
    public function __construct() {
        parent::__construct();
        $this->jenis = 'mobil';
    }

    public function hitungTarifDasar() {
        return 150000;
    }
}
