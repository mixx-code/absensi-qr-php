<?php
// create-assets.php
if (!is_dir('assets')) {
    mkdir('assets', 0777, true);
}

// Buat gambar placeholder
$image = imagecreate(300, 300);
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$blue = imagecolorallocate($image, 0, 100, 200);

imagefill($image, 0, 0, $white);
imagerectangle($image, 0, 0, 299, 299, $blue);

$text = "QR CODE ABSENSI";
$text_width = imagefontwidth(5) * strlen($text);
$text_x = (300 - $text_width) / 2;
imagestring($image, 5, $text_x, 150, $text, $black);

imagepng($image, 'assets/qr-placeholder.png');
imagedestroy($image);

echo "✅ Assets folder dan QR placeholder created!";
