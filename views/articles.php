<div class="row mb-2 justify-content-end">
  <div class="col-auto px-0 px-md-3">
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#create-modal"><i class="bi bi-plus-lg me-2"></i>Tambah Artikel</button>
  </div>
</div>
<div class="row">
  <div class="table-responsive">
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
      <tbody>
        <?php
          $query = 'SELECT * FROM articles ORDER BY tanggal DESC';
          $articles = $conn->query($query);

          $no = 1;
          while ($article = $articles->fetch_assoc()) :
        ?>
          <tr>
            <td><?= $no++; ?></td>
            <td>
              <strong><?= $article['judul']; ?></strong>
              <br>
              <small>Pada: <?= $article['tanggal']; ?></small>
              <br>
              <small>Oleh: <?= $article['username']; ?></small>
            </td>
            <td><?= $article['isi']; ?></td>
            <td>
              <?php
                if ($article['gambar'] !== '') {
                  if (file_exists('../assets/images/thumbnails/' . $article['gambar'] . '')) {
                    echo '<img src="../assets/images/thumbnails/' . $article['gambar'] . '" class="img-fluid" alt="' . $article['judul'] . '">';
                  }
                }
              ?>
            </td>
            <td class="text-center align-middle">
              <a href="#" title="update" class="badge rounded-pill text-bg-warning" data-bs-toggle="modal" data-bs-target="#update-modal-<?= $article['id']; ?>"><i class="bi bi-pencil"></i></a>
              <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#delete-modal-<?= $article['id']; ?>"><i class="bi bi-x-circle"></i></a>
              <!-- ! S: update modal -->
              <div class="modal fade text-start" id="update-modal-<?= $article['id']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="update-modal-label" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="update-modal-label">Update Artikel</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data" autocomplete="off">
                      <div class="modal-body">
                        <div class="mb-3">
                          <label for="judul" class="form-label">Judul</label>
                          <input type="hidden" name="id" value="<?= $article['id']; ?>">
                          <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= $article['judul']; ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="isi">Isi</label>
                          <textarea class="form-control" placeholder="Tuliskan Isi Artikel" name="isi" required><?= $article['isi']; ?></textarea>
                        </div>
                        <div class="mb-3">
                          <label for="gambar" class="form-label">Ganti Gambar</label>
                          <input type="file" class="form-control" name="gambar">
                        </div>
                        <div class="mb-3">
                          <label for="formGroupExampleInput3" class="form-label">Gambar Lama</label>
                          <?php
                            if ($article['gambar'] !== '') {
                              if (file_exists('../assets/images/thumbnails/' . $article['gambar'] . '')) { 
                                echo '<br><img src="../assets/images/thumbnails/' . $article['gambar'] . '" class="img-fluid" alt="Gambar Artikel">';
                              }
                            }
                          ?>
                          <input type="hidden" name="gambar_lama" value="<?= $article['gambar'] ?>">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="store" class="btn btn-primary">Ubah</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!-- ! E: update modal -->
              <!-- ! S: delete modal -->
              <div class="modal fade text-start" id="delete-modal-<?= $article['id']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="delete-modal-label" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="delete-modal-label">Konfirmasi Penghapusan Artikel</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data" autocomplete="off">
                      <div class="modal-body">
                        <div class="mb-3">
                          <label for="formGroupExampleInput" class="form-label">Hapus artikel "<strong><?= $article['judul']; ?></strong>"?</label>
                          <input type="hidden" name="id" value="<?= $article['id']; ?>">
                          <input type="hidden" name="gambar" value="<?= $article['gambar']; ?>">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="destroy" class="btn btn-primary">Hapus</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!-- ! E: delete modal -->
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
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