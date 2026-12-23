<?php
require_once __DIR__ . '/../models/Dokter.php';

class DokterController {
    
    // Menampilkan daftar dokter dan sisa kuota (REQ-02)
    public function index() {
        $dokterModel = new Dokter();
        $tanggalHariIni = date('Y-m-d');
        $listDokter = $dokterModel->getAllDokterWithKuota($tanggalHariIni);

        // Panggil View untuk merender data ke HTML
        require_once __DIR__ . '/../views/dokter/index.php';
    }
}
?>