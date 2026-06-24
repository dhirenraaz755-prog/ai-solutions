<?php
require_once 'includes/db.php';
$db = getDB();
$items = $db->query("SELECT * FROM gallery WHERE is_visible=1 ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$cats  = array_unique(array_filter(array_column($items,'category')));
$page_title="Gallery"; include 'includes/header.php';
?>

<style>
/* ── Gallery Page ── */
.gallery-hero-bg {
  position: relative;
  background: linear-gradient(135deg, #f8faff 0%, #eef2ff 50%, #f0fdf9 100%);
  overflow: hidden;
  border-bottom: 1px solid #e2e8f0;
}
.gallery-hero-bg::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 50% 80% at 20% 50%, rgba(99,102,241,.08), transparent),
    radial-gradient(ellipse 40% 60% at 80% 30%, rgba(16,185,129,.07), transparent);
}
.gallery-bg-pattern {
  position: absolute; inset: 0; pointer-events: none;
  background-image:
    linear-gradient(rgba(99,102,241,.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(99,102,241,.06) 1px, transparent 1px);
  background-size: 40px 40px;
}

.gallery-search-wrap {
  position: relative; max-width: 100%; margin-bottom: 28px;
  /* ensure search sits above decorative/background layers */
  z-index: 2000;
}
.gallery-search-wrap i {
  position: absolute; left: 18px; top: 50%; transform: translateY(-50%);
  color: #94a3b8; font-size: 1rem; pointer-events: none;
}
.gallery-search {
  width: 100%; padding: 15px 18px 15px 48px;
  border: 1.5px solid #e2e8f0; border-radius: 14px;
  font-family: var(--font); font-size: .95rem; color: #1e293b;
  background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,.04);
  transition: border-color .2s, box-shadow .2s; outline: none;
}
.gallery-search:focus { z-index: 30; }
.gallery-search::placeholder { color:#94a3b8; }

.gallery-search {
  /* ensure input and its controls float above overlays and sticky nav */
  position: relative; z-index: 2001; box-sizing: border-box;
}

.gallery-search-clear { z-index: 2002; }
.gallery-search:focus {
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99,102,241,.12), 0 2px 12px rgba(0,0,0,.04);
}
.gallery-search::placeholder { color: #94a3b8; }
.gallery-search-clear {
  position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
  background: #f1f5f9; border: none; border-radius: 50%;
  width: 28px; height: 28px; cursor: pointer; color: #64748b;
  display: none; align-items: center; justify-content: center; font-size: .8rem;
  transition: background .2s;
}
.gallery-search-clear:hover { background: #e2e8f0; }
.gallery-search-clear.visible { display: flex; }

/* ── Filter Pill Bar ── */
.gallery-filter-bar {
  display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 36px; align-items: center;
}
.gfb-btn {
  padding: 9px 22px; border-radius: 99px;
  border: 1.5px solid #e2e8f0;
  background: #fff;
  color: #64748b; font-size: .86rem; font-weight: 600;
  cursor: pointer; transition: all .2s ease;
  font-family: var(--font); display: flex; align-items: center; gap: 6px;
}
.gfb-btn .gfb-count {
  font-size: .7rem; background: #f1f5f9; color: #94a3b8;
  padding: 1px 7px; border-radius: 99px; font-weight: 700;
}
.gfb-btn:hover { border-color: #6366f1; color: #6366f1; }
.gfb-btn.active {
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: #fff; border-color: transparent;
  box-shadow: 0 4px 16px rgba(99,102,241,.3);
}
.gfb-btn.active .gfb-count { background: rgba(255,255,255,.25); color: #fff; }

/* Results count */
.gallery-results-bar {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
}
.gallery-results-count { font-size: .84rem; color: #94a3b8; }
.gallery-results-count strong { color: #1e293b; }
.gallery-view-toggle { display: flex; gap: 4px; }
.gvt-btn {
  width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid #e2e8f0;
  background: #fff; cursor: pointer; color: #94a3b8;
  display: flex; align-items: center; justify-content: center; font-size: .85rem;
  transition: all .2s;
}
.gvt-btn.active { background: #6366f1; color: #fff; border-color: #6366f1; }

/* ── Gallery Card Grid ── */
.gallery-card-grid {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
}
.gallery-card-grid.cols-2 { grid-template-columns: repeat(2,1fr); }

.gallery-card {
  background: #fff; border-radius: 18px; overflow: hidden;
  border: 1px solid #e2e8f0; box-shadow: 0 2px 10px rgba(0,0,0,.04);
  cursor: pointer; transition: transform .3s ease, box-shadow .3s ease;
}
.gallery-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 16px 40px rgba(99,102,241,.12);
}
.gc-img-wrap {
  position: relative; height: 220px; overflow: hidden;
}
.gc-img-wrap img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .4s ease;
}
.gallery-card:hover .gc-img-wrap img { transform: scale(1.08); }
.gc-no-img {
  height: 100%; background: linear-gradient(135deg, #ede9fe, #dbeafe);
  display: flex; align-items: center; justify-content: center;
  font-size: 2.5rem; color: #a5b4fc;
}
.gc-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(99,102,241,.8) 0%, rgba(139,92,246,.4) 40%, transparent 70%);
  display: flex; flex-direction: column; align-items: center; justify-content: flex-end;
  padding: 18px; text-align: center; color: #fff;
  opacity: 0; transition: opacity .3s ease;
}
.gallery-card:hover .gc-overlay { opacity: 1; }
.gc-overlay-icon {
  width: 44px; height: 44px; background: rgba(255,255,255,.25); border-radius: 12px;
  display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
  margin-bottom: 8px; border: 1px solid rgba(255,255,255,.3);
}
.gc-overlay-text { font-weight: 700; font-size: .88rem; }

.gc-body { padding: 16px 18px 18px; }
.gc-meta {
  display: flex; align-items: center; gap: 12px; margin-bottom: 8px;
}
.gc-tag {
  display: flex; align-items: center; gap: 5px;
  font-size: .73rem; color: #94a3b8; font-weight: 500;
}
.gc-tag i { font-size: .65rem; }
.gc-date {
  display: flex; align-items: center; gap: 5px;
  font-size: .73rem; color: #94a3b8;
}
.gc-date i { font-size: .65rem; }
.gc-title {
  font-family: var(--font-display); font-size: 1rem; font-weight: 700;
  color: #1e293b; margin: 0 0 5px; line-height: 1.3;
}
.gc-desc {
  font-size: .82rem; color: #64748b; line-height: 1.55; margin: 0;
}

/* ── Lightbox Enhanced ── */
.gallery-lightbox {
  position: fixed; inset: 0; z-index: 9999;
  background: rgba(10,14,26,.95); backdrop-filter: blur(12px);
  display: flex; align-items: center; justify-content: center;
  opacity: 0; visibility: hidden; transition: all .3s ease;
}
.gallery-lightbox.open { opacity: 1; visibility: visible; }
.gl-close {
  position: absolute; top: 20px; right: 24px;
  background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
  color: #fff; width: 44px; height: 44px; border-radius: 50%;
  cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center;
  transition: background .2s; z-index: 1;
}
.gl-close:hover { background: rgba(239,68,68,.4); }
.gl-nav {
  position: absolute; top: 50%; transform: translateY(-50%);
  background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
  color: #fff; width: 48px; height: 48px; border-radius: 50%;
  cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center;
  transition: background .2s; z-index: 1;
}
.gl-nav:hover { background: rgba(99,102,241,.4); }
.gl-prev { left: 20px; }
.gl-next { right: 20px; }
.gl-content { max-width: 90vw; max-height: 85vh; position: relative; }
.gl-img {
  max-width: 90vw; max-height: 78vh;
  border-radius: 16px; box-shadow: 0 40px 100px rgba(0,0,0,.8); display: block;
}
.gl-info {
  position: absolute; bottom: -52px; left: 0; right: 0;
  display: flex; align-items: center; justify-content: center; gap: 16px;
}
.gl-caption {
  background: rgba(99,102,241,.2); border: 1px solid rgba(99,102,241,.3);
  color: #fff; padding: 8px 20px; border-radius: 99px; font-size: .85rem;
}
.gl-counter {
  background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
  color: rgba(255,255,255,.7); padding: 8px 16px; border-radius: 99px; font-size: .8rem;
}

/* No results */
#galNoResults {
  display: none; text-align: center; padding: 80px 20px;
  background: #f8faff; border-radius: 20px; border: 1.5px dashed #e2e8f0;
}

/* Responsive */
@media(max-width:900px){ .gallery-card-grid { grid-template-columns: repeat(2,1fr); } }
@media(max-width:560px){ .gallery-card-grid { grid-template-columns: 1fr; } }
</style>

<!-- Hero -->
<section class="page-hero" style="padding:70px 0 50px;">
  <div class="gallery-bg-pattern"></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="breadcrumb"><a href="index.php">Home</a> <i class="fas fa-chevron-right" style="font-size:.6rem;"></i> Gallery</div>
    <h1 style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.2rem);font-weight:800;margin-bottom:12px;color:#FFFFFF;">
      Photo <span style="color:#fff;">Gallery</span>
    </h1>
    <p style="color:rgba(255,255,255,.9);max-width:540px;font-size:.95rem;">Explore our events, product showcases, team activities, and milestones captured in photos.</p>
    <div style="display:flex;gap:16px;margin-top:24px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid rgba(109,40,217,.15);padding:8px 16px;border-radius:10px;font-size:.84rem;color:#475569;box-shadow:0 2px 8px rgba(109,40,217,.08);">
        <i class="fas fa-images" style="color:#6D28D9;"></i> <strong style="color:#0f172a;"><?php echo count($items); ?></strong>&nbsp;Photos
      </div>
      <div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid rgba(6,182,212,.2);padding:8px 16px;border-radius:10px;font-size:.84rem;color:#475569;box-shadow:0 2px 8px rgba(6,182,212,.08);">
        <i class="fas fa-folder" style="color:#0891b2;"></i> <strong style="color:#0f172a;"><?php echo count($cats); ?></strong>&nbsp;Categories
      </div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:40px;">
  <div class="container">

    <!-- Search Bar -->
    <div class="gallery-search-wrap anim">
      <i class="fas fa-magnifying-glass"></i>
      <input type="text" class="gallery-search" id="galSearch" placeholder="Search gallery..." oninput="handleGalSearch(this)">
      <button class="gallery-search-clear" id="galSearchClear" onclick="clearGalSearch()"><i class="fas fa-xmark"></i></button>
    </div>

    <!-- Filter Bar -->
    <div class="gallery-filter-bar anim">
      <button class="gfb-btn active" onclick="filterGallery('all',this)">
        All <span class="gfb-count"><?php echo count($items); ?></span>
      </button>
      <?php
      $catCounts = array_count_values(array_filter(array_column($items,'category')));
      foreach($cats as $cat): ?>
      <button class="gfb-btn" onclick="filterGallery('<?php echo htmlspecialchars($cat); ?>',this)">
        <?php echo htmlspecialchars($cat); ?> <span class="gfb-count"><?php echo $catCounts[$cat]??0; ?></span>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Results bar -->
    <div class="gallery-results-bar anim">
      <div class="gallery-results-count">Showing <strong id="galCount"><?php echo count($items); ?></strong> photos</div>
      <div class="gallery-view-toggle">
        <button class="gvt-btn active" onclick="setView(3,this)" title="3 columns"><i class="fas fa-border-all"></i></button>
        <button class="gvt-btn" onclick="setView(2,this)" title="2 columns"><i class="fas fa-table-columns"></i></button>
      </div>
    </div>

    <?php if(empty($items)): ?>
    <div style="text-align:center;padding:80px 0;" class="anim">
      <div style="width:88px;height:88px;background:#ede9fe;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 22px;font-size:2.2rem;color:#6366f1;"><i class="fas fa-images"></i></div>
      <h3 style="font-family:var(--font-display);color:#1e293b;margin-bottom:8px;">No gallery images yet</h3>
      <p style="color:#64748b;">Upload photos via the <a href="admin/gallery.php" style="color:#6366f1;">admin panel</a>.</p>
    </div>
    <?php else: ?>

    <div class="gallery-card-grid anim" id="galleryGrid">
      <?php
      $galleryList = [];
      // Fallback dates for demo
      $demoMonths = ['May 2026','April 2026','March 2026','February 2026','January 2026','December 2025'];
      foreach($items as $idx=>$img):
        $galleryList[] = ['src'=>$img['image_path'],'title'=>$img['title'],'category'=>$img['category'],'description'=>$img['description']??''];
        $demoDate = $demoMonths[$idx % count($demoMonths)];
      ?>
      <div class="gallery-card anim"
           data-cat="<?php echo htmlspecialchars($img['category']); ?>"
           data-title="<?php echo strtolower(htmlspecialchars($img['title'])); ?>"
           onclick="openGalleryLightbox(<?php echo $idx; ?>)">
        <div class="gc-img-wrap">
          <?php if(!empty($img['image_path']) && file_exists(__DIR__.'/'.$img['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" loading="lazy">
          <?php else: ?>
            <div class="gc-no-img"><i class="fas fa-image"></i></div>
          <?php endif; ?>
          <div class="gc-overlay">
            <div class="gc-overlay-icon"><i class="fas fa-magnifying-glass-plus"></i></div>
            <div class="gc-overlay-text"><?php echo htmlspecialchars($img['title']); ?></div>
          </div>
        </div>
        <div class="gc-body">
          <div class="gc-meta">
            <?php if($img['category']): ?>
            <span class="gc-tag"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($img['category']); ?></span>
            <?php endif; ?>
            <span class="gc-date"><i class="fas fa-calendar"></i> <?php echo $demoDate; ?></span>
          </div>
          <h3 class="gc-title"><?php echo htmlspecialchars($img['title']); ?></h3>
          <?php if(!empty($img['description'])): ?>
          <p class="gc-desc"><?php echo htmlspecialchars(mb_substr($img['description'],0,80)).(strlen($img['description'])>80?'…':''); ?></p>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div id="galNoResults">
      <i class="fas fa-search" style="font-size:2rem;color:#94a3b8;margin-bottom:16px;display:block;"></i>
      <h3 style="font-family:var(--font-display);color:#1e293b;margin-bottom:8px;">No photos found</h3>
      <p style="color:#64748b;">Try a different search or category filter.</p>
      <button onclick="clearGalSearch();filterGallery('all',document.querySelector('.gfb-btn'))" style="margin-top:16px;padding:10px 24px;border:1.5px solid #6366f1;color:#6366f1;border-radius:10px;cursor:pointer;background:#fff;font-weight:600;font-family:var(--font);">Clear Filters</button>
    </div>

    <?php endif; ?>
  </div>
</section>

<!-- Lightbox -->
<div class="gallery-lightbox" id="galLightbox">
  <button class="gl-close" onclick="closeGalLightbox()"><i class="fas fa-xmark"></i></button>
  <button class="gl-nav gl-prev" onclick="navGalLightbox(-1)"><i class="fas fa-chevron-left"></i></button>
  <div class="gl-content">
    <img id="galLbImg" class="gl-img" src="" alt="">
    <div class="gl-info">
      <div class="gl-caption" id="galLbCap"></div>
      <div class="gl-counter" id="galLbCount"></div>
    </div>
  </div>
  <button class="gl-nav gl-next" onclick="navGalLightbox(1)"><i class="fas fa-chevron-right"></i></button>
</div>

<section class="cta-strip">
  <div class="container">
    <h2>Want to Join Our Next Event?</h2>
    <p>Register for upcoming workshops, demo days, and AI summits.</p>
    <div class="cta-btns">
      <a href="events.php" class="btn btn-light btn-lg"><i class="fas fa-calendar"></i> View Events</a>
    </div>
  </div>
</section>

<script>
const galleryData = <?php echo json_encode($galleryList); ?>;
let galCurrentIdx = 0;
let galActiveFilter = 'all';
let galSearchTerm = '';

function getVisibleCards() {
  return [...document.querySelectorAll('.gallery-card')].filter(el => el.style.display !== 'none');
}

function openGalleryLightbox(idx) {
  const visCards = getVisibleCards();
  const relativeIdx = visCards.indexOf(document.querySelectorAll('.gallery-card')[idx]);
  galCurrentIdx = relativeIdx >= 0 ? relativeIdx : 0;
  showGalSlide(galCurrentIdx);
  document.getElementById('galLightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function showGalSlide(idx) {
  const vis = getVisibleCards();
  if(!vis.length) return;
  galCurrentIdx = (idx + vis.length) % vis.length;
  const card = vis[galCurrentIdx];
  const img = card.querySelector('img');
  const title = card.querySelector('.gc-title');
  document.getElementById('galLbImg').src = img ? img.src : '';
  document.getElementById('galLbImg').alt = title ? title.textContent : '';
  document.getElementById('galLbCap').textContent = title ? title.textContent : '';
  document.getElementById('galLbCount').textContent = `${galCurrentIdx+1} / ${vis.length}`;
}

function navGalLightbox(dir) {
  showGalSlide(galCurrentIdx + dir);
}

function closeGalLightbox() {
  document.getElementById('galLightbox').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('galLightbox').addEventListener('click', function(e){ if(e.target===this) closeGalLightbox(); });
document.addEventListener('keydown', e => {
  if(e.key==='Escape') closeGalLightbox();
  if(e.key==='ArrowLeft') navGalLightbox(-1);
  if(e.key==='ArrowRight') navGalLightbox(1);
});

function filterGallery(cat, btn) {
  galActiveFilter = cat;
  document.querySelectorAll('.gfb-btn').forEach(b=>b.classList.remove('active'));
  if(btn) btn.classList.add('active');
  applyFilters();
}

function handleGalSearch(input) {
  galSearchTerm = input.value.toLowerCase().trim();
  const clearBtn = document.getElementById('galSearchClear');
  clearBtn.classList.toggle('visible', galSearchTerm.length > 0);
  applyFilters();
}

function clearGalSearch() {
  document.getElementById('galSearch').value = '';
  galSearchTerm = '';
  document.getElementById('galSearchClear').classList.remove('visible');
  applyFilters();
}

function applyFilters() {
  let visible = 0;
  document.querySelectorAll('.gallery-card').forEach(el => {
    const catMatch = galActiveFilter === 'all' || el.dataset.cat === galActiveFilter;
    const searchMatch = !galSearchTerm || el.dataset.title.includes(galSearchTerm);
    const show = catMatch && searchMatch;
    el.style.display = show ? '' : 'none';
    if(show) visible++;
  });
  document.getElementById('galCount').textContent = visible;
  document.getElementById('galNoResults').style.display = visible ? 'none' : 'block';
  galCurrentIdx = 0;
}

function setView(cols, btn) {
  document.querySelectorAll('.gvt-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  const grid = document.getElementById('galleryGrid');
  grid.classList.toggle('cols-2', cols === 2);
}
</script>

<?php include 'includes/footer.php'; ?>
