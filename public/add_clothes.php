<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $color = trim($_POST['color'] ?? '');
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = uniqid('clothes_', true) . '.' . $ext;
        $uploadPath = __DIR__ . '/../uploads/' . $photo;
        if (!is_dir(__DIR__ . '/../uploads/')) {
            mkdir(__DIR__ . '/../uploads/', 0777, true);
        }
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath);
    }
    if ($name && $category && $color) {
        $stmt = $koneksi->prepare('INSERT INTO clothes (user_id, name, category, color, photo) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('issss', $user['id'], $name, $category, $color, $photo);
        if ($stmt->execute()) {
            echo "<script>alert('Pakaian berhasil ditambahkan!');window.location='clothes.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal menambah pakaian.');</script>";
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
    <title>Tambah Pakaian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
            background: #fffefc;
            color: #333;
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        h2 {
            text-align: center;
            color: #f87e8a;
            margin-top: 30px;
        }
        .container {
            flex: 1;
            max-width: 480px;
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            margin: 30px auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        label {
            font-weight: 600;
            color: #555;
        }
        input[type="text"],
        input[type="file"] {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #f87e8a;
            color: white;
            padding: 12px;
            font-weight: 700;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #e96c77;
        }
        .btn-back {
            display: block;
            text-align: center;
            background: #eee;
            color: #f87e8a;
            padding: 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
        }
        .footer {
            background: #ffe580;
            text-align: center;
            padding: 14px;
            color: #f87e8a;
            font-weight: 600;
            font-size: 14px;
            border-top: 1px solid #fcd56f;
        }
    </style>
</head>
<body>
    <h2>Tambah Pakaian</h2>
    <div class="container">
        <form method="post" enctype="multipart/form-data" action="add_clothes.php">
            <label for="name">Nama Pakaian</label>
            <input type="text" id="name" name="name" required>

            <label for="category">Kategori</label>
            <input type="text" id="category" name="category" required>

            <label for="color">Warna</label>
            <input type="text" id="color" name="color" required>

            <label for="photo">Foto (opsional)</label>
            <input type="file" id="photo" name="photo" accept="image/*">

            <button type="submit">Tambah</button>
        </form>
        <a href="clothes.php" class="btn-back">Kembali ke Daftar</a>
    </div>
    <div class="footer">CLOSET MATE</div>
</body>
</html>
