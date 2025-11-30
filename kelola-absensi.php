<?php
require_once "config.php";
require_once "functions.php";
checkAuth();

$database = new Database();
$db = $database->getConnection();

// Ambil data dari session
$userName = $_SESSION['user_name'] ?? 'Guru';

// Query untuk jurusan dan kelas
$jurusanQuery = "SELECT * FROM jurusan";
$jurusanData = $db->query($jurusanQuery)->fetchAll(PDO::FETCH_ASSOC);

$kelasQuery = "SELECT k.*, j.nama_jurusan FROM kelas k JOIN jurusan j ON k.jurusan_id = j.id";
$kelasData = $db->query($kelasQuery)->fetchAll(PDO::FETCH_ASSOC);

// Proses form input absensi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_absensi'])) {
    $siswa_id = $_POST['siswa_id'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    // Set waktu berdasarkan status
    $waktu = ($status === 'Hadir' || $status === 'Telat') ? date('H:i:s') : null;

    $query = "INSERT INTO absensi (siswa_id, tanggal, waktu, status, keterangan) 
              VALUES (:siswa_id, :tanggal, :waktu, :status, :keterangan)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":siswa_id", $siswa_id);
    $stmt->bindParam(":tanggal", $tanggal);
    $stmt->bindParam(":waktu", $waktu);
    $stmt->bindParam(":status", $status);
    $stmt->bindParam(":keterangan", $keterangan);

    if ($stmt->execute()) {
        $success = "Absensi berhasil disimpan!";
    } else {
        $error = "Gagal menyimpan absensi!";
    }
}

// Proses hapus absensi
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM absensi WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $id);

    if ($stmt->execute()) {
        $success = "Absensi berhasil dihapus!";
    } else {
        $error = "Gagal menghapus absensi!";
    }
}

// Proses filter
$currentJurusanFilter = $_GET['jurusan'] ?? 'all';
$currentKelasFilter = $_GET['kelas'] ?? 'all';
$currentTanggalFilter = $_GET['tanggal'] ?? '';

// Get selected jurusan and kelas for form
$selectedJurusan = $_POST['jurusan_id'] ?? '';
$selectedKelas = $_POST['kelas_id'] ?? '';

// Get kelas berdasarkan jurusan yang dipilih
$kelasByJurusan = [];
if ($selectedJurusan) {
    $kelasQuery = "SELECT * FROM kelas WHERE jurusan_id = :jurusan_id ORDER BY nama_kelas";
    $stmt = $db->prepare($kelasQuery);
    $stmt->bindParam(':jurusan_id', $selectedJurusan);
    $stmt->execute();
    $kelasByJurusan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Jika belum pilih jurusan, tampilkan semua kelas
    $kelasByJurusan = $kelasData;
}

// Get siswa berdasarkan kelas yang dipilih - FIX: tampilkan semua siswa jika belum pilih kelas
$siswaData = [];
if ($selectedKelas) {
    $siswaQuery = "SELECT * FROM siswa WHERE kelas_id = :kelas_id ORDER BY nama";
    $stmt = $db->prepare($siswaQuery);
    $stmt->bindParam(':kelas_id', $selectedKelas);
    $stmt->execute();
    $siswaData = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Jika belum pilih kelas, tampilkan semua siswa
    $siswaQuery = "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.kelas_id = k.id ORDER BY k.nama_kelas, s.nama";
    $siswaData = $db->query($siswaQuery)->fetchAll(PDO::FETCH_ASSOC);
}

// Query data absensi dengan filter
$absensiQuery = "
    SELECT a.*, s.nama as nama_siswa, k.nama_kelas, j.nama_jurusan 
    FROM absensi a 
    JOIN siswa s ON a.siswa_id = s.id 
    JOIN kelas k ON s.kelas_id = k.id 
    JOIN jurusan j ON k.jurusan_id = j.id 
    WHERE 1=1
";

$params = [];

if ($currentJurusanFilter !== 'all') {
    $absensiQuery .= " AND j.id = :jurusan_id";
    $params[':jurusan_id'] = $currentJurusanFilter;
}

if ($currentKelasFilter !== 'all') {
    $absensiQuery .= " AND k.id = :kelas_id";
    $params[':kelas_id'] = $currentKelasFilter;
}

if (!empty($currentTanggalFilter)) {
    $absensiQuery .= " AND a.tanggal = :tanggal";
    $params[':tanggal'] = $currentTanggalFilter;
}

$absensiQuery .= " ORDER BY a.tanggal DESC, a.created_at DESC";

