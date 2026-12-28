<?php
  session_start();

  include '../config/connection.php';
  include '../helpers/ai.php';
  include '../helpers/article-analysis.php';

  if (!isset($_SESSION['username'])) json_response(['status' => false, 'message' => 'Silakan login lagi.'], 401);

  $id = (int) ($_POST['id'] ?? 0);

  if (!find_article($conn, $id)) json_response(['status' => false, 'message' => 'Artikel tidak ditemukan.'], 404);

  $analysis = parse_ai_result(json_encode([
    'tags' => explode(',', $_POST['tags'] ?? ''),
    'mood' => $_POST['mood'] ?? '',
    'suasana' => $_POST['suasana'] ?? '',
  ]));

  if ($analysis === null) json_response(['status' => false, 'message' => 'Isi 3 sampai 5 tag yang berbeda, pilih mood, dan tulis suasana.']);
  if (!save_analysis($conn, $id, $analysis)) json_response(['status' => false, 'message' => 'Tag dan mood gagal disimpan.'], 500);

  json_response(['status' => true, 'message' => 'Tag dan mood berhasil disimpan.']);