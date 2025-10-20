<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

// Ambil data user terbaru
$stmt = $koneksi->prepare('SELECT nama, username, age, bio, foto FROM signup WHERE id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$stmt->bind_result($nama, $username, $age, $bio, $foto);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_nama = trim($_POST['nama'] ?? '');
    $new_username = trim($_POST['username'] ?? '');
    $new_age = trim($_POST['age'] ?? '');
    $new_bio = trim($_POST['bio'] ?? '');

    $foto_uploaded = false;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_name = basename($_FILES['foto']['name']);
        $ext = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {
            $new_filename = 'foto_' . $user['id'] . '.' . $ext;
            $dest_path = __DIR__ . '/../uploads/' . $new_filename;
            if (move_uploaded_file($foto_tmp, $dest_path)) {
                $foto_uploaded = true;
            }
        } else {
            echo "<script>alert('Format foto tidak didukung. Hanya JPG, JPEG, PNG, GIF.');</script>";
        }
    }

    if ($new_nama && $new_username && $new_age && $new_bio) {
        $query = 'UPDATE signup SET nama=?, username=?, age=?, bio=?';
        if ($foto_uploaded) $query .= ', foto=?';
        $query .= ' WHERE id=?';

        if ($foto_uploaded) {
            $stmt = $koneksi->prepare($query);
            $stmt->bind_param('ssissi', $new_nama, $new_username, $new_age, $new_bio, $new_filename, $user['id']);
        } else {
            $stmt = $koneksi->prepare($query);
            $stmt->bind_param('ssisi', $new_nama, $new_username, $new_age, $new_bio, $user['id']);
        }

        if ($stmt->execute()) {
            $_SESSION['loginuser']['nama'] = $new_nama;
            $_SESSION['loginuser']['username'] = $new_username;
            if ($foto_uploaded) {
                $_SESSION['loginuser']['foto'] = $new_filename;
            }

            echo "<script>alert('Profil berhasil diperbarui!');window.location='profile.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal memperbarui profil.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Semua field harus diisi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit Profil</title>
    <link rel="stylesheet" href="../css/style.css"/>
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #fff6e6;
            font-family: 'Segoe UI', sans-serif;
            height: 100%;
            overflow: hidden;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 32px 16px;
        }

        .container {
            background: #fffef4;
            padding: 32px 24px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            color: #f87e8a;
            width: 100%;
            max-width: 420px;
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
            font-size: 22px;
            color: #f87e8a;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 10px 0 6px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input[type="file"] {
            padding: 6px;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            display: block;
            margin: 0 auto 20px;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 24px;
        }

        .button-group button,
        .button-group a {
            flex: 1;
            text-align: center;
            background: #f87e8a;
            color: #fff;
            border: none;
            padding: 12px;
            margin: 0 4px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
            transition: background 0.3s ease;
            cursor: pointer;
        }

        .button-group a {
            background: #eee;
            color: #f87e8a;
        }

        .button-group button:hover {
            background: #f7606f;
        }

        .button-group a:hover {
            background: #f0f0f0;
        }

        footer {
            background-color: #ffe47e;
            padding: 14px 0;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            color: #f87e8a;
        }

        @media (max-width: 480px) {
            .container {
                padding: 24px 16px;
            }

            .button-group button,
            .button-group a {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<main>
    <div class="container">
        <h2>Edit Profil</h2>

        <?php if (!empty($foto)): ?>
            <img src="../uploads/<?= htmlspecialchars($foto) ?>?v=<?= time() ?>" alt="Foto Sekarang" class="profile-img">
        <?php endif; ?>

        <form method="post" action="edit_profile.php" enctype="multipart/form-data">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" required>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>

            <label for="age">Umur</label>
            <input type="number" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>

            <label for="bio">Bio</label>
            <input type="text" id="bio" name="bio" value="<?= htmlspecialchars($bio) ?>" required>

            <label for="foto">Foto Profil (opsional)</label>
            <input type="file" id="foto" name="foto" accept="image/*">

            <div class="button-group">
                <button type="submit">Simpan</button>
                <a href="profile.php">Batal</a>
            </div>
        </form>
    </div>
</main>

<footer>
    CLOSET <span style="text-decoration: underline;">MATE</span>
</footer>

</body>
</html>
