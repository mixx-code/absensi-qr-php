<?php
session_start();
echo "<h2>Debug Session</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "</pre>";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo "❌ User NOT logged in\n";
} else {
    echo "✅ User logged in - ID: " . $_SESSION['user_id'] . "\n";
    echo "Role: " . ($_SESSION['role'] ?? 'Unknown') . "\n";
    echo "Username: " . ($_SESSION['username'] ?? 'Unknown') . "\n";
}
