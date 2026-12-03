<?php
  date_default_timezone_set('Asia/Jakarta');

  $server = 'localhost';
  $username = 'college';
  $password = '';
  $db_name = 'pbw_daily-journal';

  $conn = new mysqli($server, $username, $password, $db_name);

  if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
  }