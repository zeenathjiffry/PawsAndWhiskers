<?php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'pnw_user');
  define('DB_PASSWORD', 'pnw123456');
  define('DB_NAME', 'pnw_db');

  $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

  if ($conn->connect_error) {
    die('Connection failed ' + $conn->connect_error);
  }

?>