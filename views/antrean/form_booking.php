<?php 
require_once __DIR__ . '/../templates/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Pendaftaran Reservasi Antrean Klinik</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <form action="index.php?action=store_booking" method="POST">
                    <input type="hidden" name="id_pasien" value="1">

                    <div class="mb-3">
                        <label for="id_dokter" class="form-label">Pilih Dokter & Poli</label>
                        <select name="id_dokter" id="id_dokter" class="form-select" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php 
                            $selectedDokter = isset($_GET['id_dokter']) ? $_GET['id_dokter'] : '';
                            foreach ($listDokter as $dok): 
                            ?>
                                <option value="<?= $dok['id_dokter']; ?>" <?= ($selectedDokter == $dok['id_dokter']) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($dok['nama_dokter']); ?> (<?= htmlspecialchars($dok['spesialisasi']); ?>) - Kuota: <?= htmlspecialchars($dok['kuota_harian']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_antrean" class="form-label">Tanggal Reservasi</label>
                        <input type="date" name="tanggal_antrean" id="tanggal_antrean" class="form-control" required min="<?= date('Y-m-d'); ?>">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Ambil Nomor Antrean</button>
                    <a href="index.php?action=index" class="btn btn-secondary w-100 mt-2">Kembali ke Daftar Dokter</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
require_once __DIR__ . '/../templates/footer.php'; 
?>