<?php
  date_default_timezone_set('Asia/Jakarta');

  $server = 'localhost';
  $username = 'root';
  $password = '';
  $db_name = 'pbw_daily-journal';

  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

  try {
    $conn = new mysqli($server, $username, $password, $db_name);
    $conn->set_charset('utf8mb4');
  } catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    die('Koneksi database gagal. Periksa config/connection.php.');
  }