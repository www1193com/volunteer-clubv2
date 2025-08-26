<?php
/* includes/page_start.php */
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }

require_once __DIR__ . '/navbar.php';
require_once __DIR__ . '/footer.php';

if (!isset($pageTitle)) $pageTitle = 'ชมรมมรย จิตอาสา';
if (!isset($active))    $active    = '';

/* === URL helper: คืน path ให้ตรงโฟลเดอร์โปรเจ็กต์เสมอ เช่น /volunteer-clubv2/public === */
$BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
function u(string $path){ global $BASE_URL; return $BASE_URL.'/'.ltrim($path,'/'); }

/* ➜ URL ระดับโปรเจ็กต์ (ใช้ข้ามโฟลเดอร์ public/admin ได้เสมอ) */
$PROJECT_BASE = rtrim(dirname($BASE_URL), '/\\');           // /volunteer-clubv2
function purl(string $path){ global $PROJECT_BASE; return $PROJECT_BASE.'/'.ltrim($path,'/'); }

/* === ผู้ใช้ปัจจุบัน: โหลดจากฐานข้อมูลทุกครั้ง (ทนต่อสคีมาที่ต่างกัน) === */
if (!function_exists('current_user')) {
  function current_user(): ?array {
    static $cache = null;
    if ($cache !== null) return $cache;
    if (empty($_SESSION['user']['id'])) return null;

    require __DIR__ . '/../config/db.php';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1'); // <-- ใช้ * ป้องกัน error คอลัมน์
    $stmt->execute([$_SESSION['user']['id']]);
    $row = $stmt->fetch();
    if ($row) {
      $_SESSION['user'] = $row;   // sync session ให้ตรง DB
      $cache = $row;
      return $row;
    }
    unset($_SESSION['user']);     // ผู้ใช้ถูกลบใน DB
    return null;
  }
}

?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>

  <!-- Google Fonts (ธีมเดิม) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&family=Prompt:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- ธีมพื้นหลัง + ฟอนต์ + คลาสหัวข้อแบบไล่สี -->
  <style>
    :root{scrollbar-gutter:stable both-edges}
    body{
      font-family:"Prompt","Noto Sans Thai",ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Apple Color Emoji","Segoe UI Emoji";
    }
    .yru-gradient-title{
      background: linear-gradient(90deg,#eab308 0%, #60a5fa 50%, #7c3aed 100%);
      -webkit-background-clip:text; background-clip:text; color:transparent;
    }
  </style>
</head>

<body class="min-h-screen flex flex-col bg-gradient-to-br from-yellow-50 via-sky-50 to-purple-50 overflow-x-hidden">
<?php render_navbar($active); ?>

<!-- เริ่มพื้นที่เนื้อหาเพจ -->
<main class="flex-1">
