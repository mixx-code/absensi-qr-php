<?php
require_once 'config.php';
require_once 'functions.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_role = $_SESSION['user_role'] ?? 'unknown';

// Cek apakah user adalah siswa
if ($user_role !== 'siswa') {
    echo "<script>
        alert('Akses ditolak! Hanya siswa yang dapat scan QR code.\\nRole Anda: $user_role');
        window.location.href = 'dashboard.php';
    </script>";
    exit;
}

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['qr_data'])) {
        $qr_data = json_decode($_POST['qr_data'], true);

        // Debug informasi
        error_log("QR Data Received: " . print_r($qr_data, true));

        if ($qr_data && isset($qr_data['token']) && isset($qr_data['timestamp']) && isset($qr_data['guru_id'])) {

            // Debug data yang diterima
            error_log("Token: " . $qr_data['token']);
            error_log("Timestamp: " . $qr_data['timestamp']);
            error_log("Guru ID: " . $qr_data['guru_id']);
            error_log("Siswa ID: " . $_SESSION['user_id']);

            if (isQRCodeValid($qr_data['timestamp'])) {

                $attendance_check = hasAlreadyAttended($_SESSION['user_id'], $qr_data['token']);
                error_log("Attendance Check Result: " . ($attendance_check ? 'TRUE' : 'FALSE'));

                if ($attendance_check === null) {
                    $message = '<div class="alert alert-danger">❌ Error: Gagal memeriksa absensi. Silakan refresh halaman.</div>';
                } elseif ($attendance_check) {
                    $message = '<div class="alert alert-warning">⚠️ Anda sudah melakukan absensi dengan QR code ini!</div>';
                } else {
                    $result = recordAttendance($_SESSION['user_id'], $qr_data['guru_id'], $qr_data['token']);
                    error_log("Record Attendance Result: " . ($result ? 'SUCCESS' : 'FAILED'));

                    if ($result) {
                        $message = '<div class="alert alert-success">✅ Absensi berhasil dicatat! Selamat belajar.</div>';
                    } else {
                        $message = '<div class="alert alert-danger">❌ Gagal mencatat absensi. Silakan coba lagi atau hubungi administrator.</div>';
                    }
                }
            } else {
                $message = '<div class="alert alert-danger">⏰ QR Code sudah kadaluarsa! Mintalah QR code baru kepada guru.</div>';
            }
        } else {
            error_log("Invalid QR Data: " . print_r($qr_data, true));
            $message = '<div class="alert alert-danger">❌ QR Code tidak valid! Pastikan Anda scan QR code yang benar.</div>';
        }
    } elseif (isset($_POST['manual_token'])) {
        $manual_token = trim($_POST['manual_token']);

        if (!empty($manual_token)) {
            if (preg_match('/^[a-f0-9]{32}$/i', $manual_token)) {

                $attendance_check = hasAlreadyAttended($_SESSION['user_id'], $manual_token);

                if ($attendance_check === null) {
                    $message = '<div class="alert alert-danger">❌ Error: Gagal memeriksa absensi. Silakan refresh halaman.</div>';
                } elseif ($attendance_check) {
                    $message = '<div class="alert alert-warning">⚠️ Anda sudah melakukan absensi dengan token ini!</div>';
                } else {
                    $guru_id = 1;
                    if (recordAttendance($_SESSION['user_id'], $guru_id, $manual_token)) {
                        $message = '<div class="alert alert-success">✅ Absensi berhasil dicatat dengan token manual! Selamat belajar.</div>';
                    } else {
                        $message = '<div class="alert alert-danger">❌ Gagal mencatat absensi dengan token manual. Silakan coba lagi.</div>';
                    }
                }
            } else {
                $message = '<div class="alert alert-danger">❌ Format token tidak valid! Token harus 32 karakter hexadecimal.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">❌ Harap masukkan token manual!</div>';
        }
    }
}

