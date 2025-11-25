<?php include __DIR__ . '/../../layouts/staff.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-clock-history me-2"></i>Riwayat Aktivitas</h1>
</div>

<div class="card mb-4" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="card-body">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" class="form-control" name="tanggal_awal" value="<?= $_GET['tanggal_awal'] ?? '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" name="tanggal_akhir" value="<?= $_GET['tanggal_akhir'] ?? '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jenis Aksi</label>
                    <select class="form-control" name="jenis_aksi">
                        <option value="">Semua</option>
                        <option value="tambah" <?= (isset($_GET['jenis_aksi']) && $_GET['jenis_aksi'] == 'tambah') ? 'selected' : '' ?>>Tambah</option>
                        <option value="update" <?= (isset($_GET['jenis_aksi']) && $_GET['jenis_aksi'] == 'update') ? 'selected' : '' ?>>Update</option>
                        <option value="hapus" <?= (isset($_GET['jenis_aksi']) && $_GET['jenis_aksi'] == 'hapus') ? 'selected' : '' ?>>Hapus</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="?" class="btn btn-secondary">Reset</a>
        </form>
    </div>
</div>

<div class="card" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Obat/Alkes</th>
                        <th class="text-center">Jenis Aksi</th>
                        <th class="text-center">Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayatAktivitas)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="text-muted mb-0">Belum ada data riwayat</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = ($page - 1) * 10 + 1; ?>
                        <?php foreach ($riwayatAktivitas as $riwayat): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= e($riwayat['nama_obat']) ?></td>
                                <td class="text-center">
                                    <?php
                                    $badgeClass = 'bg-secondary';
                                    if ($riwayat['jenis_aksi'] == 'tambah') $badgeClass = 'bg-success';
                                    elseif ($riwayat['jenis_aksi'] == 'update') $badgeClass = 'bg-warning';
                                    elseif ($riwayat['jenis_aksi'] == 'hapus') $badgeClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($riwayat['jenis_aksi']) ?></span>
                                </td>
                                <td class="text-center"><?= formatDateTime($riwayat['tanggal']) ?></td>
                                <td><?= $riwayat['keterangan'] ? e($riwayat['keterangan']) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>">Previous</a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>">Next</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/staff_footer.php'; ?>

