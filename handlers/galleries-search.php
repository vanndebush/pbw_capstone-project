<?php
  session_start();

  if (!isset($_SESSION['username'])) {
    http_response_code(401);
    exit;
  }

  include '../config/connection.php';
  include '../helpers/functions.php';
  include 'image-upload.php';

  $keyword = trim($_POST['keyword'] ?? '');
  $search = "%$keyword%";

  $stmt = $conn->prepare('SELECT * FROM galleries WHERE judul LIKE ? OR tanggal LIKE ? OR username LIKE ? ORDER BY tanggal DESC');
  $stmt->bind_param('sss', $search, $search, $search);
  $stmt->execute();
  $galleries = $stmt->get_result();

  $no = 1;
  while ($gallery = $galleries->fetch_assoc()) :
    $id = (int) $gallery['id'];
    $has_image = image_exists($gallery['gambar'], GALLERY_DIR);
?>
  <tr>
    <td><?= $no++; ?></td>
    <td>
      <strong><?= highlight($gallery['judul'], $keyword); ?></strong>
      <br>
      <small>Pada: <?= highlight($gallery['tanggal'], $keyword); ?></small>
      <br>
      <small>Oleh: <?= highlight($gallery['username'], $keyword); ?></small>
    </td>
    <td>
      <?php if ($has_image) : ?>
        <img src="../assets/images/galleries/<?= e($gallery['gambar']); ?>" class="img-fluid" alt="<?= e($gallery['judul']); ?>">
      <?php endif; ?>
    </td>
    <td class="text-center align-middle">
      <a href="#" title="Ubah" class="badge rounded-pill text-bg-warning" data-bs-toggle="modal" data-bs-target="#update-modal-<?= $id; ?>"><i class="bi bi-pencil"></i></a>
      <a href="#" title="Hapus" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#delete-modal-<?= $id; ?>"><i class="bi bi-x-circle"></i></a>
      <!-- ! S: update modal -->
      <div class="modal fade text-start" id="update-modal-<?= $id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="update-modal-label-<?= $id; ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="update-modal-label-<?= $id; ?>">Ubah Foto</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data" autocomplete="off">
              <div class="modal-body">
                <input type="hidden" name="id" value="<?= $id; ?>">
                <div class="mb-3">
                  <label for="judul-<?= $id; ?>" class="form-label">Judul:</label>
                  <input type="text" id="judul-<?= $id; ?>" class="form-control" name="judul" placeholder="Tuliskan judul foto" value="<?= e($gallery['judul']); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="gambar-<?= $id; ?>" class="form-label">Ganti gambar:</label>
                  <input type="file" id="gambar-<?= $id; ?>" class="form-control" name="gambar" accept="image/jpeg,image/png,image/gif">
                </div>
                <?php if ($has_image) : ?>
                  <div class="mb-3">
                    <p class="mb-2">Gambar lama:</p>
                    <img src="../assets/images/galleries/<?= e($gallery['gambar']); ?>" class="img-fluid" alt="Gambar lama">
                  </div>
                <?php endif; ?>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="store" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- ! E: update modal -->
      <!-- ! S: delete modal -->
      <div class="modal fade text-start" id="delete-modal-<?= $id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="delete-modal-label-<?= $id; ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="delete-modal-label-<?= $id; ?>">Hapus Foto</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" action="">
              <div class="modal-body">
                <input type="hidden" name="id" value="<?= $id; ?>">
                <p class="mb-0">Hapus foto "<strong><?= e($gallery['judul']); ?></strong>"?</p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="destroy" class="btn btn-danger">Hapus</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- ! E: delete modal -->
    </td>
  </tr>
<?php endwhile; ?>