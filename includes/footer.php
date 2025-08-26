<?php /* includes/footer.php */ ?>
<?php
function render_footer(): void { ?>
  </main> <!-- สำคัญ: ปิด main ที่เปิดไว้ใน page_start.php -->

  <style>
    :root { scrollbar-gutter: stable both-edges; }
    @supports (min-height: 100dvh) { body { min-height: 100dvh; } }
  </style>

  <!-- mt-auto จะทำงานเมื่อ footer เป็นพี่น้องกับ main ใน body.flex -->
  <footer class="mt-auto border-t py-8 text-sm bg-white">
    <div class="max-w-6xl mx-auto px-4 py-6">
      <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
        <div class="min-w-0">
          <div class="text-lg font-black bg-gradient-to-r from-yellow-400 via-sky-500 to-purple-600 bg-clip-text text-transparent">
            ชมรมมรย จิตอาสา
          </div>
          <p class="text-gray-600 text-sm leading-snug">
            ติดตามข่าวสารของพวกเราได้ที่
          </p>
        </div>

        <ul class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm ml-auto">
          <li class="inline-flex items-center gap-2">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/></svg>
            <span>IG :</span>
            <a href="https://www.instagram.com/yru_volunteer/" target="_blank" rel="noopener" class="underline font-medium">yru_volunteer</a>
          </li>
          <li class="inline-flex items-center gap-2">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.06C22 6.51 17.52 2 12 2S2 6.51 2 12.06c0 5.02 3.66 9.19 8.44 9.94v-7.03H8.08v-2.91h2.36V9.41c0-2.33 1.38-3.61 3.5-3.61.7 0 1.8.12 2.27.2v2.5h-1.28c-1.26 0-1.65.78-1.65 1.58v1.91h2.81l-.45 2.91h-2.36V22c4.78-.75 8.44-4.92 8.44-9.94Z"/></svg>
            <a href="http://facebook.com/YRUVolunteerClub/" target="_blank" rel="noopener" class="underline">ชมรม มรย.จิตอาสาฯ</a>
          </li>
          <li class="inline-flex items-center gap-2">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M14.5 3v7.2c0 2.04-1.66 3.7-3.7 3.7-1.06 0-2.01-.45-2.68-1.18v2.02a4.88 4.88 0 0 0 2.68.8c2.7 0 4.88-2.18 4.88-4.88V8.24c.9.76 2.06 1.25 3.32 1.25V7.3c-1.22-.04-2.34-.49-3.22-1.22A4.07 4.07 0 0 1 14.5 3Z"/></svg>
            <span>TIKTOK :</span>
            <a href="https://www.tiktok.com/@yru_volunteerclub" target="_blank" rel="noopener" class="underline font-medium">yru_volunteerclub</a>
          </li>
          <li class="inline-flex items-center gap-2">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
            <a href="https://script.google.com/a/macros/yru.ac.th/s/AKfycbwbVwnqamKS6ZW3FFJC3jkpsdUIGyogGKfu1bf6jfw91E3YWMrdpNedyM_TAqicpTkn/exec" target="_blank" rel="noopener" class="underline">
              ระบบตรวจสอบข้อมูลสมาชิกชมรม มรย.จิตอาสา
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="border-t">
      <div class="max-w-6xl mx-auto px-4 py-4 text-xs text-gray-500 text-center md:text-left">
        © <?= date('Y'); ?> ชมรมมรย จิตอาสา — All rights reserved.
      </div>
    </div>
  </footer>
<?php } ?>
