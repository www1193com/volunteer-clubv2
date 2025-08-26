<!-- ========================= components: navbar ========================= -->
<?php /* ใส่บล็อกนี้ในแต่ละหน้าเพื่อแสดง Navbar */ ?>
<?php function navbar($active = '') { ?>
<nav class="w-full border-b bg-white/80 backdrop-blur supports-[backdrop-filter]:bg-white/60">
<div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
<a href="/volunteer-club/index.php" class="flex items-center gap-2">
<span class="text-xl font-black bg-gradient-to-r from-yellow-400 via-sky-500 to-purple-600 bg-clip-text text-transparent">ชมรมมรย จิตอาสา</span>
</a>
<div class="flex items-center gap-3">
<a href="/volunteer-club/index.php" class="px-4 py-2 rounded-xl text-sm font-medium <?php echo $active==='home'?'bg-gray-900 text-white':'hover:bg-gray-100'; ?>">Home</a>
<a href="/volunteer-club/signup.php" class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-yellow-100 text-yellow-700 border border-yellow-300">Signin</a>
<a href="/volunteer-club/login.php" class="px-4 py-2 rounded-xl text-sm font-medium bg-gradient-to-r from-sky-500 to-purple-600 text-white shadow">Login</a>
</div>
</div>
</nav>
<?php } ?>

<!-- ========================= success.php ========================= -->
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>สมัครสำเร็จ | ชมรมมรย จิตอาสา</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-yellow-50 via-sky-50 to-purple-50">
<?php require_once __DIR__.'/index.php'; navbar(); ?>
<main class="max-w-2xl mx-auto px-4 py-20 text-center">
<div class="bg-white/80 backdrop-blur rounded-3xl shadow-lg p-10 border">
<div class="text-6xl">✅</div>
<h2 class="mt-4 text-2xl font-extrabold">บันทึกข้อมูลสำเร็จ</h2>
<p class="mt-2 text-gray-600">ขอบคุณที่สมัครเป็นสมาชิกชมรมมรย จิตอาสา</p>
<a href="/volunteer-club/login.php" class="mt-6 inline-block px-6 py-3 rounded-2xl bg-gray-900 text-white font-semibold">ไปหน้าเข้าสู่ระบบ</a>
</div>
</main>
</body>
</html>