<?php
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

require_once 'controllers/DokterController.php';
require_once 'controllers/AntreanController.php';

$dokterController = new DokterController();
$antreanController = new AntreanController();

switch ($action) {
    case 'index':
        $dokterController->index();
        break;
    case 'booking':
        $antreanController->formBooking();
        break;
    case 'store_booking':
        $antreanController->storeBooking();
        break;
    case 'tiket':
        $antreanController->tampilkanTiket();
        break;
    default:
        echo "Halaman tidak ditemukan!";
        break;
}
?>