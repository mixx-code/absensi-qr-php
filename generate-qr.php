<?php
require_once 'config.php';
require_once 'functions.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Cek role user
$user_role = getUserRole($_SESSION['user_id']);

// Hanya guru yang boleh akses
if ($user_role !== 'guru') {
    echo "<script>
        alert('Akses ditolak! Hanya guru yang dapat generate QR code.');
        window.location.href = 'dashboard.php';
    </script>";
    exit;
}

$error = '';
$qr_path = '';
$timestamp = time();
$expiry_time = $timestamp + QR_CODE_VALIDITY;

// Dapatkan nama guru
$guru_name = getUserName($_SESSION['user_id'], 'guru');

try {
    // Generate token dan QR code
    $token = generateAttendanceToken();

    // Simpan session untuk validasi
    $_SESSION['qr_token'] = $token;
    $_SESSION['qr_timestamp'] = $timestamp;
    $_SESSION['user_role'] = $user_role;

    // Data untuk QR code
    $qr_data = json_encode([
        'token' => $token,
        'timestamp' => $timestamp,
        'guru_id' => $_SESSION['user_id'],
        'guru_name' => $guru_name,
        'type' => 'attendance'
    ]);

    // Generate QR code
    $filename = 'attendance_' . $timestamp . '_' . $_SESSION['user_id'] . '.png';
    $qr_path = generateQRCode($qr_data, $filename);

    // Cek jika QR berhasil dibuat
    if (!$qr_path || !file_exists($qr_path)) {
        $error = "QR code gagal digenerate, tetapi token tetap valid";
    }

    // Bersihkan QR code lama
    cleanOldQRCodes();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate QR Code - Absensi</title>
    <link rel="stylesheet" href="assets/css/generate-qr.css">
</head>

<body>
    <div class="container">
        <div class="header fade-in">
            <h1>🎯 Generate QR Code Absensi</h1>
            <p>Selamat datang, <strong><?php echo htmlspecialchars($guru_name); ?></strong> 👨‍🏫</p>
        </div>

        <div class="main-content fade-in">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <span class="icon">⚠️</span>
                    <strong>Peringatan:</strong> <?php echo $error; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-success">
                    <span class="icon">✅</span>
                    <strong>Berhasil!</strong> QR Code berhasil digenerate dan siap digunakan.
                </div>
            <?php endif; ?>

            <div class="qr-section">
                <!-- Informasi Card -->
                <div class="info-card">
                    <h3 style="margin-bottom: 20px; color: #007bff;">📋 Informasi Absensi</h3>
                    <div class="info-item">
                        <span class="info-label">👨‍🏫 Guru:</span>
                        <span class="info-value"><?php echo htmlspecialchars($guru_name); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">📊 Status:</span>
                        <span class="<?php echo $error ? 'status-error' : 'status-active'; ?>">
                            <?php echo $error ? '❌ Error' : '✅ AKTIF'; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">🔐 Token:</span>
                        <span class="info-value"><code><?php echo substr($token ?? 'N/A', 0, 12) . '...'; ?></code></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">🕐 Dibuat:</span>
                        <span class="info-value"><?php echo date('H:i:s', $timestamp); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">⏰ Berlaku hingga:</span>
                        <span class="info-value"><?php echo date('H:i:s', $expiry_time); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">⏱️ Durasi:</span>
                        <span class="info-value"><?php echo round(QR_CODE_VALIDITY / 60); ?> menit</span>
                    </div>
                </div>

                <!-- QR Code Card -->
                <?php if (!$error && $qr_path && file_exists($qr_path)): ?>
                    <div class="qr-card">
                        <h3 style="margin-bottom: 20px; color: #007bff;">📷 QR Code</h3>
                        <div class="qr-code pulse">
                            <img src="<?php echo $qr_path; ?>?t=<?php echo time(); ?>" alt="QR Code Absensi">
                        </div>
                        <p class="qr-instruction">
                            <span class="icon">📱</span> Arahkan kamera siswa ke QR code untuk absensi
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Token Section -->
            <?php if (isset($token)): ?>
                <div class="token-section">
                    <h3><span class="icon">⌨️</span> Manual Entry Token</h3>
                    <p style="color: #856404; margin-bottom: 15px;">
                        Berikan token berikut kepada siswa untuk absensi manual (jika kamera tidak bisa digunakan):
                    </p>
                    <div class="token-box" onclick="copyToken()">
                        <?php echo $token; ?>
                    </div>
                    <p class="token-copy">🔹 Klik token untuk menyalin ke clipboard</p>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button onclick="refreshQRCode()" class="btn btn-primary">
                    <span class="icon">🔄</span> Generate Ulang QR Code
                </button>
                <a href="dashboard.php" class="btn btn-secondary">
                    <span class="icon">📊</span> Kembali ke Dashboard
                </a>
            </div>

            <!-- Timer Section -->
            <?php if (!$error): ?>
                <div class="timer-section">
                    <p class="timer-text">⏳ QR Code akan kadaluarsa dalam:</p>
                    <div id="countdown"><?php echo QR_CODE_VALIDITY; ?></div>
                    <p style="color: #0c5460; margin-top: 10px; font-size: 0.9rem;">
                        Setelah waktu habis, generate QR code baru untuk sesi absensi berikutnya
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        <?php if (!$error): ?>
            let timeLeft = <?php echo QR_CODE_VALIDITY; ?>;

            function updateCountdown() {
                timeLeft--;
                const countdownElement = document.getElementById('countdown');
                countdownElement.textContent = timeLeft;

                // Ubah warna berdasarkan waktu
                if (timeLeft <= 60) {
                    countdownElement.style.color = '#dc3545';
                    countdownElement.classList.add('pulse');
                } else if (timeLeft <= 120) {
                    countdownElement.style.color = '#ffc107';
                }

                if (timeLeft <= 0) {
                    document.querySelector('.status-active').textContent = '❌ KADALUARSA';
                    document.querySelector('.status-active').className = 'status-error';
                    clearInterval(countdownInterval);

                    // Notifikasi
                    if (Notification.permission === 'granted') {
                        new Notification('QR Code Kadaluarsa', {
                            body: 'QR code absensi telah kadaluarsa. Generate ulang untuk melanjutkan.',
                            icon: '/favicon.ico'
                        });
                    }
                }
            }

            const countdownInterval = setInterval(updateCountdown, 1000);
        <?php endif; ?>

        function refreshQRCode() {
            if (confirm('Generate QR code baru? QR code saat ini akan menjadi tidak valid dan siswa tidak bisa absen dengan token ini.')) {
                window.location.href = 'generate-qr.php?refresh=' + Date.now();
            }
        }

        function copyToken() {
            const tokenText = '<?php echo $token ?? ""; ?>';

            navigator.clipboard.writeText(tokenText).then(function() {
                const tokenBox = document.querySelector('.token-box');
                const originalText = tokenBox.textContent;
                const originalBackground = tokenBox.style.background;

                tokenBox.textContent = '✅ Token berhasil disalin!';
                tokenBox.style.background = 'linear-gradient(135deg, #d4edda, #c3e6cb)';
                tokenBox.style.color = '#155724';

                setTimeout(() => {
                    tokenBox.textContent = originalText;
                    tokenBox.style.background = originalBackground;
                    tokenBox.style.color = '#495057';
                }, 2000);
            }).catch(function(err) {
                alert('Gagal menyalin token: ' + err);
            });
        }

        // Minta izin notifikasi
        document.addEventListener('DOMContentLoaded', function() {
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission();
            }

            // Auto-scroll ke QR code
            const qrCode = document.querySelector('.qr-code');
            if (qrCode) {
                qrCode.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });
    </script>
</body>

</html>