<?php
  session_start();

  include '../config/connection.php';
  include '../helpers/ai.php';
  include '../helpers/article-analysis.php';

  if (!isset($_SESSION['username'])) json_response(['status' => false, 'message' => 'Silakan login lagi.'], 401);

  session_write_close();

  $id = (int) ($_POST['id'] ?? 0);
  $article = find_article($conn, $id);

  if (!$article) json_response(['status' => false, 'message' => 'Artikel tidak ditemukan.'], 404);

  $result = analyze_article($article['judul'], $article['isi']);

  if (!$result['status']) {
    log_ai_failure($conn, $id, $result['message']);
    json_response(['status' => false, 'message' => $result['message'] . ' Silakan isi manual.']);
  }

  if (!save_analysis($conn, $id, $result['data'])) json_response(['status' => false, 'message' => 'Hasil AI gagal disimpan.'], 500);

  json_response(['status' => true, 'message' => 'Artikel berhasil dianalisis.']);