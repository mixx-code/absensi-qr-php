<?php
require_once 'functions.php';
checkAuth();

// Pastikan hanya guru yang bisa mengakses
if (!isUserGuru($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$guru_id = $_SESSION['user_id'];
$profile = getGuruProfile($guru_id);
$jurusan_list = getAllJurusan();

// Proses update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $data = [
        'nama' => $_POST['nama'],
        'nip' => $_POST['nip'],
        'email' => $_POST['email'],
        'no_telp' => $_POST['no_telp'],
        'alamat' => $_POST['alamat'],
        'jurusan_id' => $_POST['jurusan_id']
    ];

    if (updateGuruProfile($guru_id, $data)) {
        $_SESSION['success_message'] = "Profil berhasil diperbarui!";
        // Update session name
        $_SESSION['user_name'] = $data['nama'];
        header("Location: profile.php");
        exit();
    } else {
        $error_message = "Gagal memperbarui profil!";
    }
}


// Proses update foto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];

    if ($foto['error'] === UPLOAD_ERR_OK) {
        // Validasi file
        $file_type = mime_content_type($foto['tmp_name']);
        $file_size = $foto['size'];

        if (!in_array($file_type, ALLOWED_IMAGE_TYPES)) {
            $error_message = "Format file tidak didukung! Gunakan JPEG, PNG, atau GIF.";
        } elseif ($file_size > MAX_FILE_SIZE) {
            $error_message = "Ukuran file terlalu besar! Maksimal 2MB.";
        } else {
            $foto_data = file_get_contents($foto['tmp_name']);
            if (updateGuruFoto($guru_id, $foto_data)) {
                $_SESSION['success_message'] = "Foto profil berhasil diubah!";
                header("Location: profile.php");
                exit();
            } else {
                $error_message = "Gagal mengubah foto profil!";
            }
        }
    }
}

// Proses ubah password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error_message = "Password baru dan konfirmasi password tidak cocok!";
    } elseif (changePassword($guru_id, $current_password, $new_password)) {
        $_SESSION['success_message'] = "Password berhasil diubah!";
        header("Location: profile.php");
        exit();
    } else {
        $error_message = "Gagal mengubah password! Pastikan password lama benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Profil Saya</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/profile.css">
</head>

<body>
    <!-- Dashboard Page -->
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h1>SMKP AERO DIRGANTARA</h1>
                <p>Sistem Absensi Presensi</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <span class="nav-icon">📊</span> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="list-guru.php" class="nav-link">
                        <span class="nav-icon">👩🏼‍🏫</span> List Data Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a href="kelola-absensi.php" class="nav-link">
                        <span class="nav-icon">📝</span> Kelola Absensi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan-siswa.php" class="nav-link">
                        <span class="nav-icon">📋</span> Laporan Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a href="tambah-siswa.php" class="nav-link ">
                        <span class="nav-icon">👨‍🎓</span> Tambah Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a href="tambah-guru.php" class="nav-link">
                        <span class="nav-icon">👨‍🏫</span> Tambah Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile.php" class="nav-link active">
                        <span class="nav-icon">👤</span> Profil Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link" id="logout-btn">
                        <span class="nav-icon">🚪</span> Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo displayFoto($profile['foto'] ?? null, $profile['nama'] ?? 'GP', 'small'); ?>
                    </div>
                    <div class="welcome-text">
                        <h2 id="welcome-message">Profil Saya</h2>
                        <p id="current-date"><?php echo date('l, d F Y'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Pesan Sukses/Error -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message">
                    <?php
                    echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Informasi Profil -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Informasi Profil</h3>
                </div>
                <div class="profil-container">
                    <div class="profil-avatar">
                        <div class="avatar-wrapper">
                            <?php echo displayFoto($profile['foto'] ?? null, $profile['nama'] ?? 'GP'); ?>
                        </div>
                        <form method="POST" enctype="multipart/form-data" class="file-input-wrapper">
                            <button type="button" class="btn btn-secondary" onclick="document.getElementById('foto-input').click()">
                                Ubah Foto
                            </button>
                            <input type="file" id="foto-input" name="foto" accept="image/*" onchange="this.form.submit()">
                        </form>
                        <small style="display: block; margin-top: 0.5rem; color: #666;">
                            Max 2MB (JPEG, PNG, GIF)
                        </small>
                    </div>
                    <div class="profil-info">
                        <form method="POST" id="profil-form">
                            <input type="hidden" name="update_profile" value="1">

                            <div class="filter-container">
                                <div class="form-group">
                                    <label for="profil-nama">Nama Lengkap *</label>
                                    <input type="text" id="profil-nama" name="nama" class="form-control"
                                        value="<?php echo htmlspecialchars($profile['nama'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="profil-nip">NIP *</label>
                                    <input type="text" id="profil-nip" name="nip" class="form-control"
                                        value="<?php echo htmlspecialchars($profile['nip'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="filter-container">
                                <div class="form-group">
                                    <label for="profil-email">Email *</label>
                                    <input type="email" id="profil-email" name="email" class="form-control"
                                        value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="profil-telepon">No. Telepon *</label>
                                    <input type="tel" id="profil-telepon" name="no_telp" class="form-control"
                                        value="<?php echo htmlspecialchars($profile['no_telp'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="profil-alamat">Alamat</label>
                                <textarea id="profil-alamat" name="alamat" class="form-control" rows="3"><?php echo htmlspecialchars($profile['alamat'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="profil-jurusan">Jurusan yang Diampu</label>
                                <select id="profil-jurusan" name="jurusan_id" class="form-control">
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php foreach ($jurusan_list as $jurusan): ?>
                                        <option value="<?php echo $jurusan['id']; ?>"
                                            <?php echo ($profile['jurusan_id'] ?? '') == $jurusan['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($profile['username'] ?? ''); ?>" disabled>
                                <small style="color: #666;">Username tidak dapat diubah</small>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Ubah Password -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Ubah Password</h3>
                </div>
                <form method="POST" id="password-form">
                    <input type="hidden" name="change_password" value="1">

                    <div class="form-group">
                        <label for="current_password">Password Lama *</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">Password Baru *</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password Baru *</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
                    </div>

                    <button type="submit" class="btn btn-primary">Ubah Password</button>
                </form>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2025 SMKP AERO DIRGANTARA. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Validasi form
        document.getElementById('profil-form').addEventListener('submit', function(e) {
            const email = document.getElementById('profil-email').value;
            const nip = document.getElementById('profil-nip').value;
            const telepon = document.getElementById('profil-telepon').value;

            if (!validateEmail(email)) {
                e.preventDefault();
                alert('Format email tidak valid!');
                return;
            }

            if (!validateNIP(nip)) {
                e.preventDefault();
                alert('NIP harus berupa angka!');
                return;
            }

            if (!validatePhone(telepon)) {
                e.preventDefault();
                alert('Format nomor telepon tidak valid!');
                return;
            }
        });

        document.getElementById('password-form').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Password baru dan konfirmasi password tidak cocok!');
                return;
            }

            if (newPassword.length < 6) {
                e.preventDefault();
                alert('Password baru minimal 6 karakter!');
                return;
            }
        });

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validateNIP(nip) {
            return /^\d+$/.test(nip);
        }

        function validatePhone(phone) {
            return /^[\d\s\-\+\(\)]+$/.test(phone);
        }
    </script>
</body>

</html>