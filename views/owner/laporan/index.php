<?php include __DIR__ . '/../../layouts/owner.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-file-earmark-text me-2"></i>Laporan Stok</h1>
    <a href="?cetak=1&<?= http_build_query($_GET) ?>" class="btn btn-success" target="_blank">
        <i class="bi bi-printer"></i> Cetak Laporan
    </a>
</div>

<div class="card mb-4" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="card-body">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" class="form-control" name="tanggal_awal" value="<?= $_GET['tanggal_awal'] ?? '' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" name="tanggal_akhir" value="<?= $_GET['tanggal_akhir'] ?? '' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Staff</label>
                    <select class="form-control" name="id_staff">
                        <option value="">Semua Staff</option>
                        <?php foreach ($staffList as $staff): ?>
                            <option value="<?= $staff['id'] ?>" <?= (isset($_GET['id_staff']) && $_GET['id_staff'] == $staff['id']) ? 'selected' : '' ?>>
                                <?= e($staff['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Cari</label>
                    <input type="text" class="form-control" name="search" value="<?= $_GET['search'] ?? '' ?>" placeholder="Cari nama obat...">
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
                        <th>Nama Obat/Alkes</th>
                        <th class="text-center">Kategori</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Tanggal</th>
                        <th>Staff</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporanStok)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted mb-0">Belum ada data laporan</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = ($page - 1) * 10 + 1; ?>
                        <?php foreach ($laporanStok as $laporan): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= e($laporan['nama_obat']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info"><?= e($laporan['kategori']) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?= $laporan['jumlah'] ?></span>
                                </td>
                                <td class="text-center"><?= formatDate($laporan['tanggal']) ?></td>
                                <td><?= e($laporan['nama_staff']) ?></td>
                                <td><?= $laporan['keterangan'] ? e($laporan['keterangan']) : '-' ?></td>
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

<?php include __DIR__ . '/../../layouts/owner_footer.php'; ?>

