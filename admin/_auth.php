<?php
// admin/_auth.php
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
if (empty($_SESSION['admin'])) {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
  header('Location: ' . $base . '/admin_login.php'); exit;
}
