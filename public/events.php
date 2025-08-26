<?php
// public/events.php
$pageTitle = 'กิจกรรม & ข่าวสาร';
$active    = 'events';

require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/page_start.php';

/* -------- Posts (ข่าว) -------- */
$posts = $pdo->query('SELECT * FROM posts ORDER BY created_at DESC, id DESC')->fetchAll();
$latest = array_slice($posts, 0, 3);

/* -------- Events (ปฏิทิน) -------- */
$evs = $pdo->query('SELECT id, title, event_date, location, detail FROM events ORDER BY event_date ASC')->fetchAll();
$fcEvents = array_map(function ($e) {
  return [
    'id'    => (int)$e['id'],
    'title' => $e['title'] . (!empty($e['location']) ? " @ {$e['location']}" : ''),
    'start' => date('c', strtotime($e['event_date'])),
    'extendedProps' => [
      'location' => $e['location'] ?? '',
      'detail'   => $e['detail'] ?? ''
    ]
  ];
}, $evs);
?>
<div class="max-w-6xl mx-auto space-y-8">
  <div class="text-center">
    <h1 class="yru-gradient-title text-3xl md:text-4xl font-extrabold mb-2">กิจกรรม & ข่าวสาร</h1>
    <p class="text-gray-600">อัปเดตข่าวประกาศและปฏิทินกลางของชมรม</p>
  </div>

  <!-- ข่าวล่าสุด -->
  <section>
    <div class="flex items-center justify-between mb-3">
      <h2 class="text-xl font-semibold">ข่าวล่าสุด</h2>
      <?php if (count($posts) > 3): ?>
        <button id="btnAllPosts" class="px-3 py-1.5 rounded-2xl border hover:bg-gray-50 text-sm">ดูข่าวทั้งหมด</button>
      <?php endif; ?>
    </div>

    <?php if (count($latest) === 0): ?>
      <p class="text-center text-gray-500">ยังไม่มีข่าวในขณะนี้</p>
    <?php else: ?>
      <div class="grid md:grid-cols-3 gap-5">
        <?php foreach ($latest as $p): ?>
          <article class="bg-white rounded-xl shadow-sm overflow-hidden border">
            <?php if (!empty($p['image_path'])): ?>
              <img src="<?= u('uploads/'.rawurlencode($p['image_path'])) ?>" class="w-full h-44 object-cover" alt="">
            <?php endif; ?>
            <div class="p-4">
              <div class="text-xs text-gray-500 mb-1 text-right">
                <?= date('d/m/Y', strtotime($p['created_at'])) ?>
              </div>
              <h3 class="font-semibold mb-1"><?= htmlspecialchars($p['title']) ?></h3>
              <?php if (!empty($p['content'])): ?>
                <p class="text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($p['content']) ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- ปฏิทินกลาง -->
  <section>
    <h2 class="text-xl font-semibold mb-3">ปฏิทินกลาง</h2>
    <div id="calendar" class="bg-white rounded-xl shadow-sm p-3"></div>
  </section>
</div>

<!-- Modal ข่าวทั้งหมด (จัดกึ่งกลางจอ) -->
<div id="allPostsModal"
     class="fixed inset-0 hidden flex items-center justify-center p-4 bg-black/50 z-50"
     role="dialog" aria-modal="true">
  <div class="bg-white w-full max-w-4xl rounded-xl shadow-lg p-4 max-h-[85vh] overflow-y-auto">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold">ข่าวทั้งหมด</h3>
      <button id="closeModal" class="px-3 py-1 text-sm rounded border">ปิด</button>
    </div>
    <div class="space-y-4">
      <?php foreach ($posts as $p): ?>
        <article class="border rounded-lg overflow-hidden">
          <?php if (!empty($p['image_path'])): ?>
            <img src="<?= u('uploads/'.rawurlencode($p['image_path'])) ?>" class="w-full h-56 object-cover" alt="">
          <?php endif; ?>
          <div class="p-4">
            <div class="text-xs text-gray-500 mb-1"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></div>
            <h4 class="font-semibold mb-2"><?= htmlspecialchars($p['title']) ?></h4>
            <?php if (!empty($p['content'])): ?>
              <p class="text-sm text-gray-700 whitespace-pre-line"><?= htmlspecialchars($p['content']) ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  /* -------- Calendar -------- */
  const calendarEl = document.getElementById('calendar');
  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },
    locale: 'th',
    events: <?= json_encode($fcEvents, JSON_UNESCAPED_UNICODE) ?>,
    eventDidMount: function(info) {
      // title tooltip เล็ก ๆ
      const { detail='', location='' } = info.event.extendedProps || {};
      const tip = (location ? ('สถานที่: '+location+'\n') : '') + (detail ? detail : '');
      if (tip) info.el.title = tip;
    }
  });
  calendar.render();

  /* -------- Modal (ข่าวทั้งหมด) -------- */
  const modal = document.getElementById('allPostsModal');
  const openBtn = document.getElementById('btnAllPosts');
  const closeBtn = document.getElementById('closeModal');

  function openModal(){
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }
  function closeModal(){
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
  if (openBtn) openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });
});
</script>

<?php include __DIR__ . '/../includes/page_end.php'; ?>
