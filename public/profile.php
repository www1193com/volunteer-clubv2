<?php
// public/profile.php
$pageTitle = 'โปรไฟล์ของฉัน';
$active    = 'profile';
include __DIR__ . '/../includes/page_start.php';

if (!isset($_SESSION['user'])) { header('Location: /login.php'); exit; }
$me = current_user();

?>
<div class="max-w-3xl mx-auto">
  <h1 class="yru-gradient-title text-3xl md:text-4xl font-extrabold text-center mb-2">โปรไฟล์ของฉัน</h1>
  <p class="text-center text-gray-600 mb-6">ข้อมูลสมาชิกชมรม มรย จิตอาสา</p>

  <div class="bg-white rounded-2xl shadow-sm border p-6 space-y-4">
    <div>
      <label class="block text-sm text-gray-500">รหัสนักศึกษา</label>
      <input class="mt-1 w-full border rounded-lg p-3 bg-gray-50" value="<?= htmlspecialchars($me['student_id']) ?>" readonly />
    </div>
    <div>
      <label class="block text-sm text-gray-500">ชื่อ-นามสกุล</label>
      <input class="mt-1 w-full border rounded-lg p-3 bg-gray-50" value="<?= htmlspecialchars($me['full_name']) ?>" readonly />
    </div>
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm text-gray-500">อีเมล</label>
        <input class="mt-1 w-full border rounded-lg p-3 bg-gray-50" value="<?= htmlspecialchars($me['email']) ?>" readonly />
      </div>
      <div>
        <label class="block text-sm text-gray-500">เบอร์โทร</label>
        <input class="mt-1 w-full border rounded-lg p-3 bg-gray-50" value="<?= htmlspecialchars($me['phone'] ?? '-') ?>" readonly />
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/page_end.php'; ?>
