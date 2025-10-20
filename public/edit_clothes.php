<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) redirect('clothes.php');

// Ambil data lama
$stmt = $koneksi->prepare('SELECT name, category, color, photo FROM clothes WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $user['id']);
$stmt->execute();
$stmt->bind_result($name, $category, $color, $photo);
if (!$stmt->fetch()) redirect('clothes.php');
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['name'] ?? '');
    $new_category = trim($_POST['category'] ?? '');
    $new_color = trim($_POST['color'] ?? '');
    $new_photo = $photo;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $new_photo = uniqid('clothes_', true) . '.' . $ext;
        $uploadPath = __DIR__ . '/../uploads/' . $new_photo;
        if (!is_dir(__DIR__ . '/../uploads/')) {
            mkdir(__DIR__ . '/../uploads/', 0777, true);
        }
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath);
    }
    if ($new_name && $new_category && $new_color) {
        $stmt = $koneksi->prepare('UPDATE clothes SET name=?, category=?, color=?, photo=? WHERE id=? AND user_id=?');
        $stmt->bind_param('ssssii', $new_name, $new_category, $new_color, $new_photo, $id, $user['id']);
        if ($stmt->execute()) {
            echo "<script>alert('Pakaian berhasil diupdate!');window.location='clothes.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal update pakaian.');</script>";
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
    <title>Edit Pakaian</title>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
    <div class="container">
        <h2>Edit Pakaian</h2>
        <form method="post" enctype="multipart/form-data" action="edit_clothes.php?id=<?= $id ?>" style="display:flex; flex-direction:column; gap:18px; max-width:400px; margin:auto;">
            <label for="name" style="font-weight:600;">Nama Pakaian</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
            <label for="category" style="font-weight:600;">Kategori</label>
            <input type="text" id="category" name="category" value="<?= htmlspecialchars($category) ?>" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
            <label for="color" style="font-weight:600;">Warna</label>
            <input type="text" id="color" name="color" value="<?= htmlspecialchars($color) ?>" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
            <label for="photo" style="font-weight:600;">Foto (opsional)</label>
            <?php if ($photo): ?><img src="../uploads/<?= htmlspecialchars($photo) ?>" width="60" style="margin-bottom:8px; border-radius:6px; border:1px solid #eee;"><br><?php endif; ?>
            <input type="file" id="photo" name="photo" accept="image/*" style="padding:8px;">
            <button type="submit" style="background:#f87e8a; color:#fff; border:none; border-radius:6px; padding:12px; font-weight:700; font-size:16px; margin-top:10px; transition:background 0.2s; cursor:pointer;">Update</button> <br>
        </form>
        <a href="clothes.php" class="btn" style="display:block; text-align:center; margin-top:18px; background:#eee; color:#f87e8a; border-radius:6px; padding:10px; text-decoration:none; font-weight:600; max-width:400px; margin:auto;">Kembali ke Daftar</a>
    </div>
</body>
</html>
