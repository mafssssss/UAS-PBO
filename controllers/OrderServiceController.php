<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/OrderService.php';
require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../models/Mobil.php';
require_once __DIR__ . '/../models/Mekanik.php';
require_once __DIR__ . '/../models/LayananService.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../exceptions/ValidationException.php';

use Models\OrderService;
use Models\Pelanggan;
use Models\Mobil;
use Models\Mekanik;
use Models\LayananService;
use Helpers\Validator;
use Exceptions\ValidationException;

class OrderServiceController {

    public function index() {
        $order = new OrderService();
        $data = $order->findAll();
        require_once __DIR__ . '/../views/order/index.php';
    }

    public function create() {
        $pelanggan = new Pelanggan();
        $dataPelanggan = $pelanggan->findAll();

        $kendaraan = new Mobil();
        $dataKendaraan = $kendaraan->findAll();

        $mekanik = new Mekanik();
        $dataMekanik = $mekanik->findAll();

        $layanan = new LayananService();
        $dataLayanan = $layanan->findAll();

        require_once __DIR__ . '/../views/order/create.php';
    }

    public function store() {
        try {
            $data = [
                'pelanggan_id' => $_POST['pelanggan_id'] ?? '',
                'kendaraan_id' => $_POST['kendaraan_id'] ?? '',
                'mekanik_id' => $_POST['mekanik_id'] ?? ''
            ];
            Validator::validateOrder($data);

            $order = new OrderService();
            $order->setPelangganId($data['pelanggan_id']);
            $order->setKendaraanId($data['kendaraan_id']);
            $order->setMekanikId($data['mekanik_id']);
            $order->setTanggal(date('Y-m-d H:i:s'));
            $order->setStatus('menunggu');

            $total = 0;
            if (isset($_POST['layanan_id']) && is_array($_POST['layanan_id'])) {
                foreach ($_POST['layanan_id'] as $idx => $layananId) {
                    if (!empty($layananId)) {
                        $qty = $_POST['qty'][$idx] ?? 1;
                        $harga = $_POST['harga'][$idx] ?? 0;
                        $subtotal = $qty * $harga;

                        $order->tambahDetail([
                            'layanan_id' => $layananId,
                            'sparepart_id' => null,
                            'qty' => $qty,
                            'harga_satuan' => $harga,
                            'subtotal' => $subtotal
                        ]);
                        $total += $subtotal;
                    }
                }
            }

            $order->setTotalBiaya($total);
            $orderId = $order->simpan();

            if ($orderId) {
                header('Location: index.php?controller=order&action=index&success=1');
                exit;
            }
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $pelanggan = new Pelanggan();
            $dataPelanggan = $pelanggan->findAll();
            $kendaraan = new Mobil();
            $dataKendaraan = $kendaraan->findAll();
            $mekanik = new Mekanik();
            $dataMekanik = $mekanik->findAll();
            $layanan = new LayananService();
            $dataLayanan = $layanan->findAll();
            require_once __DIR__ . '/../views/order/create.php';
        }
    }
}
