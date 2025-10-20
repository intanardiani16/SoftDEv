<?php 
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';

redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

// Ambil data terbaru dari database
$stmt = $koneksi->prepare('SELECT nama, username, age, bio, foto FROM signup WHERE id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$stmt->bind_result($nama, $username, $age, $bio, $foto);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: #fff6e6;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 320px;
            width: 100%;
            background: #fffef4;
            border-radius: 16px;
            padding: 30px 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            text-align: center;
            color: #f87e8a;
            flex: 1;
            margin: 25px auto;
             margin-bottom: 60px;
        }

        h2 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .fa-user-circle {
            font-size: 24px;
            margin-bottom: 6px;
        }

        .profile-img {
            width: 140px;
            height: 140px;
            border-radius: 100%;
            object-fit: cover;
            margin: 24px auto;
        }

        table {
            width: 100%;
            margin-top: 12px;
            margin-bottom: 16px;
            color: #f87e8a;
            font-size: 16px;
        }

        table td {
            padding: 6px 8px;
        }

        table td:first-child {
            text-align: right;
            width: 40%;
        }

        table td:last-child {
            text-align: left;
            width: 60%;
            font-weight: 500;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            background: #f87e8a;
            color: #fff;
            border-radius: 6px;
            padding: 10px;
            text-decoration: none;
            font-weight: 600;
            width: 100%;
            max-width: 240px;
            text-align: center;
        }

        .btn.secondary {
            background: #eee;
            color: #f87e8a;
        }

        footer {
            background-color: #ffe580;
            padding: 14px 0;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #f87e8a;
            border-top: 1px solid #fddf98;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.03);
        }

        footer .highlight {
            text-decoration: underline;
        }

        .back-btn {
            position: absolute;
            bottom: 16px;
            left: 16px;
            color: #f87e8a;
            font-size: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <i class="fa fa-user-circle"></i>
        <h2>PROFILE</h2>

        <div style="display: flex; justify-content: center; align-items: center;">
            <img src="../uploads/<?= htmlspecialchars($_SESSION['loginuser']['foto']) ?>" 
                alt="Foto Profil" 
                class="profile-img">
        </div>

        <table>
            <tr><td>Nama</td><td><?= htmlspecialchars($nama) ?></td></tr>
            <tr><td>Username</td><td><?= htmlspecialchars($username) ?></td></tr>
            <tr><td>Age</td><td><?= htmlspecialchars($age) ?></td></tr>
            <tr><td>Bio</td><td><?= htmlspecialchars($bio) ?></td></tr>
        </table>

        <div class="button-group">
            <a href="edit_profile.php" class="btn">Edit Profil</a>
            <a href="menu.php" class="btn secondary">Kembali ke Menu</a>
        </div>
    </div>

    <footer>
        CLOSET MATE
    </footer>

</body>
</html>
