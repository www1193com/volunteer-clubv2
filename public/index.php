<?php
// public/index.php
$pageTitle = 'ยินดีต้อนรับ';
$active    = ''; // ไม่มีเมนู active
include __DIR__ . '/../includes/page_start.php';
$me = $_SESSION['user'] ?? null;
?>

<div class=" text-center max-w-6xl mx-auto">
  <!-- หัวข้อใช้คลาสไล่สีตามธีมเดิม -->
  <h1
      class="whitespace-nowrap mx-auto max-w-[95vw]
             font-extrabold tracking-tight leading-tight
             bg-gradient-to-r from-yellow-400 via-sky-500 to-purple-600 bg-clip-text text-transparent
             text-[clamp(32px,6vw,72px)]">
      ยินดีต้อนรับเข้าสู่ ชมรมมรย จิตอาสา
    </h1>

    <p class="mt-4">
      <span class="inline-block px-4 py-1.5 rounded-xl ring-2 ring-yellow-400/70 bg-yellow-50 text-yellow-800 text-[clamp(14px,1.8vw,18px)]">
        เรา ชาว มรย ทำความดีด้วยหัวใจ
      </span>
      
    </p>
    <p class="mt-4">
      <p class="text-gray-600 mb-6">สมัครสมาชิก / ลงชื่อเข้าใช้ เพื่อดูข่าวสารและเข้าร่วมกิจกรรม</p>
    </p>

  <!-- เอากลุ่มปุ่มออก เพราะย้ายไป Navbar แล้ว -->

  <!-- GRID: LEFT (Facebook/Instagram) | RIGHT (Slider) -->
  <div class="grid md:grid-cols-2 gap-6">

    <!-- LEFT: Tabs Facebook / Instagram -->
    <section class="bg-white rounded-2xl shadow-sm p-4">
      <div class="flex items-center gap-2 mb-3">
        <button id="tabFb" class="px-3 py-1 rounded-full text-sm font-medium bg-yellow-400/90 text-black">Facebook</button>
        <button id="tabIg" class="px-3 py-1 rounded-full text-sm font-medium bg-gray-100 hover:bg-gray-200">Instagram</button>
      </div>

      <div class="relative rounded-xl border overflow-hidden">
        <!-- FB -->
        <div id="paneFb" class="block">
          <div class="relative h-[420px]">
            <iframe class="absolute inset-0 w-full h-full" style="border:none;overflow:hidden"
              scrolling="no" frameborder="0" allowfullscreen="true"
              allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
              src="https://www.facebook.com/plugins/page.php?href=<?= urlencode('https://www.facebook.com/YRUVolunteerClub'); ?>&tabs=timeline&width=560&height=420&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true">
            </iframe>
          </div>
        </div>
        <!-- IG -->
        <div id="paneIg" class="hidden">
          <div class="relative h-[420px]">
            <iframe class="absolute inset-0 w-full h-full" style="border:0;overflow:hidden"
              src="https://www.instagram.com/yru_volunteer/embed"
              referrerpolicy="strict-origin-when-cross-origin" scrolling="no"></iframe>
          </div>
          <div class="px-4 py-3 text-xs text-gray-500">
            หากโปรไฟล์ไม่แสดง ให้เปิดลิงก์นี้แทน:
            <a href="https://instagram.com/yru_volunteer" target="_blank" class="text-blue-600 underline">instagram.com/yru_volunteer</a>
          </div>
        </div>
      </div>
    </section>

    <!-- RIGHT: SLIDER -->
    <section class="bg-white rounded-2xl shadow-sm p-4">
      <div class="mb-2 font-semibold">อัลบั้มกิจกรรม</div>

      <div class="rounded-2xl border bg-white/70 shadow p-2">
        <div class="relative h-[300px] md:h-[320px] rounded-xl overflow-hidden">
          <div id="slides" class="flex h-full transition-transform duration-700 ease-out">
            <?php
              $imgs = [
                "https://scontent-bkk1-1.xx.fbcdn.net/v/t39.30808-6/537556972_1355243166610599_6851883726962341350_n.jpg?_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeGbr_oq5AZt6almOZO3qoVFRh59hId33sZGHn2Eh3fexsM915iccN8Ggy_DiJz9afzImZsY2RiBEpmlfYk3BXi3&_nc_ohc=yxQXMYV_wysQ7kNvwFvcZWS&_nc_oc=AdldXzOYqGaEVhumvE6r28iy-RwING-PI9H0v2HT3wQ8VUdnDN9kAyiFMRJ27CPIBi0&_nc_zt=23&_nc_ht=scontent-bkk1-1.xx&_nc_gid=Y_87VWYGuuH7ezTKM0gEHg&oh=00_AfWAlUrMZyNsd3BLPbZqYLPHU5WAbpDjAbpheA5aq3c1lQ&oe=68B1075B",
                "https://scontent-bkk1-2.xx.fbcdn.net/v/t39.30808-6/537767544_1355243563277226_7338319965337931141_n.jpg?_nc_cat=103&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeHGrUthSZt43eL8tETUN8zJS6TdnttUHpVLpN2e21QelfqKcjH4RQ_8fs7Fh-I__U70lGy1WZk10cgvuo3EY5Yt&_nc_ohc=4LFqrFwpfBoQ7kNvwGYIF8A&_nc_oc=AdnbfOBsg25A-y9Ax5kvdBB1NhuRFZLJ-qupedU0J4feoJ-zGHFwPOWmdrsipGiN4Vk&_nc_zt=23&_nc_ht=scontent-bkk1-2.xx&_nc_gid=B-eq3BBaiWozJ5fPAnN5QA&oh=00_AfUMCrfQZz8EhPwCBmFT-Whtg6PUouw9JTPvi3NQEWaViA&oe=68B10181",
                "https://scontent-bkk1-2.xx.fbcdn.net/v/t39.30808-6/538627218_1355242849943964_6136732942579928813_n.jpg?_nc_cat=103&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeGN5WHEVCiy_ND3WZeIslm8ttyxE7yMeP623LETvIx4_uG1bevo9JUuGZN7IaxgbXrN1CtAwg__RfxPqqkNFGgh&_nc_ohc=5N_4KJgukucQ7kNvwEAgWva&_nc_oc=Adn7OOSz4oBiqq3DEmMIcAsjlAlmaFzpcDK95yA4ik7WltA-jv7gqAhWplRp5g2ZjYE&_nc_zt=23&_nc_ht=scontent-bkk1-2.xx&_nc_gid=ZKi3hGNJJWxvs0Z5vmFLNg&oh=00_AfWOGAJ5N5XqfjopEOWTr0F2Pv1AR8d66S_H4hhz9qnGSw&oe=68B10323",
              ];
              foreach ($imgs as $src) {
                echo '<img src="'.htmlspecialchars($src).'" alt="กิจกรรม" class="h-full w-full object-cover flex-shrink-0" loading="lazy">';
              }
            ?>
          </div>

          <button id="prev" class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/80 hover:bg-white shadow p-1.5">◀</button>
          <button id="next" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-white/80 hover:bg-white shadow p-1.5">▶</button>
          <div id="dots" class="absolute inset-x-0 bottom-2 flex items-center justify-center gap-2"></div>
        </div>
      </div>

      <p class="text-sm text-gray-500 mt-3">ติดตามกิจกรรมล่าสุดได้ที่หน้า Events</p>
    </section>
  </div>
