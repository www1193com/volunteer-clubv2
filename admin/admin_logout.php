<?php
// admin/admin_logout.php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
unset($_SESSION['admin']); // แยกจาก session ผู้ใช้ทั่วไป
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
header('Location: ' . $base . '/admin_login.php');
exit;
