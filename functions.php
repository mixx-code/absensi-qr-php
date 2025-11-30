<?php
require_once 'config.php';

// ==================== BASIC FUNCTIONS ====================

function formatTanggal($tanggal)
{
    return date('d/m/Y', strtotime($tanggal));
}

function isLoggedIn()
{
    return isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
}

function redirectToLogin()
{
    header("Location: login.php");
    exit();
}

function checkAuth()
{
    if (!isLoggedIn()) {
        redirectToLogin();
    }
}

function getStatusClass($status)
{
    switch ($status) {
        case 'Hadir':
            return 'status-hadir';
        case 'Absen':
            return 'status-absen';
        case 'Telat':
        case 'Izin':
        case 'Sakit':
            return 'status-telat';
        default:
            return '';
    }
}

// ==================== DATABASE CONNECTION ====================

function getDatabaseConnection()
{
    $database = new Database();
    return $database->getConnection();
}

// ==================== USER MANAGEMENT ====================

function getUserRole($user_id)
{
    // Cek dari session dulu
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'unknown') {
        return $_SESSION['user_role'];
    }

    $conn = getDatabaseConnection();
    if (!$conn) return 'unknown';

    try {
        // Cek di tabel guru
        $sql = "SELECT id FROM guru WHERE id = :user_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['user_role'] = 'guru';
            return 'guru';
        }

        // Cek di tabel siswa
        $sql = "SELECT id FROM siswa WHERE id = :user_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['user_role'] = 'siswa';
            return 'siswa';
        }

        return 'unknown';
    } catch (PDOException $e) {
        error_log("ERROR getUserRole: " . $e->getMessage());
        return 'unknown';
    }
}

function getUserName($user_id, $role = null)
{
    if (!$role) {
        $role = getUserRole($user_id);
    }

    $conn = getDatabaseConnection();
    if (!$conn) return 'Unknown';

    try {
        if ($role === 'guru') {
            $sql = "SELECT nama FROM guru WHERE id = :user_id";
        } else {
            $sql = "SELECT nama FROM siswa WHERE id = :user_id";
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['nama'] : 'Unknown';
    } catch (PDOException $e) {
        error_log("ERROR getUserName: " . $e->getMessage());
        return 'Unknown';
    }
}

function isUserGuru($user_id)
{
    return getUserRole($user_id) === 'guru';
}

function isUserSiswa($user_id)
{
    return getUserRole($user_id) === 'siswa';
}

// ==================== AUTHENTICATION ====================

function validateGuruLogin($username, $password)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "SELECT id, nama, username, password FROM guru WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $user['role'] = 'guru';
                return $user;
            }
        }
        return false;
    } catch (PDOException $e) {
        error_log("ERROR validateGuruLogin: " . $e->getMessage());
        return false;
    }
}

function validateSiswaLogin($username, $password)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "SELECT id, nama, username, password, kelas_id FROM siswa WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $user['role'] = 'siswa';
                return $user;
            }
        }
        return false;
    } catch (PDOException $e) {
        error_log("ERROR validateSiswaLogin: " . $e->getMessage());
        return false;
    }
}

function validateLogin($username, $password)
{
    // Cek guru dulu
    $user = validateGuruLogin($username, $password);
    if ($user) return $user;

    // Cek siswa
    $user = validateSiswaLogin($username, $password);
    if ($user) return $user;

    return false;
}

function setupUserSession($user)
{
    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_name'] = $user['nama'];
    $_SESSION['user_role'] = $user['role'];

    if ($user['role'] === 'siswa') {
        $_SESSION['kelas_id'] = $user['kelas_id'] ?? null;
    }
}

// ==================== QR CODE & ATTENDANCE ====================

function generateAttendanceToken()
{
    return bin2hex(random_bytes(16));
}

function isQRCodeValid($timestamp)
{
    $current_time = time();
    $qr_time = $timestamp;
    $time_diff = $current_time - $qr_time;
    return $time_diff <= 300; // 300 detik = 5 menit
}

