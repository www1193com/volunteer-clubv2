<?php
// public/process_login.php
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
require_once __DIR__ . '/../config/db.php';

/* base url ของโฟลเดอร์โปรเจ็กต์ เช่น /volunteer-clubv2/public */
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
function go(string $rel){ global $base; header('Location: '.$base.'/'.ltrim($rel,'/')); exit; }

/* รับค่า */
$email = strtolower(trim($_POST['email'] ?? ''));
$pass  = $_POST['password'] ?? '';

if (!$email || !$pass) {
  $_SESSION['flash'] = 'กรุณากรอกอีเมลและรหัสผ่าน';
  go('login.php');
}

/* ตรวจสอบผู้ใช้ */
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($pass, $user['password_hash'])) {
  $_SESSION['flash'] = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
  go('login.php');
}

/* login สำเร็จ */
session_regenerate_id(true);
$_SESSION['user'] = [
  'id'         => $user['id'],
  'student_id' => $user['student_id'] ?? '',
  'full_name'  => $user['full_name'] ?? '',
  'email'      => $user['email'] ?? '',
  'phone'      => $user['phone'] ?? null,
  // 'role'    => $user['role'] ?? 'user', // ถ้ามีคอลัมน์ role
];

/* เด้งไปหน้าโปรไฟล์ */
go('profile.php');
