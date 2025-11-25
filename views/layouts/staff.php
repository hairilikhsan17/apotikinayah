<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) : 'Dashboard' ?> - Apotek Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        :root {
            --sidebar-width: 280px;
            --primary-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --sidebar-bg: linear-gradient(180deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            --sidebar-hover: rgba(56, 239, 125, 0.1);
            --sidebar-active: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e0f7e9 0%, #d4f1f4 100%);
            min-height: 100vh;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: #fff;
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 2rem 1.5rem;
            background: rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-header h4 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar-menu {
            list-style: none;
            padding: 1.5rem 0;
            margin: 0;
        }
        .sidebar-menu li {
            margin: 0.5rem 0;
            padding: 0 1rem;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 500;
        }
        .sidebar-menu a:hover {
            background: var(--sidebar-hover);
            color: #fff;
            transform: translateX(5px);
        }
        .sidebar-menu a.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: 0 8px 20px rgba(56, 239, 125, 0.3);
        }
        .sidebar-menu a i {
            margin-right: 1rem;
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.5rem;
            background: rgba(0, 0, 0, 0.4);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: rgba(56, 239, 125, 0.1);
            border-radius: 10px;
        }
        .sidebar-footer .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 0.75rem;
            border: 2px solid #38ef7d;
        }
        .sidebar-footer .logout-btn {
            width: 100%;
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            border: none;
            color: #fff;
            padding: 0.75rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 600;
            cursor: pointer;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .top-navbar {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.25rem 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .top-navbar h5 {
            margin: 0;
            font-weight: 700;
            color: #0f2027;
            font-size: 1.5rem;
        }
        .content-wrapper {
            padding: 2.5rem;
        }
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            color: #155724;
        }
        .alert-danger {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #721c24;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-capsule"></i> Apotek Stok</h4>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="<?= base_url('dashboard.php') ?>" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('staff/obat.php') ?>" class="<?= strpos($_SERVER['PHP_SELF'], 'obat.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-capsule-pill"></i>
                    <span>Data Obat / Alkes</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('staff/laporan.php') ?>" class="<?= strpos($_SERVER['PHP_SELF'], 'laporan.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Laporan Stok</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('staff/riwayat.php') ?>" class="<?= strpos($_SERVER['PHP_SELF'], 'riwayat.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Aktivitas</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('staff/profil.php') ?>" class="<?= strpos($_SERVER['PHP_SELF'], 'profil.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>Profil Staff</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="user-info">
                <?php if ($user['photo']): ?>
                    <img src="<?= base_url('storage/photos/' . $user['photo']) ?>" alt="<?= e($user['name']) ?>">
                <?php else: ?>
                    <i class="bi bi-person-circle" style="font-size: 1.75rem; margin-right: 0.75rem; color: #38ef7d;"></i>
                <?php endif; ?>
                <span><?= e($user['name']) ?></span>
            </div>
            <form method="POST" action="<?= base_url('logout.php') ?>">
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="top-navbar">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><?= isset($pageTitle) ? e($pageTitle) : 'Dashboard' ?></h5>
                <div>
                    <span class="badge bg-success"><?= e($user['role']) ?></span>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <?php if ($success = getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error = getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

