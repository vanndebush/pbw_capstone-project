<?php
  function json_response($data, $http_code = 200) {
    http_response_code($http_code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
  }

  function find_article($conn, $id) {
    $stmt = $conn->prepare('SELECT * FROM articles WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
  }

  function get_tags($conn, $article_id) {
    $stmt = $conn->prepare('SELECT tags.nama FROM tags JOIN article_tags ON article_tags.tag_id = tags.id WHERE article_tags.article_id = ? ORDER BY tags.nama');
    $stmt->bind_param('i', $article_id);
    $stmt->execute();

    return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'nama');
  }

  function save_analysis($conn, $article_id, $analysis) {
    $conn->begin_transaction();

    try {
      $tanggal = date('Y-m-d H:i:s');

      $stmt = $conn->prepare('UPDATE articles SET mood = ?, suasana = ?, dianalisis_pada = ? WHERE id = ?');
      $stmt->bind_param('sssi', $analysis['mood'], $analysis['suasana'], $tanggal, $article_id);
      $stmt->execute();

      $stmt = $conn->prepare('DELETE FROM article_tags WHERE article_id = ?');
      $stmt->bind_param('i', $article_id);
      $stmt->execute();

      foreach ($analysis['tags'] as $tag) {
        $stmt = $conn->prepare('INSERT INTO tags (nama) VALUES (?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)');
        $stmt->bind_param('s', $tag);
        $stmt->execute();

        $tag_id = $conn->insert_id;

        $stmt = $conn->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (?, ?)');
        $stmt->bind_param('ii', $article_id, $tag_id);
        $stmt->execute();
      }

      $conn->commit();

      return true;
    } catch (mysqli_sql_exception $error) {
      $conn->rollback();
      error_log($error->getMessage());

      return false;
    }
  }

  function log_ai_failure($conn, $article_id, $message) {
    try {
      $tanggal = date('Y-m-d H:i:s');

      $stmt = $conn->prepare('INSERT INTO ai_logs (article_id, pesan, tanggal) VALUES (?, ?, ?)');
      $stmt->bind_param('iss', $article_id, $message, $tanggal);
      $stmt->execute();
    } catch (mysqli_sql_exception $error) {
      error_log($error->getMessage());
    }
  }

  function get_tags_by_article($conn) {
    $rows = $conn->query('SELECT article_tags.article_id, tags.nama FROM article_tags JOIN tags ON tags.id = article_tags.tag_id ORDER BY tags.nama')->fetch_all(MYSQLI_ASSOC);
    $tags_by_article = [];

    foreach ($rows as $row) $tags_by_article[$row['article_id']][] = $row['nama'];

    return $tags_by_article;
  }

  function get_mood_items($conn) {
    return $conn->query('SELECT DATE(articles.tanggal) AS tanggal, judul, mood, suasana FROM articles WHERE mood IS NOT NULL ORDER BY articles.tanggal')->fetch_all(MYSQLI_ASSOC);
  }