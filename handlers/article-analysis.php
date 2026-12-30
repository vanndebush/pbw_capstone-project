function get_tags_by_article($conn) {
    $rows = $conn->query('SELECT article_tags.article_id, tags.nama FROM article_tags JOIN tags ON tags.id = article_tags.tag_id ORDER BY tags.nama')->fetch_all(MYSQLI_ASSOC);
    $tags_by_article = [];

    foreach ($rows as $row) $tags_by_article[$row['article_id']][] = $row['nama'];

    return $tags_by_article;
  }

  function get_mood_items($conn) {
    return $conn->query('SELECT DATE(articles.tanggal) AS tanggal, judul, mood, suasana FROM articles WHERE mood IS NOT NULL ORDER BY articles.tanggal')->fetch_all(MYSQLI_ASSOC);
  }