<!-- ! S: article analysis -->
<div class="article-analysis" data-id="<?= $id; ?>">
  <?php if ($article['mood']) : ?>
    <p class="mb-2"><span class="mood-dot mood-<?= e($article['mood']); ?>"></span> <?= e($article['mood']); ?> (<?= e($article['suasana']); ?>)</p>
    <p class="mb-2">
      <?php foreach ($tags as $tag) : ?>
        <span class="badge text-bg-secondary"><?= e($tag); ?></span>
      <?php endforeach; ?>
    </p>
  <?php else : ?>
    <p class="mb-2 text-body-secondary">Belum dianalisis</p>
  <?php endif; ?>
  <button type="button" class="btn btn-sm btn-primary analysis-ai mb-1"><i class="bi bi-stars me-1"></i><?= $article['mood'] ? 'Analisis Ulang' : 'Analisis AI'; ?></button>
  <button type="button" class="btn btn-sm btn-outline-secondary mb-1" data-bs-toggle="collapse" data-bs-target="#analysis-form-<?= $id; ?>" aria-expanded="false" aria-controls="analysis-form-<?= $id; ?>">Isi Manual</button>
  <p class="analysis-message small text-danger mb-0" role="alert"></p>
  <form id="analysis-form-<?= $id; ?>" class="analysis-form collapse mt-2" autocomplete="off">
    <div class="mb-2">
      <label for="tags-<?= $id; ?>" class="form-label mb-0">Tag (3-5, pisahkan dengan koma):</label>
      <input type="text" id="tags-<?= $id; ?>" class="form-control form-control-sm" name="tags" placeholder="kuliah, olahraga, keluarga" value="<?= e(implode(', ', $tags)); ?>" required>
    </div>
    <div class="mb-2">
      <label for="mood-<?= $id; ?>" class="form-label mb-0">Mood:</label>
      <select id="mood-<?= $id; ?>" class="form-select form-select-sm" name="mood" required>
        <option value="">Pilih mood</option>
        <?php foreach (['positif', 'netral', 'negatif'] as $mood) : ?>
          <option value="<?= $mood; ?>" <?= $article['mood'] === $mood ? 'selected' : ''; ?>><?= ucfirst($mood); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2">
      <label for="suasana-<?= $id; ?>" class="form-label mb-0">Suasana (satu kata):</label>
      <input type="text" id="suasana-<?= $id; ?>" class="form-control form-control-sm" name="suasana" placeholder="tenang" value="<?= e($article['suasana']); ?>" maxlength="50" required>
    </div>
    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
  </form>
</div>
<!-- ! E: article analysis -->