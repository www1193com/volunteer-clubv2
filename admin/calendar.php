<?php
// admin/calendar.php
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
require __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/db.php';

/* ---------- base url สำหรับ redirect ก่อน include page_start ---------- */
$ADMIN_BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
function admin_url(string $path){ global $ADMIN_BASE; return $ADMIN_BASE.'/'.ltrim($path,'/'); }

/* ---------- ensure table ---------- */
$pdo->exec("
  CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATETIME NOT NULL,
    location VARCHAR(255),
    detail TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

/* ---------- flash ---------- */
function flash_set($k,$v){ $_SESSION['flash'][$k]=$v; }
function flash_get($k){ if(!empty($_SESSION['flash'][$k])){ $v=$_SESSION['flash'][$k]; unset($_SESSION['flash'][$k]); return $v; } return null; }

/* ---------- actions ---------- */
try {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
      $title      = trim($_POST['title'] ?? '');
      $event_date = trim($_POST['event_date'] ?? '');
      $location   = trim($_POST['location'] ?? '');
      $detail     = trim($_POST['detail'] ?? '');
      if ($title==='' || $event_date==='') throw new RuntimeException('กรอกชื่อกิจกรรมและวัน/เวลา');

      $st = $pdo->prepare("INSERT INTO events (title,event_date,location,detail) VALUES (?,?,?,?)");
      $st->execute([$title,$event_date,$location,$detail]);
      flash_set('ok','เพิ่มกิจกรรมแล้ว');
      header('Location: '.admin_url('calendar.php')); exit;
    }

    if ($action === 'update') {
      $id         = (int)($_POST['id'] ?? 0);
      $title      = trim($_POST['title'] ?? '');
      $event_date = trim($_POST['event_date'] ?? '');
      $location   = trim($_POST['location'] ?? '');
      $detail     = trim($_POST['detail'] ?? '');
      if (!$id || $title==='' || $event_date==='') throw new RuntimeException('ข้อมูลไม่ครบ');

      $st = $pdo->prepare("UPDATE events SET title=?, event_date=?, location=?, detail=? WHERE id=?");
      $st->execute([$title,$event_date,$location,$detail,$id]);
      flash_set('ok','บันทึกการแก้ไขแล้ว');
      header('Location: '.admin_url('calendar.php')); exit;
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if (!$id) throw new RuntimeException('ไม่พบรายการ');
      $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$id]);
      flash_set('ok','ลบกิจกรรมแล้ว');
      header('Location: '.admin_url('calendar.php')); exit;
    }
  }
} catch (Throwable $e) {
  flash_set('err',$e->getMessage());
  header('Location: '.admin_url('calendar.php')); exit;
}

/* ---------- data ---------- */
$edit = null;
if (isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM events WHERE id=?");
  $st->execute([(int)$_GET['edit']]); $edit = $st->fetch();
}
$events = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, id DESC")->fetchAll();

/* ---------- UI ---------- */
$pageTitle = 'Admin • Calendar';
$active = '';
include __DIR__ . '/../includes/page_start.php';
?>
<div class="max-w-4xl md:max-w-5xl mx-auto px-4 space-y-6">

  <!-- Header -->
  <div class="flex items-center justify-between">
    <h1 class="yru-gradient-title text-2xl md:text-3xl font-extrabold">จัดการปฏิทินกลาง (Calendar)</h1>
    <div class="flex flex-wrap gap-2">
      <a href="<?= u('posts.php') ?>" class="px-3 py-2 rounded-2xl border">ไปหน้าข่าว</a>
      <!--<a href="<?= purl('public/events.php') ?>" target="_blank" class="px-3 py-2 rounded-2xl border">ไปหน้า Events (ผู้ใช้)</a>-->
      <a href="<?= u('admin_logout.php') ?>" class="px-3 py-2 rounded-2xl bg-red-500 text-white">ออกจากระบบ</a>
    </div>
  </div>

  <?php if ($m = flash_get('err')): ?>
    <div class="p-3 rounded bg-red-50 text-red-700"><?= htmlspecialchars($m) ?></div>
  <?php endif; ?>
  <?php if ($m = flash_get('ok')): ?>
    <div class="p-3 rounded bg-green-50 text-green-700"><?= htmlspecialchars($m) ?></div>
  <?php endif; ?>

  <!-- Card: Form -->
  <div class="bg-white border rounded-2xl shadow-sm p-5">
    <form method="post" class="space-y-4">
      <?php if ($edit): ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
        <div class="text-lg font-semibold mb-1">แก้ไขกิจกรรม</div>
      <?php else: ?>
        <input type="hidden" name="action" value="create">
        <div class="text-lg font-semibold mb-1">เพิ่มกิจกรรมใหม่</div>
      <?php endif; ?>

      <div>
        <label class="block text-sm font-medium">ชื่อกิจกรรม</label>
        <input name="title" required class="mt-1 w-full border rounded-lg px-3 py-2"
               value="<?= htmlspecialchars($edit['title'] ?? '') ?>">
      </div>

      <div class="grid md:grid-cols-[1fr,0.6fr] gap-4">
        <div>
          <label class="block text-sm font-medium">วัน/เวลา</label>
          <input type="datetime-local" name="event_date" required
                 class="mt-1 w-full border rounded-lg px-3 py-2"
                 value="<?= $edit ? date('Y-m-d\TH:i', strtotime($edit['event_date'])) : '' ?>">
        </div>
        <div>
          <label class="block text-sm font-medium">สถานที่</label>
          <input name="location" class="mt-1 w-full border rounded-lg px-3 py-2"
                 value="<?= htmlspecialchars($edit['location'] ?? '') ?>">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium">รายละเอียด</label>
        <textarea name="detail" rows="3" class="mt-1 w-full border rounded-lg px-3 py-2"><?= htmlspecialchars($edit['detail'] ?? '') ?></textarea>
      </div>

      <div class="flex items-center gap-2">
        <button class="px-4 py-2 rounded-2xl bg-black text-white">
          <?= $edit ? 'บันทึกการแก้ไข' : 'เพิ่มกิจกรรม' ?>
        </button>
        <?php if ($edit): ?>
          <a href="<?= u('calendar.php') ?>" class="underline text-sm">ยกเลิก</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Card: Table -->
  <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-700">
          <tr class="text-left">
            <th class="px-3 py-2 w-40">วัน/เวลา</th>
            <th class="px-3 py-2">ชื่อกิจกรรม</th>
            <th class="px-3 py-2 w-40">สถานที่</th>
            <th class="px-3 py-2 w-28 text-center">จัดการ</th>
          </tr>
        </thead>
        <tbody class="divide-y">
        <?php foreach ($events as $e): ?>
          <tr>
            <td class="px-3 py-2 text-gray-700"><?= date('d/m/Y H:i', strtotime($e['event_date'])) ?></td>
            <td class="px-3 py-2"><?= htmlspecialchars($e['title']) ?></td>
            <td class="px-3 py-2 text-gray-700"><?= htmlspecialchars($e['location'] ?: '-') ?></td>
            <td class="px-3 py-2 text-center">
              <a href="<?= u('calendar.php?edit='.(int)$e['id']) ?>" class="px-3 py-1 rounded border">แก้ไข</a>
              <form method="post" class="inline" onsubmit="return confirm('ลบกิจกรรมนี้?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                <button class="px-3 py-1 rounded bg-red-500 text-white">ลบ</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/page_end.php'; ?>