function recordAttendance($siswa_id, $guru_id, $token)
{
    $conn = getDatabaseConnection();
    if (!$conn) {
        error_log("ERROR: Database connection is null");
        return false;
    }

    try {
        // Dapatkan nama guru untuk disimpan di keterangan
        $guru_name = getUserName($guru_id, 'guru');

        // PERBAIKAN: Gunakan named parameter untuk semua value
        $sql = "INSERT INTO absensi (siswa_id, tanggal, waktu, status, keterangan, token, guru_id) 
                VALUES (:siswa_id, CURDATE(), CURTIME(), 'Hadir', :keterangan, :token, :guru_id)";

        $stmt = $conn->prepare($sql);

        // Simpan semua informasi penting di keterangan
        $keterangan = "Absensi via QR Code - Guru: $guru_name";

        $result = $stmt->execute([
            ':siswa_id' => $siswa_id,
            ':keterangan' => $keterangan,
            ':token' => $token,
            ':guru_id' => $guru_id
        ]);

        if ($result) {
            error_log("SUCCESS: Absensi dicatat - Siswa: $siswa_id, Guru: $guru_id, Token: $token");
        } else {
            error_log("ERROR: Gagal execute query absensi");
            error_log("ERROR Info: " . implode(", ", $stmt->errorInfo()));
        }

        return $result;
    } catch (PDOException $e) {
        error_log("ERROR recordAttendance: " . $e->getMessage());
        return false;
    }
}

function hasAlreadyAttended($siswa_id, $token)
{
    $conn = getDatabaseConnection();
    if (!$conn) {
        error_log("ERROR: Database connection is null");
        return false;
    }

    try {
        // PERBAIKAN: Sekarang bisa cek langsung di kolom token
        $sql = "SELECT COUNT(*) as count FROM absensi 
                WHERE siswa_id = :siswa_id AND token = :token AND tanggal = CURDATE()";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':siswa_id' => $siswa_id,
            ':token' => $token
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = $row['count'] > 0;

        if ($count) {
            error_log("INFO: Siswa $siswa_id sudah absen dengan token $token");
        }

        return $count;
    } catch (PDOException $e) {
        error_log("ERROR hasAlreadyAttended: " . $e->getMessage());
        return false;
    }
}

function generateQRCodeImage($data, $filename)
{
    $filepath = QR_CODE_DIR . $filename;

    // Gunakan API external untuk generate QR code
    $api_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($data) . "&format=png&margin=10";

    try {
        $context = stream_context_create([
            'http' => [
                'timeout' => 15,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);

        $qrImage = file_get_contents($api_url, false, $context);

        if ($qrImage !== false && strlen($qrImage) > 1000) {
            file_put_contents($filepath, $qrImage);
            return $filepath;
        }
    } catch (Exception $e) {
        error_log("QR API error: " . $e->getMessage());
    }

    // Fallback ke QuickChart
    return generateQRCodeWithQuickChart($data, $filename);
}

function generateQRCodeWithQuickChart($data, $filename)
{
    $filepath = QR_CODE_DIR . $filename;
    $api_url = "https://quickchart.io/qr?text=" . urlencode($data) . "&size=300&margin=2";

    try {
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'user_agent' => 'PHP QR Generator'
            ]
        ]);

        $qrImage = file_get_contents($api_url, false, $context);

        if ($qrImage !== false && strlen($qrImage) > 500) {
            file_put_contents($filepath, $qrImage);
            return $filepath;
        }
    } catch (Exception $e) {
        error_log("QuickChart API error: " . $e->getMessage());
    }

    return false;
}

function cleanOldQRCodes()
{
    $files = glob(QR_CODE_DIR . 'attendance_*.png');
    $now = time();

    foreach ($files as $file) {
        if (is_file($file) && ($now - filemtime($file) >= 3600)) {
            @unlink($file);
        }
    }
}

// ==================== QR CODE GENERATION FOR GURU ====================

function generateQRCodeData($guru_id)
{
    $token = generateAttendanceToken();
    $timestamp = time();

    $qr_data = [
        'token' => $token,
        'timestamp' => $timestamp,
        'guru_id' => $guru_id,
        'type' => 'attendance'
    ];

    return [
        'token' => $token,
        'qr_data' => json_encode($qr_data),
        'expires_at' => $timestamp + 300 // 5 menit
    ];
}

// ==================== SIMPLE FILE-BASED QR GENERATION ====================

function generateQRCode($data, $filename)
{
    // Coba generate dengan API external
    $result = generateQRCodeImage($data, $filename);

    if ($result) {
        return $result;
    }

    // Jika semua API gagal, buat placeholder
    return createQRPlaceholder($data, $filename);
}

