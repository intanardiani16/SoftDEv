<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman Utama</title>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
    <div class="container">
        <h1>Welcome To</h1><br>
        <h2>CLOSET MATE</h2>
        <div class="pilihan">
            <p>Halo, <b><?= htmlspecialchars($user['nama']) ?></b>! Silakan pilih menu di bawah ini.</p>
            <a href="menu.php" class="btn">Menu Utama</a>
            <a href="logoutcm.php" class="btn">Logout</a>
        </div>
    </div>
</body>
</html>