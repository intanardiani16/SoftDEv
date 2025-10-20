<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>CLOSET MATE - Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4eded;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .menu-container {
            flex: 1;
            width: 100%;
            max-width: 320px;
            margin: 25px auto;
            background: #fffef4;
            border-radius: 16px;
            padding: 30px 24px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
        }

        h2 {
            text-align: center;
            color: #f97d8a;
            font-size: 20px;
            margin-bottom: 32px;
            line-height: 1.4;
        }

        h2 span {
            font-weight: bold;
            font-size: 26px;
        }

        .menu-item, .logout-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 14px 0;
            padding: 10px 14px;
            background: #fff;
            border-radius: 10px;
            text-decoration: none;
            color: #f97d8a;
            font-size: 15px;
            font-weight: 600;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
            transition: background 0.2s;
        }

        .menu-item:hover, .logout-btn:hover {
            background: #fff6e6;
        }

        .menu-icon, .logout-icon {
            width: 42px;
            height: 42px;
            background-color: #ffe47e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #f97d8a;
        }

        footer {
            background: #ffe47e;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #f97d8a;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="menu-container">
        <h2>Welcome to<br><span>CLOSET MATE</span></h2>

        <a href="profile.php" class="menu-item">
            <div class="menu-icon"><i class="fa fa-user"></i></div> PROFILE
        </a>

        <a href="recommended_outfit.php" class="menu-item">
            <div class="menu-icon"><i class="fa fa-star"></i></div> RECOMMENDED OUTFIT
        </a>

        <a href="clothes.php?inspired=1" class="menu-item">
            <div class="menu-icon"><i class="fa fa-search"></i></div> INSPIRED
        </a>

        <a href="add_clothes.php" class="menu-item">
            <div class="menu-icon"><i class="fa fa-camera"></i></div> UPLOAD
        </a>

        <a href="clothes.php?history=1" class="menu-item">
            <div class="menu-icon"><i class="fa fa-shirt"></i></div> HISTORY
        </a>

        <a href="logoutcm.php" class="logout-btn">
            <div class="logout-icon"><i class="fa fa-sign-out-alt"></i></div> LOGOUT
        </a>
    </div>

    <footer>
        CLOSET <span>MATE</span>
    </footer>

</body>
</html>
