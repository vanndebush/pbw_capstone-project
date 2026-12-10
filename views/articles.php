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
            <td></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>