<?php
require_once 'functions.php';
checkAuth();

// Pastikan hanya siswa yang bisa mengakses
if (!isUserSiswa($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$siswa_id = $_SESSION['user_id'];
$userRole = $_SESSION['user_role'];

// Ambil data siswa
$profile = getSiswaProfile($siswa_id);

// Filter berdasarkan bulan dan tahun
$current_month = date('n');
$current_year = date('Y');
$selected_bulan = $_GET['bulan'] ?? $current_month;
$selected_tahun = $_GET['tahun'] ?? $current_year;

// Ambil riwayat absensi berdasarkan filter
$conn = getDatabaseConnection();
$riwayat = [];
$statistik_bulan = [];

if ($conn) {
    try {
        // Query untuk riwayat absensi
        $sql = "SELECT a.tanggal, a.waktu, a.status, a.keterangan, g.nama as guru_nama
                FROM absensi a 
                LEFT JOIN guru g ON a.guru_id = g.id 
                WHERE a.siswa_id = :siswa_id 
                AND MONTH(a.tanggal) = :bulan 
                AND YEAR(a.tanggal) = :tahun
                ORDER BY a.tanggal DESC, a.waktu DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':siswa_id' => $siswa_id,
            ':bulan' => $selected_bulan,
            ':tahun' => $selected_tahun
        ]);
        $riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Query untuk statistik bulan ini
        $stat_sql = "SELECT 
                        COUNT(*) as total_hari,
                        SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                        SUM(CASE WHEN status = 'Telat' THEN 1 ELSE 0 END) as telat,
                        SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END) as izin,
                        SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                        SUM(CASE WHEN status = 'Absen' THEN 1 ELSE 0 END) as absen
                    FROM absensi 
                    WHERE siswa_id = :siswa_id 
                    AND MONTH(tanggal) = :bulan 
                    AND YEAR(tanggal) = :tahun";

        $stmt = $conn->prepare($stat_sql);
        $stmt->execute([
            ':siswa_id' => $siswa_id,
            ':bulan' => $selected_bulan,
            ':tahun' => $selected_tahun
        ]);
        $statistik_bulan = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting attendance history: " . $e->getMessage());
    }
}

// Hitung persentase kehadiran
$total_hari_aktif = getTotalHariAktif($selected_bulan, $selected_tahun);
$total_hadir = ($statistik_bulan['hadir'] ?? 0) + ($statistik_bulan['telat'] ?? 0);
$persentase_kehadiran = $total_hari_aktif > 0 ? round(($total_hadir / $total_hari_aktif) * 100, 2) : 0;

