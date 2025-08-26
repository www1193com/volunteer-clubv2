<?php
// public/register.php
$pageTitle = 'สมัครสมาชิก';
$active    = '';
include __DIR__ . '/../includes/page_start.php';
?>
<div class="max-w-xl mx-auto">
  <h1 class="yru-gradient-title text-3xl md:text-4xl font-extrabold text-center mb-2">สมัครสมาชิกชมรม</h1>
  <p class="text-center text-gray-600 mb-6">กรอกข้อมูลให้ครบถ้วนเพื่อเข้าร่วมกิจกรรมจิตอาสา</p>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-center">
      <?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
    </div>
  <?php endif; ?>

  <form action="<?= u('process_register.php') ?>" method="post" class="bg-white rounded-2xl shadow-sm border p-6 space-y-4">
    <div>
      <label class="block text-sm font-medium">รหัสนักศึกษา</label>
      <input name="student_id" required class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
    </div>
    <div>
      <label class="block text-sm font-medium">ชื่อ-นามสกุล</label>
      <input name="full_name" required class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
    </div>
    <div>
      <label class="block text-sm font-medium">อีเมล</label>
      <input type="email" name="email" required placeholder="you@yru.ac.th" class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
    </div>
    <div>
      <label class="block text-sm font-medium">เบอร์โทร (ไม่บังคับ)</label>
      <input name="phone" class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium">รหัสผ่าน</label>
        <input type="password" name="password" minlength="6" required class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
      </div>
      <div>
        <label class="block text-sm font-medium">ยืนยันรหัสผ่าน</label>
        <input type="password" name="confirm" minlength="6" required class="mt-1 w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-sky-400" />
      </div>
    </div>

    <div class="flex items-center justify-center gap-3">
      <button class="px-5 py-3 rounded-2xl bg-gradient-to-r from-yellow-400 to-purple-600 text-white font-semibold">บันทึกการสมัคร</button>
      <a href="/login.php" class="text-sm underline">มีบัญชีแล้ว? ลงชื่อเข้าใช้</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/page_end.php'; ?>
