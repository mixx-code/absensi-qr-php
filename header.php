<?php
// header.php - Simple header untuk aplikasi absensi
if (!isset($_SESSION)) {
    session_start();
}

$current_user = $_SESSION['user_name'] ?? 'User';
$current_role = $_SESSION['user_role'] ?? 'unknown';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi QR</title>
    <style>
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .logo p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: bold;
            margin: 0;
        }

        .user-role {
            margin: 0;
            opacity: 0.8;
            font-size: 0.8rem;
        }

        .nav-menu {
            display: flex;
            gap: 1rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .nav-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <h1>SMKP AERO DIRGANTARA</h1>
                <p>Sistem Absensi QR Code</p>
            </div>

            <div class="user-menu">
                <div class="user-info">
                    <p class="user-name"><?php echo htmlspecialchars($current_user); ?></p>
                    <p class="user-role">
                        <?php
                        echo $current_role === 'guru' ? '👨‍🏫 Guru' : ($current_role === 'siswa' ? '👨‍🎓 Siswa' : 'User');
                        ?>
                    </p>
                </div>
                <nav>
                    <ul class="nav-menu">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
</body>

</html>