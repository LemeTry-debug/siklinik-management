<?php
require_once __DIR__ . '/../config/Database.php';

class Antrean {
    private $conn;
    private $table = "antrean";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getKuotaDokter($id_dokter) {
        $query = "SELECT kuota_harian FROM dokter WHERE id_dokter = :id_dokter LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_dokter', $id_dokter, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int) $row['kuota_harian'] : 0;
    }

    public function countAntreanByDate($id_dokter, $tanggal_antrean) {
        $query = "SELECT COUNT(*) AS total FROM " . $this->table . "
                  WHERE id_dokter = :id_dokter
                    AND tanggal_antrean = :tanggal_antrean
                    AND status != 'Batal'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_dokter', $id_dokter, PDO::PARAM_INT);
        $stmt->bindParam(':tanggal_antrean', $tanggal_antrean);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($row['total'] ?? 0);
    }

    public function createAntrean($id_pasien, $id_dokter, $tanggal_antrean, $nomor_antrean) {
        $jam_daftar = date('H:i:s');
        $query = "INSERT INTO " . $this->table . "
                  (id_pasien, id_dokter, tanggal_antrean, nomor_antrean, jam_daftar, status)
                  VALUES (:id_pasien, :id_dokter, :tanggal_antrean, :nomor_antrean, :jam_daftar, 'Menunggu')";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id_pasien', $id_pasien, PDO::PARAM_INT);
        $stmt->bindParam(':id_dokter', $id_dokter, PDO::PARAM_INT);
        $stmt->bindParam(':tanggal_antrean', $tanggal_antrean);
        $stmt->bindParam(':nomor_antrean', $nomor_antrean, PDO::PARAM_INT);
        $stmt->bindParam(':jam_daftar', $jam_daftar);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function getDetailAntrean($id_antrean) {
        $query = "SELECT a.id_antrean, a.nomor_antrean, a.tanggal_antrean, a.status,
                         p.nama_pasien, d.nama_dokter, d.spesialisasi
                  FROM " . $this->table . " a
                  JOIN pasien p ON p.id_pasien = a.id_pasien
                  JOIN dokter d ON d.id_dokter = a.id_dokter
                  WHERE a.id_antrean = :id_antrean LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_antrean', $id_antrean, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>