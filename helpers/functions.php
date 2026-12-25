<?php
  function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
  }

  function highlight($text, $keyword) {
    if ($keyword === '') return e($text);

    $pattern = '/(' . preg_quote($keyword, '/') . ')/iu';
    $parts = preg_split($pattern, (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE);

    if ($parts === false) return e($text);

    $result = '';

    foreach ($parts as $index => $part) {
      $is_match = $index % 2 === 1;
      $result .= $is_match ? '<span class="bg-danger-subtle">' . e($part) . '</span>' : e($part);
    }

    return $result;
  }

  function alert_and_redirect($message, $url) {
    $flags = JSON_HEX_TAG | JSON_HEX_AMP;

    echo '<script>';
    echo 'alert(' . json_encode($message, $flags) . ');';
    echo 'document.location = ' . json_encode($url, $flags) . ';';
    echo '</script>';
    exit;
  }