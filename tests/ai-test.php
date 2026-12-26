<?php
  if (PHP_SAPI !== 'cli') exit;

  require __DIR__ . '/../helpers/ai.php';

  $result = analyze_article(
    'Presentasi Pertama',
    'Hari ini aku presentasi proyek kuliah bersama tim. Awalnya gugup, tetapi semuanya lancar dan dosen memberi pujian.'
  );

  echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;