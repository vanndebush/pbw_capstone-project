<div class="row mb-2 justify-content-end row-gap-2 column-gap-2">
  <div class="col-12 col-md p-0">
    <form>
      <div class="input-group">
        <input type="text" id="search" class="form-control" placeholder="Cari artikel (min. 3 karakter)">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
      </div>
    </form>
  </div>
  <div class="col-6 col-md-auto px-0">
    <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#create-modal"><i class="bi bi-plus-lg me-2"></i>Tambah Artikel</button>
  </div>
</div>
<div class="row">
  <div class="table-responsive p-0">
    <table class="table table-hover">
      <thead class="table-dark">
        <tr class="text-center">
          <th>No.</th>
          <th>Judul</th>
          <th>Isi</th>
          <th class="w-25">Gambar</th>
          <th>Tag dan Mood</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="result"></tbody>
    </table>
  </div>
  <!-- ! S: create modal -->
  <div class="modal fade" id="create-modal" tabindex="-1" aria-labelledby="create-modal-label" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="create-modal-label">Tambah Artikel</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" action="" enctype="multipart/form-data" autocomplete="off">
          <div class="modal-body">
            <div class="mb-3">
              <label for="judul" class="form-label">Judul:</label>
              <input type="text" id="judul" class="form-control" name="judul" placeholder="Tuliskan judul artikel" required>
            </div>
            <div class="mb-3">
              <label for="isi" class="form-label">Isi:</label>
              <textarea id="isi" class="form-control" placeholder="Tuliskan isi artikel" name="isi" required></textarea>
            </div>
            <div class="mb-3">
              <label for="gambar" class="form-label">Gambar:</label>
              <input type="file" id="gambar" class="form-control" name="gambar" accept="image/jpeg,image/png,image/gif">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="store" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- ! E: create modal -->
</div>

<script>
  function loadData(keyword = '') {
    $.ajax({
      url: '../handlers/articles-search.php',
      type: 'POST',
      data: { keyword },
      success: function(data) {
        $('#result').html(data);
      }
    });
  }
  $(document).ready(function() {
    loadData();

    $('#search').on('keyup', function() {
      const keyword = $(this).val();

      if (keyword.length >= 3 || keyword.length === 0) loadData(keyword);
    });
  });
</script>
<script src="../assets/js/article-analysis.js"></script>

<?php
  include '../handlers/image-upload.php';

  $articles_url = 'admin.php?page=articles';

  function find_article_image($conn, $id) {
    $stmt = $conn->prepare('SELECT gambar FROM articles WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();

    return $article['gambar'] ?? '';
  }

  if (isset($_POST['store'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $has_new_image = ($_FILES['gambar']['name'] ?? '') !== '';
    $old_image = $id > 0 ? find_article_image($conn, $id) : '';
    $gambar = $old_image;

    if ($judul === '' || $isi === '') alert_and_redirect('Judul dan isi wajib diisi.', $articles_url);

    if ($has_new_image) {
      $upload = upload_image($_FILES['gambar']);

      if (!$upload['status']) alert_and_redirect($upload['message'], $articles_url);

      $gambar = $upload['file_name'];
    }

    try {
      if ($id > 0) {
        $stmt = $conn->prepare('UPDATE articles SET judul = ?, isi = ?, gambar = ? WHERE id = ?');
        $stmt->bind_param('sssi', $judul, $isi, $gambar, $id);
      } else {
        $tanggal = date('Y-m-d H:i:s');
        $username = $_SESSION['username'];

        $stmt = $conn->prepare('INSERT INTO articles (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $judul, $isi, $gambar, $tanggal, $username);
      }

      $stmt->execute();
    } catch (mysqli_sql_exception $error) {
      error_log($error->getMessage());
      if ($has_new_image) delete_image($gambar);
      alert_and_redirect('Artikel gagal disimpan.', $articles_url);
    }

    if ($has_new_image) delete_image($old_image);
    alert_and_redirect('Artikel berhasil disimpan.', $articles_url);
  }

  if (isset($_POST['destroy'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $gambar = find_article_image($conn, $id);

    try {
      $stmt = $conn->prepare('DELETE FROM articles WHERE id = ?');
      $stmt->bind_param('i', $id);
      $stmt->execute();
    } catch (mysqli_sql_exception $error) {
      error_log($error->getMessage());
      alert_and_redirect('Artikel gagal dihapus.', $articles_url);
    }

    delete_image($gambar);
    alert_and_redirect('Artikel berhasil dihapus.', $articles_url);
  }