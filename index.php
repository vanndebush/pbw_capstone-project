<?php
  include 'config/connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Daily Journal</title>
  <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
  <link rel="shortcut icon" href="assets/favicon/favicon.ico">
  <link rel="manifest" href="assets/favicon/site.webmanifest">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="light-theme">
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
            <a class="nav-link" href="#hero">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#articles">Articles</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/login.php" target="_blank">Login</a>
          </li>
          <li class="nav-item ms-md-4">
            <button type="button" class="btn btn-dark w-100" title="Switch to Dark Theme" id="theme-toggle"><i class="bi bi-sun"></i></button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- ! E: navbar -->

  <!-- ! S: hero -->
  <section id="hero" class="hero bg-secondary-subtle p-4">
    <div class="container">
      <div class="row text-center align-items-md-center">
        <div class="col-12 col-md-6 mb-3 mb-md-0 order-0 order-md-1">
          <img src="assets/images/banner.jpg" alt="Banner image" class="img-fluid">
        </div>
        <div class="col-12 col-md-6 text-md-start">
          <h1 class="display-4 fw-bold">Create Memories, Save Memories, Everyday</h1>
          <h3 class="mb-2 fw-normal d-none d-md-block">Write your daily activities without exception.</h3>
          <p class="mb-0 d-block d-md-none">Write your daily activities without exception.</p>
          <p class="mb-0">
            <span class="date"></span>
            <span class="time"></span>
          </p>
        </div>
      </div>
    </div>
  </section>
  <!-- ! E: hero -->

  <!-- ! S: articles -->
  <section id="articles" class="articles p-4">
    <div class="container">
      <div class="row mb-3">
        <div class="col">
          <h2 class="text-center display-6 fw-bold">Articles</h2>
        </div>
      </div>
      <div class="row justify-content-center row-gap-4 column-gap-0">
        <?php
          $query = 'SELECT * FROM articles ORDER BY tanggal DESC';
          $articles = $conn->query($query);

          while($article = $articles->fetch_assoc()) :
        ?>
          <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
              <img src="assets/images/thumbnails/<?= $article['gambar']; ?>" class="card-img-top img-fluid" alt="<?= $article['judul']; ?>">
              <div class="card-body">
                <h5 class="card-title"><?= $article['judul']; ?></h5>
                <p class="card-text"><?= $article['isi']; ?></p>
              </div>
              <div class="card-footer text-end">
                <small class="text-body-secondary"><?= $article['tanggal']; ?></small>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>
  <!-- ! E: articles -->

  <!-- ! S: gallery -->
  <section id="gallery" class="gallery p-4 bg-body-tertiary">
    <div class="container">
      <div class="row mb-3">
        <div class="col">
          <h2 class="text-center display-6 fw-bold">Gallery</h2>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-12 col-md-8">
          <div id="gallery-images" class="carousel slide shadow-lg">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="assets/images/thumbnails/1.jpg" class="d-block w-100" alt="Morning Routine & Coffee">
              </div>
              <div class="carousel-item">
                <img src="assets/images/thumbnails/2.jpg" class="d-block w-100" alt="Weekend Adventure">
              </div>
              <div class="carousel-item">
                <img src="assets/images/thumbnails/3.jpg" class="d-block w-100" alt="Reflection & Heart Notes">
              </div>
              <div class="carousel-item">
                <img src="assets/images/thumbnails/4.jpg" class="d-block w-100" alt="Modern Technology">
              </div>
              <div class="carousel-item">
                <img src="assets/images/thumbnails/5.jpg" class="d-block w-100" alt="Healthy Nutrition">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#gallery-images" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#gallery-images" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ! E: gallery -->

  <!-- ! S: schedule -->
  <section id="schedule" class="schedule p-4">
    <div class="container">
      <div class="row mb-3">
        <div class="col">
          <h2 class="text-center display-6 fw-bold">Schedule</h2>
        </div>
      </div>
      <div class="row">
        <div class="container">
          <div class="row justify-content-center row-gap-3 row-gap-md-4">
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 border-primary h-100">
                <div class="card-header text-center fw-bold bg-primary-subtle">Monday</div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                  <div class="schedule-item mb-2">
                    <time class="fw-bold">09:30–12:00</time>
                    <p class="schedule-name mb-0">Logika Informatika</p>
                    <p class="schedule-room mb-0 fst-italic">H.3.1</p>
                  </div>
                  <div class="schedule-item">
                    <time class="fw-bold">14:10–15:50</time>
                    <p class="schedule-name mb-0">Basis Data</p>
                    <p class="schedule-room mb-0 fst-italic">H.5.4</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 border-success h-100">
                <div class="card-header text-center fw-bold bg-success-subtle">Tuesday</div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                  <div class="schedule-item mb-2">
                    <time class="fw-bold">07:00–09:30</time>
                    <p class="schedule-name mb-0">Sistem Operasi</p>
                    <p class="schedule-room mb-0 fst-italic">H.3.1</p>
                  </div>
                  <div class="schedule-item">
                    <time class="fw-bold">12:30–15:00</time>
                    <p class="schedule-name mb-0">Rekayasa Perangkat Lunak</p>
                    <p class="schedule-room mb-0 fst-italic">H.5.8</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 border-danger h-100">
                <div class="card-header text-center fw-bold bg-danger-subtle">Wednesday</div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                  <div class="schedule-item mb-2">
                    <time class="fw-bold">09:30–12:00</time>
                    <p class="schedule-name mb-0">Kriptografi</p>
                    <p class="schedule-room mb-0 fst-italic">H.7.1</p>
                  </div>
                  <div class="schedule-item mb-2">
                    <time class="fw-bold">12:30–14:10</time>
                    <p class="schedule-name mb-0">Pemrograman Berbasis Web</p>
                    <p class="schedule-room mb-0 fst-italic">H.7.1</p>
                  </div>
                  <div class="schedule-item">
                    <time class="fw-bold">16:20–18:00</time>
                    <p class="schedule-name mb-0">Basis Data</p>
                    <p class="schedule-room mb-0 fst-italic">D.3.M</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 text-center border-warning h-100">
                <div class="card-header fw-bold bg-warning-subtle">Thursday</div>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <p class="mb-0 fst-italic">No Schedule</p>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 border-info h-100">
                <div class="card-header text-center fw-bold bg-info-subtle">Friday</div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                  <div class="schedule-item mb-2">
                    <time class="fw-bold">09:30–12:00</time>
                    <p class="schedule-name mb-0">Probabilitas dan Statistik</p>
                    <p class="schedule-room mb-0 fst-italic">H.3.1</p>
                  </div>
                  <div class="schedule-item">
                    <time class="fw-bold">12:30–15:00</time>
                    <p class="schedule-name mb-0">Penambangan Data</p>
                    <p class="schedule-room mb-0 fst-italic">H.5.6</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 text-center border-secondary h-100">
                <div class="card-header fw-bold bg-secondary-subtle">Saturday</div>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <p class="mb-0 fst-italic">No Schedule</p>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-3">
              <div class="card text-bg-light mb-3 text-center border-dark h-100">
                <div class="card-header fw-bold bg-dark-subtle">Sunday</div>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <p class="mb-0 fst-italic">No Schedule</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ! E: schedule -->

  <!-- ! S: profile -->
  <section id="profile" class="profile py-4 bg-body-tertiary">
    <div class="container">
      <div class="row mb-3">
        <div class="col">
          <h2 class="text-center display-6 fw-bold">Profile</h2>
        </div>
      </div>
      <div class="row justify-content-center align-items-center">
        <div class="col-8 col-md-4 colmd text-center mb-2">
          <img src="assets/images/profile-picture.jpg" alt="Bevann Stivens" class="img-fluid rounded-circle w-50 shadow-lg text-center d-inline d-lg-inline d-md-none">
          <img src="assets/images/profile-picture.jpg" alt="Bevann Stivens" class="img-fluid rounded-circle w-100 shadow-lg text-center d-none d-lg-none d-md-inline">
        </div>
        <div class="col-12 col-md-7 col-xl-5">
          <h3 class="text-center d-block d-md-none">Bevann Stivens</h3>
          <h5 class="text-start d-none d-md-block">Bevann Stivens</h5>
          <table class="table">
            <tbody>
              <tr class="table-light">
                <th scope="row" class="fw-bold">NIM</th>
                <td>:</td>
                <td>A11.2025.16562</td>
              </tr>
              <tr class="table-light">
                <th scope="row" class="fw-bold">Major</th>
                <td>:</td>
                <td>Informatics Engineering</td>
              </tr>
              <tr class="table-light">
                <th scope="row" class="fw-bold">Email</th>
                <td>:</td>
                <td>111202516562@mhs.dinus.ac.id</td>
              </tr>
              <tr class="table-light">
                <th scope="row" class="fw-bold">Phone</th>
                <td>:</td>
                <td>+62 813 3772 7723</td>
              </tr>
              <tr class="table-light">
                <th scope="row" class="fw-bold">Address</th>
                <td>:</td>
                <td>Dusun Ampelgading RT 004/RW 006, Kec. Bandungan, Kab. Semarang</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
  <!-- ! E: profile -->

  <!-- ! S: footer -->
  <footer class="p-4">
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

  <!-- ! S: back to top -->
  <button type="button" id="back-to-top" title="Back to Top" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 me-4 mb-4 d-none"><i class="bi bi-arrow-up fs-3"></i></button>
  <!-- ! E: back to top -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="assets/js/script.js"></script>
</body>
</html>