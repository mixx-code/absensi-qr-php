<?php
require_once "config.php";

// Redirect ke dashboard jika sudah login
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

$success = '';
$error = '';

// Proses pendaftaran guru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['daftar_guru'])) {
    $nama = $_POST['nama'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validasi input
    if (empty($nama) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // Cek apakah username sudah ada
        $checkQuery = "SELECT id FROM guru WHERE username = :username";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':username', $username);
        $checkStmt->execute();

        if ($checkStmt->rowCount() > 0) {
            $error = 'Username sudah digunakan! Silakan pilih username lain.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert data guru baru
            $insertQuery = "INSERT INTO guru (nama, username, password) VALUES (:nama, :username, :password)";
            $insertStmt = $db->prepare($insertQuery);
            $insertStmt->bindParam(':nama', $nama);
            $insertStmt->bindParam(':username', $username);
            $insertStmt->bindParam(':password', $hashed_password);

            if ($insertStmt->execute()) {
                $success = 'Pendaftaran berhasil! Silakan login.';
                // Reset form
                $_POST = array();
            } else {
                $error = 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Daftar Guru</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            display: flex;
            min-height: 100vh;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #3498db, #8e44ad);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right {
            flex: 1;
            background: white;
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-brand h1 {
            margin-bottom: 20px;
            font-size: 2.5em;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #3498db;
            color: white;
            width: 100%;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
            width: 100%;
            margin-top: 10px;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .login-info {
            margin-top: 20px;
            text-align: center;
            color: #666;
        }

        .back-link {
            color: #3498db;
            text-decoration: none;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }

        .strength-weak {
            color: #e74c3c;
        }

        .strength-medium {
            color: #f39c12;
        }

        .strength-strong {
            color: #27ae60;
        }
    </style>
</head>

<body>
    <!-- Daftar Guru Page -->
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
                    <path d="M180 110 L200 130 L230 100" stroke="#3498db" stroke-width="5" fill="none" stroke-linecap="round" />
                    <rect x="100" y="180" width="200" height="40" rx="5" fill="#3498db" opacity="0.3" />
                    <text x="200" y="205" text-anchor="middle" fill="#3498db" font-family="Arial" font-size="14">Registrasi Guru</text>
                </svg>
            </div>
        </div>
        <div class="login-right">
            <div class="login-form-container">
                <h2>Daftar Guru Baru</h2>

                <?php if ($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="" id="form-daftar">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control"
                            placeholder="Masukkan nama lengkap"
                            value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="Masukkan username"
                            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                            required>
                        <small style="color: #666;">Username harus unik dan tidak boleh mengandung spasi</small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Masukkan password (minimal 6 karakter)"
                            required minlength="6">
                        <div class="password-strength" id="password-strength"></div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                            placeholder="Masukkan ulang password"
                            required minlength="6">
                        <div id="password-match" style="margin-top: 5px;"></div>
                    </div>

                    <button type="submit" name="daftar_guru" class="btn btn-primary">Daftar</button>
                    <a href="login.php" class="btn btn-secondary">Kembali ke Login</a>
                </form>

                <div class="login-info">
                    <p>Sudah punya akun? <a href="login.php" class="back-link">Login di sini</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Validasi password strength
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthText = document.getElementById('password-strength');
            let strength = '';
            let className = '';

            if (password.length === 0) {
                strength = '';
            } else if (password.length < 6) {
                strength = 'Lemah - minimal 6 karakter';
                className = 'strength-weak';
            } else if (password.length < 8) {
                strength = 'Sedang';
                className = 'strength-medium';
            } else {
                // Check for complexity
                const hasUpperCase = /[A-Z]/.test(password);
                const hasLowerCase = /[a-z]/.test(password);
                const hasNumbers = /\d/.test(password);
                const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);

                const complexity = [hasUpperCase, hasLowerCase, hasNumbers, hasSpecial].filter(Boolean).length;

                if (complexity >= 3) {
                    strength = 'Kuat';
                    className = 'strength-strong';
                } else {
                    strength = 'Sedang';
                    className = 'strength-medium';
                }
            }

            strengthText.textContent = strength;
            strengthText.className = 'password-strength ' + className;
        });

        // Validasi konfirmasi password
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchText = document.getElementById('password-match');

            if (confirmPassword.length === 0) {
                matchText.textContent = '';
            } else if (password === confirmPassword) {
                matchText.textContent = '✓ Password cocok';
                matchText.style.color = '#27ae60';
            } else {
                matchText.textContent = '✗ Password tidak cocok';
                matchText.style.color = '#e74c3c';
            }
        });

        // Validasi form sebelum submit
        document.getElementById('form-daftar').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }
        });
    </script>
</body>

</html>