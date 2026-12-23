<?php
require_once __DIR__ . '/../config/Database.php';

class Dokter {
    private $conn;
    private $table = "dokter";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Mengambil semua data dokter untuk ditampilkan di View
    public function getAllDokter() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil semua data dokter dan menghitung sisa kuota real-time per tanggal
    public function getAllDokterWithKuota($tanggal) {
        $query = "SELECT d.*, 
                         (d.kuota_harian - COALESCE((SELECT COUNT(*)
                                                    FROM antrean a
                                                    WHERE a.id_dokter = d.id_dokter
                                                      AND a.tanggal_antrean = :tanggal
                                                      AND a.status != 'Batal'), 0)) AS sisa_kuota
                  FROM " . $this->table . " d";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tanggal', $tanggal);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menambahkan data dokter baru (REQ-01)
    public function insertDokter($nama, $spesialisasi, $nomor_hp, $jadwal, $kuota_harian) {
        $query = "INSERT INTO " . $this->table . " (nama_dokter, spesialisasi, nomor_hp, jadwal, kuota_harian) VALUES (:nama, :spesialis, :hp, :jadwal, :kuota)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":spesialis", $spesialisasi);
        $stmt->bindParam(":hp", $nomor_hp);
        $stmt->bindParam(":jadwal", $jadwal);
        $stmt->bindParam(":kuota", $kuota_harian);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>