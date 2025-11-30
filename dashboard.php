<?php
require_once "config.php";
require_once "functions.php";
checkAuth();

$database = new Database();
$db = $database->getConnection();

// Ambil data user dari session
$userName = $_SESSION['user_name'] ?? 'User';
$userRole = $_SESSION['user_role'] ?? 'unknown';

// Format tanggal Indonesia
$hari = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

$bulan = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];

$hariIni = date('l');
$tanggal = date('j');
$bulanIni = date('F');
$tahun = date('Y');
$tanggalFormatted = $hari[$hariIni] . ', ' . $tanggal . ' ' . $bulan[$bulanIni] . ' ' . $tahun;

// Data untuk GURU
if ($userRole === 'guru') {
    // Query untuk statistik guru
    $totalSiswaQuery = "SELECT COUNT(*) as total FROM siswa";
    $totalSiswa = $db->query($totalSiswaQuery)->fetch(PDO::FETCH_ASSOC)['total'];

    // Query untuk absensi hari ini
    $today = date('Y-m-d');
    $hadirHariIniQuery = "SELECT COUNT(*) as hadir FROM absensi WHERE tanggal = :tanggal AND status = 'Hadir'";
    $stmt = $db->prepare($hadirHariIniQuery);
    $stmt->bindParam(':tanggal', $today);
    $stmt->execute();
    $hadirHariIni = $stmt->fetch(PDO::FETCH_ASSOC)['hadir'];

    $tidakHadirQuery = "SELECT COUNT(*) as tidak_hadir FROM absensi WHERE tanggal = :tanggal AND status = 'Absen'";
    $stmt = $db->prepare($tidakHadirQuery);
    $stmt->bindParam(':tanggal', $today);
    $stmt->execute();
    $tidakHadir = $stmt->fetch(PDO::FETCH_ASSOC)['tidak_hadir'];

    // Hitung izin dan sakit
    $izinHariIniQuery = "SELECT COUNT(*) as izin FROM absensi WHERE tanggal = :tanggal AND status = 'Izin'";
    $stmt = $db->prepare($izinHariIniQuery);
    $stmt->bindParam(':tanggal', $today);
    $stmt->execute();
    $izinHariIni = $stmt->fetch(PDO::FETCH_ASSOC)['izin'];

    $sakitHariIniQuery = "SELECT COUNT(*) as sakit FROM absensi WHERE tanggal = :tanggal AND status = 'Sakit'";
    $stmt = $db->prepare($sakitHariIniQuery);
    $stmt->bindParam(':tanggal', $today);
    $stmt->execute();
    $sakitHariIni = $stmt->fetch(PDO::FETCH_ASSOC)['sakit'];

    $telatHariIniQuery = "SELECT COUNT(*) as telat FROM absensi WHERE tanggal = :tanggal AND status = 'Telat'";
    $stmt = $db->prepare($telatHariIniQuery);
    $stmt->bindParam(':tanggal', $today);
    $stmt->execute();
    $telatHariIni = $stmt->fetch(PDO::FETCH_ASSOC)['telat'];

    $totalAbsensiHariIni = $hadirHariIni + $tidakHadir + $izinHariIni + $sakitHariIni + $telatHariIni;
    $tingkatKehadiran = $totalSiswa > 0 ? round(($hadirHariIni / $totalSiswa) * 100, 1) : 0;

    // Query untuk jurusan dan kelas
    $jurusanQuery = "SELECT * FROM jurusan";
    $jurusanData = $db->query($jurusanQuery)->fetchAll(PDO::FETCH_ASSOC);

    $kelasQuery = "SELECT k.*, j.nama_jurusan FROM kelas k JOIN jurusan j ON k.jurusan_id = j.id";
    $kelasData = $db->query($kelasQuery)->fetchAll(PDO::FETCH_ASSOC);

    // Query untuk aktivitas absensi terkini - SESUAI DENGAN STRUKTUR TABEL
    try {
        $recentQuery = "
            SELECT s.nama, k.nama_kelas, a.waktu, a.status 
            FROM absensi a 
            JOIN siswa s ON a.siswa_id = s.id 
            JOIN kelas k ON s.kelas_id = k.id 
            WHERE a.tanggal = :tanggal 
            ORDER BY a.created_at DESC 
            LIMIT 10
        ";
        $stmt = $db->prepare($recentQuery);
        $stmt->bindParam(':tanggal', $today);
        $stmt->execute();
        $recentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $recentActivities = [];
        error_log("Error getting recent activities: " . $e->getMessage());
    }
}

