<?php 
require_once __DIR__ . '/../templates/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-success ticket-card">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">TIKET ANTREAN SIKLINIK</h4>
            </div>
            <div class="card-body text-center">
                <h5 class="text-muted">Nomor Antrean Anda</h5>
                <h1 class="display-3 fw-bold text-success mb-3">A-<?= sprintf("%03d", $tiket['nomor_antrean']); ?></h1>
                <hr>
                <p class="mb-1"><strong>Nama Pasien:</strong> <?= htmlspecialchars($tiket['nama_pasien']); ?></p>
                <p class="mb-1"><strong>Dokter Tujuan:</strong> <?= htmlspecialchars($tiket['nama_dokter']); ?></p>
                <p class="mb-1"><strong>Spesialisasi:</strong> <?= htmlspecialchars($tiket['spesialisasi']); ?></p>
                <p class="mb-1"><strong>Tanggal:</strong> <?= htmlspecialchars($tiket['tanggal_antrean']); ?></p>
                <p class="mb-3"><strong>Status:</strong> <span class="badge bg-warning text-dark"><?= htmlspecialchars($tiket['status']); ?></span></p>

                <button onclick="window.print()" class="btn btn-primary w-100 mb-2 no-print">Cetak / Unduh Tiket</button>
                <a href="index.php?action=index" class="btn btn-outline-secondary w-100 no-print">Selesai / Kembali</a>
            </div>
        </div>
    </div>
</div>

<?php 
require_once __DIR__ . '/../templates/footer.php'; 
?>