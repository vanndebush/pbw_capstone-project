<?php
  include '../config/connection.php';
  include '../helpers/article-analysis.php';

  json_response(['status' => true, 'items' => get_mood_items($conn)]);