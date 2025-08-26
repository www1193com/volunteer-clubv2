<?php
// admin/admin_login.php
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }

// เปิด error ชั่วคราว (ลบได้ภายหลัง)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';
$pageTitle = 'Admin Login';
$active    = '';
include __DIR__ . '/../includes/page_start.php';

/* ถ้าแอดมินล็อกอินแล้ว → ไปหลังบ้าน */
if (!empty($_SESSION['admin'])) {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');   // /volunteer-clubv2/admin
  header('Location: ' . $base . '/posts.php'); exit;
}

/* ========== ตรวจ/สร้าง/อัปเกรดตาราง admins ให้พร้อมใช้ ========== */
$pdo->exec("
  CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$hasFull = $pdo->prepare("
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='admins' AND COLUMN_NAME='full_name'
");
$hasFull->execute();
if (!$hasFull->fetchColumn()) {
  $pdo->exec("ALTER TABLE admins ADD COLUMN full_name VARCHAR(150) NULL AFTER email");
}

$hasCreated = $pdo->prepare("
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='admins' AND COLUMN_NAME='created_at'
");
$hasCreated->execute();
if (!$hasCreated->fetchColumn()) {
  $pdo->exec("ALTER TABLE admins ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
}

/* seed แอดมินคนแรก */
$seedEmail = 'volunteerclub@yru.ac.th';
$st = $pdo->prepare("SELECT id FROM admins WHERE email=? LIMIT 1");
$st->execute([$seedEmail]);
if (!$st->fetch()) {
  $hash = password_hash('Yru@12345', PASSWORD_BCRYPT); // เปลี่ยนทันทีหลังเข้า
  $ins  = $pdo->prepare("INSERT INTO admins (email,full_name,password_hash) VALUES (?,?,?)");
  $ins->execute([$seedEmail, 'Volunteer Club Admin', $hash]);
}

/* ========== POST: เข้าสู่ระบบ ========== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $pass  = $_POST['password'] ?? '';

  if (!$email || !$pass) {
    $_SESSION['admin_flash'] = 'กรุณากรอกอีเมลและรหัสผ่าน';
  } else {
    $q = $pdo->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
    $q->execute([$email]); $admin = $q->fetch();
    if ($admin && password_verify($pass, $admin['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['admin'] = [
        'id'        => $admin['id'],
        'email'     => $admin['email'],
        'full_name' => $admin['full_name'] ?? 'Administrator',
      ];
      $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); // /volunteer-clubv2/admin
      header('Location: ' . $base . '/posts.php'); exit;
    } else {
      $_SESSION['admin_flash'] = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
    }
  }
}
?>

<div class="max-w-md mx-auto">
  <h1 class="yru-gradient-title text-3xl md:text-4xl font-extrabold text-center mb-2">เข้าสู่ระบบผู้ดูแล</h1>
  <p class="text-center text-gray-600 mb-6">สำหรับจัดการกระดานข่าวและปฏิทินกลาง</p>

  <?php if (!empty($_SESSION['admin_flash'])): ?>
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-center">
      <?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?>
    </div>
  <?php endif; ?>

  <form action="<?= u('admin_login.php') ?>" method="post" class="bg-white rounded-2xl shadow-sm border p-6 space-y-4">
    <div>
      <label class="block text-sm font-medium">อีเมลแอดมิน</label>
      <input type="email" name="email" required
             value="<?= htmlspecialchars($seedEmail) ?>"
             class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400">
    </div>
    <div>
      <label class="block text-sm font-medium">รหัสผ่าน</label>
      <input type="password" name="password" required
             class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400">
      <p class="text-xs text-gray-500 mt-1">ครั้งแรกใช้รหัส <code>Yru@12345</code> แล้วเปลี่ยนรหัสผ่านภายหลัง</p>
    </div>
    <div class="flex justify-center">
      <button class="px-5 py-3 rounded-2xl bg-black text-white font-semibold">เข้าสู่ระบบแอดมิน</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/page_end.php'; ?>
