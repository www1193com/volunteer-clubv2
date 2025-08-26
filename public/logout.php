<?php
// public/logout.php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

/* ล้าง session ให้หมด */
$_SESSION = [];
if (ini_get('session.use_cookies')) {
  $p = session_get_cookie_params();
  setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

/* เด้งกลับหน้าแรก (อิงโฟลเดอร์โปรเจ็กต์ปัจจุบัน เช่น /volunteer-clubv2/public) */
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
header('Location: ' . $base . '/index.php');
exit;