// Cek apakah sudah absen hari ini
$today = date('Y-m-d');
$absensiHariIni = false;
if ($conn) {
    try {
        $sql = "SELECT COUNT(*) as count FROM absensi WHERE siswa_id = :siswa_id AND tanggal = :tanggal";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':siswa_id' => $siswa_id, ':tanggal' => $today]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $absensiHariIni = $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Error checking today's attendance: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Riwayat Absensi</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/riwayat-absensi.css">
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
                    <a href="riwayat-absensi.php" class="nav-link active">
                        <span class="nav-icon">📈</span> Riwayat Absensi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile-siswa.php" class="nav-link">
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
                        <?php echo displayFoto($profile['foto'] ?? null, $profile['nama'] ?? 'S', 'small'); ?>
                    </div>
                    <div class="welcome-text">
                        <h2>Riwayat Absensi</h2>
                        <p><?php echo date('l, d F Y'); ?></p>
                        <?php if (isset($profile['nama_kelas'])): ?>
                            <p style="margin-top: 5px; font-size: 0.9em;">
                                Kelas: <?php echo htmlspecialchars($profile['nama_kelas']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Statistik Bulan Ini -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">
                        Statistik Kehadiran -
                        <?php
                        $bulan_list = [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember'
                        ];
                        echo $bulan_list[$selected_bulan] . ' ' . $selected_tahun;
                        ?>
                    </h3>
                </div>
                <div class="statistik-container">
                    <div class="statistik-item">
                        <div class="statistik-value status-hadir"><?php echo $statistik_bulan['hadir'] ?? 0; ?></div>
                        <div class="statistik-label">Hadir</div>
                    </div>
                    <div class="statistik-item">
                        <div class="statistik-value status-telat"><?php echo $statistik_bulan['telat'] ?? 0; ?></div>
                        <div class="statistik-label">Telat</div>
                    </div>
                    <div class="statistik-item">
                        <div class="statistik-value status-izin"><?php echo $statistik_bulan['izin'] ?? 0; ?></div>
                        <div class="statistik-label">Izin</div>
                    </div>
                    <div class="statistik-item">
                        <div class="statistik-value status-sakit"><?php echo $statistik_bulan['sakit'] ?? 0; ?></div>
                        <div class="statistik-label">Sakit</div>
                    </div>
                    <div class="statistik-item">
                        <div class="statistik-value status-absen"><?php echo $statistik_bulan['absen'] ?? 0; ?></div>
                        <div class="statistik-label">Absen</div>
                    </div>
                    <div class="statistik-item">
                        <div class="statistik-value" style="color: #007bff;">
                            <?php echo $persentase_kehadiran; ?>%
                        </div>
                        <div class="statistik-label">Persentase</div>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 1rem; color: #666;">
                    <small>Total Hari Aktif: <?php echo $total_hari_aktif; ?> hari | Total Record: <?php echo $statistik_bulan['total_hari'] ?? 0; ?> hari</small>
                </div>
            </div>

            <!-- Filter -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Filter Riwayat</h3>
                </div>
                <form method="GET" action="riwayat-absensi.php" class="filter-container">
                    <div class="form-group">
                        <label for="bulan">Bulan</label>
                        <select id="bulan" name="bulan" class="form-control">
                            <?php
                            $bulan_list = [
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember'
                            ];
                            foreach ($bulan_list as $num => $nama): ?>
                                <option value="<?php echo $num; ?>"
                                    <?php echo $selected_bulan == $num ? 'selected' : ''; ?>>
                                    <?php echo $nama; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tahun">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control">
                            <?php for ($year = 2024; $year <= 2025; $year++): ?>
                                <option value="<?php echo $year; ?>"
                                    <?php echo $selected_tahun == $year ? 'selected' : ''; ?>>
                                    <?php echo $year; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group" style="align-self: end;">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                        <a href="riwayat-absensi.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Tabel Riwayat -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Riwayat Absensi Saya</h3>
                    <div class="export-buttons">
                        <button class="btn btn-secondary" onclick="exportToExcel()">Export Excel</button>
                    </div>
                </div>

                <?php if (!empty($riwayat)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Hari</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th>Guru</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $hari_indonesia = [
                                    'Sunday' => 'Minggu',
                                    'Monday' => 'Senin',
                                    'Tuesday' => 'Selasa',
                                    'Wednesday' => 'Rabu',
                                    'Thursday' => 'Kamis',
                                    'Friday' => 'Jumat',
                                    'Saturday' => 'Sabtu'
                                ];

                                foreach ($riwayat as $absensi):
                                    $hari = date('l', strtotime($absensi['tanggal']));
                                ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($absensi['tanggal'])); ?></td>
                                        <td><?php echo $hari_indonesia[$hari]; ?></td>
                                        <td><?php echo $absensi['waktu'] ? date('H:i', strtotime($absensi['waktu'])) . ' WIB' : '-'; ?></td>
                                        <td>
                                            <span class="<?php echo getStatusClass($absensi['status']); ?>">
                                                <?php echo htmlspecialchars($absensi['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($absensi['guru_nama'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($absensi['keterangan'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon">📊</div>
                        <h3>Belum Ada Riwayat Absensi</h3>
                        <p>Tidak ada data absensi untuk periode yang dipilih.</p>
                        <?php if (!$absensiHariIni): ?>
                            <a href="scan-qr.php" class="btn btn-primary">Lakukan Absensi Sekarang</a>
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
        function exportToExcel() {
            const table = document.querySelector('.data-table');
            if (!table) {
                alert('Tidak ada data untuk di-export');
                return;
            }

            const html = table.outerHTML;
            const url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'riwayat-absensi-<?php echo $selected_bulan . '-' . $selected_tahun; ?>.xls';
            link.click();
        }

        // Auto submit form ketika filter berubah
        document.getElementById('bulan').addEventListener('change', function() {
            this.form.submit();
        });

        document.getElementById('tahun').addEventListener('change', function() {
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