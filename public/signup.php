<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['foto']['tmp_name'];
        $fileName = $_FILES['foto']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

            $uploadFileDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                if ($nama && $username && $password && $age && $bio) {
                    // Cek username sudah ada
                    $cek = $koneksi->prepare("SELECT id FROM signup WHERE username = ?");
                    $cek->bind_param("s", $username);
                    $cek->execute();
                    $cek->store_result();
                    if ($cek->num_rows > 0) {
                        echo "<script>alert('Username sudah digunakan!');</script>";
                        $cek->close();
                    } else {
                        $cek->close();
                        // Simpan password apa adanya (plaintext)
                        $passwordPlain = $password;

                        $stmt = $koneksi->prepare("INSERT INTO signup (nama, username, password, age, bio, foto) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("sssiss", $nama, $username, $passwordPlain, $age, $bio, $newFileName);
                        if ($stmt->execute()) {
                            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='logincm.php';</script>";
                            exit();
                        } else {
                            echo "<script>alert('Sign Up gagal. Coba lagi nanti.');</script>";
                        }
                        $stmt->close();
                    }
                } else {
                    echo "<script>alert('Semua field harus diisi!');</script>";
                }
            } else {
                echo "<script>alert('Terjadi kesalahan saat upload foto.');</script>";
            }
        } else {
            echo "<script>alert('Upload gagal. Hanya file JPG, JPEG, PNG, GIF yang diizinkan.');</script>";
        }
    } else {
        echo "<script>alert('Foto profil wajib diupload.');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign Up Account</title>
    <link rel="stylesheet" href="../css/stylesignup.css"/>
    <!-- Hanya pakai CSS FontAwesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        /* Tambahan kecil supaya ikon lebih mudah diklik */
        #togglePassword {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            user-select: none;
        }


    </style>
</head>
<body>
    <div class="container">
        <h2>SIGN UP</h2>
        <form class="signup-form" method="post" action="signup.php" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:18px;">
            <label for="nama" style="font-weight:600;">Nama</label>
            <input type="text" id="nama" name="nama" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
            
            <label for="username" style="font-weight:600;">Username</label>
            <input type="text" id="username" name="username" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
            
            <label for="password" style="font-weight:600;">Password</label>
            <div style="position:relative;">
                <input type="password" id="password" name="password" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                <i class="fa fa-eye" id="togglePassword"></i>
            </div>

            <div class="form-row" style="display:flex; gap:12px;">
                <div class="form-group" style="flex:1;">
                    <label for="age" style="font-weight:600;">Age</label>
                    <input type="number" id="age" name="age" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
                </div>
                <div class="form-group" style="flex:1;">
                    <label for="bio" style="font-weight:600;">Bio</label>
                    <input type="text" id="bio" name="bio" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">
                </div>
            </div>

            <label for="foto" style="font-weight:600;">Foto Profil</label>
            <input type="file" id="foto" name="foto" accept="image/*" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">

            <button type="submit" style="background:#f87e8a; color:#fff; border:none; border-radius:6px; padding:12px; font-weight:700; font-size:16px; margin-top:10px; transition:background 0.2s; cursor:pointer;">SIGN UP</button>
        </form>
        <p style="margin-top:16px; text-align:center;">
            Sudah punya akun? <a href="logincm.php" style="color:#f87e8a; font-weight:bold;">Login di sini</a>
        </p>
    </div>
    <footer>
        <span>CLOSET MATE</span>
    </footer>
    
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            // Toggle type input password/text
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon fa-eye <-> fa-eye-slash
            togglePassword.classList.toggle('fa-eye');
            togglePassword.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
