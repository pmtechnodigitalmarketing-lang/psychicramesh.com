<section class="astro-services-section">
  <h2 class="section-title">Astrology Services by Psychic Ramesh</h2>

  <!-- Slider viewport -->
  <div class="astro-slider">
    <div class="astro-track">
      <!-- Service 1 -->
      <div class="astro-service">
        <i class="icon-heart"></i>
        <h3>Get Ex Love Back</h3>
        <p>Reunite with lost love through powerful astrology rituals and personalized guidance.</p>
        <img src="./images/us1.jpg" alt="Get Ex Love Back">
      </div>

      <!-- Service 2 -->
      <div class="astro-service">
        <i class="icon-magic"></i>
        <h3>Black Magic Removal Expert</h3>
        <p>Eliminate curses, spells, and dark energies with our trusted spiritual protection methods.</p>
        <img src="./images/us2.jpg" alt="Black Magic Removal Expert">
      </div>

      <!-- Service 3 -->
      <div class="astro-service">
        <i class="icon-hand"></i>
        <h3>Palm Reading Specialist</h3>
        <p>Discover destiny, health, and future insights with accurate, insightful palm reading.</p>
        <img src="./images/us3.jpg" alt="Palm Reading Specialist">
      </div>

      <!-- Service 4 -->
      <div class="astro-service">
        <i class="icon-sun"></i>
        <h3>Remove Negative Energy</h3>
        <p>Cleanse your aura and surroundings of negativity for lasting peace, success, and harmony.</p>
        <img src="./images/us4.jpg" alt="Remove Negative Energy">
      </div>

      <!-- Service 5 -->
      <div class="astro-service">
        <i class="icon-ring"></i>
        <h3>Marriage Problem Solutions</h3>
        <p>Resolve misunderstandings and disputes with proven, compassionate astrology-based guidance.</p>
        <img src="./images/us5.jpg" alt="Marriage Problem Solutions">
      </div>

      <!-- Service 6 -->
      <div class="astro-service">
        <i class="icon-star"></i>
        <h3>Spiritual Reading Expert</h3>
        <p>Gain deep insights into your life’s path with Psychic Ramesh’s spiritual readings.</p>
        <img src="./images/us6.jpg" alt="Spiritual Reading Expert">
      </div>

      <!-- Service 7 -->
      <div class="astro-service">
        <i class="icon-briefcase"></i>
        <h3>Business Problem Solutions</h3>
        <p>Overcome business obstacles and attract lasting success with focused astrology help.</p>
        <img src="./images/us7.jpg" alt="Business Problem Solutions">
      </div>

      <!-- Service 8 -->
      <div class="astro-service">
        <i class="icon-wand"></i>
        <h3>Witchcraft Removal</h3>
        <p>Protect yourself from harmful witchcraft and dark magic using safe, effective remedies.</p>
        <img src="./images/us8.jpg" alt="Witchcraft Removal">
      </div>

      <!-- Service 9 -->
      <div class="astro-service">
        <i class="icon-wand"></i>
        <h3>Childless Couple</h3>
        <p>Astrology remedies and guidance to help couples overcome obstacles to becoming parents.</p>
        <img src="./images/rs.jpg" alt="Childless Couple Solutions">
      </div>
    </div>
  </div>
</section>

<style>
/* Section background and title */
.astro-services-section {
  background: url('images/a2.jpg') center/cover no-repeat;
  padding: 50px 0;
  color: #fff;
  overflow: hidden;
}

.section-title {
  text-align: center;
  font-size: 3rem;
  color: yellow;
  margin: 0 0 30px;
  font-family: 'Georgia', serif;
}

/* Slider */
.astro-slider {
  position: relative;
  width: 100%;
  overflow: hidden; /* hides overflow during slide */
}

/* Track uses flex; no margins between items to keep exact paging */
.astro-track {
  display: flex;
  will-change: transform;
  transition: transform 0.6s ease;
}

/* Responsive cards-per-view
   Desktop = 3, Tablet = 2, Mobile = 1 */
:root { --cards-per-view: 3; }

.astro-service {
  flex: 0 0 calc(100% / var(--cards-per-view));
  height: 540px;
  text-align: center;
  background: rgba(0, 0, 0, 0.34);
  border-radius: 12px;
  padding: 12px;
  box-sizing: border-box;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: inset 0 0 0 1px rgba(255,255,255,0.06);
}

