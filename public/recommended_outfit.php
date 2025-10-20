<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

// Ambil hanya pakaian yang di-favoritkan user
$stmt = $koneksi->prepare('SELECT name, category, color, photo FROM clothes WHERE user_id = ? AND is_favorite = 1 ORDER BY created_at DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Recommended Outfit</title>
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            background: #f5edee;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content {
            flex: 1;
        }

        .container {
            max-width: 700px;
            margin: 40px auto 0 auto;
            background: #fffaf0;
            border-radius: 16px;
            box-shadow: 0 2px 16px #eed;
            padding: 32px 32px 24px 32px;
        }

        h2 {
            text-align: center;
            color: #f87e8a;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .card {
            background: #fff2f4;
            border-radius: 12px;
            box-shadow: 0 1px 6px #f6dcdc;
            padding: 10px;
            text-align: center;
        }

        .card img {
            width: 100%;
            max-width: 120px;
            border-radius: 10px;
            margin-bottom: 8px;
            object-fit: cover;
        }

        .card .title {
            color: #f87e8a;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .card .info {
            font-size: 13px;
            color: #888;
        }

        .btn {
            display: block;
            background: #ffe8b6;
            color: #f87e8a;
            border-radius: 8px;
            padding: 12px 24px;
            text-decoration: none;
            font-weight: 600;
            width: fit-content;
            margin: 32px auto 0 auto;
            transition: background 0.3s ease;
            text-align: center;
        }

        .btn:hover {
            background: #ffdf9e;
        }

        .footer {
            background-color: #ffe580;
            color: #f87e8a;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            padding: 14px 900px;
            letter-spacing: 1px;
            border-top: 1px solid #fcd5a6;
            box-shadow: 0 -1px 4px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

    <div class="content">
        <div class="container">
            <h2>Recommended Outfit</h2>

            <div class="grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <?php if ($row['photo']): ?>
                            <img src="../uploads/<?= htmlspecialchars($row['photo']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        <?php endif; ?>
                        <div class="title"><?= htmlspecialchars($row['name']) ?></div>
                        <div class="info">Kategori: <?= htmlspecialchars($row['category']) ?></div>
                        <div class="info">Warna: <?= htmlspecialchars($row['color']) ?></div>
                    </div>
                <?php endwhile; ?>
            </div>

            <a href="menu.php" class="btn">Kembali ke Menu</a>
        </div>
    </div>

    <div class="footer">
        CLOSET MATE
    </div>

</body>
</html>
