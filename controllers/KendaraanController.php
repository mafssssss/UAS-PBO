<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Kendaraan.php';
require_once __DIR__ . '/../models/Mobil.php';
require_once __DIR__ . '/../models/Motor.php';
require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../exceptions/DataNotFoundException.php';
require_once __DIR__ . '/../exceptions/ValidationException.php';

use Models\Mobil;
use Models\Motor;
use Models\Pelanggan;
use Helpers\Validator;
use Exceptions\DataNotFoundException;
use Exceptions\ValidationException;

class KendaraanController {

    public function index() {
        $kendaraan = new Mobil();
        $data = $kendaraan->findAll();

        require_once __DIR__ . '/../views/kendaraan/index.php';
    }

    public function create() {
        $pelanggan = new Pelanggan();
        $dataPelanggan = $pelanggan->findAll();

        require_once __DIR__ . '/../views/kendaraan/create.php';
    }

    public function store() {
        try {
            $data = [
                'pelanggan_id' => $_POST['pelanggan_id'] ?? '',
                'nomor_polisi' => $_POST['nomor_polisi'] ?? '',
                'merk' => $_POST['merk'] ?? '',
                'model' => $_POST['model'] ?? '',
                'tahun' => $_POST['tahun'] ?? '',
                'jenis' => $_POST['jenis'] ?? ''
            ];

            Validator::validateKendaraan($data);

            if ($data['jenis'] === 'mobil') {
                $kendaraan = new Mobil();
            } else {
                $kendaraan = new Motor();
            }

            $id = $kendaraan->save($data);

            if ($id) {
                header('Location: index.php?controller=kendaraan&action=index&success=1');
                exit;
            }
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $pelanggan = new Pelanggan();
            $dataPelanggan = $pelanggan->findAll();
            require_once __DIR__ . '/../views/kendaraan/create.php';
        }
    }

    public function edit($id) {
        try {
            $kendaraan = new Mobil();
            $kendaraan->findById($id);

            $data = [
                'id' => $kendaraan->getId(),
                'pelanggan_id' => $kendaraan->getPelangganId(),
                'nomor_polisi' => $kendaraan->getNomorPolisi(),
                'merk' => $kendaraan->getMerk(),
                'model' => $kendaraan->getModel(),
                'tahun' => $kendaraan->getTahun(),
                'jenis' => $kendaraan->getJenis()
            ];

            $pelanggan = new Pelanggan();
            $dataPelanggan = $pelanggan->findAll();

            require_once __DIR__ . '/../views/kendaraan/edit.php';
        } catch (DataNotFoundException $e) {
            header('Location: index.php?controller=kendaraan&action=index&error=not_found');
            exit;
        }
    }

    public function update() {
        try {
            $data = [
                'id' => $_POST['id'] ?? '',
                'pelanggan_id' => $_POST['pelanggan_id'] ?? '',
                'nomor_polisi' => $_POST['nomor_polisi'] ?? '',
                'merk' => $_POST['merk'] ?? '',
                'model' => $_POST['model'] ?? '',
                'tahun' => $_POST['tahun'] ?? '',
                'jenis' => $_POST['jenis'] ?? ''
            ];

            Validator::validateKendaraan($data);

            if ($data['jenis'] === 'mobil') {
                $kendaraan = new Mobil();
            } else {
                $kendaraan = new Motor();
            }

            if ($kendaraan->save($data)) {
                header('Location: index.php?controller=kendaraan&action=index&success=2');
                exit;
            }
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $pelanggan = new Pelanggan();
            $dataPelanggan = $pelanggan->findAll();
            require_once __DIR__ . '/../views/kendaraan/edit.php';
        }
    }

    public function delete($id) {
        try {
            $kendaraan = new Mobil();
            $kendaraan->findById($id);

            if ($kendaraan->delete($id)) {
                header('Location: index.php?controller=kendaraan&action=index&success=3');
            }
        } catch (DataNotFoundException $e) {
            header('Location: index.php?controller=kendaraan&action=index&error=not_found');
        }
        exit;
    }
}