</div>

<!-- Tabs & Slider script (คงเดิม) -->
<script>
  const tabFb=document.getElementById('tabFb'),tabIg=document.getElementById('tabIg'),
        paneFb=document.getElementById('paneFb'),paneIg=document.getElementById('paneIg');
  function setTab(a){const on=['bg-yellow-400/90','text-black'],off=['bg-gray-100','hover:bg-gray-200','text-gray-800'];
    if(a==='fb'){paneFb.classList.remove('hidden');paneIg.classList.add('hidden');tabFb.classList.add(...on);tabFb.classList.remove(...off);tabIg.classList.remove(...on);tabIg.classList.add(...off);}
    else {paneIg.classList.remove('hidden');paneFb.classList.add('hidden');tabIg.classList.add(...on);tabIg.classList.remove(...off);tabFb.classList.remove(...on);tabFb.classList.add(...off);}
  }
  tabFb?.addEventListener('click',()=>setTab('fb'));
  tabIg?.addEventListener('click',()=>setTab('ig'));

  const slidesEl=document.getElementById('slides'),imgs=[...slidesEl.querySelectorAll('img')],
        prevBtn=document.getElementById('prev'),nextBtn=document.getElementById('next'),dotsEl=document.getElementById('dots');
  let idx=0,timer=null;
  function buildDots(){dotsEl.innerHTML='';imgs.forEach((_,i)=>{const b=document.createElement('button');b.className='w-2.5 h-2.5 rounded-full bg-gray-300 hover:bg-gray-400';b.addEventListener('click',()=>{idx=i;update();restart();});dotsEl.appendChild(b);});}
  function highlightDot(){dotsEl.querySelectorAll('button').forEach((b,i)=>{b.classList.toggle('bg-gray-800',i===idx);b.classList.toggle('bg-gray-300',i!==idx);});}
  function update(){slidesEl.style.transform=`translateX(-${idx*100}%)`;highlightDot();}
  function next(){idx=(idx+1)%imgs.length;update();}
  function prev(){idx=(idx-1+imgs.length)%imgs.length;update();}
  function start(){timer=setInterval(next,4000);} function stop(){if(timer)clearInterval(timer);} function restart(){stop();start();}
  prevBtn.addEventListener('click',()=>{prev();restart();}); nextBtn.addEventListener('click',()=>{next();restart();});
  slidesEl.parentElement.addEventListener('mouseenter',stop); slidesEl.parentElement.addEventListener('mouseleave',start);
  buildDots(); update(); start();
</script>

<?php include __DIR__ . '/../includes/page_end.php'; ?>