.astro-service i { font-size: 2.6rem; color: #f6c28b; }
.astro-service h3 { font-size: 2.25rem; font-weight: 700; color: yellow; margin: 4px 0; }

/* 3-line clamp for descriptions */
.astro-service p  { 
  font-size: 2rem; 
  color: #fff; 
  line-height: 1.45; 
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

.astro-service img {
  width: 100%;
  height: 370px;       /* desktop/tablet default image height */
  object-fit: cover;
  border-radius: 8px;
}

/* Tablet: 2 per view */
@media (max-width: 991px) {
  :root { --cards-per-view: 2; }
  .section-title { font-size: 2.4rem; }
  .astro-service { height: 330px; }
  .astro-service img { height: 130px; }
}

/* Mobile: 1 per view (bigger image height here) */
@media (max-width: 575px) {
  :root { --cards-per-view: 1; }
  .section-title { font-size: 2rem; }
  .astro-service { height: auto; }       /* allow card to grow with bigger image */
  .astro-service img { height: 250px; }  /* increased mobile image height */
}
  
/* Optional: ease differently on hover for desktop */
@media (hover: hover) {
  .astro-slider:hover .astro-track { transition-timing-function: cubic-bezier(.2,.6,.2,1); }
}
</style>

<script>
/* Pure JS slider:
   - Auto-advances every 3s
   - Shows 3/2/1 cards per view (desktop/tablet/mobile)
   - Wraps back to first page
   - Supports touch swipe and pause-on-hover (desktop)
*/
(function() {
  const slider = document.querySelector('.astro-slider');
  const track  = slider.querySelector('.astro-track');
  const cards  = Array.from(track.children);

  let cardsPerView = getCardsPerView();
  let pageIndex = 0;
  let maxPageIndex = Math.max(0, Math.ceil(cards.length / cardsPerView) - 1);
  let intervalId;

  function pageWidth() { return slider.clientWidth; }

  function gotoPage(index, animate = true) {
    pageIndex = index;
    if (!animate) track.style.transition = 'none';
    const offset = pageIndex * pageWidth();
    track.style.transform = `translateX(-${offset}px)`;
    if (!animate) { void track.offsetWidth; track.style.transition = 'transform 0.6s ease'; }
  }

  function nextPage() { pageIndex >= maxPageIndex ? gotoPage(0) : gotoPage(pageIndex + 1); }
  function prevPage() { pageIndex <= 0 ? gotoPage(maxPageIndex) : gotoPage(pageIndex - 1); }

  function startAuto() { stopAuto(); intervalId = setInterval(nextPage, 3000); } // 3s
  function stopAuto()  { if (intervalId) clearInterval(intervalId); }

  function getCardsPerView() {
    const w = window.innerWidth;
    if (w <= 575) return 1;
    if (w <= 991) return 2;
    return 3;
  }

  function handleResize() {
    const newCPV = getCardsPerView();
    if (newCPV !== cardsPerView) {
      cardsPerView = newCPV;
      maxPageIndex = Math.max(0, Math.ceil(cards.length / cardsPerView) - 1);
      if (pageIndex > maxPageIndex) pageIndex = maxPageIndex;
    }
    gotoPage(pageIndex, false);
  }

  // Pause on hover (desktop)
  slider.addEventListener('mouseenter', stopAuto);
  slider.addEventListener('mouseleave', startAuto);

  // Touch swipe
  let startX = 0, deltaX = 0, isDragging = false;
  slider.addEventListener('touchstart', (e) => { stopAuto(); isDragging = true; startX = e.touches[0].clientX; deltaX = 0; }, {passive: true});
  slider.addEventListener('touchmove',  (e) => { if (isDragging) deltaX = e.touches[0].clientX - startX; }, {passive: true});
  slider.addEventListener('touchend',   () => {
    if (!isDragging) return; isDragging = false;
    const threshold = 60;
    if (deltaX >  threshold) prevPage();
    if (deltaX < -threshold) nextPage();
    startAuto();
  }, {passive: true});

  window.addEventListener('resize', handleResize);

  // Init
  gotoPage(0, false);
  startAuto();
})();
</script>
