<?php
  session_start();

  if (!isset($_SESSION['username'])) header('location: login.php');

  echo '<h2>Selamat datang, ' . $_SESSION['username'] . '!</h2>';
  echo '<a href="../handlers/logout.php">Logout</a>';