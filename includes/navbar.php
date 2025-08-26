<?php
if (!function_exists('render_navbar')) {
  function render_navbar(string $active='') {

    // ใช้ session ผู้ใช้/แอดมิน
    $me = function_exists('current_user') ? current_user() : ($_SESSION['user'] ?? null);
    $firstName = $me ? explode(' ', trim($me['full_name']))[0] : null;
    $adminMe = $_SESSION['admin'] ?? null;

    // *** จุดสำคัญ: ตรวจว่าตอนนี้อยู่ในโซน admin ไหม ***
    $isAdminArea = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;

    // ตั้งลิงก์ให้เหมาะกับบริบท (ถ้าอยู่ admin ให้ชี้ไป public เสมอ)
    $homeHref     = $isAdminArea ? purl('public/index.php')    : u('index.php');
    $logoSrc      = $isAdminArea ? purl('public/uploads/logo.png') : u('uploads/logo.png');
    $eventsHref   = $isAdminArea ? purl('public/events.php')   : u('events.php');
    $profileHref  = $isAdminArea ? purl('public/profile.php')  : u('profile.php');
    $loginHref    = $isAdminArea ? purl('public/login.php')    : u('login.php');
    $registerHref = $isAdminArea ? purl('public/register.php') : u('register.php');
    $logoutHref   = $isAdminArea ? purl('public/logout.php')   : u('logout.php');
    ?>
    <nav class="border-b bg-white/90 backdrop-blur">
      <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">

        <!-- Home -->
        <a href="<?= $homeHref ?>" class="flex items-center gap-2">
          <img src="<?= $logoSrc ?>" onerror="this.style.display='none'" class="h-7 w-7 rounded-full" alt="">
          <span class="font-semibold">Home</span>
        </a>

        <div class="flex items-center gap-2">
          <!-- Events: ถ้าอยู่ admin จะชี้ไป public/events.php -->
          <a href="<?= $eventsHref ?>"
             class="px-3 py-2 text-sm rounded-2xl border <?= $active==='events'?'bg-gray-100 font-semibold text-gray-900':'text-gray-700 hover:bg-gray-50' ?>">
            Events
          </a>

          <?php if ($me): ?>
            <a href="<?= $profileHref ?>"
               class="px-3 py-2 text-sm rounded-2xl border <?= $active==='profile'?'bg-gray-100 font-semibold text-gray-900':'text-gray-700 hover:bg-gray-50' ?>">
              Profile
            </a>
            <span class="hidden md:inline text-sm text-gray-600 mx-1">สวัสดี, <?= htmlspecialchars($firstName) ?></span>
            <a href="<?= $logoutHref ?>" class="px-3 py-2 text-sm rounded-2xl bg-red-500 text-white hover:bg-red-600">Logout</a>
          <?php else: ?>
            <a href="<?= $loginHref ?>" class="px-3 py-2 text-sm rounded-2xl border hover:bg-gray-50">ลงชื่อเข้าใช้</a>
            <a href="<?= $registerHref ?>" class="px-3 py-2 text-sm rounded-2xl bg-yellow-400 text-black font-semibold shadow hover:brightness-95">สมัครสมาชิก</a>
          <?php endif; ?>

          <!-- ปุ่มสำหรับแอดมิน -->
          <?php if ($adminMe): ?>
            <a href="<?= purl('admin/posts.php') ?>" class="px-3 py-2 text-xs md:text-sm rounded-2xl border">Admin</a>
          <?php else: ?>
            <a href="<?= purl('admin/admin_login.php') ?>" class="px-3 py-2 text-xs md:text-sm rounded-2xl border border-dashed hover:bg-gray-50">
              สำหรับแอดมิน
            </a>
          <?php endif; ?>
        </div>

      </div>
    </nav>
    <?php
  }
}
