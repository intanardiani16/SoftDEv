<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Menu Data Diri</title>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
  />
  <style>
    body {
      background: #fdf6f7;
      margin: 0;
      font-family: 'Arial', sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      align-items: center;
      justify-content: center;
      gap: 30px;
      padding: 80px 20px 140px; /* bawah agak longgar untuk footer */
      box-sizing: border-box;
    }

    a.button {
      background-color: #ffee94;
      color: #f87e8a;
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 20px;
      padding: 14px 40px;
      cursor: pointer;
      width: 200px;
      text-align: center;
      text-decoration: none;
      transition: 0.2s ease;
      display: inline-block;
    }

    a.button:hover {
      opacity: 0.9;
    }

    footer {
      background-color: #ffee94;
      text-align: center;
      padding: 14px 0;
      font-size: 14px;
      color: #f87e8a;
      font-weight: 700;
      letter-spacing: 1px;
      width: 100vw;
      box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.05);
      user-select: none;
      position: fixed;
      bottom: 0;
      left: 0;
    }

    footer i {
      color: #fefdf4;
    }
  </style>
</head>
<body>
  <a href="signup.php" class="button">SIGN UP</a>
  <a href="logincm.php" class="button">LOGIN</a>

  <footer>
    CLOSET <br /><span style="font-weight: 700;">MATE <i class="fa-solid fa-weight-hanging"></i></span>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"></script>
</body>
</html>
