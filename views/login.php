<?php
  session_start();

  include '../config/connection.php';

  if (isset($_SESSION['username'])) {
    header('location: admin.php');
    exit;
  }

  $login_status = $_SESSION['login_status'] ?? null;

  unset($_SESSION['login_status']);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
      session_regenerate_id(true);
      $_SESSION['username'] = $user['username'];
      header('location: admin.php');
      exit;
    }

    $_SESSION['login_status'] = 'invalid';
    header('location: login.php');
    exit;
  }

  $page_title = 'My Daily Journal | Login';
  $base_url = '../';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'partials/head.php'; ?>
</head>
<body class="bg-body-tertiary">
  <section id="login" class="login vh-100">
    <!-- ! S: card container -->
    <div class="container h-100">
      <div class="row h-100 justify-content-center align-items-center">
        <div class="col-11 col-md-8">
          <div class="card bg-secondary-subtle">
            <div class="card-body">
              <div class="text-center mb-5">
                <h2 class="card-title mb-5">Login Form</h2>
                <i class="bi bi-person-circle display-1"></i>
                <p class="card-text">My Daily Journal</p>
              </div>
              <form action="" method="post" autocomplete="off">
                <div class="input-group mb-3">
                  <label for="username" class="input-group-text">@</label>
                  <input type="text" name="username" id="username" class="form-control" placeholder="Username" aria-label="Username" autofocus>
                </div>
                <div class="input-group mb-4">
                  <label for="password" class="input-group-text"><i class="bi bi-key-fill"></i></label>
                  <input type="password" name="password" id="password" class="form-control" placeholder="Password" aria-label="Password">
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">Login</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ! E: card container -->
  </section>

  <?php if ($login_status === 'invalid') : ?>
    <div class="alert alert-danger text-center position-fixed top-0 end-0 mt-3 me-3" role="alert">
      <p class="mb-0">Username atau password salah</p>
    </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="../assets/js/login.js"></script>
</body>
</html>