<?php
require_once 'includes/db.php';
$db = getDB();
$moreServices = [];
if($db->query("SHOW TABLES LIKE 'services'")->num_rows){
  $rs = $db->query("SELECT * FROM services WHERE is_visible=1 ORDER BY sort_order DESC, id DESC");
  while($row = $rs->fetch_assoc()){
    $moreServices[] = [
      'id' => $row['id'],
      'icon' => $row['icon'] ?: 'fa-gears',
      'color' => 'ci-green',
      'title' => $row['title'],
      'desc' => $row['description'],
      'features' => []
    ];
  }
}
$page_title="Services"; include 'includes/header.php'; ?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> <i class="fas fa-chevron-right"></i> Services</div>
    <h1>Our Services</h1>
    <p>Comprehensive AI-powered software solutions to drive digital transformation across your organisation — from concept to delivery.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <!-- AI Virtual Assistant -->
    <div class="service-detail-card anim" id="virtual-assistant">
      <div class="service-detail-inner">
        <div class="service-detail-content">
          <div class="eyebrow"><i class="fas fa-robot"></i> Core Product</div>
          <h2>AI <span>Virtual Assistant</span></h2>
          <p>Deploy an intelligent AI assistant that handles customer queries 24/7, understands natural language, and knows exactly when to escalate to a human agent. Fully customisable for your brand voice.</p>
          <ul style="display:flex;flex-direction:column;gap:10px;margin-bottom:26px;">
            <?php foreach(['Natural language understanding & intent detection','24/7 availability with 99.9% uptime SLA','Intelligent human-agent escalation','Multi-channel: web, app, email, WhatsApp','Full analytics dashboard & performance reporting','GDPR-compliant data handling'] as $f): ?>
            <li style="display:flex;align-items:center;gap:10px;font-size:.88rem;color:var(--ink-3);">
              <i class="fas fa-circle-check" style="color:var(--green);flex-shrink:0;"></i><?php echo $f; ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <a href="contact.php" class="btn btn-primary"><i class="fas fa-calendar-check"></i> Request a Demo</a>
        </div>
        <div class="service-detail-visual" style="border-radius:0 var(--r-xl) var(--r-xl) 0;">
          <div style="width:100%;max-width:340px;">
            <div style="display:flex;gap:6px;margin-bottom:22px;">
              <span style="width:10px;height:10px;border-radius:50%;background:#EF4444;display:inline-block;"></span>
              <span style="width:10px;height:10px;border-radius:50%;background:#F59E0B;display:inline-block;"></span>
              <span style="width:10px;height:10px;border-radius:50%;background:#10B981;display:inline-block;"></span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;">
              <div class="service-stat-box"><div class="num" style="color:var(--green-glow);">80%</div><div class="lbl">Queries automated</div></div>
              <div class="service-stat-box"><div class="num" style="color:var(--gold-light);">&lt;2min</div><div class="lbl">Response time</div></div>
              <div class="service-stat-box"><div class="num" style="color:var(--teal);">24/7</div><div class="lbl">Uptime</div></div>
              <div class="service-stat-box"><div class="num" style="color:#c084fc;">100%</div><div class="lbl">GDPR compliant</div></div>
            </div>
            <div style="background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.15);border-radius:var(--r-md);padding:14px 16px;">
              <div style="font-size:.7rem;color:rgba(255,255,255,.4);font-family:var(--font-display);margin-bottom:8px;text-transform:uppercase;letter-spacing:.08em;">AI Processing</div>
              <div style="height:5px;background:rgba(255,255,255,.1);border-radius:var(--r-full);overflow:hidden;">
                <div style="height:100%;width:74%;background:linear-gradient(90deg,var(--green),var(--green-glow));border-radius:var(--r-full);animation:proc 2.5s ease-in-out infinite;"></div>
              </div>
              <div style="margin-top:6px;font-size:.72rem;color:var(--green-glow);font-weight:600;">Processing query…</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Rapid Prototyping -->
    <div class="service-detail-card anim" id="prototyping">
      <div class="service-detail-inner reverse">
        <div class="service-detail-visual" style="border-radius:var(--r-xl) 0 0 var(--r-xl);">
          <div style="width:100%;max-width:320px;display:flex;flex-direction:column;gap:8px;">
            <?php foreach(['Discovery & ideation','Architecture & wireframe','Working AI prototype','Client review & iteration','Deployment-ready handover'] as $i=>$step): ?>
            <div class="service-step-item">
              <div class="service-step-num"><?php echo $i+1; ?></div>
              <span class="service-step-text"><?php echo $step; ?></span>
              <?php if($i<4): ?><i class="fas fa-check service-step-check"></i><?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="service-detail-content">
          <div class="eyebrow gold"><i class="fas fa-rocket"></i> Fast Delivery</div>
          <h2>Rapid <span style="color:var(--gold);">Prototyping</span></h2>
          <p>Stop waiting months for results. Our rapid prototyping service lets you test, validate, and iterate AI solutions at unmatched speed — reducing risk and accelerating ROI.</p>
          <ul style="display:flex;flex-direction:column;gap:10px;margin-bottom:26px;">
            <?php foreach(['Discovery workshops and problem framing','Architecture design for seamless scaling','Working AI prototype built in days','Client review and fast iteration','Deployment-ready handover with next-step plan'] as $feature): ?>
            <li style="display:flex;align-items:flex-start;gap:10px;font-size:.88rem;color:var(--ink-3);">
              <i class="fas fa-circle-check" style="color:var(--gold);flex-shrink:0;margin-top:4px;"></i><?php echo $feature; ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <div style="display:flex;gap:14px;margin-bottom:26px;flex-wrap:wrap;">
            <div class="service-stat-badge amber"><div class="num">5 days</div><div class="lbl">To working prototype</div></div>
            <div class="service-stat-badge teal"><div class="num">3×</div><div class="lbl">Faster than traditional</div></div>
          </div>
          <a href="contact.php" class="btn btn-gold"><i class="fas fa-bolt"></i> Start Prototyping</a>
        </div>
      </div>
    </div>

    <!-- More Services -->
    <div class="section-header centered anim" style="margin-top:20px;">
      <div class="eyebrow"><i class="fas fa-cubes"></i> More Solutions</div>
      <h2>Additional <span>Services</span></h2>
      <p>Extend your AI capabilities with our full suite of supporting services.</p>
    </div>
    <div class="grid-3" style="gap:22px;">
      <?php
      if(empty($moreServices)){
        $moreServices=[
          ['id'=>'automation','icon'=>'fa-gears','color'=>'ci-gold','title'=>'Process Automation','desc'=>'Automate repetitive workflows, data entry, approvals, and reporting with intelligent AI-driven automation that learns and improves over time.','features'=>['Low-code workflow orchestration','ERP and CRM integration','Error reduction with smart validation','Approval automation and audit trails']],
          ['id'=>'analytics','icon'=>'fa-chart-pie','color'=>'ci-teal','title'=>'Data Analytics','desc'=>'Transform raw data into strategic insights with custom analytics dashboards and AI-powered reporting that gives you competitive advantage.','features'=>['Custom KPI dashboards','Predictive business insights','Automated reporting and alerts','Data-driven decision support']],
          ['id'=>'security','icon'=>'fa-shield-halved','color'=>'ci-green','title'=>'Digital Security','desc'=>'GDPR-compliant, enterprise-grade security. Continuous monitoring, end-to-end encryption, and regular audits to keep your data safe.','features'=>['Secure access control','Encrypted data storage','Continuous threat monitoring','Compliance-ready policies']],
        ];
      }
      foreach($moreServices as $s): ?>
      <div id="service-<?php echo htmlspecialchars($s['id']); ?>" class="more-service-card anim">
        <div class="card-icon <?php echo htmlspecialchars($s['color']); ?>"><i class="fas <?php echo htmlspecialchars($s['icon']); ?>"></i></div>
        <h3><?php echo htmlspecialchars($s['title']); ?></h3>
        <p><?php echo htmlspecialchars($s['desc']); ?></p>
        <?php if(!empty($s['features'])): ?>
        <ul style="display:flex;flex-direction:column;gap:10px;margin:18px 0 0 0;padding:0;list-style:none;color:var(--ink-3);font-size:.89rem;">
          <?php foreach($s['features'] as $item): ?>
          <li style="display:flex;align-items:flex-start;gap:10px;"><i class="fas fa-check" style="color:var(--ink);margin-top:4px;font-size:.75rem;"></i><?php echo htmlspecialchars($item); ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <a href="contact.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- 24/7 support row -->
    <div class="card anim" style="margin-top:22px;display:flex;align-items:center;gap:28px;padding:32px 36px;background:var(--ink-2);border:none;" id="support">
      <div class="card-icon ci-green" style="background:rgba(255, 255, 255, 0.12);color:var(--green-glow);flex-shrink:0;width:60px;height:60px;font-size:1.5rem;"><i class="fas fa-headset"></i></div>
      <div style="flex:1;">
        <h3 style="font-family:var(--font-display);font-size:1.15rem;font-weight:800;color:#fff !important;margin-bottom:8px;">24/7 Dedicated Support</h3>
        <p style="font-size:.9rem;color:#fff !important;line-height:1.65;margin:0;">Your named account manager and technical team are available around the clock. We don't just hand over software — we're your long-term AI partner.</p>
      </div>
      <a href="contact.php" class="btn btn-primary" style="flex-shrink:0;"><i class="fas fa-phone"></i> Contact Support</a>
    </div>

  </div>
