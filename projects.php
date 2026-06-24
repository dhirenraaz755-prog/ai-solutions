<?php
require_once 'includes/db.php';
$db = getDB();
$projs = $db->query("SELECT * FROM projects WHERE is_visible=1 ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$page_title="Projects"; include 'includes/header.php';

$industry_icons = [
  'Healthcare'=>'fa-heart-pulse','Retail'=>'fa-bag-shopping','Manufacturing'=>'fa-gears',
  'Finance'=>'fa-chart-line','Logistics'=>'fa-truck','Data Analytics'=>'fa-chart-bar',
  'AI & ML'=>'fa-robot','Mobile Apps'=>'fa-mobile-alt','Web Development'=>'fa-globe','default'=>'fa-brain',
];
$tech_map=['Python','React','Node.js','MongoDB','AWS','TensorFlow','PostgreSQL','MySQL','TypeScript',
           'Next.js','Flask','scikit-learn','IoT Sensors','Stripe','React Native','D3.js','Vue','Docker',
           'PyTorch','Kubernetes','LangChain','OpenAI','Redis'];
$tech_defaults=[
  'AI & ML'=>['Python','TensorFlow','React','Node.js'],'Data Analytics'=>['React','D3.js','Python','PostgreSQL'],
  'Mobile Apps'=>['React Native','Node.js','MongoDB'],'Web Development'=>['React','Node.js','MongoDB','AWS'],
  'Healthcare'=>['React Native','Node.js','MongoDB','AWS'],'Manufacturing'=>['Python','scikit-learn','Flask','IoT Sensors'],
  'default'=>['Python','React','PostgreSQL'],
];
function extractTechs($text,$map){$f=[];foreach($map as $t)if(stripos($text,$t)!==false)$f[]=$t;return $f;}

// Static fallback when DB empty — matches the images exactly
if(empty($projs)) $projs=[
  ['id'=>1,'title'=>'Intelligent Customer Service Platform','client'=>'TechRetail Inc.','industry'=>'AI & ML','description'=>'Developed an AI-powered chatbot system that reduced customer response times by 70% and improved satisfaction scores by 35%.','outcome'=>'70% faster response times • 35% increase in customer satisfaction • 24/7 automated support coverage','image_path'=>'','created_at'=>'2026-03-01'],
  ['id'=>2,'title'=>'Enterprise Data Analytics Dashboard','client'=>'Global Finance Corp.','industry'=>'Data Analytics','description'=>'Built a comprehensive analytics platform providing real-time insights into business operations and financial metrics.','outcome'=>'Real-time data visualisation • 40% faster decision making • Integrated 15+ data sources','image_path'=>'','created_at'=>'2026-02-01'],
  ['id'=>3,'title'=>'HealthTrack Mobile Application','client'=>'MediCare Solutions','industry'=>'Mobile Apps','description'=>'Cross-platform mobile app for patients to track health metrics, schedule appointments and communicate with healthcare providers.','outcome'=>'50,000+ downloads in first 90 days • 4.8★ App Store rating • 60% reduction in missed appointments','image_path'=>'','created_at'=>'2025-12-01'],
  ['id'=>4,'title'=>'AI-Powered Business Intelligence Suite','client'=>'Enterprise Analytics Ltd.','industry'=>'Data Analytics','description'=>'Custom BI platform integrating multiple data sources with AI-driven insights and automated reporting capabilities.','outcome'=>'3x faster reporting cycle • 45% cost savings • Automated 80% of weekly reports','image_path'=>'','created_at'=>'2025-12-15'],
  ['id'=>5,'title'=>'Predictive Maintenance System','client'=>'Manufacturing Solutions Inc.','industry'=>'AI & ML','description'=>'Machine learning system for predicting equipment failures and optimising maintenance schedules in manufacturing facilities.','outcome'=>'50% reduction in downtime • 25% maintenance cost savings • Predictive accuracy of 92%','image_path'=>'','created_at'=>'2025-11-01'],
  ['id'=>6,'title'=>'Supply Chain Optimisation Platform','client'=>'Logistics International','industry'=>'Data Analytics','description'=>'Advanced analytics platform for optimising supply chain operations and reducing logistics costs with real-time tracking.','outcome'=>'20% cost reduction • Improved delivery times • Real-time tracking across 50+ locations','image_path'=>'','created_at'=>'2025-10-01'],
  ['id'=>7,'title'=>'Smart E-Commerce Recommendation Engine','client'=>'ShopNow Platform','industry'=>'AI & ML','description'=>'AI-driven product recommendation engine personalising shopping for 1M+ users in real time.','outcome'=>'35% increase in conversion rate • 28% higher average order value • 1M+ personalised users','image_path'=>'','created_at'=>'2025-09-01'],
  ['id'=>8,'title'=>'Corporate Intranet & Collaboration Portal','client'=>'GlobalCorp Ltd.','industry'=>'Web Development','description'=>'Modern web-based collaboration platform for a 500-person company, integrating project management and communication tools.','outcome'=>'40% improvement in team productivity • 90% adoption rate • 55% reduction in email volume','image_path'=>'','created_at'=>'2025-08-01'],
];
?>
<style>
/* ── Projects page — polished and colorful ── */
.proj-hero-section {
  background: radial-gradient(circle at 15% 16%, rgba(99,102,241,.24), transparent 18%),
              radial-gradient(circle at 90% 20%, rgba(14,165,233,.18), transparent 16%),
              linear-gradient(135deg, #110f2a 0%, #161b3a 35%, #0f172a 100%);
  padding: 82px 0 64px; position: relative; overflow: hidden;
  border-bottom: 1px solid rgba(255,255,255,.08);
}
.proj-hero-section::before {
  content: '';
  position: absolute; top: -18%; left: 50%; width: 560px; height: 560px;
  transform: translateX(-50%);
  background: radial-gradient(circle, rgba(59,130,246,.22), transparent 55%);
  pointer-events: none;
}
.proj-hero-section::after {
  content: '';
  position: absolute; bottom: -12%; left: 10%; width: 420px; height: 420px;
  background: radial-gradient(circle, rgba(168,85,247,.16), transparent 60%);
  pointer-events: none;
}
.proj-hero-section .container { position: relative; z-index: 1; }
.proj-breadcrumb { display:flex;align-items:center;gap:8px;font-size:.78rem;color:rgba(255,255,255,.72);margin-bottom:16px; }
.proj-breadcrumb a { color:rgba(255,255,255,.88); text-decoration:none; }
.proj-breadcrumb a:hover { color:#38bdf8; }
.proj-hero-section h1 { font-family:var(--font-display);font-size:clamp(2.8rem,5vw,4.4rem);font-weight:900;color:#fff;margin-bottom:16px;letter-spacing:-.05em;line-height:1.02; }
.proj-hero-section p { color:rgba(255,255,255,.88);font-size:1rem;max-width:620px;line-height:1.8; }
.proj-hero-chips { display:flex; flex-wrap:wrap; gap:10px; margin-top:26px; }
.proj-hero-chip { display:inline-flex; align-items:center; gap:8px; padding:10px 16px; border-radius:999px; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.18); color:#fff; font-size:.90rem; font-weight:700; }

/* Filter bar */
.proj-actions-row { display:flex; flex-wrap:wrap; justify-content:space-between; gap:14px; margin:34px 0 26px; align-items:center; }
.proj-filter-bar { display:flex; flex-wrap:wrap; gap:10px; flex:1 1 66%; }
.proj-view-toggle { display:flex; gap:10px; }
.pfb-btn { padding:10px 22px; border-radius:999px; border:1.5px solid rgba(255,255,255,.20); background:rgba(255,255,255,.92); color:#334155; font-size:.88rem; font-weight:700; cursor:pointer; transition:all .25s ease; }
.pfb-btn:hover { background:rgba(255,255,255,.98); border-color:rgba(59,130,246,.25); color:#1d4ed8; }
.pfb-btn.active { background:linear-gradient(135deg,#7c3aed,#0ea5e9); color:#fff; border-color:transparent; box-shadow:0 12px 30px rgba(59,130,246,.18); }
.pv-btn { width:48px; height:48px; border-radius:16px; border:1.5px solid rgba(255,255,255,.24); background:rgba(255,255,255,.92); color:#4338ca; font-size:1rem; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; transition:all .25s ease; }
.pv-btn:hover { transform:translateY(-1px); border-color:rgba(59,130,246,.35); }
.pv-btn.active { background:linear-gradient(135deg,#7c3aed,#0ea5e9); color:#fff; border-color:transparent; box-shadow:0 14px 34px rgba(59,130,246,.22); }

/* Projects grid layout */
.projects-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:24px; align-items:stretch; }
.projects-grid.grid-2col { grid-template-columns:repeat(2,minmax(0,1fr)); }
.projects-grid.grid-3col { grid-template-columns:repeat(3,minmax(0,1fr)); }
.projects-grid.grid-4col { grid-template-columns:repeat(4,minmax(0,1fr)); }
.projects-grid.grid-4col .pcard-img,
.projects-grid.grid-3col .pcard-img,
.projects-grid.grid-2col .pcard-img { height:220px; }

.pcard { display:flex; flex-direction:column; height:100%; background:#fff; border-radius:18px; overflow:hidden; border:1px solid #e2e8f0; box-shadow:0 2px 10px rgba(0,0,0,.04); transition:transform .3s ease,box-shadow .3s ease; }
.pcard:hover { transform: translateY(-5px); box-shadow:0 16px 40px rgba(99,102,241,.12); }
.pcard-img { height:220px; overflow:hidden; position:relative; background:linear-gradient(135deg,#ede9fe,#dbeafe); }
.pcard-img img { width:100%; height:100%; object-fit:cover; transition:transform .35s ease; }
.pcard:hover .pcard-img img { transform:scale(1.06); }
.pcard-img-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:3rem; color:rgba(99,102,241,.28); }
.pcard-body { padding:18px 18px 18px; display:flex; flex-direction:column; gap:12px; flex:1; }
.pcard-meta { display:flex; align-items:center; gap:10px; margin-bottom:8px; flex-wrap:wrap; }
.pcard-ind { display:inline-flex; align-items:center; gap:7px; background:rgba(99,102,241,.12); color:#4338ca; font-size:.72rem; font-weight:700; padding:7px 14px; border-radius:999px; text-transform:uppercase; letter-spacing:.08em; }
.pcard-ind i { font-size:.68rem; }
.pcard-date { display:inline-flex; align-items:center; gap:6px; font-size:.74rem; color:#64748b; }
.pcard-title { font-family:var(--font-display); font-size:1.12rem; font-weight:800; color:#111827; margin-bottom:4px; line-height:1.22; }
.pcard-desc { font-size:.9rem; color:#475569; line-height:1.5; margin-bottom:0; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; overflow:hidden; max-height:3.5rem; }
.pcard-results { margin-bottom:0; padding-top:12px; border-top:1px solid rgba(226,232,240,.95); }
.pcard-results h4 { font-family:var(--font-display); font-size:.75rem; font-weight:700; color:#111827; text-transform:uppercase; letter-spacing:.08em; margin-bottom:10px; }
.pcard-result-item { display:flex; align-items:flex-start; gap:8px; font-size:.84rem; color:#475569; margin-bottom:8px; line-height:1.6; }
.pcard-result-item::before { content:'•'; color:#6366f1; font-size:1rem; flex-shrink:0; margin-top:2px; }
.pcard-techs { margin:10px 0; }
.pcard-techs h4 { font-family:var(--font-display); font-size:.75rem; font-weight:700; color:#111827; text-transform:uppercase; letter-spacing:.08em; margin-bottom:8px; }
.pcard-tech-tags { display:flex; flex-wrap:wrap; gap:8px; }
.pcard-tech-tag { background:rgba(99,102,241,.08); color:#4338ca; font-size:.72rem; font-weight:700; padding:6px 12px; border-radius:999px; border:1px solid rgba(99,102,241,.18); transition:all .2s ease; }
.pcard:hover .pcard-tech-tag { background:rgba(99,102,241,.16); border-color:rgba(99,102,241,.26); color:#312e81; }
.pcard-client { font-size:.82rem; color:#64748b; padding-top:10px; border-top:1px solid rgba(226,232,240,.92); }
.pcard-client strong { color:#111827; }
.pcard-cta { display:flex; gap:10px; align-items:center; margin-top:auto; flex-wrap:wrap; }
.pcard-cta .btn { padding:10px 14px; font-size:.85rem; border-radius:14px; }
.pcard-cta .btn-primary { background:linear-gradient(135deg,#7c3aed,#0ea5e9) !important; color:#fff !important; }
.pcard-cta .btn-ghost-dark { background:rgba(99,102,241,.08) !important; border:1px solid rgba(99,102,241,.2) !important; color:#4338ca !important; }

@media(max-width:1200px){ .projects-grid.grid-3col { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:992px){ .projects-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:680px){ .projects-grid { grid-template-columns:1fr; } .proj-actions-row { flex-direction:column; align-items:flex-start; } }
@media(max-width:480px){ .pcard-body { padding:18px 18px 20px; } .pcard-img { height:140px; } }
</style>

<!-- Hero -->
<section class="page-hero">
  <div class="container">
    <div class="proj-breadcrumb">
      <a href="index.php">Home</a>
      <i class="fas fa-chevron-right" style="font-size:.55rem;"></i>
      <span>Projects</span>
    </div>
    <h1>Case Studies</h1>
    <p>Real-world AI solutions we've delivered. See the measurable impact our technology creates across industries.</p>
    <div class="proj-hero-chips">
      <span class="proj-hero-chip">Interactive AI dashboards</span>
      <span class="proj-hero-chip">Enterprise-grade automation</span>
      <span class="proj-hero-chip">Fast deployment cycles</span>
    </div>
  </div>
</section>

<section class="section" style="padding-top:44px;">
  <div class="container">

    <div class="proj-actions-row">
      <div class="proj-filter-bar">
        <button class="pfb-btn active" onclick="filterProjs('all',this)">All</button>
        <button class="pfb-btn" onclick="filterProjs('AI & ML',this)">AI &amp; ML</button>
        <button class="pfb-btn" onclick="filterProjs('Web Development',this)">Web Development</button>
        <button class="pfb-btn" onclick="filterProjs('Mobile Apps',this)">Mobile Apps</button>
        <button class="pfb-btn" onclick="filterProjs('Data Analytics',this)">Data Analytics</button>
      </div>
      <div class="proj-view-toggle" role="group" aria-label="Project layout toggle">
        <button class="pv-btn active" onclick="setProjView('grid-3col', this)" aria-label="3 column view"><i class="fas fa-th-large"></i></button>
        <button class="pv-btn" onclick="setProjView('grid-2col', this)" aria-label="2 column view"><i class="fas fa-th"></i></button>
      </div>
    </div>

    <!-- Project grid -->
    <div class="projects-grid grid-3col" id="projGrid">
      <?php foreach($projs as $i=>$p):
        $ind   = htmlspecialchars($p['industry']??'AI & ML');
        $icon  = $industry_icons[$p['industry']??''] ?? $industry_icons['default'];
        $date  = !empty($p['created_at']) ? date('F Y', strtotime($p['created_at'])) : '';
        $results = array_values(array_filter(array_map('trim', preg_split('/[•\n]/', $p['outcome']??''))));
        $fulltext = ($p['title']??'').' '.($p['description']??'').' '.($p['outcome']??'');
        $techs = extractTechs($fulltext, $tech_map);
        if(empty($techs)) $techs = $tech_defaults[$p['industry']??''] ?? $tech_defaults['default'];
        $has_img = !empty($p['image_path']) && file_exists(__DIR__.'/'.$p['image_path']);
      ?>
      <div class="pcard anim" data-industry="<?php echo $ind; ?>" style="animation-delay:<?php echo $i*.07;?>s">
        <div class="pcard-img">
          <?php if($has_img): ?>
            <img src="<?php echo htmlspecialchars($p['image_path']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
          <?php else: ?>
            <div class="pcard-img-placeholder"><i class="fas <?php echo $icon; ?>"></i></div>
          <?php endif; ?>
        </div>
        <div class="pcard-body">
          <div class="pcard-meta">
            <span class="pcard-ind"><i class="fas fa-tag"></i> <?php echo $ind; ?></span>
            <?php if($date): ?><span class="pcard-date"><i class="far fa-calendar"></i> <?php echo $date; ?></span><?php endif; ?>
          </div>
          <h3 class="pcard-title"><?php echo htmlspecialchars($p['title']); ?></h3>
          <p class="pcard-desc"><?php echo htmlspecialchars(mb_substr($p['description']??'',0,155)).(mb_strlen($p['description']??'')>155?'…':''); ?></p>

          <?php if(!empty($results)): ?>
          <div class="pcard-results">
            <h4>Key Results:</h4>
            <?php foreach(array_slice($results,0,3) as $r): if(!trim($r)) continue; ?>
            <div class="pcard-result-item"><?php echo htmlspecialchars(trim($r)); ?></div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <div class="pcard-techs">
            <h4>Technologies Used:</h4>
            <div class="pcard-tech-tags">
              <?php foreach(array_slice($techs,0,4) as $t): ?>
              <span class="pcard-tech-tag"><?php echo htmlspecialchars(trim($t)); ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if(!empty($p['client'])): ?>
          <div class="pcard-client"><strong>Client:</strong> <?php echo htmlspecialchars($p['client']); ?></div>
          <?php endif; ?>
          <div class="pcard-cta">
            <a href="project.php?id=<?php echo urlencode($p['id']); ?>" class="btn btn-primary btn-sm"><i class="fas fa-folder-open"></i> View Case Study</a>
            <a href="contact.php?project=<?php echo urlencode($p['title']); ?>" class="btn btn-ghost-dark btn-sm"><i class="fas fa-rocket"></i> Start Project</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<section class="cta-strip">
  <div class="container" style="position:relative;z-index:1;">
    <h2>Your Success Story Starts Here</h2>
    <p>Tell us about your project and let's build something remarkable together.</p>
    <div class="cta-btns"><a href="contact.php" class="btn btn-light btn-lg"><i class="fas fa-rocket"></i> Start Your Project</a></div>
  </div>
</section>

<script>
function filterProjs(ind, btn) {
  document.querySelectorAll('.pfb-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.pcard').forEach(c => {
    c.style.display = (ind === 'all' || c.dataset.industry === ind) ? '' : 'none';
  });
}
function setProjView(mode, btn) {
  const grid = document.getElementById('projGrid');
  if (!grid) return;
  document.querySelectorAll('.proj-view-toggle .pv-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  grid.classList.remove('grid-3col', 'grid-2col');
  if (mode === 'grid-3col') {
    grid.classList.add('grid-3col');
  } else {
    grid.classList.add('grid-2col');
  }
}
</script>

<?php include 'includes/footer.php'; ?>
