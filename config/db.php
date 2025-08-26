<?php
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }

$dsn = 'mysql:host=localhost;dbname=volunteer_clubV2;charset=utf8mb4'; // 👈 ต้องเป็น V2
$user = 'root';
$pass = '';
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$pdo = new PDO($dsn, $user, $pass, $options);