</section>

<!-- Pricing teaser -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-tag"></i> Flexible Pricing</div>
      <h2>Tailored to Your <span>Budget</span></h2>
      <p>We work with startups, SMEs, and enterprises. No one-size-fits-all — every proposal is bespoke.</p>
    </div>
    <div class="grid-3" style="gap:22px;">
      <?php $plans=[
        ['Starter','fa-seedling','ci-green','Perfect for small teams getting started with AI. Virtual assistant + basic analytics.','From £2,500/mo'],
        ['Growth','fa-chart-line','ci-teal','For growing businesses needing deeper automation and multiple AI tools.','From £6,500/mo'],
        ['Enterprise','fa-building','ci-gold','Full-scale AI transformation with dedicated team, custom integrations, SLA.','Custom pricing'],
      ]; foreach($plans as $i=>$pl): ?>
      <div class="service-card anim" style="<?php echo $i===1?'border-color:var(--green);box-shadow:var(--shadow-green-sm);':''; ?>">
        <?php if($i===1): ?><div style="background:var(--green);color:#fff;font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;font-family:var(--font-display);padding:5px 12px;border-radius:var(--r-full);margin-bottom:16px;display:inline-block;">Most Popular</div><?php endif; ?>
        <div class="card-icon <?php echo $pl[2]; ?>"><i class="fas <?php echo $pl[1]; ?>"></i></div>
        <h3><?php echo $pl[0]; ?></h3>
        <p><?php echo $pl[3]; ?></p>
        <div style="font-family:var(--font-display);font-size:1.1rem;font-weight:800;color:var(--green);margin:14px 0;"><?php echo $pl[4]; ?></div>
        <a href="contact.php" class="btn <?php echo $i===1?'btn-primary':'btn-outline'; ?> btn-sm" style="width:100%;justify-content:center;"><i class="fas fa-envelope"></i> Get a Quote</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h2>Which Solution Is Right for You?</h2>
    <p>Book a free 30-minute consultation with our AI experts to find out.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn btn-light btn-lg"><i class="fas fa-comments"></i> Free Consultation</a>
      <a href="projects.php" class="btn btn-ghost-dark btn-lg"><i class="fas fa-folder-open"></i> View Case Studies</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
