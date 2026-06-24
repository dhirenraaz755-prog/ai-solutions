<?php
require_once 'includes/db.php';
$db = getDB();
$feedback_success = $feedback_error = '';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='submit_review'){
  $name = $db->real_escape_string(trim($_POST['customer_name']??''));
  $co   = $db->real_escape_string(trim($_POST['company']??''));
  $rat  = (int)($_POST['rating']??5);
  $rev  = $db->real_escape_string(trim($_POST['review']??''));
  if(!$name||!$rev||$rat<1||$rat>5){ $feedback_error='Please fill in your name, rating, and review.'; }
  else{
    $db->query("INSERT INTO feedback (customer_name,company,rating,review,is_visible) VALUES ('$name','$co',$rat,'$rev',0)");
    $feedback_success='Thank you for your review! It will appear after approval.';
  }
}
$feedbacks     = $db->query("SELECT * FROM feedback WHERE is_visible=1 ORDER BY id DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
$events        = $db->query("SELECT * FROM events WHERE is_visible=1 AND event_date>=CURDATE() ORDER BY event_date ASC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$gallery_items = $db->query("SELECT * FROM gallery WHERE is_visible=1 ORDER BY id DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
$articles      = $db->query("SELECT * FROM articles WHERE is_published=1 ORDER BY id DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$projects      = $db->query("SELECT * FROM projects WHERE is_visible=1 ORDER BY id DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$page_title = "Home"; include 'includes/header.php';
?>

<!-- ══════════════════ HERO ══════════════════ -->
<section class="hero">
  <canvas id="hero-canvas"></canvas>
  <div class="hero-bg-img"></div>
  <div class="hero-bg-grid"></div>
  <div class="hero-bg-glow"></div>
  <div class="container">
    <div class="hero-inner">

      <!-- Left: text -->
      <div class="hero-content">
        <div class="hero-eyebrow"><i class="fas fa-microchip"></i> AI-Powered Solutions</div>
        <h1><span class="hero-word" style="animation-delay:.1s">Innovating</span> <span class="hero-word" style="animation-delay:.25s">the</span><br><span class="accent hero-word" style="animation-delay:.45s">Customer</span><br><span class="hero-word" style="animation-delay:.65s">Experience</span></h1>
        <p class="hero-sub">AI-Solutions leverages cutting-edge artificial intelligence to help businesses automate smarter, respond faster, and deliver exceptional digital experiences globally.</p>
        <div class="hero-actions">
          <a href="contact.php" class="btn btn-primary btn-lg"><i class="fas fa-comments"></i> Get in Touch</a>
          <a href="services.php" class="btn btn-ghost-dark btn-lg"><i class="fas fa-compass"></i> Explore Services</a>
        </div>
        <div class="hero-trust">
          <div class="trust-item"><i class="fas fa-star"></i><span>4.9/5 from 150+ clients</span></div>
          <div class="trust-item"><i class="fas fa-shield-halved"></i><span>GDPR Compliant</span></div>
          <div class="trust-item"><i class="fas fa-globe"></i><span>12+ Countries</span></div>
        </div>
      </div>

      <!-- Right: AI chat panel -->
      <div class="hero-visual">
        <div class="hero-panel">
          <div class="hero-panel-top">
            <div class="hero-panel-dots"><span></span><span></span><span></span></div>
            <span class="hero-panel-label">Aiden — AI Virtual Assistant</span>
            <span class="hero-panel-status">Online</span>
          </div>
          <div class="hero-panel-body">
            <div class="chat-row right">
              <div class="chat-avatar-sm"><i class="fas fa-user"></i></div>
              <div class="chat-bub right">Hi, can AI handle our customer support queue?</div>
            </div>
            <div class="chat-row">
              <div class="chat-avatar-sm"><i class="fas fa-robot"></i></div>
              <div class="chat-bub">Absolutely! Our AI handles <strong>80%+ of queries</strong> automatically, 24/7. Want a personalised demo? 🚀</div>
            </div>
            <div class="chat-row right">
              <div class="chat-avatar-sm"><i class="fas fa-user"></i></div>
              <div class="chat-bub right">That sounds perfect, yes please!</div>
            </div>
            <div class="chat-row">
              <div class="chat-avatar-sm"><i class="fas fa-robot"></i></div>
              <div class="chat-typing-dots"><span></span><span></span><span></span></div>
            </div>
          </div>
          <div class="hero-metrics">
            <div class="hero-metric">
              <div class="num count-up" data-target="80" data-suffix="%">0%</div>
              <div class="lbl">Auto-resolved</div>
            </div>
            <div class="hero-metric">
              <div class="num">24/7</div>
              <div class="lbl">Availability</div>
            </div>
            <div class="hero-metric">
              <div class="num count-up" data-target="2" data-suffix="min">0min</div>
              <div class="lbl">Avg Response</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════ STAT STRIP ══════════════════ -->
<div class="stat-strip">
  <div class="container">
    <div class="stat-strip-grid">
      <div class="stat-item anim"><div class="n count-up" data-target="150" data-suffix="+">0+</div><div class="l">Clients Worldwide</div></div>
      <div class="stat-item anim"><div class="n count-up" data-target="98" data-suffix="%">0%</div><div class="l">Satisfaction Rate</div></div>
      <div class="stat-item anim"><div class="n count-up" data-target="500" data-suffix="+">0+</div><div class="l">Projects Delivered</div></div>
      <div class="stat-item anim"><div class="n count-up" data-target="12" data-suffix="">0</div><div class="l">Countries Served</div></div>
    </div>
  </div>
</div>

<!-- ══════════════════ SERVICES ══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-gear"></i> What We Do</div>
      <h2>Our Core <span>Services</span></h2>
      <p>Transforming businesses with intelligent AI-powered software solutions designed for the modern digital workplace.</p>
    </div>
    <div class="grid-3" style="gap:22px;">
      <?php
      $services=[
        ['icon'=>'fa-robot',        'color'=>'ci-green',  'title'=>'AI Virtual Assistant', 'desc'=>'Deploy intelligent virtual assistants that understand context, handle complex queries 24/7, and escalate seamlessly to human agents.','link'=>'services.php#virtual-assistant'],
        ['icon'=>'fa-rocket',       'color'=>'ci-teal',   'title'=>'Rapid Prototyping',    'desc'=>'From concept to working AI prototype in days. Our agile methodology lets you test, validate, and iterate at unprecedented speed.','link'=>'services.php#prototyping'],
        ['icon'=>'fa-gears',        'color'=>'ci-gold',   'title'=>'Process Automation',   'desc'=>'Eliminate repetitive workflows with intelligent automation. Boost productivity, reduce errors, and free your team for strategic work.','link'=>'services.php#automation'],
        ['icon'=>'fa-chart-pie',    'color'=>'ci-violet', 'title'=>'Data Analytics',       'desc'=>'Turn raw data into actionable business intelligence. Our analytics solutions drive smarter, faster decisions.','link'=>'services.php#analytics'],
        ['icon'=>'fa-shield-halved','color'=>'ci-green',  'title'=>'Digital Security',     'desc'=>'GDPR-compliant, enterprise-grade security with continuous monitoring, encryption, and regular audits.','link'=>'services.php#security'],
        ['icon'=>'fa-headset',      'color'=>'ci-teal',   'title'=>'24/7 Support',         'desc'=>'Round-the-clock technical support and account management. Your AI systems never sleep — neither do we.','link'=>'contact.php'],
      ];
      foreach($services as $s): ?>
      <div class="service-card anim">
        <div class="card-icon <?php echo $s['color']; ?>"><i class="fas <?php echo $s['icon']; ?>"></i></div>
        <h3><?php echo $s['title']; ?></h3>
        <p><?php echo $s['desc']; ?></p>
        <a href="<?php echo $s['link']; ?>" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;" class="anim">
      <a href="services.php" class="btn btn-outline"><i class="fas fa-cubes"></i> View All Services</a>
    </div>
  </div>
</section>

<!-- ══════════════════ WHY US ══════════════════ -->
<section class="section section-alt">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;">
      <div class="anim">
        <div class="eyebrow"><i class="fas fa-trophy"></i> Why AI-Solutions</div>
        <h2 style="font-family:var(--font-display);font-size:clamp(1.8rem,3.5vw,2.4rem);font-weight:800;color:#0F172A;margin-bottom:16px;letter-spacing:-.035em;line-height:1.2;">
          The Competitive Edge <span style="color:#7C3AED;">Your Business Needs</span>
        </h2>
        <p style="color:#475569;font-size:.95rem;line-height:1.78;margin-bottom:28px;">
          We don't just deploy AI — we partner with you to ensure lasting transformation. Our solutions are built on proven technology, expert knowledge, and genuine care for your outcomes.
        </p>
        <?php
        $reasons=[
          ['fa-bolt',         'Lightning Fast Delivery',  'Working prototypes in as little as 5 days. No waiting months for results.'],
          ['fa-handshake',    'Dedicated Partnership',    'A named account manager and technical team throughout your journey.'],
          ['fa-chart-line',   'Proven ROI',               'Average 67% reduction in operational costs within 6 months.'],
          ['fa-shield-check', 'Enterprise Security',      'SOC2 compliant, GDPR-ready, end-to-end encrypted.'],
        ];
        foreach($reasons as $r): ?>
        <div class="reason-item">
          <div class="icon-circle"><i class="fas <?php echo $r[0]; ?>"></i></div>
          <div>
            <strong style="font-family:var(--font-display);font-size:.9rem;font-weight:700;color:#0F172A;display:block;margin-bottom:3px;"><?php echo $r[1]; ?></strong>
            <span style="font-size:.84rem;color:#475569;"><?php echo $r[2]; ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <!-- Stat boxes -->
      <div class="anim" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <?php
        $stats_data=[
          ['67%', 'Avg cost reduction',  '#7C3AED', 'linear-gradient(135deg,#F5F3FF,#EDE9FE)'],
          ['80%', 'Queries automated',   '#0891B2', 'linear-gradient(135deg,#ECFEFF,#CFFAFE)'],
          ['5 days','To first prototype','#D97706', 'linear-gradient(135deg,#FFFBEB,#FEF3C7)'],
          ['99.9%','System uptime SLA',  '#7C3AED', 'linear-gradient(135deg,#F5F3FF,#EDE9FE)'],
        ];
        foreach($stats_data as $s): ?>
        <div style="background:<?php echo $s[3]; ?>;border-radius:16px;padding:32px 22px;text-align:center;border:1.5px solid rgba(0,0,0,.05);transition:all .25s;cursor:default;"
             onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 14px 36px rgba(124,58,237,.12)'"
             onmouseout="this.style.transform='';this.style.boxShadow=''">
          <div style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:<?php echo $s[2]; ?>;letter-spacing:-.04em;line-height:1;"><?php echo $s[0]; ?></div>
          <div style="font-size:.8rem;color:#475569;margin-top:8px;font-weight:500;"><?php echo $s[1]; ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ PROJECTS ══════════════════ -->
<?php if(!empty($projects)): ?>
<section class="section">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-folder-open"></i> Case Studies</div>
      <h2>Projects That <span>Deliver Results</span></h2>
      <p>Real-world AI solutions with measurable impact for businesses across multiple industries.</p>
    </div>
    <div class="grid-3" style="gap:22px;">
      <?php
      $proj_icons = ['fa-robot','fa-gears','fa-chart-bar','fa-brain'];
      $proj_bgs   = [
        'linear-gradient(135deg,#F5F3FF,#EBF4FF)',
        'linear-gradient(135deg,#ECFEFF,#EBF4FF)',
        'linear-gradient(135deg,#FFFBEB,#FFF5F7)',
      ];
      foreach($projects as $i=>$p): ?>
      <div class="project-card anim">
        <div class="project-thumb" style="background:<?php echo $proj_bgs[$i%3]; ?>;">
          <?php if(!empty($p['image_path']) && file_exists(__DIR__.'/'.$p['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($p['image_path']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
            <div class="project-thumb-overlay"></div>
          <?php else: ?>
            <i class="fas <?php echo $proj_icons[$i%4]; ?>" style="font-size:3rem;color:#C4B5FD;"></i>
          <?php endif; ?>
        </div>
        <div class="project-body">
          <?php if($p['industry']): ?><span class="project-tag"><?php echo htmlspecialchars($p['industry']); ?></span><?php endif; ?>
          <h3><?php echo htmlspecialchars($p['title']); ?></h3>
          <p><?php echo htmlspecialchars(mb_substr($p['description'],0,120)).'…'; ?></p>
          <?php if($p['outcome']): ?>
          <div style="background:#F5F3FF;border-left:3px solid #7C3AED;border-radius:0 8px 8px 0;padding:10px 14px;font-size:.8rem;color:#7C3AED;font-weight:600;margin-top:6px;">
            <i class="fas fa-chart-line"></i> <?php echo htmlspecialchars(mb_substr($p['outcome'],0,80)).'…'; ?>
          </div>
          <?php endif; ?>
          <div class="project-cta">
            <a href="project.php?id=<?php echo urlencode($p['id']); ?>" class="btn btn-primary btn-sm"><i class="fas fa-folder-open"></i> View Case Study</a>
            <a href="contact.php?project=<?php echo urlencode($p['title']); ?>" class="btn btn-ghost-dark btn-sm"><i class="fas fa-rocket"></i> Start Project</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;" class="anim">
      <a href="projects.php" class="btn btn-outline"><i class="fas fa-folder-open"></i> View All Projects</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════ GALLERY ══════════════════ -->
<?php if(!empty($gallery_items)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-images"></i> Gallery</div>
      <h2>Events &amp; <span>Highlights</span></h2>
      <p>Photos from our events, workshops, and solution demonstrations.</p>
    </div>
    <div class="idx-gallery-grid">
      <?php foreach($gallery_items as $idx=>$img): ?>
      <div class="idx-gallery-item anim" onclick="openLightbox('<?php echo htmlspecialchars($img['image_path']); ?>','<?php echo htmlspecialchars($img['title']); ?>')">
        <?php if(!empty($img['image_path']) && file_exists(__DIR__.'/'.$img['image_path'])): ?>
          <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" loading="lazy">
        <?php else: ?>
          <div style="width:100%;height:100%;background:linear-gradient(135deg,#F5F3FF,#ECFEFF);display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-image" style="font-size:2.5rem;color:#C4B5FD;"></i>
          </div>
        <?php endif; ?>
        <div class="idx-gal-overlay">
          <i class="fas fa-magnifying-glass-plus"></i>
          <h4><?php echo htmlspecialchars($img['title']); ?></h4>
          <span><?php echo htmlspecialchars($img['category']); ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:32px;" class="anim">
      <a href="gallery.php" class="btn btn-outline"><i class="fas fa-images"></i> View Full Gallery</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════ EVENTS ══════════════════ -->
<?php if(!empty($events)): ?>
<section class="section">
  <div class="container">
    <div class="section-header anim">
      <div class="eyebrow"><i class="fas fa-calendar-days"></i> Events</div>
      <h2>Upcoming <span>Events</span></h2>
      <p>Join us at our workshops, demo days, and summits to see AI in action.</p>
    </div>
    <div style="display:flex;flex-direction:column;gap:16px;">
      <?php foreach($events as $ev): ?>
      <div class="event-card anim">
        <?php if(!empty($ev['image_path']) && file_exists(__DIR__.'/'.$ev['image_path'])): ?>
        <div class="event-img-strip"><img src="<?php echo htmlspecialchars($ev['image_path']); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?>"></div>
        <?php endif; ?>
        <div class="event-date-col">
          <div class="event-day"><?php echo date('d',strtotime($ev['event_date'])); ?></div>
          <div class="event-month"><?php echo date('M Y',strtotime($ev['event_date'])); ?></div>
        </div>
        <div class="event-body">
          <h3><?php echo htmlspecialchars($ev['title']); ?></h3>
          <p><?php echo htmlspecialchars(mb_substr($ev['description'],0,120)).'…'; ?></p>
          <div class="event-meta">
            <?php if($ev['event_time']): ?><span><i class="fas fa-clock"></i><?php echo date('g:i A',strtotime($ev['event_time'])); ?></span><?php endif; ?>
            <?php if($ev['location']): ?><span><i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($ev['location']); ?></span><?php endif; ?>
          </div>
        </div>
        <div class="event-cta"><a href="contact.php" class="btn btn-primary btn-sm"><i class="fas fa-ticket"></i> Register</a></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:32px;" class="anim">
      <a href="events.php" class="btn btn-outline"><i class="fas fa-calendar-days"></i> All Events</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════ TESTIMONIALS ══════════════════ -->
<?php if(!empty($feedbacks)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-star"></i> Testimonials</div>
      <h2>What Our <span>Clients Say</span></h2>
      <p>Real feedback from businesses we've transformed with AI-powered solutions.</p>
    </div>
    <div class="grid-3" style="gap:22px;">
      <?php foreach(array_slice($feedbacks,0,3) as $f): ?>
      <div class="testimonial-card anim">
        <div class="t-stars">
          <?php for($i=1;$i<=5;$i++): ?>
          <i class="fas fa-star" style="<?php echo $i>$f['rating']?'opacity:.25;':''; ?>"></i>
          <?php endfor; ?>
        </div>
        <p class="t-text">"<?php echo htmlspecialchars($f['review']); ?>"</p>
        <div class="t-author">
          <div class="t-avatar"><?php echo strtoupper(substr($f['customer_name'],0,1)); ?></div>
          <div>
            <div class="t-name"><?php echo htmlspecialchars($f['customer_name']); ?></div>
            <div class="t-co"><?php echo htmlspecialchars($f['company']??''); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════ BLOG ══════════════════ -->
<?php if(!empty($articles)): ?>
<section class="section">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-newspaper"></i> Latest Insights</div>
      <h2>From Our <span>Blog</span></h2>
      <p>Thought leadership, case studies, and AI news from our team.</p>
    </div>
    <div class="grid-3" style="gap:22px;">
      <?php
      $art_icons = ['fa-robot','fa-chart-bar','fa-lightbulb'];
      foreach($articles as $i=>$a): ?>
      <div class="card blog-card anim">
        <div class="blog-thumb">
          <?php if(!empty($a['image_path']) && file_exists(__DIR__.'/'.$a['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($a['image_path']); ?>" alt="<?php echo htmlspecialchars($a['title']); ?>">
          <?php else: ?>
            <i class="fas <?php echo $art_icons[$i%3]; ?>" style="font-size:2.5rem;color:#C4B5FD;"></i>
          <?php endif; ?>
        </div>
        <div class="blog-body">
          <span class="blog-tag"><i class="fas fa-tag"></i> AI Insights</span>
          <h3><?php echo htmlspecialchars($a['title']); ?></h3>
          <p><?php echo htmlspecialchars($a['content']); ?></p>
          <div class="blog-meta">
            <i class="fas fa-user-pen"></i> <?php echo htmlspecialchars($a['author']); ?>
            &nbsp;·&nbsp; <i class="fas fa-calendar"></i> <?php echo date('d M Y',strtotime($a['created_at'])); ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;" class="anim">
      <a href="blog.php" class="btn btn-outline"><i class="fas fa-newspaper"></i> Read All Articles</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════ LEAVE A REVIEW ══════════════════ -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-pen-to-square"></i> Share Your Experience</div>
      <h2>Leave a <span>Review</span></h2>
      <p>Your feedback helps us improve and helps others discover AI-Solutions.</p>
    </div>
    <div style="max-width:600px;margin:0 auto;" class="anim">
      <?php if($feedback_success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $feedback_success; ?></div>
      <?php endif; ?>
      <?php if($feedback_error): ?>
        <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?php echo $feedback_error; ?></div>
      <?php endif; ?>
      <form method="POST" action="" style="background:#fff;border-radius:20px;padding:32px;border:1.5px solid #E8EDFB;box-shadow:0 12px 40px rgba(124,58,237,.08);">
        <input type="hidden" name="action" value="submit_review">
        <div class="form-row">
          <div class="form-group">
            <label>Your Name <span class="req">*</span></label>
            <input type="text" name="customer_name" placeholder="John Smith" required>
          </div>
          <div class="form-group">
            <label>Company</label>
            <input type="text" name="company" placeholder="Acme Corp">
          </div>
        </div>
        <div class="form-group">
          <label>Rating <span class="req">*</span></label>
          <select name="rating" required>
            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
            <option value="4">⭐⭐⭐⭐ Very Good</option>
            <option value="3">⭐⭐⭐ Good</option>
            <option value="2">⭐⭐ Fair</option>
            <option value="1">⭐ Needs Improvement</option>
          </select>
        </div>
        <div class="form-group">
          <label>Your Review <span class="req">*</span></label>
          <textarea name="review" rows="4" placeholder="Tell us about your experience with AI-Solutions…" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
          <i class="fas fa-paper-plane"></i> Submit Review
        </button>
      </form>
    </div>
  </div>
</section>

<!-- ══════════════════ CTA ══════════════════ -->
<section class="cta-strip">
  <div class="container">
    <h2>Ready to Transform<br>Your Business with AI?</h2>
    <p>Book a free 30-minute consultation. No commitment required — just a conversation about what's possible.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn btn-light btn-lg"><i class="fas fa-calendar-check"></i> Book Free Consultation</a>
      <a href="services.php" class="btn btn-ghost-dark btn-lg"><i class="fas fa-compass"></i> Explore Services</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
