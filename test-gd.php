<?php
if (function_exists('imagecreate')) {
    echo "✅ GD Library is enabled!";

    // Test buat gambar
    $im = imagecreate(100, 100);
    $white = imagecolorallocate($im, 255, 255, 255);
    $black = imagecolorallocate($im, 0, 0, 0);
    imagestring($im, 5, 10, 10, "TEST", $black);
    imagepng($im, 'test.png');
    imagedestroy($im);

    echo "<br>✅ Test image created!";
} else {
    echo "❌ GD Library is NOT enabled";
}
