<?php include __DIR__ . '/../../layouts/owner.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-clock-history me-2"></i>Riwayat Aktivitas</h1>
</div>

<div class="card mb-4" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="card-body">
        <form method="GET" action="">
            <div class="row">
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
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" class="form-control" name="tanggal_awal" value="<?= $_GET['tanggal_awal'] ?? '' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" name="tanggal_akhir" value="<?= $_GET['tanggal_akhir'] ?? '' ?>">
                </div>
                <div class="col-md-3 mb-3">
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
                        <th>Staff</th>
                        <th>Obat/Alkes</th>
                        <th class="text-center">Jenis Aksi</th>
                        <th class="text-center">Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayatAktivitas)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted mb-0">Belum ada data riwayat</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = ($page - 1) * 10 + 1; ?>
                        <?php foreach ($riwayatAktivitas as $riwayat): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= e($riwayat['nama_staff']) ?></td>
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
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editRiwayat(<?= $riwayat['id'] ?>)" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteRiwayat(<?= $riwayat['id'] ?>)" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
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

<!-- Modal Edit Riwayat -->
<div class="modal fade" id="editRiwayatModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Riwayat Aktivitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditRiwayat">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Staff <span class="text-danger">*</span></label>
                        <select class="form-control" name="id_staff" id="edit_id_staff" required>
                            <?php foreach ($staffList as $staff): ?>
                                <option value="<?= $staff['id'] ?>"><?= e($staff['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Obat/Alkes <span class="text-danger">*</span></label>
                        <select class="form-control" name="id_obat" id="edit_id_obat" required>
                            <?php foreach ($obatAlkes as $obat): ?>
                                <option value="<?= $obat['id'] ?>"><?= e($obat['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Aksi <span class="text-danger">*</span></label>
                        <select class="form-control" name="jenis_aksi" id="edit_jenis_aksi" required>
                            <option value="tambah">Tambah</option>
                            <option value="update">Update</option>
                            <option value="hapus">Hapus</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="tanggal" id="edit_tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="keterangan" id="edit_keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editRiwayat(id) {
    fetch('?action=edit&id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_id_staff').value = data.id_staff;
            document.getElementById('edit_id_obat').value = data.id_obat;
            document.getElementById('edit_jenis_aksi').value = data.jenis_aksi;
            const tanggal = new Date(data.tanggal).toISOString().slice(0, 16);
            document.getElementById('edit_tanggal').value = tanggal;
            document.getElementById('edit_keterangan').value = data.keterangan || '';
            new bootstrap.Modal(document.getElementById('editRiwayatModal')).show();
        });
}

function deleteRiwayat(id) {
    if (confirm('Yakin ingin menghapus riwayat ini?')) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);
        
        fetch('', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
}

document.getElementById('formEditRiwayat').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    });
});
</script>

<?php include __DIR__ . '/../../layouts/owner_footer.php'; ?>

