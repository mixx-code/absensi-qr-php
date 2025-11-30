<?php
// Buat gambar placeholder sederhana
$image = imagecreate(300, 300);

// Warna
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$blue = imagecolorallocate($image, 0, 100, 200);

// Background
imagefill($image, 0, 0, $white);

// Border
imagerectangle($image, 0, 0, 299, 299, $blue);

// Icon QR
imagefilledrectangle($image, 100, 100, 120, 120, $black);
imagefilledrectangle($image, 130, 100, 150, 120, $black);
imagefilledrectangle($image, 100, 130, 120, 150, $black);
imagefilledrectangle($image, 130, 130, 150, 150, $black);

// Teks
$text = "SCAN QR CODE";
$text_width = imagefontwidth(5) * strlen($text);
$text_x = (300 - $text_width) / 2;
imagestring($image, 5, $text_x, 200, $text, $black);

// Simpan
imagepng($image, 'assets/qr-placeholder.png');
imagedestroy($image);

echo "✅ QR placeholder created!";
