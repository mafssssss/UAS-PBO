<?php
namespace Helpers;

use Config\Database;
use Interfaces\IPrintable;
use PDO;

class Laporan implements IPrintable {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function generateLaporanHarian($tanggal) {
        $query = "SELECT o.*, p.nama as nama_pelanggan, k.nomor_polisi, m.nama as nama_mekanik 
                  FROM order_service o 
                  LEFT JOIN pelanggan p ON o.pelanggan_id = p.id 
                  LEFT JOIN kendaraan k ON o.kendaraan_id = k.id 
                  LEFT JOIN mekanik m ON o.mekanik_id = m.id 
                  WHERE DATE(o.tanggal) = :tanggal 
                  ORDER BY o.tanggal DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':tanggal', $tanggal);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function generateLaporanPendapatan($bulan, $tahun) {
        $query = "SELECT DATE(o.tanggal) as tanggal, SUM(o.total_biaya) as total_pendapatan, COUNT(o.id) as jumlah_order 
                  FROM order_service o 
                  WHERE MONTH(o.tanggal) = :bulan AND YEAR(o.tanggal) = :tahun AND o.status = 'selesai' 
                  GROUP BY DATE(o.tanggal) 
                  ORDER BY tanggal ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':bulan', $bulan, PDO::PARAM_INT);
        $stmt->bindParam(':tahun', $tahun, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function print() {
        return "Laporan siap untuk dicetak";
    }
}
