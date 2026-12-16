<?php
  include '../config/connection.php';

  $keyword = $_POST['keyword'];
  $query = "SELECT * FROM articles WHERE judul LIKE ? || isi LIKE ? || tanggal LIKE ? || username LIKE ? ORDER BY tanggal DESC";

  $statement = $conn->prepare($query);
  $search = "%$keyword%";

  $statement->bind_param('ssss', $search, $search, $search, $search);
  $statement->execute();

  $articles = $statement->get_result();

  $no = 1;
  while ($article = $articles->fetch_assoc()) :
    $judul = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($article['judul']));
    $tanggal = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($article['tanggal']));
    $username = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($article['username']));
    $isi = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($article['isi']));
?>
  <tr>
    <td><?= $no++; ?></td>
    <td>
      <strong><?= $judul; ?></strong>
      <br>
      <small>Pada: <?= $tanggal; ?></small>
      <br>
      <small>Oleh: <?= $username; ?></small>
    </td>
    <td><?= $isi; ?></td>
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