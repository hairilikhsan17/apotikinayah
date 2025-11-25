<?php include __DIR__ . '/../../layouts/staff.php'; ?>

<style>
    .profile-photo-container {
        text-align: center;
        padding: 2rem;
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: 15px 15px 0 0;
        color: white;
    }
    
    .profile-photo-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 1rem;
    }
    
    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.8);
    }
    
    .profile-photo img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .photo-upload-btn, .photo-edit-btn, .photo-delete-btn {
        position: absolute;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 3px solid white;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .photo-edit-btn, .photo-delete-btn {
        opacity: 0;
        visibility: hidden;
        transform: scale(0.8);
        transition: all 0.3s ease;
    }
    
    .profile-photo-wrapper:hover .photo-edit-btn,
    .profile-photo-wrapper:hover .photo-delete-btn {
        opacity: 1;
        visibility: visible;
        transform: scale(1);
    }
    
    .photo-edit-btn {
        bottom: 10px;
        right: 10px;
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
    }
    
    .photo-delete-btn {
        bottom: 10px;
        right: 65px;
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    }
    
    .photo-edit-btn:hover, .photo-delete-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }
</style>

<div class="row">
    <div class="col-md-8 mx-auto">
        <!-- Profile Photo Card -->
        <div class="card mb-4" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none;">
            <div class="profile-photo-container">
                <div class="profile-photo-wrapper">
                    <div class="profile-photo" id="profilePhotoPreview">
                        <?php if ($userData['photo']): ?>
                            <img src="<?= base_url('storage/photos/' . $userData['photo']) ?>" alt="<?= e($userData['name']) ?>" id="photoImg">
                        <?php else: ?>
                            <i class="bi bi-person-circle"></i>
                        <?php endif; ?>
                    </div>
                    <?php if ($userData['photo']): ?>
                        <button type="button" class="photo-edit-btn" onclick="document.getElementById('photo').click()" title="Edit Foto Profil" style="cursor: pointer; border: none; background: transparent;">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button type="button" class="photo-delete-btn" onclick="deletePhoto()" title="Hapus Foto Profil">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    <?php endif; ?>
                </div>
                <h4 class="mb-0"><?= e($userData['name']) ?></h4>
                <p class="mb-0" style="opacity: 0.9;"><?= e($userData['email']) ?></p>
            </div>
        </div>

        <!-- Profile Information Card -->
        <div class="card mb-4" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border-radius: 15px 15px 0 0; border: none;">
                <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Informasi Profil</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data" id="formProfil">
                    <input type="hidden" name="action" value="update">
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="<?= e($userData['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" value="<?= e($userData['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*" onchange="handlePhotoFormChange(this)">
                        <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. <?php if ($userData['photo']): ?>Atau klik icon edit di foto profil untuk mengganti foto<?php else: ?>Upload foto profil Anda<?php endif; ?></small>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; border-radius: 15px 15px 0 0; border: none;">
                <h5 class="mb-0"><i class="bi bi-key me-2"></i>Ubah Password</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="formPassword">
                    <input type="hidden" name="action" value="update-password">
                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-key-fill me-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function handlePhotoFormChange(input) {
    if (input.files && input.files[0]) {
        // Validate file size (max 2MB)
        if (input.files[0].size > 2097152) {
            alert('Ukuran file terlalu besar. Maksimal 2MB.');
            input.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!allowedTypes.includes(input.files[0].type)) {
            alert('Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
            input.value = '';
            return;
        }
        
        // Preview photo
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profilePhotoPreview');
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" id="photoImg">';
        };
        reader.readAsDataURL(input.files[0]);
        
        // Auto submit form when photo is selected
        document.getElementById('formProfil').submit();
    }
}

function deletePhoto() {
    if (confirm('Yakin ingin menghapus foto profil?')) {
        const formData = new FormData();
        formData.append('action', 'delete-photo');
        
        fetch('', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message || 'Terjadi kesalahan saat menghapus foto.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus foto.');
        });
    }
}

// Form submit akan langsung submit tanpa preventDefault untuk upload file
// Biarkan form submit secara normal

document.getElementById('formPassword').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
        } else {
            return response.text();
        }
    })
    .then(data => {
        if (data) {
            alert('Password berhasil diperbarui');
            this.reset();
        }
    });
});
</script>

<?php include __DIR__ . '/../../layouts/staff_footer.php'; ?>

