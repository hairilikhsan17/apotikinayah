<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Apotek Inayah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"3" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            /* Full pink gradient seperti gambar */
            background: linear-gradient(180deg, #e0c3fc 0%, #ff9ee8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 32px;
            box-shadow: 0 25px 50px rgba(255, 100, 200, 0.25);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.6);
            animation: float 0.8s ease-out;
        }

        @keyframes float {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-header {
            /* Header full pink gradient persis gambar */
            background: linear-gradient(135deg, #a855f7 0%, #ff6bcb 100%);
            padding: 3.5rem 2rem 3rem;
            text-align: center;
            position: relative;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 100%);
            border-radius: 32px 32px 0 0;
        }

        .login-header .logo {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 3.2rem;
            color: white;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255,255,255,0.4);
        }

        .login-header h2 {
            color: white;
            font-size: 2.3rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .login-header p {
            color: rgba(255,255,255,0.95);
            margin-top: 0.5rem;
            font-size: 1rem;
        }

        .login-body {
            padding: 3rem 2.5rem;
            background: linear-gradient(180deg, #fdf6ff 0%, #fff5fb 100%);
        }

        .form-control {
            padding: 1rem 1rem 1rem 3.2rem;
            border: 2px solid #f8d7f8;
            border-radius: 16px;
            background: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #ff6bcb;
            box-shadow: 0 0 0 0.3rem rgba(255, 107, 203, 0.25);
            background: #fff;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 1.7rem;
        }

        .input-group-custom i {
            position: absolute;
            left: 18px;
            top: 55px;
            color: #ff6bcb;
            font-size: 1.2rem;
            z-index: 5;
        }

        .form-label {
            color: #333;
            font-weight: 600;
            margin-bottom: 0.6rem;
        }

        .btn-login {
            width: 100%;
            padding: 1.1rem;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #d946ef 0%, #ff6bcb 100%);
            color: white;
            margin-top: 0.5rem;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(255, 107, 203, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 107, 203, 0.5);
            background: linear-gradient(135deg, #e04ef5 0%, #ff78d1 100%);
        }

        .text-center a {
            color: #ff6bcb !important;
            font-weight: 700;
            text-decoration: none;
        }

        .text-center a:hover {
            color: #ff4db8 !important;
        }

        .form-check-label {
            color: #555;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="logo">
                <i class="bi bi-capsule"></i>
            </div>
            <h2>Apotek Inayah</h2>
            <p>Selamat Datang di Apotek Inayah!</p>
        </div>

        <div class="login-body">
            <?php if ($success): ?>
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle me-2"></i><?= $success ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('login.php') ?>">
                <div class="input-group-custom">
                    <label for="email" class="form-label">Email</label>
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= old('email') ?>" placeholder="Masukkan email Anda" required autofocus>
                </div>

                <div class="input-group-custom">
                    <label for="password" class="form-label">Password</label>
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Masukkan password Anda" required>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                </button>

                <div class="text-center mt-4">
                    <p style="color: #777;">
                        Belum punya akun? 
                        <a href="<?= base_url('register.php') ?>">Daftar sekarang</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>