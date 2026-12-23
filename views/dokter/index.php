<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Portal Reservasi SiKlinik - Daftar Dokter</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>No. HP</th>
                            <th>Jadwal Praktik</th>
                            <th>Status Kuota Hari Ini</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($listDokter)): ?>
                            <?php $no = 1; foreach ($listDokter as $row): ?>
                                <?php 
                                    $sisaKuota = (int) ($row['sisa_kuota'] ?? 0);
                                    $maksKuota = (int) ($row['kuota_harian'] ?? 0);
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_dokter']); ?></td>
                                    <td><?= htmlspecialchars($row['spesialisasi']); ?></td>
                                    <td><?= htmlspecialchars($row['nomor_hp']); ?></td>
                                    <td><?= htmlspecialchars($row['jadwal']); ?></td>
                                    <td>
                                        <?php if ($sisaKuota > 0): ?>
                                            <span class="badge bg-success"><?= $sisaKuota; ?> dari <?= $maksKuota; ?> Tersisa</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Habis (0 dari <?= $maksKuota; ?>)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($sisaKuota > 0): ?>
                                            <a href="index.php?action=booking&id_dokter=<?= $row['id_dokter']; ?>" class="btn btn-sm btn-primary">
                                                Daftar Antrean
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>Penuh</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data dokter tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>