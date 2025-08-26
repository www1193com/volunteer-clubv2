<?php
require __DIR__ . '/_auth.php';
$pageTitle = 'Admin • Posts';
$active = '';
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/page_start.php';

/* ----------------------- Helpers ----------------------- */
$uploadDir   = __DIR__ . '/../public/uploads/';
$adminBase   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$projectBase = dirname($adminBase);
$uploadsUrl  = $projectBase . '/public/uploads/';

function save_upload(string $field, ?string $old = null): ?string {
  global $uploadDir;
  if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return $old;

  $f = $_FILES[$field];
  if ($f['size'] > 3 * 1024 * 1024) throw new RuntimeException('ไฟล์ใหญ่เกิน 3MB');
  $allowed = ['jpg','jpeg','png','webp','gif'];
  $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowed, true)) throw new RuntimeException('ชนิดไฟล์ไม่รองรับ');

  if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);
  $name = 'post_'.bin2hex(random_bytes(6)).'.'.$ext;
  $dest = $uploadDir.$name;
  if (!move_uploaded_file($f['tmp_name'], $dest)) throw new RuntimeException('อัปโหลดไม่สำเร็จ');

  if ($old && is_file($uploadDir.$old)) @unlink($uploadDir.$old);
  return $name;
}

/* ----------------------- Actions ----------------------- */
$err = null; $ok = null;
try {
  if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='create') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title==='') throw new RuntimeException('กรอกหัวข้อข่าว');

    $image = save_upload('image', null);
    $st = $pdo->prepare("INSERT INTO posts (title,content,image_path) VALUES (?,?,?)");
    $st->execute([$title,$content,$image]);
    $ok = 'เพิ่มข่าวเรียบร้อยแล้ว';
  }

  if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='update') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if (!$id || $title==='') throw new RuntimeException('ข้อมูลไม่ครบ');

    $cur = $pdo->prepare("SELECT image_path FROM posts WHERE id=?");
    $cur->execute([$id]); $row = $cur->fetch();
    if (!$row) throw new RuntimeException('ไม่พบรายการ');

    $image = save_upload('image', $row['image_path']);
    $st = $pdo->prepare("UPDATE posts SET title=?, content=?, image_path=? WHERE id=?");
    $st->execute([$title,$content,$image,$id]);
    $ok = 'บันทึกการแก้ไขแล้ว';
  }

  if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='delete') {
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) throw new RuntimeException('ไม่พบรายการ');

    $cur = $pdo->prepare("SELECT image_path FROM posts WHERE id=?");
    $cur->execute([$id]); $row = $cur->fetch();
    if ($row && $row['image_path']) {
      $file = $uploadDir.$row['image_path'];
      if (is_file($file)) @unlink($file);
    }
    $pdo->prepare("DELETE FROM posts WHERE id=?")->execute([$id]);
    $ok = 'ลบข่าวแล้ว';
  }
} catch (Throwable $e) { $err = $e->getMessage(); }

/* ----------------------- Data ----------------------- */
$edit = null;
if (isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM posts WHERE id=?");
  $st->execute([(int)$_GET['edit']]); $edit = $st->fetch();
}
$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC, id DESC")->fetchAll();
?>
<div class="max-w-4xl md:max-w-5xl mx-auto px-4 space-y-6">

  <!-- Header -->
  <div class="flex items-center justify-between">
    <h1 class="yru-gradient-title text-2xl md:text-3xl font-extrabold">จัดการกระดานข่าว (Posts)</h1>
    <div class="flex flex-wrap gap-2">
      <a href="<?= u('calendar.php') ?>" class="px-3 py-2 rounded-2xl border">ไปหน้าปฏิทิน</a>
      <!--<a href="<?= purl('public/events.php') ?>" target="_blank" class="px-3 py-2 rounded-2xl border">ไปหน้า Events (ผู้ใช้)</a>-->
      <a href="<?= u('admin_logout.php') ?>" class="px-3 py-2 rounded-2xl bg-red-500 text-white">ออกจากระบบ</a>
    </div>
  </div>

  <?php if ($err): ?><div class="p-3 bg-red-50 text-red-700 rounded"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <?php if ($ok):  ?><div class="p-3 bg-green-50 text-green-700 rounded"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

  <!-- Card: Form -->
  <div class="bg-white border rounded-2xl shadow-sm p-5">
    <form method="post" enctype="multipart/form-data" class="space-y-4">
      <?php if ($edit): ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
        <div class="text-lg font-semibold mb-1">แก้ไขข่าว</div>
      <?php else: ?>
        <input type="hidden" name="action" value="create">
        <div class="text-lg font-semibold mb-1">เพิ่มข่าวใหม่</div>
      <?php endif; ?>

      <div>
        <label class="block text-sm font-medium">หัวข้อข่าว</label>
        <input name="title" required class="mt-1 w-full border rounded-lg px-3 py-2"
               value="<?= htmlspecialchars($edit['title'] ?? '') ?>">
      </div>

      <div>
        <label class="block text-sm font-medium">รายละเอียด</label>
        <textarea name="content" rows="4" class="mt-1 w-full border rounded-lg px-3 py-2"><?= htmlspecialchars($edit['content'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium">รูปภาพ (รองรับ: jpg, png, webp, gif ≤ 3MB)</label>
        <input type="file" name="image" accept="image/*" class="mt-1 block">
        <?php if (!empty($edit['image_path'])): ?>
          <div class="mt-2 text-sm">รูปปัจจุบัน:
            <a href="<?= $uploadsUrl . rawurlencode($edit['image_path']) ?>" target="_blank" class="underline">เปิดดู</a>
          </div>
        <?php endif; ?>
      </div>

      <div>
        <button class="px-4 py-2 rounded-2xl bg-black text-white">
          <?= $edit ? 'บันทึกการแก้ไข' : 'เพิ่มข่าว' ?>
        </button>
        <?php if ($edit): ?>
          <a href="<?= u('posts.php') ?>" class="ml-2 underline text-sm">ยกเลิก</a>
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
            <th class="px-3 py-2 w-28">รูป</th>
            <th class="px-3 py-2">หัวข้อ</th>
            <th class="px-3 py-2 w-40">วันที่</th>
            <th class="px-3 py-2 w-28 text-center">จัดการ</th>
          </tr>
        </thead>
        <tbody class="divide-y">
        <?php foreach ($posts as $p): ?>
          <tr>
            <td class="px-3 py-2">
              <?php if (!empty($p['image_path'])): ?>
                <img src="<?= $uploadsUrl . rawurlencode($p['image_path']) ?>" class="w-24 h-16 object-cover rounded">
              <?php else: ?>
                <span class="text-gray-400">-</span>
              <?php endif; ?>
            </td>
            <td class="px-3 py-2 align-top">
              <div class="font-medium"><?= htmlspecialchars($p['title']) ?></div>
              <?php if (!empty($p['content'])): ?>
                <div class="text-gray-500 line-clamp-2"><?= htmlspecialchars($p['content']) ?></div>
              <?php endif; ?>
            </td>
            <td class="px-3 py-2 text-gray-700"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
            <td class="px-3 py-2 text-center">
              <a href="<?= u('posts.php?edit='.(int)$p['id']) ?>" class="px-3 py-1 rounded border">แก้ไข</a>
              <form method="post" class="inline" onsubmit="return confirm('ลบรายการนี้?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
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