function createQRPlaceholder($data, $filename)
{
    $filepath = QR_CODE_DIR . $filename;

    // Buat gambar placeholder sederhana
    if (function_exists('imagecreate')) {
        $size = 300;
        $image = imagecreate($size, $size);

        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $red = imagecolorallocate($image, 220, 53, 69);

        imagefill($image, 0, 0, $white);

        // Border
        imagerectangle($image, 5, 5, $size - 6, $size - 6, $red);

        // Text
        $text = "QR CODE";
        $text2 = "Scan menggunakan";
        $text3 = "Aplikasi QR Scanner";

        $font_size = 4;
        $text_width = imagefontwidth($font_size) * strlen($text);
        $x = ($size - $text_width) / 2;

        imagestring($image, $font_size, $x, 100, $text, $black);
        imagestring($image, 3, 70, 130, $text2, $black);
        imagestring($image, 3, 60, 150, $text3, $black);

        // Token info
        $token_short = substr(md5($data), 0, 8);
        imagestring($image, 2, 100, 200, "ID: " . $token_short, $red);

        imagepng($image, $filepath);
        imagedestroy($image);

        return $filepath;
    }

    return false;
}

// ==================== PROFILE MANAGEMENT ====================

function getGuruProfile($guru_id)
{
    $conn = getDatabaseConnection();
    if (!$conn) return null;

    try {
        $sql = "SELECT g.*, j.nama_jurusan 
                FROM guru g 
                LEFT JOIN jurusan j ON g.jurusan_id = j.id 
                WHERE g.id = :guru_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':guru_id' => $guru_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getGuruProfile: " . $e->getMessage());
        return null;
    }
}

function updateGuruProfile($guru_id, $data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "UPDATE guru SET 
                nama = :nama,
                nip = :nip,
                email = :email,
                no_telp = :no_telp,
                alamat = :alamat,
                jurusan_id = :jurusan_id
                WHERE id = :guru_id";

        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            ':nama' => $data['nama'],
            ':nip' => $data['nip'],
            ':email' => $data['email'],
            ':no_telp' => $data['no_telp'],
            ':alamat' => $data['alamat'],
            ':jurusan_id' => $data['jurusan_id'],
            ':guru_id' => $guru_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR updateGuruProfile: " . $e->getMessage());
        return false;
    }
}

function updateGuruFoto($guru_id, $foto_data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "UPDATE guru SET foto = :foto WHERE id = :guru_id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            ':foto' => $foto_data,
            ':guru_id' => $guru_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR updateGuruFoto: " . $e->getMessage());
        return false;
    }
}

function changePassword($guru_id, $current_password, $new_password)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        // Verifikasi password lama
        $sql = "SELECT password FROM guru WHERE id = :guru_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':guru_id' => $guru_id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($current_password, $user['password'])) {
            return false;
        }

        // Update password baru
        $sql = "UPDATE guru SET password = :new_password WHERE id = :guru_id";
        $stmt = $conn->prepare($sql);
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        return $stmt->execute([
            ':new_password' => $new_password_hash,
            ':guru_id' => $guru_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR changePassword: " . $e->getMessage());
        return false;
    }
}

function getAllJurusan()
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    try {
        $sql = "SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getAllJurusan: " . $e->getMessage());
        return [];
    }
}

function displayFoto($foto_data, $nama, $size = 'large')
{
    $initial = strtoupper(substr($nama, 0, 2));

    if ($foto_data) {
        $foto_base64 = base64_encode($foto_data);
        $foto_src = 'data:image/jpeg;base64,' . $foto_base64;
        return '<div class="avatar-' . $size . '"><img src="' . $foto_src . '" alt="' . htmlspecialchars($nama) . '"></div>';
    } else {
        return '<div class="avatar-' . $size . '">' . $initial . '</div>';
    }
}

// ==================== REPORT FUNCTIONS ====================

function getAllKelas()
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    try {
        $sql = "SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getAllKelas: " . $e->getMessage());
        return [];
    }
}

