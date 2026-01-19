<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Halo BeKa</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/material-dashboard.css?v=3.0.0')); ?>">
   <link rel="icon" type="image/png" href="<?php echo e(asset('assets/img/favicon.png')); ?>">
  <style>
    body {
      margin: 0;
      height: 100vh;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #f48fb1, #f06292, #ce93d8);
      background-size: 300% 300%;
      animation: gradientMove 10s ease infinite;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      color: #fff;
      text-align: center;
    }

    @keyframes  gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

        .logo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 1rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      animation: zoomIn 1s ease forwards;
      background-color: #fff;
      padding: 8px;
    }

    @keyframes  zoomIn {
      from {
        transform: scale(0.5);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    .welcome-text {
      font-size: 2rem;
      font-weight: 600;
      letter-spacing: 1px;
      margin-bottom: 1rem;
      text-shadow: 0 3px 8px rgba(0,0,0,0.3);
      animation: fadeIn 1.2s ease;
    }

    .sub-text {
      font-size: 1rem;
      margin-bottom: 2rem;
      animation: fadeIn 2s ease;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      padding: 2rem;
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      animation: fadeInUp 0.8s ease;
    }

    @keyframes  fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes  fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-control {
      background-color: #fff;
      border: 2px solid #f48fb1;
      border-radius: 10px;
      color: #333;
      padding: 10px 14px;
      font-size: 14px;
    }

    .form-control:focus {
      border-color: #e91e63;
      box-shadow: 0 0 6px rgba(233, 30, 99, 0.3);
    }

    .btn-primary {
      background-color: #e91e63;
      border: none;
      border-radius: 10px;
      padding: 10px;
      font-weight: bold;
      font-size: 15px;
      transition: all 0.3s;
    }

    .btn-primary:hover {
      background-color: #d81b60;
      transform: scale(1.03);
    }

    @media (max-width: 576px) {
      .welcome-text {
        font-size: 1.6rem;
      }
      .logo {
        width: 80px;
        height: 80px;
      }
      .login-card {
        margin: 0 15px;
        padding: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="Logo HALO BeKa" class="logo">
  <div class="welcome-text">Selamat Datang <br> di <span style="color:#ffebee;">HALO BeKa</span></div>
  <div class="sub-text">Layanan Bimbingan & Konseling Espensasi<br>Pendengar Keluh Kesahmu.<br>
Rahasia Terjamin.</div>

  <div class="login-card">
    <h4 class="text-center mb-3">Login Akun</h4>

    <?php if($errors->any()): ?>
      <div style="color: red; font-size: 14px;"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.post')); ?>">
      <?php echo csrf_field(); ?>
      <div class="form-group mb-3">
        <label for="nis" class="form-label">NIS</label>
        <input type="text" name="nis" id="nis" placeholder="Masukan NIS" class="form-control" required>
      </div>

      <div class="form-group mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Masukan Password" required>
      </div>

      <div class="text-center text-dark" style="font-size: 14px;">
        <input type="checkbox" onclick="togglePassword()"> <b>Tampilkan Password</b>
      </div>

      <br>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
  <br>
<h6 class="text-center text-white mb-3">Present by <a href="https://paragraphnet.com" target="_blank" class="text-white fw-bold text-decoration-underline">Paragraph Net.</a></h6>

  <script>
    function togglePassword() {
      var x = document.getElementById("password");
      x.type = x.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/auth/login.blade.php ENDPATH**/ ?>