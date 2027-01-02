<?php
  include 'config/connection.php';
  include 'helpers/functions.php';
  include 'helpers/article-analysis.php';
  include 'handlers/image-upload.php';

  $page_title = 'My Daily Journal';
  $base_url = '';
  $footer_class = 'p-4';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'views/partials/head.php'; ?>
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
            <a class="nav-link" href="#mood">Mood</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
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
          $articles = $conn->query($query)->fetch_all(MYSQLI_ASSOC);
          $tags_by_article = get_tags_by_article($conn);
          $all_tags = array_unique(array_merge(...array_values($tags_by_article)));
          sort($all_tags);
            ?>
            <?php if (!empty($all_tags)) : ?>
              <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                <button type="button" class="tag-filter btn btn-sm btn-primary" data-tag="" aria-pressed="true">All</button>
                <?php foreach ($all_tags as $tag) : ?>
                  <button type="button" class="tag-filter btn btn-sm btn-secondary" data-tag="<?= e($tag); ?>" aria-pressed="false"><?= e($tag); ?></button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <div class="row justify-content-center row-gap-4 column-gap-0">
              <?php

          foreach ($articles as $article) :
            $tags = $tags_by_article[$article['id']] ?? [];
        ?>
          <div class="article-item col-12 col-sm-6 col-md-4" data-tags="<?= e(json_encode($tags)); ?>"></div>

          <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
              <?php if (image_exists($article['gambar'])) : ?>
                <img src="assets/images/thumbnails/<?= e($article['gambar']); ?>" class="card-img-top img-fluid" alt="<?= e($article['judul']); ?>">
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= e($article['judul']); ?></h5>
                <p class="card-text"><?= e($article['isi']); ?></p>
                <?php if ($article['mood']) : ?>
                  <p class="mb-2"><span class="mood-dot mood-<?= e($article['mood']); ?>"></span> <?= e($article['mood']); ?> (<?= e($article['suasana']); ?>)</p>
                <?php endif; ?>
                <?php foreach ($tags as $tag) : ?>
                  <span class="badge text-bg-dark"><?= e($tag); ?></span>
                <?php endforeach; ?>
              </div>
              <div class="card-footer text-end">
                <small class="text-body-secondary"><?= e($article['tanggal']); ?></small>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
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
      <?php
        $galleries = $conn->query('SELECT * FROM galleries ORDER BY tanggal DESC')->fetch_all(MYSQLI_ASSOC);
        $gallery_items = array_values(array_filter($galleries, fn($gallery) => image_exists($gallery['gambar'], GALLERY_DIR)));
      ?>
      <div class="row justify-content-center">
        <div class="col-12 col-md-8">
          <?php if (empty($gallery_items)) : ?>
            <p class="text-center mb-0">No image yet.</p>
          <?php else : ?>
            <div id="gallery-images" class="carousel slide shadow-lg">
              <div class="carousel-inner">
                <?php foreach ($gallery_items as $index => $item) : ?>
                  <div class="carousel-item <?= $index === 0 ? 'active' : ''; ?>">
                    <img src="assets/images/galleries/<?= e($item['gambar']); ?>" class="d-block w-100" alt="<?= e($item['judul']); ?>">
                  </div>
                <?php endforeach; ?>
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
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <!-- ! E: gallery -->

  <?php include 'views/partials/mood-calendar.php'; ?>

  <!-- ! S: schedule -->
  <section id="schedule" class="schedule bg-body-tertiary p-4">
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

  <?php include 'views/partials/footer.php'; ?>

  <!-- ! S: back to top -->
  <button type="button" id="back-to-top" title="Back to Top" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 me-4 mb-4 d-none"><i class="bi bi-arrow-up fs-3"></i></button>
  <!-- ! E: back to top -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="assets/js/script.js"></script>
  <script src="assets/js/mood-calendar.js"></script>
  <script src="assets/js/tag-filter.js"></script>
</body>
</html>