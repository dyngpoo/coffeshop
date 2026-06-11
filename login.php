<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login CoffeeShop</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

  <style>
    * {
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Poppins',sans-serif;
    }

    body {
      min-height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;
      background:url('coofe.png') center center no-repeat;
      background-size:cover;
    }

    body::before {
      content:'';
      position:absolute;
      width:100%;
      height:100%;
      background:rgba(45,25,10,.45);
      backdrop-filter:blur(6px); /* blur background */
      top:0;
      left:0;
      z-index:-1;
    }

    .container {
      width:90%;
      max-width:1000px;
      display:flex;
      background:rgba(255,255,255,0.95);
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,.25);
    }

    .left {
      flex:1;
      min-width:300px;
      position:relative;
      background:url('coofe.png') center center;
      background-size:cover;
    }

    .left::before {
      content:'';
      position:absolute;
      width:100%;
      height:100%;
      background:rgba(45,25,10,.45);
    }

    .logo-area {
      position:absolute;
      top:40px;
      left:50%;
      transform:translateX(-50%);
      text-align:center;
      z-index:2;
      color:#fff;
    }

    .logo-area img {
      width:80px;
    }

    .logo-area h1 {
      font-size:32px;
      font-weight:600;
    }

    .logo-area p {
      font-size:18px;
      border-bottom:2px solid #d7a16f;
      padding-bottom:6px;
    }

    .right {
      flex:1;
      min-width:300px;
      display:flex;
      justify-content:center;
      align-items:center;
      padding:30px;
    }

    .login-box {
      width:100%;
      max-width:340px; /* kotak login diperkecil */
      background:#fff;
      padding:25px;
      border-radius:10px;
      box-shadow:0 5px 15px rgba(0,0,0,.1);
    }

    .login-box h1 {
      text-align:center;
      color:#3d2415;
      font-size:28px;
      font-weight:700;
      margin-bottom:10px;
    }

    .subtitle {
      text-align:center;
      color:#c78d5d;
      margin-bottom:20px;
      font-size:14px;
    }

    .form-group {
      margin-bottom:15px;
    }

    .form-group label {
      display:block;
      margin-bottom:6px;
      color:#3d2415;
      font-weight:500;
      font-size:14px;
    }

    .input-box {
      position:relative;
    }

    .input-box i {
      position:absolute;
      left:12px;
      top:50%;
      transform:translateY(-50%);
      color:#999;
    }

    .input-box input {
      width:100%;
      height:40px;
      padding-left:38px;
      padding-right:38px;
      border:1px solid #ddd;
      border-radius:8px;
      outline:none;
      transition:.3s;
      font-size:14px;
    }

    .input-box input:focus {
      border-color:#c78d5d;
      box-shadow:0 0 5px rgba(199,141,93,.5);
    }

    .eye {
      position:absolute;
      right:12px;
      top:50%;
      transform:translateY(-50%);
      cursor:pointer;
      color:#999;
    }

    .remember {
      margin-bottom:15px;
      color:#444;
      font-size:13px;
    }

    .btn-login {
      width:100%;
      height:40px;
      border:none;
      background:#4b2b18;
      color:white;
      font-size:14px;
      font-weight:600;
      border-radius:8px;
      cursor:pointer;
      transition:.3s;
    }

    .btn-login:hover {
      background:#2f170a;
    }

    .footer {
      text-align:center;
      margin-top:15px;
      color:#777;
      font-size:13px;
    }

    .footer a {
      color:#c78d5d;
      text-decoration:none;
    }

    /* Responsif */
    @media(max-width:768px){
      .container {
        flex-direction:column;
      }
      .left, .right {
        width:100%;
        min-height:200px;
      }
      .login-box {
        max-width:90%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
      <div class="logo-area">
        <img src="logo2.png" alt="logo">
        <h1>CoffeeShop</h1>
        <p>Brew Your Moments</p>
      </div>
    </div>

    <div class="right">
      <div class="login-box">
        <h1>Login</h1>
        <div class="subtitle">Masuk Untuk Mengakses Dashboard</div>

        <form action="proses_login.php" method="POST">
          <div class="form-group">
            <label>Username</label>
            <div class="input-box">
              <i class="fas fa-user"></i>
              <input type="text" name="username" placeholder="Masukan Username" required>
            </div>
          </div>

          <div class="form-group">
            <label>Password</label>
            <div class="input-box">
              <i class="fas fa-lock"></i>
              <input type="password" id="password" name="password" placeholder="Masukan Password" required>
              <i class="fas fa-eye eye" onclick="showPassword()"></i>
            </div>
          </div>

          <div class="remember">
            <input type="checkbox"> Ingat Saya
          </div>

          <button class="btn-login">Masuk ></button>
        </form>

        <div class="footer">
          

          © 2026 CoffeeShop
        </div>
      </div>
    </div>
  </div>

  <script>
    function showPassword() {
      let pass = document.getElementById('password');
      pass.type = (pass.type === 'password') ? 'text' : 'password';
    }
  </script>
</body>
</html>