function getLaporanKehadiran($kelas_id = null, $bulan = null, $tahun = null)
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    try {
        // Default ke bulan dan tahun saat ini jika tidak ditentukan
        if (!$bulan) $bulan = date('n');
        if (!$tahun) $tahun = date('Y');

        $params = [];
        $whereConditions = [];

        // Query untuk mendapatkan data siswa dan kehadiran
        $sql = "SELECT 
                    s.id as siswa_id,
                    s.nama as siswa_nama,
                    k.nama_kelas,
                    COUNT(a.id) as total_kehadiran,
                    SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN a.status = 'Absen' THEN 1 ELSE 0 END) as absen,
                    SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) as izin,
                    SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN a.status = 'Telat' THEN 1 ELSE 0 END) as telat
                FROM siswa s
                LEFT JOIN kelas k ON s.kelas_id = k.id
                LEFT JOIN absensi a ON s.id = a.siswa_id 
                    AND MONTH(a.tanggal) = :bulan 
                    AND YEAR(a.tanggal) = :tahun
                    AND a.status != ''";

        $params[':bulan'] = $bulan;
        $params[':tahun'] = $tahun;

        // Filter by kelas
        if ($kelas_id && $kelas_id !== 'all') {
            $sql .= " WHERE s.kelas_id = :kelas_id";
            $params[':kelas_id'] = $kelas_id;
        }

        $sql .= " GROUP BY s.id, s.nama, k.nama_kelas
                  ORDER BY k.nama_kelas, s.nama";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Hitung persentase kehadiran
        foreach ($results as &$row) {
            $total_hari_aktif = getTotalHariAktif($bulan, $tahun);
            $total_kehadiran = $row['hadir'] + $row['telat']; // Telat dianggap hadir
            $row['persentase'] = $total_hari_aktif > 0 ? round(($total_kehadiran / $total_hari_aktif) * 100, 2) : 0;
        }

        return $results;
    } catch (PDOException $e) {
        error_log("ERROR getLaporanKehadiran: " . $e->getMessage());
        return [];
    }
}

function getTotalHariAktif($bulan, $tahun)
{
    // Hitung jumlah hari aktif (Senin-Jumat) dalam bulan tertentu
    $total = 0;
    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

    for ($day = 1; $day <= $days_in_month; $day++) {
        $timestamp = mktime(0, 0, 0, $bulan, $day, $tahun);
        $day_of_week = date('N', $timestamp); // 1=Senin, 7=Minggu
        if ($day_of_week >= 1 && $day_of_week <= 5) { // Senin-Jumat
            $total++;
        }
    }

    return $total;
}

function getDetailKehadiranSiswa($siswa_id, $bulan, $tahun)
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    try {
        $sql = "SELECT 
                    tanggal,
                    waktu,
                    status,
                    keterangan,
                    g.nama as guru_nama
                FROM absensi a
                LEFT JOIN guru g ON a.guru_id = g.id
                WHERE a.siswa_id = :siswa_id 
                    AND MONTH(a.tanggal) = :bulan 
                    AND YEAR(a.tanggal) = :tahun
                ORDER BY a.tanggal DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':siswa_id' => $siswa_id,
            ':bulan' => $bulan,
            ':tahun' => $tahun
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getDetailKehadiranSiswa: " . $e->getMessage());
        return [];
    }
}

// ==================== SISWA MANAGEMENT ====================

function getAllSiswa()
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    try {
        $sql = "SELECT s.*, k.nama_kelas 
                FROM siswa s 
                LEFT JOIN kelas k ON s.kelas_id = k.id 
                ORDER BY s.nama";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getAllSiswa: " . $e->getMessage());
        return [];
    }
}

function getSiswaById($siswa_id)
{
    $conn = getDatabaseConnection();
    if (!$conn) return null;

    try {
        $sql = "SELECT s.*, k.nama_kelas 
                FROM siswa s 
                LEFT JOIN kelas k ON s.kelas_id = k.id 
                WHERE s.id = :siswa_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':siswa_id' => $siswa_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getSiswaById: " . $e->getMessage());
        return null;
    }
}