// Data untuk SISWA
if ($userRole === 'siswa') {
    $siswa_id = $_SESSION['user_id'];

    // Ambil data siswa
    try {
        $siswaQuery = "SELECT s.*, k.nama_kelas, j.nama_jurusan 
                       FROM siswa s 
                       LEFT JOIN kelas k ON s.kelas_id = k.id 
                       LEFT JOIN jurusan j ON k.jurusan_id = j.id 
                       WHERE s.id = :siswa_id";
        $stmt = $db->prepare($siswaQuery);
        $stmt->bindParam(':siswa_id', $siswa_id);
        $stmt->execute();
        $siswaData = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $siswaData = [];
        error_log("Error getting student data: " . $e->getMessage());
    }

    // Statistik absensi siswa bulan ini
    $bulanIni = date('Y-m');
    try {
        $absensiBulanIniQuery = "
            SELECT 
                COUNT(*) as total_hari,
                SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'Absen' THEN 1 ELSE 0 END) as absen,
                SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'Telat' THEN 1 ELSE 0 END) as telat
            FROM absensi 
            WHERE siswa_id = :siswa_id 
            AND DATE_FORMAT(tanggal, '%Y-%m') = :bulan_ini
        ";
        $stmt = $db->prepare($absensiBulanIniQuery);
        $stmt->bindParam(':siswa_id', $siswa_id);
        $stmt->bindParam(':bulan_ini', $bulanIni);
        $stmt->execute();
        $statistikBulanIni = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $statistikBulanIni = ['total_hari' => 0, 'hadir' => 0, 'absen' => 0, 'izin' => 0, 'sakit' => 0, 'telat' => 0];
        error_log("Error getting monthly stats: " . $e->getMessage());
    }

    $persentaseKehadiran = $statistikBulanIni['total_hari'] > 0 ?
        round(($statistikBulanIni['hadir'] / $statistikBulanIni['total_hari']) * 100, 1) : 0;

    // Absensi hari ini
    $today = date('Y-m-d');
    try {
        $absensiHariIniQuery = "SELECT status FROM absensi WHERE siswa_id = :siswa_id AND tanggal = :tanggal";
        $stmt = $db->prepare($absensiHariIniQuery);
        $stmt->bindParam(':siswa_id', $siswa_id);
        $stmt->bindParam(':tanggal', $today);
        $stmt->execute();
        $absensiHariIni = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $absensiHariIni = false;
        error_log("Error getting today's attendance: " . $e->getMessage());
    }

    // Riwayat absensi terbaru
    try {
        $riwayatQuery = "
            SELECT a.tanggal, a.waktu, a.status, a.keterangan
            FROM absensi a 
            WHERE a.siswa_id = :siswa_id 
            ORDER BY a.tanggal DESC, a.waktu DESC 
            LIMIT 5
        ";
        $stmt = $db->prepare($riwayatQuery);
        $stmt->bindParam(':siswa_id', $siswa_id);
        $stmt->execute();
        $riwayatAbsensi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $riwayatAbsensi = [];
        error_log("Error getting attendance history: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .nav-link.disabled {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            cursor: default;
            opacity: 0.8;
        }
    </style>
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
                    <a href="dashboard.php" class="nav-link active">
                        <span class="nav-icon">📊</span> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="list-guru.php" class="nav-link">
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
                        <a href="profile-siswa.php" class="nav-link ">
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
                    <div class="welcome-text">
                        <h2 id="welcome-message">
                            Selamat Datang, <?php echo htmlspecialchars($userName); ?>!
                            <span style="font-size: 0.8em; color: #666;">
                                (<?php echo $userRole === 'guru' ? 'Guru' : 'Siswa'; ?>)
                            </span>
                        </h2>
                        <p id="current-date">Hari ini, <?php echo $tanggalFormatted; ?></p>
                        <?php if ($userRole === 'siswa' && isset($siswaData['nama_kelas'])): ?>
                            <p style="margin-top: 5px; font-size: 0.9em;">
                                Kelas: <?php echo htmlspecialchars($siswaData['nama_kelas']); ?> -
                                <?php echo htmlspecialchars($siswaData['nama_jurusan']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-container">
                <?php if ($userRole === 'guru'): ?>
                    <!-- Stats untuk GURU -->
                    <div class="stat-card">
                        <h3>Total Siswa</h3>
                        <div class="stat-value" id="total-siswa"><?php echo $totalSiswa; ?></div>
                        <div class="stat-desc">Siswa terdaftar</div>
                    </div>
                    <div class="stat-card">
                        <h3>Hadir Hari Ini</h3>
                        <div class="stat-value" id="hadir-hari-ini"><?php echo $hadirHariIni; ?></div>
                        <div class="stat-desc">dari <?php echo $totalAbsensiHariIni; ?> absensi</div>
                    </div>
                    <div class="stat-card">
                        <h3>Tidak Hadir</h3>
                        <div class="stat-value" id="tidak-hadir"><?php echo $tidakHadir; ?></div>
                        <div class="stat-desc">Absen: <?php echo $tidakHadir; ?>, Izin: <?php echo $izinHariIni; ?>, Sakit: <?php echo $sakitHariIni; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Tingkat Kehadiran</h3>
                        <div class="stat-value" id="tingkat-kehadiran"><?php echo $tingkatKehadiran; ?>%</div>
                        <div class="stat-desc">Rata-rata kehadiran</div>
                    </div>
                <?php else: ?>
                    <!-- Stats untuk SISWA -->
                    <div class="stat-card">
                        <h3>Status Hari Ini</h3>
                        <div class="stat-value">
                            <?php if ($absensiHariIni): ?>
                                <span class="<?php echo getStatusClass($absensiHariIni['status']); ?>">
                                    <?php echo $absensiHariIni['status']; ?>
                                </span>
                            <?php else: ?>
                                <span style="color: #dc3545;">Belum Absen</span>
                            <?php endif; ?>
                        </div>
                        <div class="stat-desc">Status kehadiran hari ini</div>
                    </div>
                    <div class="stat-card">
                        <h3>Hadir Bulan Ini</h3>
                        <div class="stat-value" id="hadir-bulan-ini">
                            <?php echo $statistikBulanIni['hadir'] ?? 0; ?> hari
                        </div>
                        <div class="stat-desc">dari <?php echo $statistikBulanIni['total_hari'] ?? 0; ?> hari</div>
                    </div>
                    <div class="stat-card">
                        <h3>Tidak Hadir</h3>
                        <div class="stat-value" id="tidak-hadir-siswa">
                            <?php echo ($statistikBulanIni['absen'] ?? 0) + ($statistikBulanIni['izin'] ?? 0) + ($statistikBulanIni['sakit'] ?? 0); ?> hari
                        </div>
                        <div class="stat-desc">Absen: <?php echo $statistikBulanIni['absen'] ?? 0; ?>, Izin: <?php echo $statistikBulanIni['izin'] ?? 0; ?>, Sakit: <?php echo $statistikBulanIni['sakit'] ?? 0; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Persentase Kehadiran</h3>
                        <div class="stat-value" id="persentase-kehadiran"><?php echo $persentaseKehadiran; ?>%</div>
                        <div class="stat-desc">Bulan <?php echo date('F Y'); ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <!-- Quick Actions -->
            <div class="quick-actions" style="margin-bottom: 30px;">
                <h3>Aksi Cepat</h3>
                <div class="action-buttons">
                    <?php if ($userRole === 'guru'): ?>
                        <a href="generate-qr.php" class="btn btn-primary">
                            <span class="btn-icon">🔲</span> Generate QR Code
                        </a>
                        <a href="kelola-absensi.php" class="btn btn-secondary">
                            <span class="btn-icon">📝</span> Kelola Absensi
                        </a>
                        <a href="laporan-siswa.php" class="btn btn-secondary">
                            <span class="btn-icon">📋</span> Lihat Laporan
                        </a>
                    <?php else: ?>
                        <?php if (!$absensiHariIni): ?>
                            <a href="scan-qr.php" class="btn btn-primary">
                                <span class="btn-icon">📷</span> Scan QR Absensi
                            </a>
                        <?php else: ?>
                            <div class="btn btn-success" style="cursor: default; background-color: #9aa794ff;">
                                <span class="btn-icon">✅</span> Sudah Absen Hari Ini
                            </div>
                        <?php endif; ?>
                        <a href="riwayat-absensi.php" class="btn btn-secondary">
                            <span class="btn-icon">📈</span> Riwayat Absensi
                        </a>
                        <a href="profile-siswa.php" class="btn btn-secondary">
                            <span class="btn-icon">👤</span> Profil Saya
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($userRole === 'guru'): ?>
                <!-- Filter Kelas (hanya untuk guru) -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Filter Berdasarkan Jurusan dan Kelas</h3>
                    </div>
                    <div class="filter-container">
                        <div class="form-group">
                            <label for="filter-jurusan">Jurusan</label>
                            <select id="filter-jurusan" class="form-control">
                                <option value="all">Semua Jurusan</option>
                                <?php foreach ($jurusanData as $jurusan): ?>
                                    <option value="<?php echo htmlspecialchars($jurusan['id']); ?>">
                                        <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="filter-kelas">Kelas</label>
                            <select id="filter-kelas" class="form-control">
                                <option value="all">Semua Kelas</option>
                                <?php foreach ($kelasData as $kelas): ?>
                                    <option value="<?php echo htmlspecialchars($kelas['id']); ?>">
                                        <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Absensi Terkini (hanya untuk guru) -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Aktivitas Absensi Terkini - Hari Ini</h3>
                    </div>
                    <table id="absensi-table">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Waktu Absen</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="absensi-tbody">
                            <?php foreach ($recentActivities as $activity): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($activity['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($activity['nama_kelas']); ?></td>
                                    <td><?php echo $activity['waktu'] ? date('H:i', strtotime($activity['waktu'])) . ' WIB' : '-'; ?></td>
                                    <td>
                                        <span class="<?php echo getStatusClass($activity['status']); ?>">
                                            <?php echo htmlspecialchars($activity['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentActivities)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 20px;">
                                        <p>Tidak ada data absensi hari ini</p>
                                        <small>Belum ada siswa yang melakukan absensi</small>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Riwayat Absensi Terbaru (hanya untuk siswa) -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Riwayat Absensi Terbaru</h3>
                    </div>
                    <table id="riwayat-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="riwayat-tbody">
                            <?php foreach ($riwayatAbsensi as $absensi): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($absensi['tanggal'])); ?></td>
                                    <td><?php echo $absensi['waktu'] ? date('H:i', strtotime($absensi['waktu'])) . ' WIB' : '-'; ?></td>
                                    <td>
                                        <span class="<?php echo getStatusClass($absensi['status']); ?>">
                                            <?php echo htmlspecialchars($absensi['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($absensi['keterangan'] ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($riwayatAbsensi)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 20px;">
                                        <p>Belum ada riwayat absensi</p>
                                        <small>Lakukan absensi pertama Anda</small>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- Footer -->
            <div class="footer">
                <p>© 2025 SMKP AERO DIRGANTARA. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logout confirmation
            document.getElementById('logout-btn').addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin ingin logout?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>

</html>