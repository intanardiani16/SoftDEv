<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($username && $new_password && $confirm_password) {
        if ($new_password !== $confirm_password) {
            echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
        } else {
            $stmt = $koneksi->prepare('SELECT id FROM signup WHERE username = ?');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id);
                $stmt->fetch();
                $stmt->close();

                $passwordHash = md5($new_password); // Bisa diganti bcrypt untuk keamanan lebih
                $update = $koneksi->prepare('UPDATE signup SET password = ? WHERE id = ?');
                $update->bind_param('si', $passwordHash, $id);
                if ($update->execute()) {
                    echo "<script>alert('Password berhasil direset! Silakan login.');window.location='logincm.php';</script>";
                    exit();
                } else {
                    echo "<script>alert('Gagal reset password.');</script>";
                }
                $update->close();
            } else {
                echo "<script>alert('Username tidak ditemukan!');</script>";
            }
        }
    } else {
        echo "<script>alert('Semua field harus diisi!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Lupa Password</title>
    <link rel="stylesheet" href="../css/stylelogin.css"/>
    <!-- Load only CSS Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <style>
      body {
        background: #f5edee;
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
      }
      .container {
        max-width: 400px;
        margin: 40px auto 20px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px #eee;
        padding: 32px 32px 24px 32px;
        flex-grow: 1;
      }
      h2 {
        text-align: center;
        color: #f87e8a;
        margin-bottom: 24px;
      }
      label {
        font-weight: 600;
      }
      input[type="text"],
      input[type="password"] {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        width: 100%;
        box-sizing: border-box;
      }
      .password-wrapper {
        position: relative;
      }
      /* Beri padding kanan agar ada ruang untuk icon mata */
      .password-wrapper input {
        padding-right: 40px;
      }
      /* Posisi icon mata di dalam input */
      .password-wrapper i {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #aaa;
        font-size: 18px;
        user-select: none;
        z-index: 2;
      }
      .btn {
        background: #f87e8a;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 12px;
        font-weight: 700;
        font-size: 16px;
        margin-top: 10px;
        transition: background 0.2s;
        cursor: pointer;
        width: 100%;
      }
      .btn:hover {
        background: #e26d7a;
      }
      .btn-back {
        display: block;
        text-align: center;
        margin-top: 18px;
        background: #eee;
        color: #f87e8a;
        border-radius: 6px;
        padding: 10px;
        text-decoration: none;
        font-weight: 600;
      }
      /* Footer full width */
      footer.footer {
        background-color: #ffe580;
        color: #f87e8a;
        font-weight: 600;
        font-size: 14px;
        padding: 14px 0;
        text-align: center;
        width: 100vw;
        position: relative;
        bottom: 0;
        left: 0;
        margin-top: auto;
        box-shadow: 0 -2px 5px rgba(0,0,0,0.05);
      }
    </style>
</head>
<body>
    <div class="container">
        <h2>Lupa Password</h2>
        <form method="post" action="forgot_password.php" style="display:flex; flex-direction:column; gap:18px;">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="new_password">Password Baru</label>
            <div class="password-wrapper">
                <input type="password" id="new_password" name="new_password" required>
                <i class="fa fa-eye" id="toggleNewPassword" aria-hidden="true"></i>
            </div>

            <label for="confirm_password">Konfirmasi Password Baru</label>
            <div class="password-wrapper">
                <input type="password" id="confirm_password" name="confirm_password" required>
                <i class="fa fa-eye" id="toggleConfirmPassword" aria-hidden="true"></i>
            </div>

            <button type="submit" class="btn">Reset Password</button>
        </form>
        <a href="logincm.php" class="btn-back">Kembali ke Login</a>
    </div>

    <footer class="footer">
      CLOSET MATE
    </footer>

    <script>
      function setupTogglePassword(toggleId, inputId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        toggle.addEventListener('click', function () {
          if (input.type === 'password') {
            input.type = 'text';
            this.classList.remove('fa-eye');
            this.classList.add('fa-eye-slash');
          } else {
            input.type = 'password';
            this.classList.remove('fa-eye-slash');
            this.classList.add('fa-eye');
          }
        });
      }

      setupTogglePassword('toggleNewPassword', 'new_password');
      setupTogglePassword('toggleConfirmPassword', 'confirm_password');
    </script>
</body>
</html>
