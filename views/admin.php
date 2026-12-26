<?php
  session_start();

  if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit;
  }

  include '../config/connection.php';
  include '../helpers/functions.php';

  $pages = ['dashboard', 'articles', 'galleries'];
  $page = $_GET['page'] ?? 'dashboard';

  if (!in_array($page, $pages, true)) $page = 'dashboard';

  $page_title = 'My Daily Journal | Admin';
  $base_url = '../';
  $footer_class = 'bg-secondary-subtle p-4';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'partials/head.php'; ?>
  <script src="../assets/js/jquery.js"></script>
</head>
<body class="light-theme min-vh-100 d-flex flex-column">
  <!-- ! S: navbar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="../index.php">My Daily Journal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-nav" aria-controls="navbar-nav" aria-expanded="false" aria-label="toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbar-nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link <?= $page === 'dashboard' ? 'fw-bold' : 'fw-normal'; ?>" href="admin.php?page=dashboard">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $page === 'articles' ? 'fw-bold' : 'fw-normal'; ?>" href="admin.php?page=articles">Articles</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $page === 'galleries' ? 'fw-bold' : 'fw-normal'; ?>" href="admin.php?page=galleries">Galleries</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= e(strtoupper($_SESSION['username'])); ?></a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="../handlers/logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- ! E: navbar -->

  <!-- ! S: content -->
  <section id="content" class="content p-4 flex-grow-1">
    <div class="container">
      <h4 class="lead display-6"><?= strtoupper($page); ?></h4>
      <hr class="border-bottom border-secondary-subtle">
      <?php include $page . '.php'; ?>
    </div>
  </section>
  <!-- ! E: content -->

  <?php include 'partials/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>