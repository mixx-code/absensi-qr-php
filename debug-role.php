<?php
require_once 'config.php';
require_once 'functions.php';

echo "<h2>Debug User Role</h2>";

if (!isset($_SESSION['user_id'])) {
    echo "❌ User not logged in";
    exit;
}

$user_id = $_SESSION['user_id'];
echo "User ID: $user_id<br>";
echo "Session Role: " . ($_SESSION['user_role'] ?? 'NOT SET') . "<br>";

// Test fungsi getUserRole
echo "<h3>Testing getUserRole function:</h3>";
$role = getUserRole($user_id);
echo "getUserRole result: $role<br>";

// Test isUserGuru
echo "isUserGuru: " . (isUserGuru($user_id) ? 'Yes' : 'No') . "<br>";

// Test isUserSiswa  
echo "isUserSiswa: " . (isUserSiswa($user_id) ? 'Yes' : 'No') . "<br>";

// Cek data di database
echo "<h3>Database Check:</h3>";
$database = new Database();
$db = $database->getConnection();

// Cek di tabel guru
$guruCheck = $db->prepare("SELECT COUNT(*) as count FROM guru WHERE id = ?");
$guruCheck->execute([$user_id]);
$guruCount = $guruCheck->fetch(PDO::FETCH_ASSOC)['count'];
echo "Exists in guru table: $guruCount<br>";

// Cek di tabel siswa
$siswaCheck = $db->prepare("SELECT COUNT(*) as count FROM siswa WHERE id = ?");
$siswaCheck->execute([$user_id]);
$siswaCount = $siswaCheck->fetch(PDO::FETCH_ASSOC)['count'];
echo "Exists in siswa table: $siswaCount<br>";

// Tampilkan data siswa
if ($siswaCount > 0) {
    $siswaData = $db->prepare("SELECT * FROM siswa WHERE id = ?");
    $siswaData->execute([$user_id]);
    $siswa = $siswaData->fetch(PDO::FETCH_ASSOC);
    echo "<pre>Siswa Data: ";
    print_r($siswa);
    echo "</pre>";
}
