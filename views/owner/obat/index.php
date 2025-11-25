<?php include __DIR__ . '/../../layouts/owner.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-capsule-pill me-2"></i>Data Obat / Alkes</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahObatModal">
        <i class="bi bi-plus-circle"></i> Tambah Data
    </button>
</div>

<div class="card" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th class="text-center">Kategori</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Kadaluarsa</th>
                        <th>Supplier</th>
                        <th class="text-center">Lokasi</th>
                        <th>Keterangan</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($obatAlkes)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <p class="text-muted mb-0">Belum ada data obat/alkes</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = ($page - 1) * 10 + 1; ?>
                        <?php foreach ($obatAlkes as $obat): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><strong><?= e($obat['nama']) ?></strong></td>
                                <td class="text-center">
                                    <span class="badge bg-info"><?= e($obat['kategori']) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $obat['stok'] < 10 ? 'bg-danger' : 'bg-success' ?>">
                                        <?= $obat['stok'] ?>
                                    </span>
                                </td>
                                <td class="text-center"><?= $obat['satuan'] ? e($obat['satuan']) : '-' ?></td>
                                <td class="text-center">
                                    <?php if ($obat['kadaluarsa']): 
                                        $kadaluarsa = strtotime($obat['kadaluarsa']);
                                        $isExpired = $kadaluarsa < time();
                                        $isNearExpired = $kadaluarsa <= strtotime('+30 days');
                                    ?>
                                        <span class="badge <?= $isExpired ? 'bg-danger' : ($isNearExpired ? 'bg-warning' : 'bg-secondary') ?>">
                                            <?= formatDate($obat['kadaluarsa']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $obat['supplier'] ? e($obat['supplier']) : '-' ?></td>
                                <td class="text-center">
                                    <?php if ($obat['lokasi']): ?>
                                        <span class="badge bg-secondary"><?= e($obat['lokasi']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($obat['keterangan']): ?>
                                        <small class="text-muted"><?= e(strlen($obat['keterangan']) > 50 ? substr($obat['keterangan'], 0, 50) . '...' : $obat['keterangan']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editObat(<?= $obat['id'] ?>)" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteObat(<?= $obat['id'] ?>)" title="Hapus">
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
                        <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Next</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Obat -->
<div class="modal fade" id="tambahObatModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Data Obat/Alkes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTambahObat">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control" name="kategori" required>
                                <option value="Obat">Obat</option>
                                <option value="Alkes">Alkes</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="stok" min="0" value="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kadaluarsa</label>
                            <input type="date" class="form-control" name="kadaluarsa">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" name="supplier">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" class="form-control" name="satuan" placeholder="tablet, botol, pcs, dll">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" placeholder="Rak A, Gudang, dll">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Obat -->
<div class="modal fade" id="editObatModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Data Obat/Alkes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditObat">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" id="edit_nama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control" name="kategori" id="edit_kategori" required>
                                <option value="Obat">Obat</option>
                                <option value="Alkes">Alkes</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="stok" id="edit_stok" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kadaluarsa</label>
                            <input type="date" class="form-control" name="kadaluarsa" id="edit_kadaluarsa">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" name="supplier" id="edit_supplier">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" class="form-control" name="satuan" id="edit_satuan">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" id="edit_lokasi">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" id="edit_keterangan" rows="3"></textarea>
                        </div>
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
function editObat(id) {
    fetch('?action=edit&id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_kategori').value = data.kategori;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('edit_kadaluarsa').value = data.kadaluarsa || '';
            document.getElementById('edit_supplier').value = data.supplier || '';
            document.getElementById('edit_satuan').value = data.satuan || '';
            document.getElementById('edit_lokasi').value = data.lokasi || '';
            document.getElementById('edit_keterangan').value = data.keterangan || '';
            new bootstrap.Modal(document.getElementById('editObatModal')).show();
        });
}

function deleteObat(id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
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

document.getElementById('formTambahObat').addEventListener('submit', function(e) {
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

document.getElementById('formEditObat').addEventListener('submit', function(e) {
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

