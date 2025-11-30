<?php
// test-api.php
echo "<h2>Testing QR Code API Connection</h2>";

$test_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=TEST";

$context = stream_context_create([
    'http' => [
        'timeout' => 10,
        'user_agent' => 'Test'
    ],
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false
    ]
]);

$image_data = @file_get_contents($test_url, false, $context);

if ($image_data !== false) {
    echo "✅ API Connection SUCCESS!<br>";
    echo "Image size: " . strlen($image_data) . " bytes<br>";

    // Save and display
    file_put_contents('test_qr_api.png', $image_data);
    echo "<img src='test_qr_api.png'><br>";
    echo "<strong>QR Code berhasil diambil dari API!</strong>";
} else {
    echo "❌ API Connection FAILED!<br>";
    echo "Check: allow_url_fopen harus ON di php.ini<br>";

    // Show PHP config
    echo "allow_url_fopen: " . (ini_get('allow_url_fopen') ? 'ON' : 'OFF') . "<br>";
}
