<?php
require_once __DIR__ . '/../models/Antrean.php';
require_once __DIR__ . '/../models/Dokter.php';

class AntreanController {

    // Menampilkan form pendaftaran antrean
    public function formBooking() {
        $dokterModel = new Dokter();
        $listDokter = $dokterModel->getAllDokter();
        
        require_once __DIR__ . '/../views/antrean/form_booking.php';
    }

    // Memproses data form booking dan validasi kuota (REQ-04)
    public function storeBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_pasien       = $_POST['id_pasien']; // Asumsi pasien sudah terdaftar / ID 1 untuk simulasi
            $id_dokter       = $_POST['id_dokter'];
            $tanggal_antrean = $_POST['tanggal_antrean'];

            $antreanModel = new Antrean();

            // 1. Cek Kuota Harian Dokter
            $kuotaMaks = $antreanModel->getKuotaDokter($id_dokter);
            $totalTerdaftar = $antreanModel->countAntreanByDate($id_dokter, $tanggal_antrean);

            if ($totalTerdaftar >= $kuotaMaks) {
                // Kuota penuh, kembalikan dengan pesan error
                $error = "Mohon maaf, kuota harian untuk dokter ini pada tanggal tersebut sudah penuh!";
                $dokterModel = new Dokter();
                $listDokter = $dokterModel->getAllDokter();
                require_once __DIR__ . '/../views/antrean/form_booking.php';
                return;
            }

            // 2. Generate Nomor Antrean Otomatis (Auto-increment berdasarkan jumlah hari itu + 1)
            $nomor_antrean = $totalTerdaftar + 1;

            // 3. Simpan ke database
            $id_antrean = $antreanModel->createAntrean($id_pasien, $id_dokter, $tanggal_antrean, $nomor_antrean);

            if ($id_antrean) {
                // Redirect / muat halaman tiket sukses
                header("Location: index.php?action=tiket&id=" . $id_antrean);
                exit;
            } else {
                echo "Gagal memproses pendaftaran antrean.";
            }
        }
    }

    // Menampilkan halaman tiket antrean (REQ-05)
    public function tampilkanTiket() {
        $id_antrean = isset($_GET['id']) ? $_GET['id'] : 0;
        $antreanModel = new Antrean();
        /** @var array|object|false|null $tiket */
        $tiket = $antreanModel->getDetailAntrean($id_antrean);

        if (!$tiket) {
            echo "Tiket tidak ditemukan!";
            exit;
        }

        require_once __DIR__ . '/../views/antrean/tiket.php';
    }
}
?>