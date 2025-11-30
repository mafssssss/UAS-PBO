<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../exceptions/DataNotFoundException.php';
require_once __DIR__ . '/../exceptions/ValidationException.php';

use Models\Pelanggan;
use Helpers\Validator;
use Exceptions\DataNotFoundException;
use Exceptions\ValidationException;

class PelangganController {

    public function index() {
        $pelanggan = new Pelanggan();
        $data = $pelanggan->findAll();
        require_once __DIR__ . '/../views/pelanggan/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/pelanggan/create.php';
    }

    public function store() {
        try {
            $data = [
                'nama' => $_POST['nama'] ?? '',
                'no_hp' => $_POST['no_hp'] ?? '',
                'alamat' => $_POST['alamat'] ?? ''
            ];
            Validator::validatePelanggan($data);
            $pelanggan = new Pelanggan();
            $id = $pelanggan->save($data);
            if ($id) {
                header('Location: index.php?controller=pelanggan&action=index&success=1');
                exit;
            }
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            require_once __DIR__ . '/../views/pelanggan/create.php';
        }
    }

    public function edit($id) {
        try {
            $pelanggan = new Pelanggan();
            $pelanggan->findById($id);
            $data = [
                'id' => $pelanggan->getId(),
                'nama' => $pelanggan->getNama(),
                'no_hp' => $pelanggan->getNoHp(),
                'alamat' => $pelanggan->getAlamat()
            ];
            require_once __DIR__ . '/../views/pelanggan/edit.php';
        } catch (DataNotFoundException $e) {
            header('Location: index.php?controller=pelanggan&action=index&error=not_found');
            exit;
        }
    }

    public function update() {
        try {
            $data = [
                'id' => $_POST['id'] ?? '',
                'nama' => $_POST['nama'] ?? '',
                'no_hp' => $_POST['no_hp'] ?? '',
                'alamat' => $_POST['alamat'] ?? ''
            ];
            Validator::validatePelanggan($data);
            $pelanggan = new Pelanggan();
            if ($pelanggan->save($data)) {
                header('Location: index.php?controller=pelanggan&action=index&success=2');
                exit;
            }
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            require_once __DIR__ . '/../views/pelanggan/edit.php';
        }
    }

    public function delete($id) {
        try {
            $pelanggan = new Pelanggan();
            $pelanggan->findById($id);
            if ($pelanggan->delete($id)) {
                header('Location: index.php?controller=pelanggan&action=index&success=3');
            }
        } catch (DataNotFoundException $e) {
            header('Location: index.php?controller=pelanggan&action=index&error=not_found');
        }
        exit;
    }
}