$siswa_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Code - Absensi</title>
    <!-- Multiple CDN Fallbacks untuk HTML5 QR Code -->
    <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
    <!-- Fallback CDN -->
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode/minified/html5-qrcode.min.js"></script>
    <!-- Another Fallback -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"
        integrity="sha512-..."></script>
    <link rel="stylesheet" href="style-scan-qr.css">
    <style>
        .scan-result {
            text-align: center;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            font-weight: bold;
        }

        .scan-success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #28a745;
        }

        .scan-processing {
            background: #fff3cd;
            color: #856404;
            border: 2px solid #ffc107;
        }

        .scan-error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #dc3545;
        }

        .scanner-overlay {
            position: relative;
        }

        .scan-feedback {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            z-index: 1000;
            display: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-content">
            <h2>📱 Scan QR Code Absensi</h2>

            <div class="user-info">
                <p><strong>👨‍🎓 Siswa:</strong> <?php echo htmlspecialchars($siswa_name); ?></p>
                <p><strong>📱 Status:</strong> <span id="status-text">Menyiapkan scanner...</span></p>
            </div>

            <?php echo $message; ?>

            <!-- Tambahkan elemen untuk feedback scan -->
            <div id="scan-feedback" class="scan-result" style="display: none;">
                <!-- Feedback akan ditampilkan di sini -->
            </div>

            <div class="tab-buttons">
                <button class="tab-button active" onclick="switchTab('scan')">📷 Scan QR Code</button>
                <button class="tab-button" onclick="switchTab('manual')">⌨️ Input Token Manual</button>
            </div>

            <div id="scan-tab" class="tab-content active">
                <div class="scanner-wrapper scanner-overlay">
                    <div id="reader"></div>
                    <div id="scan-overlay" class="scan-feedback">
                        <!-- Overlay feedback -->
                    </div>
                </div>

                <div class="instructions-grid">
                    <div class="instructions-card">
                        <h3>📱 Petunjuk Scan</h3>
                        <div class="step">
                            <div class="step-number">1</div>
                            <div>Arahkan kamera ke QR code guru</div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div>Jaga jarak 20-30 cm dari QR code</div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div>Tunggu scan berhasil (ada bunyi)</div>
                        </div>
                        <div class="step">
                            <div class="step-number">4</div>
                            <div>Pastikan QR code masih berlaku</div>
                        </div>
                    </div>

                    <div class="tips-card">
                        <h3>💡 Tips</h3>
                        <p>• Gunakan kamera belakang</p>
                        <p>• Pencahayaan cukup</p>
                        <p>• Jarak 20-30 cm</p>
                        <p>• Hindari guncangan</p>
                        <p>• QR code harus jelas</p>
                    </div>
                </div>
            </div>

            <div id="manual-tab" class="tab-content">
                <div class="manual-token-section">
                    <h3>⌨️ Input Token Manual</h3>
                    <p>Gunakan jika kamera tidak bisa diakses.</p>

                    <form method="POST">
                        <input type="text" name="manual_token" class="form-control"
                            placeholder="Masukkan 32 karakter token..." maxlength="32"
                            pattern="[a-fA-F0-9]{32}">
                        <small style="color: #666;">Contoh: 5f4dcc3b5aa765d61d8327deb882cf99</small>
                        <button type="submit" class="btn btn-success" style="margin-top: 15px; width: 100%;">
                            ✅ Submit Token
                        </button>
                    </form>
                </div>
            </div>

            <div style="text-align: center; margin-top: 25px;">
                <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        let html5QrcodeScanner = null;
        let isScanning = false;
        let isProcessing = false; // Flag untuk mencegah multiple scan

        document.addEventListener('DOMContentLoaded', function() {
            startScanner();

            const tokenInput = document.querySelector('input[name="manual_token"]');
            if (tokenInput) {
                tokenInput.addEventListener('input', function(e) {
                    let value = e.target.value.toUpperCase().replace(/[^A-F0-9]/g, '');
                    e.target.value = value;
                });
            }
        });

        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            document.getElementById(tabName + '-tab').classList.add('active');
            event.currentTarget.classList.add('active');

            if (tabName === 'scan' && !isScanning) {
                startScanner();
            } else if (tabName !== 'scan' && isScanning) {
                stopScanner();
            }
        }

        async function startScanner() {
            try {
                if (isProcessing) return;

                document.getElementById('status-text').textContent = 'Menyiapkan scanner...';
                hideScanFeedback();

                if (html5QrcodeScanner) {
                    await html5QrcodeScanner.clear();
                }

                if (typeof Html5QrcodeScanner === 'undefined') {
                    throw new Error('Scanner library tidak terload. Refresh halaman.');
                }

                html5QrcodeScanner = new Html5QrcodeScanner("reader", {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    },
                    aspectRatio: 1.0,
                    supportedScanTypes: [
                        Html5QrcodeScanType.SCAN_TYPE_QR_CODE
                    ]
                }, false);

                await html5QrcodeScanner.render(onScanSuccess, onScanFailure, {
                    facingMode: "environment"
                });

                isScanning = true;
                document.getElementById('status-text').textContent = 'Scanner aktif - Arahkan ke QR Code';

            } catch (error) {
                console.error('Error starting scanner:', error);
                document.getElementById('status-text').textContent = 'Error: ' + error.message;
                showScanFeedback('❌ Gagal mengakses kamera. Silakan gunakan input token manual.', 'error');
            }
        }

        async function stopScanner() {
            if (html5QrcodeScanner && isScanning) {
                await html5QrcodeScanner.clear();
                html5QrcodeScanner = null;
                isScanning = false;
            }
            document.getElementById('status-text').textContent = 'Scanner dihentikan';
        }

        function onScanSuccess(decodedText) {
            if (isProcessing) return; // Prevent multiple scans
            isProcessing = true;

            playSuccessSound();
            showScanFeedback('✅ QR Code berhasil di-scan! Memproses absensi...', 'processing');
            document.getElementById('status-text').textContent = 'Memproses absensi...';

            // Stop scanner
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear().then(() => {
                    isScanning = false;
                });
            }

            // Submit form setelah delay singkat
            setTimeout(() => {
                const form = document.createElement('form');
                form.method = 'POST';
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'qr_data';
                input.value = decodedText;
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        }

        function onScanFailure(error) {
            // Abaikan error scan biasa
            // console.log('Scan error:', error);
        }

        function showScanFeedback(message, type) {
            const feedback = document.getElementById('scan-feedback');
            const overlay = document.getElementById('scan-overlay');

            feedback.innerHTML = message;
            feedback.className = 'scan-result';
            overlay.innerHTML = message;
            overlay.className = 'scan-feedback';

            switch (type) {
                case 'success':
                    feedback.classList.add('scan-success');
                    overlay.style.background = 'rgba(40, 167, 69, 0.9)';
                    break;
                case 'error':
                    feedback.classList.add('scan-error');
                    overlay.style.background = 'rgba(220, 53, 69, 0.9)';
                    break;
                case 'processing':
                    feedback.classList.add('scan-processing');
                    overlay.style.background = 'rgba(255, 193, 7, 0.9)';
                    break;
            }

            feedback.style.display = 'block';
            overlay.style.display = 'block';
        }

        function hideScanFeedback() {
            document.getElementById('scan-feedback').style.display = 'none';
            document.getElementById('scan-overlay').style.display = 'none';
        }

        function playSuccessSound() {
            try {
                const audioContext = new(window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                oscillator.frequency.value = 800;
                oscillator.type = 'sine';
                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.3);
            } catch (e) {
                console.log('Beep! QR Code berhasil di-scan');
            }
        }
    </script>
</body>

</html>