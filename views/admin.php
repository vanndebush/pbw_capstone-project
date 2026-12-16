<?php
  session_start();
  include '../config/connection.php';
  if (!isset($_SESSION['username'])) header('location: login.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Daily Journal | Admin</title>
  <link rel="apple-touch-icon" sizes="180x180" href="../assets/favicon/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="../assets/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/favicon/favicon-16x16.png">
  <link rel="shortcut icon" href="../assets/favicon/favicon.ico">
  <link rel="manifest" href="../assets/favicon/site.webmanifest">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/jquery.js"></script>
</head>
<body class="light-theme min-vh-100 d-flex flex-column">
  <!-- ! S: navbar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#hero">My Daily Journal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-nav" aria-controls="navbar-nav" aria-expanded="false" aria-label="toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbar-nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link <?= ($_GET['page'] ?? 'dashboard') === 'dashboard' ? 'fw-bold' : 'fw-normal'; ?>" href="admin.php?page=dashboard">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($_GET['page'] ?? '') === 'articles' ? 'fw-bold' : 'fw-normal'; ?>" href="admin.php?page=articles">Articles</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= strtoupper($_SESSION['username']); ?></a>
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
      <?php
        if (isset($_GET['page'])) {
          $page = $_GET['page'];
        } else {
          $page = 'dashboard';
        }
        echo '<h4 class="lead display-6">' . strtoupper($page) . '</h4>';
        echo '<hr class="border-bottom border-secondary-subtle">';
        include($page . '.php');
      ?>
    </div>
  </section>
  <!-- ! E: content -->

  <!-- ! S: footer -->
  <footer class="bg-secondary-subtle p-4">
    <ul class="d-flex list-unstyled justify-content-center column-gap-3 m-2">
      <li>
        <a href="https://github.com/vanndebush" target="_blank" class="text-black h1 d-block d-md-none" title="Go to my GitHub"><i class="bi bi-github"></i></a>
        <a href="https://github.com/vanndebush" target="_blank" class="text-black h2 d-none d-md-block" title="Go to my GitHub"><i class="bi bi-github"></i></a>
      </li>
      <li>
        <a href="https://instagram.com/vanndebush" target="_blank" class="text-black h1 d-block d-md-none" title="Go to my Instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://instagram.com/vanndebush" target="_blank" class="text-black h2 d-none d-md-block" title="Go to my Instagram"><i class="bi bi-instagram"></i></a>
      </li>
      <li>
        <a href="https://wa.me/6281337727723" target="_blank" class="text-black h1 d-block d-md-none" title="Text me on WhatsApp"><i class="bi bi-whatsapp"></i></a>
        <a href="https://wa.me/6281337727723" target="_blank" class="text-black h2 d-none d-md-block" title="Text me on WhatsApp"><i class="bi bi-whatsapp"></i></a>
      </li>
    </ul>
    <p class="mb-0 text-center small">&copy; 2026 Bevann Stivens. All Rights Reserved.</p>
  </footer>
  <!-- ! E: footer -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>