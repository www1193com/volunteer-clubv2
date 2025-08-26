<?php
// public/process_register.php
// ห้ามมี echo/HTML ก่อน header()
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
require_once __DIR__ . '/../config/db.php';

// --- ฟังก์ชันทำ URL แบบ absolute (กันหลง path) ---
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');   // /volunteer-clubv2/public
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$origin   = $scheme . '://' . $_SERVER['HTTP_HOST'] . $basePath;
function go(string $rel){ global $origin; header('Location: '.$origin.'/'.ltrim($rel,'/')); exit; }

// --- รับค่า ---
$student_id = trim($_POST['student_id'] ?? '');
$full_name  = trim($_POST['full_name'] ?? '');
$email      = strtolower(trim($_POST['email'] ?? ''));
$phone      = trim($_POST['phone'] ?? '');
$pass       = $_POST['password'] ?? '';
$confirm    = $_POST['confirm'] ?? '';

// --- ตรวจสอบ ---
if (!$student_id || !$full_name || !$email || !$pass || !$confirm) {
  $_SESSION['flash'] = 'กรุณากรอกข้อมูลให้ครบ';
  go('register.php');
}
if ($pass !== $confirm) {
  $_SESSION['flash'] = 'รหัสผ่านไม่ตรงกัน';
  go('register.php');
}

try {
  // ตรวจซ้ำ
  $chk = $pdo->prepare('SELECT id FROM users WHERE email = ? OR student_id = ? LIMIT 1');
  $chk->execute([$email, $student_id]);
  if ($chk->fetch()) {
    $_SESSION['flash'] = 'อีเมลหรือรหัสนักศึกษานี้ถูกใช้แล้ว';
    go('register.php');
  }

  // บันทึก
  $hash = password_hash($pass, PASSWORD_BCRYPT);
  $ins  = $pdo->prepare('INSERT INTO users (student_id, full_name, email, phone, password_hash)
                         VALUES (?,?,?,?,?)');
  $ins->execute([$student_id, $full_name, $email, $phone, $hash]);

  // auto-login แล้วพาไปโปรไฟล์
  $id = (int)$pdo->lastInsertId();
  $_SESSION['user'] = ['id'=>$id, 'student_id'=>$student_id, 'full_name'=>$full_name,
                       'email'=>$email, 'phone'=>$phone];

  go('profile.php');

} catch (Throwable $e) {
  // ถ้าต้องการ debug ชั่วคราว: $_SESSION['flash'] = $e->getMessage();
  $_SESSION['flash'] = 'สมัครสมาชิกไม่สำเร็จ';
  go('register.php');
}
