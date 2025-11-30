<?php
require_once 'config.php';
require_once 'functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $user = validateLogin($username, $password);

        if ($user) {
            // Setup session
            setupUserSession($user);

            // Redirect ke dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Harap isi username dan password!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Login Page -->
    <div class="login-container">
        <div class="login-left">
            <div class="login-brand">
                <h1>SMKP AERO DIRGANTARA</h1>
                <p>Sistem Presensi Otomatis Berbasis Web Untuk Meningkatkan Efisiensi Kehadiran Siswa dan Siswi SMKP</p>
            </div>
            <div class="login-illustration">
                <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                    <rect x="50" y="50" width="300" height="200" rx="10" fill="#3498db" opacity="0.1" />
                    <circle cx="200" cy="120" r="50" fill="#3498db" opacity="0.2" />
                    <path d="M180 110 L200 130 L230 100" stroke="#3498db" stroke-width="5" fill="none"
                        stroke-linecap="round" />
                    <rect x="100" y="180" width="200" height="40" rx="5" fill="#3498db" opacity="0.3" />
                    <text x="200" y="205" text-anchor="middle" fill="#3498db" font-family="Arial" font-size="14">Absensi
                        Digital</text>
                </svg>
            </div>
        </div>
        <div class="login-right">
            <div class="login-form-container">
                <h2>Login SMKP AERO DIRGANTARA</h2>

                <?php if ($error): ?>
                    <div class="error-message"
                        style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid red;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
                <div class="login-info">
                    <p>Gunakan Username: <strong>guru1</strong> Password: <strong>password</strong></p>
                    <a href="index.php" class="back-link">← Kembali ke Halaman Utama</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>