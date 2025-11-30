<?php
namespace Models;

class Motor extends Kendaraan {
    public function __construct() {
        parent::__construct();
        $this->jenis = 'motor';
    }

    public function hitungTarifDasar() {
        return 75000;
    }
}