function createSiswa($data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "INSERT INTO siswa (nama, nis, username, password, email, no_telp, alamat, kelas_id, foto) 
                VALUES (:nama, :nis, :username, :password, :email, :no_telp, :alamat, :kelas_id, :foto)";

        $stmt = $conn->prepare($sql);

        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);

        return $stmt->execute([
            ':nama' => $data['nama'],
            ':nis' => $data['nis'],
            ':username' => $data['username'],
            ':password' => $password_hash,
            ':email' => $data['email'],
            ':no_telp' => $data['no_telp'],
            ':alamat' => $data['alamat'],
            ':kelas_id' => $data['kelas_id'],
            ':foto' => $data['foto'] ?? null
        ]);
    } catch (PDOException $e) {
        error_log("ERROR createSiswa: " . $e->getMessage());
        return false;
    }
}

function updateSiswa($siswa_id, $data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "UPDATE siswa SET 
                nama = :nama,
                nis = :nis,
                username = :username,
                email = :email,
                no_telp = :no_telp,
                alamat = :alamat,
                kelas_id = :kelas_id
                WHERE id = :siswa_id";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':nama' => $data['nama'],
            ':nis' => $data['nis'],
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':no_telp' => $data['no_telp'],
            ':alamat' => $data['alamat'],
            ':kelas_id' => $data['kelas_id'],
            ':siswa_id' => $siswa_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR updateSiswa: " . $e->getMessage());
        return false;
    }
}

function updateSiswaFoto($siswa_id, $foto_data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "UPDATE siswa SET foto = :foto WHERE id = :siswa_id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            ':foto' => $foto_data,
            ':siswa_id' => $siswa_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR updateSiswaFoto: " . $e->getMessage());
        return false;
    }
}

function deleteSiswa($siswa_id)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "DELETE FROM siswa WHERE id = :siswa_id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([':siswa_id' => $siswa_id]);
    } catch (PDOException $e) {
        error_log("ERROR deleteSiswa: " . $e->getMessage());
        return false;
    }
}

// ==================== GURU MANAGEMENT ====================

function getAllGuru()
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    try {
        $sql = "SELECT g.*, j.nama_jurusan 
                FROM guru g 
                LEFT JOIN jurusan j ON g.jurusan_id = j.id 
                ORDER BY g.nama";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getAllGuru: " . $e->getMessage());
        return [];
    }
}

function getGuruById($guru_id)
{
    $conn = getDatabaseConnection();
    if (!$conn) return null;

    try {
        $sql = "SELECT g.*, j.nama_jurusan 
                FROM guru g 
                LEFT JOIN jurusan j ON g.jurusan_id = j.id 
                WHERE g.id = :guru_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':guru_id' => $guru_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getGuruById: " . $e->getMessage());
        return null;
    }
}

function createGuru($data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "INSERT INTO guru (nama, nip, username, password, email, no_telp, alamat, jurusan_id, foto) 
                VALUES (:nama, :nip, :username, :password, :email, :no_telp, :alamat, :jurusan_id, :foto)";

        $stmt = $conn->prepare($sql);

        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);

        return $stmt->execute([
            ':nama' => $data['nama'],
            ':nip' => $data['nip'],
            ':username' => $data['username'],
            ':password' => $password_hash,
            ':email' => $data['email'],
            ':no_telp' => $data['no_telp'],
            ':alamat' => $data['alamat'],
            ':jurusan_id' => $data['jurusan_id'],
            ':foto' => $data['foto'] ?? null
        ]);
    } catch (PDOException $e) {
        error_log("ERROR createGuru: " . $e->getMessage());
        return false;
    }
}

function updateGuru($guru_id, $data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "UPDATE guru SET 
                nama = :nama,
                nip = :nip,
                username = :username,
                email = :email,
                no_telp = :no_telp,
                alamat = :alamat,
                jurusan_id = :jurusan_id
                WHERE id = :guru_id";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':nama' => $data['nama'],
            ':nip' => $data['nip'],
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':no_telp' => $data['no_telp'],
            ':alamat' => $data['alamat'],
            ':jurusan_id' => $data['jurusan_id'],
            ':guru_id' => $guru_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR updateGuru: " . $e->getMessage());
        return false;
    }
}

function deleteGuru($guru_id)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "DELETE FROM guru WHERE id = :guru_id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([':guru_id' => $guru_id]);
    } catch (PDOException $e) {
        error_log("ERROR deleteGuru: " . $e->getMessage());
        return false;
    }
}

// ==================== KELAS MANAGEMENT ====================

// function getAllKelas()
// {
//     $conn = getDatabaseConnection();
//     if (!$conn) return [];

