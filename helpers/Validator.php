<?php
namespace Helpers;

use Exceptions\ValidationException;

class Validator {
    public static function validatePelanggan($data) {
        $errors = [];

        if (empty($data['nama'])) {
            $errors['nama'] = 'Nama pelanggan wajib diisi';
        }

        if (empty($data['no_hp'])) {
            $errors['no_hp'] = 'Nomor HP wajib diisi';
        } elseif (!preg_match('/^[0-9]{10,13}$/', $data['no_hp'])) {
            $errors['no_hp'] = 'Nomor HP tidak valid (10-13 digit)';
        }

        if (empty($data['alamat'])) {
            $errors['alamat'] = 'Alamat wajib diisi';
        }

        if (!empty($errors)) {
            throw new ValidationException('Validasi pelanggan gagal', $errors);
        }

        return true;
    }

    public static function validateKendaraan($data) {
        $errors = [];

        if (empty($data['pelanggan_id'])) {
            $errors['pelanggan_id'] = 'Pelanggan wajib dipilih';
        }

        if (empty($data['nomor_polisi'])) {
            $errors['nomor_polisi'] = 'Nomor polisi wajib diisi';
        }

        if (empty($data['merk'])) {
            $errors['merk'] = 'Merk kendaraan wajib diisi';
        }

        if (empty($data['model'])) {
            $errors['model'] = 'Model kendaraan wajib diisi';
        }

        if (empty($data['tahun']) || !is_numeric($data['tahun'])) {
            $errors['tahun'] = 'Tahun kendaraan wajib diisi dengan angka';
        }

        if (empty($data['jenis']) || !in_array($data['jenis'], ['mobil', 'motor'])) {
            $errors['jenis'] = 'Jenis kendaraan harus mobil atau motor';
        }

        if (!empty($errors)) {
            throw new ValidationException('Validasi kendaraan gagal', $errors);
        }

        return true;
    }

    public static function validateOrder($data) {
        $errors = [];

        if (empty($data['pelanggan_id'])) {
            $errors['pelanggan_id'] = 'Pelanggan wajib dipilih';
        }

        if (empty($data['kendaraan_id'])) {
            $errors['kendaraan_id'] = 'Kendaraan wajib dipilih';
        }

        if (empty($data['mekanik_id'])) {
            $errors['mekanik_id'] = 'Mekanik wajib dipilih';
        }

        if (!empty($errors)) {
            throw new ValidationException('Validasi order gagal', $errors);
        }

        return true;
    }
}
