<?php
// public/login.php
$pageTitle = 'ลงชื่อเข้าใช้';
$active    = '';
include __DIR__ . '/../includes/page_start.php';
?>
<div class="max-w-md mx-auto">
  <h1 class="yru-gradient-title text-3xl md:text-4xl font-extrabold text-center mb-2">ลงชื่อเข้าใช้</h1>
  <p class="text-center text-gray-600 mb-6">เข้าสู่ระบบเพื่อดูข่าวสารและเข้าร่วมกิจกรรม</p>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-center">
      <?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
    </div>
  <?php endif; ?>

  <form action="<?= u('process_login.php') ?>" method="post" class="bg-white rounded-2xl shadow-sm border p-6 space-y-4">
    <div>
      <label class="block text-sm font-medium">อีเมล</label>
      <input type="email" name="email" required class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
    </div>
    <div>
      <label class="block text-sm font-medium">รหัสผ่าน</label>
      <input type="password" name="password" required class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
    </div>
    <div class="flex items-center justify-center gap-3">
      <button class="px-5 py-3 rounded-2xl bg-black text-white font-semibold">เข้าสู่ระบบ</button>
      <a href="/volunteer-clubv2/public/register.php" class="text-sm underline">สมัครสมาชิก</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/page_end.php'; ?>