//     try {
//         $sql = "SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas";
//         $stmt = $conn->prepare($sql);
//         $stmt->execute();

//         return $stmt->fetchAll(PDO::FETCH_ASSOC);
//     } catch (PDOException $e) {
//         error_log("ERROR getAllKelas: " . $e->getMessage());
//         return [];
//     }
// }

function isUsernameExists($username, $exclude_id = null)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "SELECT COUNT(*) as count FROM (
                SELECT username FROM guru WHERE username = :username
                UNION ALL
                SELECT username FROM siswa WHERE username = :username
                ) as combined";

        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM (
                    SELECT username FROM guru WHERE username = :username AND id != :exclude_id
                    UNION ALL
                    SELECT username FROM siswa WHERE username = :username AND id != :exclude_id
                    ) as combined";
        }

        $stmt = $conn->prepare($sql);

        $params = [':username' => $username];
        if ($exclude_id) {
            $params[':exclude_id'] = $exclude_id;
        }

        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("ERROR isUsernameExists: " . $e->getMessage());
        return false;
    }
}

// ==================== SISWA PROFILE FUNCTIONS ====================

function getSiswaProfile($siswa_id)
{
    $conn = getDatabaseConnection();
    if (!$conn) return null;

    try {
        $sql = "SELECT s.*, k.nama_kelas 
                FROM siswa s 
                LEFT JOIN kelas k ON s.kelas_id = k.id 
                WHERE s.id = :siswa_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':siswa_id' => $siswa_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("ERROR getSiswaProfile: " . $e->getMessage());
        return null;
    }
}

function updateSiswaProfile($siswa_id, $data)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        $sql = "UPDATE siswa SET 
                nama = :nama,
                nis = :nis,
                email = :email,
                no_telp = :no_telp,
                alamat = :alamat,
                kelas_id = :kelas_id
                WHERE id = :siswa_id";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':nama' => $data['nama'],
            ':nis' => $data['nis'],
            ':email' => $data['email'],
            ':no_telp' => $data['no_telp'],
            ':alamat' => $data['alamat'],
            ':kelas_id' => $data['kelas_id'],
            ':siswa_id' => $siswa_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR updateSiswaProfile: " . $e->getMessage());
        return false;
    }
}

function changeSiswaPassword($siswa_id, $current_password, $new_password)
{
    $conn = getDatabaseConnection();
    if (!$conn) return false;

    try {
        // Verifikasi password lama
        $sql = "SELECT password FROM siswa WHERE id = :siswa_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':siswa_id' => $siswa_id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($current_password, $user['password'])) {
            return false;
        }

        // Update password baru
        $sql = "UPDATE siswa SET password = :new_password WHERE id = :siswa_id";
        $stmt = $conn->prepare($sql);
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        return $stmt->execute([
            ':new_password' => $new_password_hash,
            ':siswa_id' => $siswa_id
        ]);
    } catch (PDOException $e) {
        error_log("ERROR changeSiswaPassword: " . $e->getMessage());
        return false;
    }
}

function getStatistikKehadiranSiswa($siswa_id, $bulan = null, $tahun = null)
{
    $conn = getDatabaseConnection();
    if (!$conn) return [];

    if (!$bulan) $bulan = date('n');
    if (!$tahun) $tahun = date('Y');

    try {
        $sql = "SELECT 
                    COUNT(*) as total_kehadiran,
                    SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN status = 'Telat' THEN 1 ELSE 0 END) as telat,
                    SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END) as izin,
                    SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN status = 'Absen' THEN 1 ELSE 0 END) as absen
                FROM absensi 
                WHERE siswa_id = :siswa_id 
                    AND MONTH(tanggal) = :bulan 
                    AND YEAR(tanggal) = :tahun";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':siswa_id' => $siswa_id,
            ':bulan' => $bulan,
            ':tahun' => $tahun
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Hitung persentase
        $total_hari_aktif = getTotalHariAktif($bulan, $tahun);
        $total_hadir = $result['hadir'] + $result['telat'];
        $result['persentase'] = $total_hari_aktif > 0 ? round(($total_hadir / $total_hari_aktif) * 100, 2) : 0;

        return $result;
    } catch (PDOException $e) {
        error_log("ERROR getStatistikKehadiranSiswa: " . $e->getMessage());
        return [];
    }
}