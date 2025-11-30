<?php
require_once 'functions.php';
checkAuth();

// Pastikan hanya guru yang bisa mengakses
if (!isUserGuru($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$kelas_list = getAllKelas();

// Set default filter
$current_month = date('n');
$current_year = date('Y');
$selected_kelas = $_GET['kelas'] ?? 'all';
$selected_bulan = $_GET['bulan'] ?? $current_month;
$selected_tahun = $_GET['tahun'] ?? $current_year;

// Ambil data laporan
$laporan_data = getLaporanKehadiran($selected_kelas, $selected_bulan, $selected_tahun);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Laporan Siswa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/laporan-siswa.css">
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
                    <a href="laporan-siswa.php" class="nav-link active">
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
                        <h2 id="welcome-message">Laporan Siswa</h2>
                        <p id="current-date"><?php echo date('l, d F Y'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Filter Laporan -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Filter Laporan</h3>
                </div>
                <form method="GET" action="laporan-siswa.php" id="filter-form">
                    <div class="filter-container">
                        <div class="form-group">
                            <label for="laporan-kelas">Kelas</label>
                            <select id="laporan-kelas" name="kelas" class="form-control">
                                <option value="all">Semua Kelas</option>
                                <?php foreach ($kelas_list as $kelas): ?>
                                    <option value="<?php echo $kelas['id']; ?>"
                                        <?php echo $selected_kelas == $kelas['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="laporan-bulan">Bulan</label>
                            <select id="laporan-bulan" name="bulan" class="form-control">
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
                            <label for="laporan-tahun">Tahun</label>
                            <select id="laporan-tahun" name="tahun" class="form-control">
                                <?php for ($year = 2024; $year <= 2025; $year++): ?>
                                    <option value="<?php echo $year; ?>"
                                        <?php echo $selected_tahun == $year ? 'selected' : ''; ?>>
                                        <?php echo $year; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Generate Laporan</button>
                </form>
            </div>

            <!-- Laporan Kehadiran -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title" id="judul-laporan">
                        Rekap Kehadiran Siswa -
                        <?php echo $bulan_list[$selected_bulan] . ' ' . $selected_tahun; ?>
                        <?php if ($selected_kelas !== 'all'): ?>
                            - Kelas: <?php
                                        $kelas_nama = 'Semua Kelas';
                                        foreach ($kelas_list as $kelas) {
                                            if ($kelas['id'] == $selected_kelas) {
                                                $kelas_nama = $kelas['nama_kelas'];
                                                break;
                                            }
                                        }
                                        echo htmlspecialchars($kelas_nama);
                                        ?>
                        <?php endif; ?>
                    </h3>
                    <div class="export-buttons">
                        <button class="btn btn-secondary" id="export-pdf">Export PDF</button>
                        <button class="btn btn-success" id="export-excel">Export Excel</button>
                    </div>
                </div>

                <?php if (empty($laporan_data)): ?>
                    <div class="loading">
                        <p>Tidak ada data kehadiran untuk periode yang dipilih.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table id="tabel-laporan" class="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Hadir</th>
                                    <th>Telat</th>
                                    <th>Izin</th>
                                    <th>Sakit</th>
                                    <th>Absen</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody id="body-laporan">
                                <?php
                                $no = 1;
                                $total_hari_aktif = getTotalHariAktif($selected_bulan, $selected_tahun);
                                foreach ($laporan_data as $siswa):
                                    $persentase_class = '';
                                    if ($siswa['persentase'] >= 80) {
                                        $persentase_class = 'persentase-tinggi';
                                    } elseif ($siswa['persentase'] >= 60) {
                                        $persentase_class = 'persentase-sedang';
                                    } else {
                                        $persentase_class = 'persentase-rendah';
                                    }
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($siswa['siswa_nama']); ?></td>
                                        <td><?php echo htmlspecialchars($siswa['nama_kelas']); ?></td>
                                        <td class="status-hadir"><?php echo $siswa['hadir']; ?></td>
                                        <td class="status-telat"><?php echo $siswa['telat']; ?></td>
                                        <td class="status-izin"><?php echo $siswa['izin']; ?></td>
                                        <td class="status-sakit"><?php echo $siswa['sakit']; ?></td>
                                        <td class="status-absen"><?php echo $siswa['absen']; ?></td>
                                        <td class="<?php echo $persentase_class; ?>">
                                            <?php echo $siswa['persentase']; ?>%
                                        </td>

                                    </tr>

                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align: right; font-weight: bold;">Total Hari Aktif:</td>
                                    <td colspan="7" style="font-weight: bold;">
                                        <?php echo $total_hari_aktif; ?> hari
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2025 SMKP AERO DIRGANTARA. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>

</body>

</html>