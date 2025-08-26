<?php
// includes/page_end.php
// include footer อย่างปลอดภัย และเรียก render_footer() แค่ครั้งเดียว
if (!function_exists('render_footer')) {
  include_once __DIR__ . '/footer.php';
}
if (function_exists('render_footer')) {
  render_footer();
}
