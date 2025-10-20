<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

// Toggle favorite
if (isset($_GET['favorite'])) {
    $clothes_id = (int)$_GET['favorite'];
    $stmt = $koneksi->prepare('UPDATE clothes SET is_favorite = IF(is_favorite=1,0,1) WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $clothes_id, $user['id']);
    $stmt->execute();

    $redirect = 'clothes.php';
    if (isset($_GET['history'])) $redirect .= '?history=1';
    if (isset($_GET['category'])) $redirect .= '&category=' . urlencode($_GET['category']);
    header('Location: ' . $redirect);
    exit;
}

$showHistory = isset($_GET['history']);
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Pakaian</title>
  <link rel="stylesheet" href="../css/style.css"/>
  <style>
    body {
      background: #f5edee;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 12px #eee;
      padding: 32px;
      flex: 1;
    }
    h2 {
      text-align: center;
      color: #f87e8a;
      margin-bottom: 24px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }
    th {
      background: #f7f7f7;
      color: #f87e8a;
      font-weight: 700;
    }
    img {
      border-radius: 6px;
      border: 1px solid #eee;
      padding: 2px;
      background: #fafafa;
    }
    .btn, .btn-back {
    background: #f87e8a;
    color: white;
    border-radius: 6px;
    padding: 12px 24px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    width: 200px; 
    transition: all 0.3s ease; 
  }

    .btn-back {
      background: #eee;
      color: #f87e8a;
    }

    .btn:hover {
      background-color: #e76b7b;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(248, 126, 138, 0.3);
    }
    .btn-back:hover {
      background-color: #ddd;
      color: #e76b7b;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(248, 126, 138, 0.15);
    }

    .button-group {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
    }
    .footer {
      background-color: #ffe580;
      text-align: center;
      padding: 14px 900px;
      color: #f87e8a;
      font-weight: 600;
      font-size: 14px;
      margin-top: auto;
    }
  </style>
</head>
<body>
<div class="container">
<?php
if ($showHistory) {
    if ($category) {
        $stmt = $koneksi->prepare('SELECT id, name, category, color, photo, is_favorite FROM clothes WHERE user_id = ? AND category = ?');
        $stmt->bind_param('is', $user['id'], $category);
        $stmt->execute();
        $result = $stmt->get_result();

        echo '<h2>History - ' . htmlspecialchars($category) . '</h2>';
        echo '<table>';
        echo '<thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Warna</th><th>Favorit</th></tr></thead><tbody>';
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . ($row['photo'] ? '<img src="../uploads/' . htmlspecialchars($row['photo']) . '" width="60">' : '') . '</td>';
            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
            echo '<td>' . htmlspecialchars($row['category']) . '</td>';
            echo '<td>' . htmlspecialchars($row['color']) . '</td>';
            echo '<td><a href="clothes.php?favorite=' . $row['id'] . '&history=1&category=' . urlencode($category) . '" style="color:' . ($row['is_favorite'] ? '#f87e8a' : '#aaa') . ';font-size:22px;">' . ($row['is_favorite'] ? '♥' : '♡') . '</a></td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
        echo '<div style="text-align:center; margin-top:24px;">';
        echo '<a href="clothes.php?history=1" class="btn-back">Kembali ke Filter</a>';
        echo '</div>';

    } else {
        $stmt = $koneksi->prepare('SELECT DISTINCT category FROM clothes WHERE user_id = ?');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $res = $stmt->get_result();
        echo '<h2>History - Filter Kategori</h2>';
        echo '<div style="display:flex; flex-wrap:wrap; gap:16px; justify-content:center; margin-bottom:32px;">';
        while ($row = $res->fetch_assoc()) {
            echo '<a href="clothes.php?history=1&category=' . urlencode($row['category']) . '" class="btn">' . htmlspecialchars($row['category']) . '</a>';
        }
        echo '</div>';
    }

    echo '<div style="text-align:center; margin-top:24px;">';
    echo '<a href="menu.php" class="btn-back">Kembali ke Menu</a>';
    echo '</div>';
} else {
    // Default view with all clothes and recommended
    $stmt = $koneksi->prepare('SELECT id, name, category, color, photo, is_favorite FROM clothes WHERE user_id = ?');
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();

    $stmtFav = $koneksi->prepare('SELECT id, name, category, color, photo FROM clothes WHERE user_id = ? AND is_favorite = 1');
    $stmtFav->bind_param('i', $user['id']);
    $stmtFav->execute();
    $resultFav = $stmtFav->get_result();

    echo '<h2>Daftar Pakaian Saya</h2>';

    if ($resultFav->num_rows > 0) {
        echo '<div class="recommended">';
        echo '<h3 style="color:#f87e8a; margin-bottom:16px;">Recommended Outfit ❤️</h3>';
        echo '<div style="display:flex; gap:16px; flex-wrap:wrap;">';
        while ($fav = $resultFav->fetch_assoc()) {
            echo '<div style="border:1px solid #f87e8a; border-radius:10px; padding:10px; width:150px; text-align:center;">';
            if ($fav['photo']) echo '<img src="../uploads/' . htmlspecialchars($fav['photo']) . '" width="100" height="100" style="object-fit:cover; border-radius:6px; margin-bottom:8px;">';
            echo '<div><strong>' . htmlspecialchars($fav['name']) . '</strong></div>';
            echo '<div>' . htmlspecialchars($fav['category']) . '</div>';
            echo '<div>' . htmlspecialchars($fav['color']) . '</div>';
            echo '</div>';
        }
        echo '</div></div>';
    }

    echo '<table><thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Warna</th><th>Favorit</th><th>Aksi</th></tr></thead><tbody>';
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . ($row['photo'] ? '<img src="../uploads/' . htmlspecialchars($row['photo']) . '" width="60">' : '') . '</td>';
        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['category']) . '</td>';
        echo '<td>' . htmlspecialchars($row['color']) . '</td>';
        echo '<td><a href="clothes.php?favorite=' . $row['id'] . '" style="color:' . ($row['is_favorite'] ? '#f87e8a' : '#aaa') . ';font-size:22px;">' . ($row['is_favorite'] ? '♥' : '♡') . '</a></td>';
        echo '<td><a href="edit_clothes.php?id=' . $row['id'] . '" style="color:#f87e8a; font-weight:600; text-decoration:none;">Edit</a> | <a href="delete_clothes.php?id=' . $row['id'] . '" onclick="return confirm(\'Yakin hapus?\')" style="color:#e74c3c; font-weight:600; text-decoration:none;">Hapus</a></td>';
        echo '</tr>';
    }
    echo '</tbody></table>';

    echo '<div class="button-group">';
    echo '<a href="menu.php" class="btn-back">Kembali ke Menu</a>';
    echo '<a href="add_clothes.php" class="btn">Tambah Pakaian</a>';
    echo '</div>';
}
?>
</div>
<div class="footer">CLOSET MATE</div>
</body>
</html>
