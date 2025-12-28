
   <?php 
      include 'config.php';
      include 'cookies.php';
      include 'alerts.php'; 
    ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loyals Printing Shop - Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="shortcut icon" href="image/logo-1.jpeg" type="image/x-icon">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="js/jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   
    <style>
      body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
      }

      /* Background with overlay */
      body {
        background: url("image/banner-.jpg") no-repeat center center/cover;
        position: relative;
      }

      body::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.55);
        z-index: 1;
      }

      /* Glass style form */
      .form-container {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 380px;
        padding: 40px 25px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        text-align: center;
      }

      .form-container img {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        margin-top: -70px;
        border: 3px solid white;
        background: white;
      }

      .form-container h2 {
        color: #fff;
        margin: 20px 0;
        font-size: 1.8rem;
      }

      .input-group-text {
        background: rgba(255, 255, 255, 0.3);
        border: none;
        color: #fff;
        cursor: pointer;
      }

      .form-control {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #fff;
      }

      .form-control::placeholder {
        color: #ddd;
      }

      .btn-custom {
        background: #ffcc00;
        border: none;
        color: #000;
        font-weight: bold;
        border-radius: 10px;
        padding: 10px;
        margin-top: 10px;
      }

      .btn-custom:hover {
        background: #e6b800;
      }

      .extra-text {
        margin-top: 15px;
        color: #fff;
        font-size: 14px;
      }

      .extra-text a {
        color: #ffcc00;
        text-decoration: none;
      }

      .extra-text a:hover {
        text-decoration: underline;
      }

      /* Responsive adjustments */
      @media (max-width: 576px) {
        .form-container {
          max-width: 95%;
          padding: 30px 20px;
        }

        .form-container img {
          width: 70px;
          height: 70px;
          margin-top: -60px;
        }

        .form-container h2 {
          font-size: 1.5rem;
        }

        .btn-custom {
          font-size: 0.9rem;
          padding: 8px;
        }
      }
    </style>
    
  </head>
  <body>

    <div class="d-flex justify-content-center align-items-center vh-100">
      <div class="form-container">
        <!-- Logo -->
        <img src="image/logo-1.jpeg" alt="Logo">

        <h2>Login</h2>

        <form method="POST" action="function.php">
          <!-- Email -->
          <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
            <input type="text" name="email" class="form-control" placeholder="Email" required>
          </div>

          <!-- Password with toggle -->
          <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <span class="input-group-text" id="togglePassword"><i class="bi bi-eye-fill"></i></span>
          </div>

          <!-- Login Button -->
          <button type="submit" name="login" class="btn btn-custom w-100">Login</button>
        </form>
        <!--
        <div class="extra-text">
          <p>Don’t have an account? <a href="#">Create one</a></p>
        </div>-->
      </div>
    </div>


    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
  </body>
</html>
