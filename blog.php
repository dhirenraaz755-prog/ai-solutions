<?php
require_once 'includes/db.php';
$db = getDB();
$arts = $db->query("SELECT * FROM articles WHERE is_published=1 ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$page_title="Blog"; include 'includes/header.php';
?>

<style>
.blog-hero-bg {
  position: relative;
  background: linear-gradient(135deg, #0A0E1A 0%, #1A0A2A 50%, #0A1628 100%);
  overflow: hidden;
}
.blog-hero-bg::before {
  content:''; position:absolute; inset:0;
  background:
    radial-gradient(ellipse 50% 70% at 20% 60%, rgba(132,204,22,.12), transparent),
    radial-gradient(ellipse 40% 60% at 80% 30%, rgba(139,92,246,.1), transparent);
}

/* Featured article */
.featured-article {
  display: grid; grid-template-columns: 1fr 1fr;
  border-radius: 22px; overflow: hidden;
  box-shadow: 0 12px 50px rgba(0,0,0,.1);
  border: 1px solid var(--rule);
  margin-bottom: 48px;
  background: #fff;
}
.featured-img {
  min-height: 300px; overflow: hidden; position: relative;
  background: linear-gradient(135deg, #0A0E1A, #1A0A2A);
}
.featured-img img { width:100%; height:100%; object-fit:cover; }
.featured-img-placeholder { height:100%; display:flex; align-items:center; justify-content:center; }
.featured-body { padding: 48px 44px; display:flex; flex-direction:column; justify-content:center; }

/* Blog cards */
.blog-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
.blog-card2 {
  border-radius: 18px; overflow: hidden; background: #fff;
  border: 1px solid var(--rule);
  box-shadow: 0 4px 20px rgba(0,0,0,.06);
  transition: transform .3s ease, box-shadow .3s ease;
  display: flex; flex-direction: column;
}
.blog-card2:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px rgba(0,208,132,.12);
  border-color: rgba(0,208,132,.2);
}
.blog-card2-img {
  height: 200px; overflow: hidden; position: relative;
  background: linear-gradient(135deg, #0A0E1A, #0d2818);
}
.blog-card2-img img { width:100%; height:100%; object-fit:cover; transition:transform .4s ease; }
.blog-card2:hover .blog-card2-img img { transform: scale(1.06); }
.blog-card2-img-placeholder { height:100%; display:flex; align-items:center; justify-content:center; }
.blog-card2-body { padding: 24px; flex: 1; display:flex; flex-direction:column; }
.blog-cat-tag {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
  color: #00D084; background: rgba(0,208,132,.1);
  padding: 4px 12px; border-radius: 99px;
  margin-bottom: 12px;
}
.blog-card2-body h3 {
  font-family: var(--font-display); font-size: 1.05rem; font-weight: 700;
  color: var(--ink); line-height: 1.4; margin-bottom: 10px;
}
.blog-card2-body p { font-size: .86rem; color: var(--ink-3); line-height: 1.7; flex: 1; margin-bottom: 16px; }
.blog-meta2 {
  display: flex; align-items: center; gap: 10px;
  padding-top: 14px; border-top: 1px solid var(--rule);
  font-size: .78rem; color: var(--ink-4);
}
.blog-avatar {
  width: 30px; height: 30px; border-radius: 50%;
  background: linear-gradient(135deg, #00D084, #06B6D4);
  color: #fff; display:flex; align-items:center; justify-content:center;
  font-family: var(--font-display); font-weight: 800; font-size: .75rem;
  flex-shrink: 0;
}
.read-more-link {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: .82rem; font-weight: 600; color: #00D084;
  text-decoration: none; margin-top: 8px;
  transition: gap .2s;
}
.read-more-link:hover { gap: 8px; }

@media(max-width:900px){
  .featured-article { grid-template-columns: 1fr; }
  .featured-img { min-height: 220px; }
  .featured-body { padding: 28px; }
  .blog-grid { grid-template-columns: repeat(2,1fr); }
}
@media(max-width:560px){
  .blog-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Hero -->
<section class="page-hero" style="padding:70px 0 50px;">
  <div class="container" style="position:relative;z-index:1;">
    <div class="breadcrumb"><a href="index.php">Home</a> <i class="fas fa-chevron-right" style="font-size:.6rem;"></i> Blog</div>
    <h1 style="color:#FFFFFF;font-family:var(--font-display);font-size:clamp(2rem,5vw,3.2rem);font-weight:800;margin-bottom:12px;">
      Articles &amp; <span style="color:#fff;">Insights</span>
    </h1>
    <p style="color:rgba(255,255,255,.9);max-width:540px;">The latest AI trends, company news, and technical guides from the AI-Solutions team.</p>
    <div style="display:flex;gap:16px;margin-top:24px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid rgba(109,40,217,.15);padding:8px 16px;border-radius:10px;font-size:.84rem;color:#475569;box-shadow:0 2px 8px rgba(109,40,217,.08);">
        <i class="fas fa-newspaper" style="color:#6D28D9;"></i> <strong style="color:#0f172a;"><?php echo count($arts); ?></strong>&nbsp;Articles
      </div>
      <div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid rgba(6,182,212,.2);padding:8px 16px;border-radius:10px;font-size:.84rem;color:#475569;box-shadow:0 2px 8px rgba(6,182,212,.08);">
        <i class="fas fa-users-pen" style="color:#0891b2;"></i> Expert Authors
      </div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:44px;">
  <div class="container">
    <?php if(empty($arts)): ?>
    <div style="text-align:center;padding:80px 0;background:#fff;border-radius:20px;border:1px dashed var(--rule);" class="anim">
      <div style="width:80px;height:80px;background:var(--green-soft);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;color:var(--green);"><i class="fas fa-newspaper"></i></div>
      <h3 style="font-family:var(--font-display);color:var(--ink);margin-bottom:8px;">No articles yet</h3>
      <p style="color:var(--ink-3);">Check back soon — our team is writing!</p>
    </div>
    <?php else: ?>

    <!-- Featured Article -->
    <?php $featured = $arts[0]; $hasImg = !empty($featured['image_path']) && file_exists(__DIR__.'/'.$featured['image_path']); ?>
    <div class="featured-article anim">
      <div class="featured-img">
        <?php if($hasImg): ?>
          <img src="<?php echo htmlspecialchars($featured['image_path']); ?>" alt="<?php echo htmlspecialchars($featured['title']); ?>">
          <div style="position:absolute;top:0;inset:0;background:linear-gradient(to right,transparent 60%,rgba(0,0,0,.3));"></div>
        <?php else: ?>
          <div class="featured-img-placeholder">
            <i class="fas fa-robot" style="font-size:5rem;color:rgba(0,208,132,.25);"></i>
          </div>
        <?php endif; ?>
        <!-- Featured label overlay -->
        <div style="position:absolute;top:16px;left:16px;background:linear-gradient(135deg,#00D084,#06B6D4);color:#fff;padding:5px 14px;border-radius:99px;font-size:.73rem;font-weight:700;letter-spacing:.04em;">
          <i class="fas fa-star"></i> Featured
        </div>
      </div>
      <div class="featured-body">
        <span class="blog-cat-tag"><i class="fas fa-tag"></i> AI Insights</span>
        <h2 style="font-family:var(--font-display);font-size:1.5rem;font-weight:800;color:var(--ink);margin-bottom:14px;line-height:1.3;letter-spacing:-.025em;"><?php echo htmlspecialchars($featured['title']); ?></h2>
        <p style="font-size:.9rem;color:var(--ink-3);line-height:1.7;margin-bottom:22px;"><?php echo htmlspecialchars(mb_substr($featured['content'],0,220)).'…'; ?></p>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
          <div style="display:flex;align-items:center;gap:10px;">
            <div class="blog-avatar"><?php echo strtoupper(substr($featured['author'],0,1)); ?></div>
            <div>
              <div style="font-family:var(--font-display);font-size:.86rem;font-weight:700;color:var(--ink);"><?php echo htmlspecialchars($featured['author']); ?></div>
              <div style="font-size:.75rem;color:var(--ink-4);"><?php echo date('d M Y',strtotime($featured['created_at'])); ?></div>
            </div>
          </div>
          <a href="contact.php" class="read-more-link">Read More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <!-- All articles grid -->
    <?php if(count($arts)>1): $rest=array_slice($arts,1); ?>
    <div class="section-header anim" style="margin-bottom:28px;">
      <div class="eyebrow"><i class="fas fa-newspaper"></i> All Articles</div>
      <h2>More <span>Insights</span></h2>
    </div>
    <div class="blog-grid">
      <?php
      $bgPals=['linear-gradient(135deg,#f5f3ff,#e0f2fe)','linear-gradient(135deg,#faf5ff,#ecfeff)','linear-gradient(135deg,#ede9fe,#dbeafe)'];
      $icons=['fa-robot','fa-chart-bar','fa-lightbulb','fa-brain','fa-gears'];
      foreach($rest as $i=>$a):
        $hasImg2 = !empty($a['image_path']) && file_exists(__DIR__.'/'.$a['image_path']);
      ?>
      <div class="blog-card2 anim">
        <div class="blog-card2-img">
          <?php if($hasImg2): ?>
            <img src="<?php echo htmlspecialchars($a['image_path']); ?>" alt="<?php echo htmlspecialchars($a['title']); ?>">
          <?php else: ?>
            <div class="blog-card2-img-placeholder" style="background:<?php echo $bgPals[$i%3]; ?>;">
              <i class="fas <?php echo $icons[$i%5]; ?>" style="font-size:3rem;color:rgba(109,40,217,.25);"></i>
            </div>
          <?php endif; ?>
        </div>
        <div class="blog-card2-body">
          <span class="blog-cat-tag"><i class="fas fa-tag"></i> AI Insights</span>
          <h3><?php echo htmlspecialchars($a['title']); ?></h3>
          <p><?php echo htmlspecialchars(mb_substr($a['content'],0,150)).'…'; ?></p>
          <div class="blog-meta2">
            <div class="blog-avatar"><?php echo strtoupper(substr($a['author'],0,1)); ?></div>
            <div>
              <div style="font-weight:600;color:var(--ink-3);"><?php echo htmlspecialchars($a['author']); ?></div>
              <div><?php echo date('d M Y',strtotime($a['created_at'])); ?></div>
            </div>
            <a href="contact.php" class="read-more-link" style="margin-left:auto;">Read <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<!-- Newsletter / Topics strip -->
<section class="section section-alt" style="padding:60px 0;">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-tags"></i> Topics</div>
      <h2>Explore Our <span>Categories</span></h2>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:12px;" class="anim">
      <?php
      $topics = ['Artificial Intelligence','Machine Learning','NLP & Language AI','Computer Vision',
                 'AI Ethics','Data Analytics','MLOps','Cloud AI','Case Studies','Industry Insights','Tutorials'];
      $colors = ['rgba(109,40,217,.08)','rgba(6,182,212,.08)','rgba(245,158,11,.08)','rgba(16,185,129,.08)',
                 'rgba(239,68,68,.08)','rgba(109,40,217,.08)','rgba(6,182,212,.08)','rgba(245,158,11,.08)',
                 'rgba(16,185,129,.08)','rgba(109,40,217,.08)','rgba(239,68,68,.08)'];
      foreach($topics as $ti=>$topic): ?>
      <span style="display:inline-flex;align-items:center;gap:6px;background:<?php echo $colors[$ti%count($colors)]; ?>;border:1.5px solid rgba(109,40,217,.12);color:#374151;padding:8px 18px;border-radius:999px;font-size:.85rem;font-weight:600;cursor:pointer;transition:all .2s;" onmouseover="this.style.borderColor='#6D28D9';this.style.color='#6D28D9'" onmouseout="this.style.borderColor='rgba(109,40,217,.12)';this.style.color='#374151'">
        <i class="fas fa-tag" style="font-size:.65rem;color:#6D28D9;"></i> <?php echo $topic; ?>
      </span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container" style="position:relative;z-index:1;">
    <h2>Have a Project in Mind?</h2>
    <p>Let's talk about how our AI can make a real difference for your business.</p>
    <div class="cta-btns"><a href="contact.php" class="btn btn-light btn-lg"><i class="fas fa-envelope"></i> Contact Our Team</a></div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
