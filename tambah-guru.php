<?php
require_once 'functions.php';
checkAuth();

// Pastikan hanya guru yang bisa mengakses
if (!isUserGuru($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$jurusan_list = getAllJurusan();
$error_message = '';
$success_message = '';

// Proses tambah guru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_guru'])) {
    $data = [
        'nama' => $_POST['nama'],
        'nip' => $_POST['nip'],
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'email' => $_POST['email'],
        'no_telp' => $_POST['no_telp'],
        'alamat' => $_POST['alamat'],
        'jurusan_id' => $_POST['jurusan_id']
    ];

    // Validasi
    if (empty($data['nama']) || empty($data['username']) || empty($data['password'])) {
        $error_message = "Nama, username, dan password harus diisi!";
    } elseif (isUsernameExists($data['username'])) {
        $error_message = "Username sudah digunakan!";
    } else {
        // Handle upload foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $foto = $_FILES['foto'];
            $file_type = mime_content_type($foto['tmp_name']);
            $file_size = $foto['size'];

            if (!in_array($file_type, ALLOWED_IMAGE_TYPES)) {
                $error_message = "Format file tidak didukung! Gunakan JPEG, PNG, atau GIF.";
            } elseif ($file_size > MAX_FILE_SIZE) {
                $error_message = "Ukuran file terlalu besar! Maksimal 2MB.";
            } else {
                $data['foto'] = file_get_contents($foto['tmp_name']);
            }
        }

        if (!$error_message) {
            if (createGuru($data)) {
                $success_message = "Guru berhasil ditambahkan!";
                // Reset form
                $_POST = [];
            } else {
                $error_message = "Gagal menambahkan guru!";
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
    <title>SMKP AERO DIRGANTARA - Tambah Guru</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/tambah-guru.css">
</head>

<body>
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
                    <a href="tambah-guru.php" class="nav-link active">
                        <span class="nav-icon">👨‍🏫</span> Tambah Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile.php" class="nav-link">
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
                    <div class="welcome-text">
                        <h2 id="welcome-message">Tambah Guru</h2>
                        <p id="current-date"><?php echo date('l, d F Y'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Pesan Sukses/Error -->
            <?php if ($success_message): ?>
                <div class="success-message">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Form Tambah Guru -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Form Tambah Guru</h3>
                </div>
                <form method="POST" enctype="multipart/form-data" id="form-guru">
                    <input type="hidden" name="tambah_guru" value="1">

                    <div class="form-container">
                        <!-- Bagian Foto -->
                        <div class="form-avatar-section">
                            <div class="avatar-preview" id="avatar-preview">
                                <div class="placeholder">Preview Foto</div>
                                <img id="preview-image" src="" alt="Preview">
                            </div>
                            <div class="file-input-wrapper">
                                <button type="button" class="btn btn-secondary">
                                    Pilih Foto
                                </button>
                                <input type="file" id="foto" name="foto" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <small style="display: block; margin-top: 0.5rem; color: #666;">
                                Max 2MB (JPEG, PNG, GIF)<br>
                                Opsional
                            </small>
                        </div>

                        <!-- Bagian Form Fields -->
                        <div class="form-fields-section">
                            <div class="filter-container">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap *</label>
                                    <input type="text" id="nama" name="nama" class="form-control"
                                        value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="nip">NIP *</label>
                                    <input type="text" id="nip" name="nip" class="form-control"
                                        value="<?php echo htmlspecialchars($_POST['nip'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="filter-container">
                                <div class="form-group">
                                    <label for="username">Username *</label>
                                    <input type="text" id="username" name="username" class="form-control"
                                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="password">Password *</label>
                                    <input type="password" id="password" name="password" class="form-control" required>
                                </div>
                            </div>

                            <div class="filter-container">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="no_telp">No. Telepon *</label>
                                    <input type="tel" id="no_telp" name="no_telp" class="form-control"
                                        value="<?php echo htmlspecialchars($_POST['no_telp'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3"><?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="jurusan_id">Jurusan yang Diampu</label>
                                <select id="jurusan_id" name="jurusan_id" class="form-control">
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php foreach ($jurusan_list as $jurusan): ?>
                                        <option value="<?php echo $jurusan['id']; ?>"
                                            <?php echo ($_POST['jurusan_id'] ?? '') == $jurusan['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div style="margin-top: 1.5rem;">
                                <button type="submit" class="btn btn-primary">Tambah Guru</button>
                                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2025 SMKP AERO DIRGANTARA. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview-image');
            const placeholder = document.querySelector('.avatar-preview .placeholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                placeholder.style.display = 'block';
            }
        }

        // Validasi form
        document.getElementById('form-guru').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const nip = document.getElementById('nip').value;

            if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return;
            }

            if (!/^\d+$/.test(nip)) {
                e.preventDefault();
                alert('NIP harus berupa angka!');
                return;
            }
        });
    </script>
</body>

</html>