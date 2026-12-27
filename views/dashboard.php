<?php
  $article_count = $conn->query('SELECT COUNT(*) FROM articles')->fetch_row()[0];
  $gallery_count = $conn->query('SELECT COUNT(*) FROM galleries')->fetch_row()[0];
?>

<div class="row row-cols-1 row-cols-md-4 g-4 pt-4">
  <div class="col">
    <div class="card border border-dark shadow">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div class="p-3">
            <h5 class="card-title"><i class="bi bi-newspaper me-2"></i>Articles</h5>
          </div>
          <div class="p-3">
            <span class="badge rounded-pill bg-dark fs-2"><?= $article_count; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border border-dark shadow">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div class="p-3">
            <h5 class="card-title"><i class="bi bi-camera me-2"></i>Galleries</h5>
          </div>
          <div class="p-3">
            <span class="badge rounded-pill bg-dark fs-2"><?= $gallery_count; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>