$stmt = $db->prepare($absensiQuery);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$absensiData = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKP AERO DIRGANTARA - Kelola Absensi</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/kelola-absensi.css">
    <style>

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
                    <a href="kelola-absensi.php" class="nav-link active">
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
                        <h2 id="welcome-message">Kelola Absensi</h2>
                        <p id="current-date">Hari ini, <?php echo $tanggalFormatted; ?></p>
                    </div>
                </div>
            </div>

            <!-- Form Input Absensi -->
            <div class="table-container" id="input-absensi">
                <div class="table-header">
                    <h3 class="table-title">Input Absensi Manual</h3>
                </div>

                <?php if (isset($success)): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="filter-container">
                        <div class="form-group">
                            <label for="input-jurusan">Jurusan</label>
                            <select id="input-jurusan" name="jurusan_id" class="form-control" required>
                                <option value="">Pilih Jurusan</option>
                                <?php foreach ($jurusanData as $jurusan): ?>
                                    <option value="<?php echo htmlspecialchars($jurusan['id']); ?>"
                                        <?php echo $selectedJurusan == $jurusan['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="input-kelas">Kelas</label>
                            <select id="input-kelas" name="kelas_id" class="form-control" required>
                                <option value="">Pilih Kelas</option>
                                <?php foreach ($kelasByJurusan as $kelas): ?>
                                    <option value="<?php echo htmlspecialchars($kelas['id']); ?>"
                                        <?php echo $selectedKelas == $kelas['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="filter-container">
                        <div class="form-group">
                            <label for="input-tanggal">Tanggal</label>
                            <input type="date" id="input-tanggal" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="input-status">Status Kehadiran</label>
                            <select id="input-status" name="status" class="form-control" required>
                                <option value="">Pilih Status</option>
                                <option value="Hadir">Hadir</option>
                                <option value="Absen">Absen</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Telat">Telat</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="input-siswa">Nama Siswa</label>
                        <select id="input-siswa" name="siswa_id" class="form-control" required>
                            <option value="">Pilih Siswa</option>
                            <?php foreach ($siswaData as $siswa): ?>
                                <option value="<?php echo htmlspecialchars($siswa['id']); ?>">
                                    <?php echo htmlspecialchars($siswa['nama']); ?>
                                    <?php if (!$selectedKelas): ?>
                                        (<?php echo htmlspecialchars($siswa['nama_kelas']); ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!$selectedKelas): ?>
                            <small style="color: #666; font-style: italic;">*Menampilkan semua siswa. Pilih kelas terlebih dahulu untuk memfilter.</small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="input-keterangan">Keterangan (Opsional)</label>
                        <textarea id="input-keterangan" name="keterangan" class="form-control" placeholder="Masukkan keterangan jika diperlukan"></textarea>
                    </div>
                    <button type="submit" name="submit_absensi" class="btn btn-primary">Simpan Absensi</button>
                    <button type="button" class="btn btn-secondary form-refresh-btn" onclick="window.location.href='kelola-absensi.php'">Refresh Form</button>
                </form>
            </div>

            <!-- Filter Daftar Absensi -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Filter Daftar Absensi</h3>
                </div>
                <form method="GET" action="">
                    <div class="filter-container">
                        <div class="form-group">
                            <label for="filter-jurusan">Jurusan</label>
                            <select id="filter-jurusan" name="jurusan" class="form-control">
                                <option value="all">Semua Jurusan</option>
                                <?php foreach ($jurusanData as $jurusan): ?>
                                    <option value="<?php echo htmlspecialchars($jurusan['id']); ?>" <?php echo $currentJurusanFilter == $jurusan['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="filter-kelas">Kelas</label>
                            <select id="filter-kelas" name="kelas" class="form-control">
                                <option value="all">Semua Kelas</option>
                                <?php foreach ($kelasData as $kelas): ?>
                                    <option value="<?php echo htmlspecialchars($kelas['id']); ?>" <?php echo $currentKelasFilter == $kelas['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="filter-tanggal">Tanggal</label>
                            <input type="date" id="filter-tanggal" name="tanggal" class="form-control" value="<?php echo $currentTanggalFilter; ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-secondary">Terapkan Filter</button>
                    <a href="kelola-absensi.php" class="btn btn-secondary">Reset Filter</a>
                </form>
            </div>

            <!-- Daftar Absensi Hari Ini -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Daftar Absensi</h3>
                    <div>
                        <button class="btn btn-secondary" onclick="alert('Fitur export akan segera tersedia!')">Export Data</button>
                        <a href="#input-absensi" class="btn btn-primary">Tambah Absensi</a>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="daftar-absensi">
                        <?php foreach ($absensiData as $absensi): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($absensi['nama_siswa']); ?></td>
                                <td><?php echo htmlspecialchars($absensi['nama_kelas']); ?></td>
                                <td><?php echo formatTanggal($absensi['tanggal']); ?></td>
                                <td><?php echo $absensi['waktu'] ? date('H:i', strtotime($absensi['waktu'])) . ' WIB' : '-'; ?></td>
                                <td>
                                    <span class="<?php echo getStatusClass($absensi['status']); ?>">
                                        <?php echo htmlspecialchars($absensi['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($absensi['keterangan'] ?: '-'); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $absensi['id']; ?>" class="btn-small edit-btn">Edit</a>
                                    <a href="?hapus=<?php echo $absensi['id']; ?>" class="btn-small delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus absensi ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($absensiData)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Tidak ada data absensi untuk filter yang dipilih</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2025 SMKP AERO DIRGANTARA. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>
</body>

</html>