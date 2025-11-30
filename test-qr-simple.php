<?php
require_once 'config.php';
require_once 'functions.php';

$test_data = "Test QR Code Data";
$filename = "test_qr.png";

$result = generateQRCode($test_data, $filename);

if ($result && file_exists($result)) {
    echo "✅ QR Code berhasil digenerate!<br>";
    echo "<img src='$result' alt='Test QR Code'><br>";
    echo "File: $result<br>";
    echo "Size: " . filesize($result) . " bytes";
} else {
    echo "❌ QR Code gagal digenerate";

    // Test GD
    if (function_exists('imagecreate')) {
        echo "<br>✅ GD Library tersedia";
    } else {
        echo "<br>❌ GD Library tidak tersedia";
    }
}
