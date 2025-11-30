<?php
require_once 'functions.php';
checkAuth();

$userRole = $_SESSION['user_role'];

// Ambil data semua guru
$guru_list = getAllGuru();
$jurusan_list = getAllJurusan();

// Filter berdasarkan jurusan
$selected_jurusan = $_GET['jurusan'] ?? 'all';

if ($selected_jurusan !== 'all' && $selected_jurusan !== '') {
    $guru_list = array_filter($guru_list, function ($guru) use ($selected_jurusan) {
        return $guru['jurusan_id'] == $selected_jurusan;
    });
}

// Cek apakah sudah absen hari ini (untuk siswa)
$absensiHariIni = false;
if ($userRole === 'siswa') {
    $siswa_id = $_SESSION['user_id'];
    $today = date('Y-m-d');
    $conn = getDatabaseConnection();
    if ($conn) {
        try {
            $sql = "SELECT COUNT(*) as count FROM absensi WHERE siswa_id = :siswa_id AND tanggal = :tanggal";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':siswa_id' => $siswa_id, ':tanggal' => $today]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $absensiHariIni = $result['count'] > 0;
        } catch (PDOException $e) {
            error_log("Error checking attendance: " . $e->getMessage());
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
        .guru-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .guru-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .guru-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .guru-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            gap: 1rem;
        }

        .guru-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: bold;
            overflow: hidden;
            flex-shrink: 0;
        }

        .guru-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .guru-info {
            flex: 1;
        }

        .guru-nama {
            font-size: 1.1rem;
            font-weight: bold;
            margin: 0 0 0.25rem 0;
            color: #333;
        }

        .guru-jurusan {
            color: #007bff;
            font-size: 0.9rem;
            margin: 0;
        }

        .guru-details {
            border-top: 1px solid #e9ecef;
            padding-top: 1rem;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .detail-label {
            color: #666;
            font-weight: 500;
        }

        .detail-value {
            color: #333;
        }

        .copy-btn {
            background: none;
            border: none;
            color: #007bff;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.8rem;
        }

        .copy-btn:hover {
            background: #f8f9fa;
        }

        .copy-success {
            color: #28a745;
            font-size: 0.8rem;
            margin-left: 5px;
            display: none;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
            grid-column: 1 / -1;
        }

        .empty-state .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .nav-link.disabled {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            cursor: default;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .guru-container {
                grid-template-columns: 1fr;
            }

            .guru-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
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
                    <a href="list-guru.php" class="nav-link active">
                        <span class="nav-icon">👩🏼‍🏫</span> List Data Guru
                    </a>
                </li>

                <?php if ($userRole === 'guru'): ?>
                    <!-- Menu untuk GURU -->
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
                        <a href="tambah-siswa.php" class="nav-link">
                            <span class="nav-icon">👨‍🎓</span> Tambah Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="tambah-guru.php" class="nav-link">
                            <span class="nav-icon">👨‍🏫</span> Tambah Guru
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="profile.php" class="nav-link">
                            <span class="nav-icon">👤</span> Profil Saya
                        </a>
                    </li>

                <?php else: ?>
                    <!-- Menu untuk SISWA -->
                    <li class="nav-item">
                        <?php if (!$absensiHariIni): ?>
                            <a href="scan-qr.php" class="nav-link">
                                <span class="nav-icon">📷</span> Scan QR Absensi
                            </a>
                        <?php else: ?>
                            <span class="nav-link disabled">
                                <span class="nav-icon">✅</span> Sudah Absen
                            </span>
                        <?php endif; ?>
                    </li>
                    <li class="nav-item">
                        <a href="riwayat-absensi.php" class="nav-link">
                            <span class="nav-icon">📈</span> Riwayat Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="profile-siswa.php" class="nav-link">
                            <span class="nav-icon">👤</span> Profil Saya
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Logout (umum untuk semua role) -->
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
                    <div class="user-avatar"><?php echo $userRole === 'guru' ? '👨‍🏫' : '👨‍🎓'; ?></div>
                    <div class="welcome-text">
                        <h2>Daftar Guru</h2>
                        <p><?php echo date('l, d F Y'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Filter Guru</h3>
                </div>
                <form method="GET" action="list-guru.php" class="filter-container">
                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <select id="jurusan" name="jurusan" class="form-control">
                            <option value="all">Semua Jurusan</option>
                            <?php foreach ($jurusan_list as $jurusan): ?>
                                <option value="<?php echo $jurusan['id']; ?>"
                                    <?php echo $selected_jurusan == $jurusan['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="align-self: end;">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="list-guru.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Info Statistik -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">
                        Daftar Guru
                        <?php if ($selected_jurusan !== 'all'): ?>
                            - <?php
                                $jurusan_nama = 'Semua Jurusan';
                                foreach ($jurusan_list as $jurusan) {
                                    if ($jurusan['id'] == $selected_jurusan) {
                                        $jurusan_nama = $jurusan['nama_jurusan'];
                                        break;
                                    }
                                }
                                echo htmlspecialchars($jurusan_nama);
                                ?>
                        <?php endif; ?>
                    </h3>
                    <div class="stat-info">
                        Total: <?php echo count($guru_list); ?> guru
                    </div>
                </div>

                <?php if (!empty($guru_list)): ?>
                    <div class="guru-container">
                        <?php foreach ($guru_list as $guru): ?>
                            <div class="guru-card">
                                <div class="guru-header">
                                    <div class="guru-avatar">
                                        <?php
                                        if ($guru['foto']) {
                                            $foto_base64 = base64_encode($guru['foto']);
                                            $foto_src = 'data:image/jpeg;base64,' . $foto_base64;
                                            echo '<img src="' . $foto_src . '" alt="' . htmlspecialchars($guru['nama']) . '">';
                                        } else {
                                            echo strtoupper(substr($guru['nama'], 0, 2));
                                        }
                                        ?>
                                    </div>
                                    <div class="guru-info">
                                        <h3 class="guru-nama"><?php echo htmlspecialchars($guru['nama']); ?></h3>
                                        <p class="guru-jurusan"><?php echo htmlspecialchars($guru['nama_jurusan'] ?? 'Tidak ada jurusan'); ?></p>
                                    </div>
                                </div>

                                <div class="guru-details">
                                    <div class="detail-item">
                                        <span class="detail-label">NIP:</span>
                                        <span class="detail-value">
                                            <?php echo htmlspecialchars($guru['nip'] ?? '-'); ?>
                                        </span>
                                    </div>

                                    <div class="detail-item">
                                        <span class="detail-label">Email:</span>
                                        <span class="detail-value">
                                            <?php if ($guru['email']): ?>
                                                <?php echo htmlspecialchars($guru['email']); ?>
                                                <button class="copy-btn" data-text="<?php echo htmlspecialchars($guru['email']); ?>">
                                                    📋
                                                </button>
                                                <span class="copy-success">✓</span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </span>
                                    </div>

                                    <div class="detail-item">
                                        <span class="detail-label">Telepon:</span>
                                        <span class="detail-value">
                                            <?php if ($guru['no_telp']): ?>
                                                <?php echo htmlspecialchars($guru['no_telp']); ?>
                                                <button class="copy-btn" data-text="<?php echo htmlspecialchars($guru['no_telp']); ?>">
                                                    📋
                                                </button>
                                                <span class="copy-success">✓</span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </span>
                                    </div>

                                    <?php if ($guru['alamat']): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Alamat:</span>
                                            <span class="detail-value">
                                                <?php echo htmlspecialchars($guru['alamat']); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon">👨‍🏫</div>
                        <h3>Tidak Ada Data Guru</h3>
                        <p>Tidak ditemukan guru untuk filter yang dipilih.</p>
                        <?php if ($userRole === 'guru'): ?>
                            <a href="tambah-guru.php" class="btn btn-primary">Tambah Guru</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2025 SMKP AERO DIRGANTARA. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>

    <script>
        // Copy to clipboard functionality
        document.querySelectorAll('.copy-btn').forEach(button => {
            button.addEventListener('click', function() {
                const textToCopy = this.getAttribute('data-text');
                const successSpan = this.nextElementSibling;

                navigator.clipboard.writeText(textToCopy).then(() => {
                    // Show success message
                    successSpan.style.display = 'inline';
                    setTimeout(() => {
                        successSpan.style.display = 'none';
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy text: ', err);
                    alert('Gagal menyalin teks');
                });
            });
        });

        // Auto submit form ketika filter berubah
        document.getElementById('jurusan').addEventListener('change', function() {
            this.form.submit();
        });

        // Logout confirmation
        document.getElementById('logout-btn').addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin logout?')) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>