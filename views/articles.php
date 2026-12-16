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
              <label for="isi">Isi:</label>
              <textarea id="isi" class="form-control" placeholder="Tuliskan isi artikel" name="isi" required></textarea>
            </div>
            <div class="mb-3">
              <label for="gambar" class="form-label">Gambar:</label>
              <input type="file" id="gambar" class="form-control" name="gambar">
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

<?php
  include '../handlers/image-upload.php';

  if (isset($_POST['store'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d H:i:s');
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    if ($nama_gambar !== '') {
      $upload_check = image_upload($_FILES['gambar']);

      if ($upload_check['status']) {
        $gambar = $upload_check['message'];
      } else {
        echo "
          <script>
            alert('" . $upload_check['message'] . "');
            document.location = 'admin.php?page=articles';
          </script>
        ";
        die;
      }
    }

    if (isset($_POST['id'])) {
      $id = $_POST['id'];

      if ($nama_gambar === '') $gambar = $_POST['gambar_lama'];
      else unlink('../assets/images/thumbnails/' . $_POST['gambar_lama']);

      $stmt = $conn->prepare('UPDATE articles SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?');
      $stmt->bind_param('sssssi', $judul, $isi, $gambar, $tanggal, $username, $id);
      $store = $stmt->execute();
    } else {
      $stmt = $conn->prepare('INSERT INTO articles (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)');
      $stmt->bind_param('sssss', $judul, $isi, $gambar, $tanggal, $username);
      $store = $stmt->execute();
    }

    if ($store) {
      echo "
        <script>
          alert('Saved successfully.');
          document.location = 'admin.php?page=articles';
        </script>
      ";
    } else {
      echo "
        <script>
          alert('Failed to save!');
          document.location = 'admin.php?page=articles';
        </script>
      ";
    }

    $stmt->close();
    $conn->close();
  }

  if (isset($_POST['destroy'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar !== '') unlink('../assets/images/thumbnails/' . $gambar);

    $stmt = $conn->prepare('DELETE FROM articles WHERE id = ?');
    $stmt->bind_param('i', $id);
    $destroy = $stmt->execute();

    if ($destroy) {
      echo "
        <script>
          alert('Deleted successfully.');
          document.location='admin.php?page=articles';
        </script>
      ";
    } else {
        echo "
          <script>
            alert('Failed to delete!');
            document.location='admin.php?page=articles';
          </script>
        ";
    }

    $stmt->close();
    $conn->close();
  }