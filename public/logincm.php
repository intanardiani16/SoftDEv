<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        // Simpan password apa adanya (plaintext)
        $passwordPlain = $password;
        
        $stmt = $koneksi->prepare("SELECT * FROM signup WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $passwordPlain);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $_SESSION['loginuser'] = $data;
            header("Location: menu.php");
            exit();
        } else {
            $error = 'Username atau password salah.';
        }
        $stmt->close();
    } else {
        $error = 'Semua field wajib diisi.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login Account</title>
    <link rel="stylesheet" href="../css/stylelogin.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="icon"><br>
            <i class="fa-regular fa-circle-user" style="color: #f87e8a; font-size: 100px;"></i>
        </div>
        <br><br>
        <?php if ($error): ?>
            <div style="color:#f87e8a; background:#ffeaea; border-radius:6px; padding:10px; margin-bottom:10px; text-align:center;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form class="login-form" method="post" action="logincm.php" style="display:flex; flex-direction:column; gap:18px;">
            <label for="username" style="font-weight:600;">Username</label>
            <input type="text" id="username" name="username" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
            <label for="password" style="font-weight:600;">Password</label>
            <div style="position:relative;">
                <input type="password" id="password" name="password" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                <i class="fa fa-eye" id="togglePassword" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
            </div>
            <button type="submit" style="background:#f87e8a; color:#fff; border:none; border-radius:6px; padding:12px; font-weight:700; font-size:16px; margin-top:10px; transition:background 0.2s; cursor:pointer;">LOGIN</button>
        </form>
        <a href="forgot_password.php" class="btn" style="display:block; text-align:center; margin-top:18px; background:#eee; color:#f87e8a; border-radius:6px; padding:10px; text-decoration:none; font-weight:600;">Lupa Password?</a>
    </div>
    <footer>
        <span>CLOSET<br>MATE</span>
    </footer>
    <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
        this.classList.toggle('fa-eye');
    });
    </script>
</body>
</html>
