<?php
require_once 'includes/db.php';
$db = getDB();
$upcoming = $db->query("SELECT * FROM events WHERE is_visible=1 AND event_date>=CURDATE() ORDER BY event_date ASC")->fetch_all(MYSQLI_ASSOC);
$past     = $db->query("SELECT * FROM events WHERE is_visible=1 AND event_date<CURDATE() ORDER BY event_date DESC LIMIT 9")->fetch_all(MYSQLI_ASSOC);
if(empty($past)) {
  $past = [
    [
      'id' => 101,
      'title' => 'AI Strategy Roundtable',
      'description' => 'A look back at last quarter’s AI strategy session covering enterprise deployments and customer success stories.',
      'event_date' => date('Y-m-d', strtotime('-28 days')),
      'event_time' => '10:00:00',
      'location' => 'Sunderland Conference Centre',
      'image_path' => 'uploads/events/event4.jpg',
      'is_visible' => 1,
      'created_at' => date('Y-m-d H:i:s', strtotime('-35 days')),
    ],
    [
      'id' => 102,
      'title' => 'Machine Learning Bootcamp',
      'description' => 'Hands-on machine learning bootcamp for product teams, focused on practical modelling and deployment workflows.',
      'event_date' => date('Y-m-d', strtotime('-55 days')),
      'event_time' => '09:30:00',
      'location' => 'Newcastle Technology Hub',
      'image_path' => 'uploads/events/event5.jpg',
      'is_visible' => 1,
      'created_at' => date('Y-m-d H:i:s', strtotime('-60 days')),
    ],
    [
      'id' => 103,
      'title' => 'Product Launch Event',
      'description' => 'A recap of our product launch event, showcasing the latest AI solutions and customer use cases.',
      'event_date' => date('Y-m-d', strtotime('-75 days')),
      'event_time' => '18:00:00',
      'location' => 'The Shard, London',
      'image_path' => 'uploads/events/event6.jpg',
      'is_visible' => 1,
      'created_at' => date('Y-m-d H:i:s', strtotime('-80 days')),
    ],
  ]; 
}
$page_title="Events"; include 'includes/header.php';
?>

<style>
/* ── Events Hero ── */
.events-hero-bg {
  position: relative;
  background: linear-gradient(135deg, #f8faff 0%, #eef2ff 50%, #f0fdf9 100%);
  overflow: hidden;
  border-bottom: 1px solid #e2e8f0;
}
.events-hero-bg::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 60% 80% at 10% 50%, rgba(99,102,241,.08), transparent),
    radial-gradient(ellipse 50% 60% at 90% 30%, rgba(16,185,129,.07), transparent);
}
.eh-grid-lines {
  position: absolute; inset: 0; pointer-events: none;
  background-image:
    linear-gradient(rgba(99,102,241,.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(99,102,241,.06) 1px, transparent 1px);
  background-size: 50px 50px;
}
.events-hero-bg h1 { color: #1e293b; }
.events-hero-bg .breadcrumb a { color: #6366f1; }
.events-hero-bg .breadcrumb { color: #94a3b8; }

/* ── Tab Toggle ── */
.events-tab-bar {
  display: flex; justify-content: center; margin: 48px 0 40px;
}
.events-tab-inner {
  display: inline-flex; background: #f1f5f9;
  border-radius: 14px; padding: 5px; gap: 4px;
  box-shadow: 0 2px 8px rgba(0,0,0,.06);
}
.etab-btn {
  padding: 12px 30px; border-radius: 10px; border: none; background: transparent;
  font-family: var(--font); font-size: .9rem; font-weight: 600; cursor: pointer;
  color: #64748b; transition: all .22s ease; display: flex; align-items: center; gap: 8px;
}
.etab-btn.active {
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: #fff; box-shadow: 0 4px 14px rgba(99,102,241,.35);
}
.etab-count {
  font-size: .72rem; font-weight: 800;
  padding: 2px 8px; border-radius: 99px;
  background: rgba(255,255,255,.25);
}
.etab-btn:not(.active) .etab-count { background: #e2e8f0; color: #64748b; }

/* ── Upcoming Event Cards (image-left style like projects) ── */
.event-card-v2 {
  display: grid; grid-template-columns: 280px 1fr;
  background: #fff; border-radius: 20px;
  overflow: hidden; border: 1px solid #e2e8f0;
  box-shadow: 0 2px 12px rgba(0,0,0,.05);
  transition: transform .3s ease, box-shadow .3s ease;
  cursor: pointer;
  margin-bottom: 24px;
}
.event-card-v2:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 48px rgba(99,102,241,.14);
}
.ecv2-img {
  position: relative; overflow: hidden;
}
.ecv2-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .4s ease;
}
.event-card-v2:hover .ecv2-img img { transform: scale(1.06); }
.ecv2-no-img {
  height: 100%; min-height: 220px;
  background: linear-gradient(135deg, #ede9fe 0%, #dbeafe 100%);
  display: flex; align-items: center; justify-content: center;
}
.ecv2-date-badge {
  position: absolute; top: 16px; left: 16px;
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: #fff; padding: 10px 14px; border-radius: 12px;
  text-align: center; box-shadow: 0 4px 16px rgba(99,102,241,.4);
}
.ecv2-date-badge .day { font-size: 1.6rem; font-weight: 800; font-family: var(--font-display); line-height: 1; }
.ecv2-date-badge .mon { font-size: .64rem; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; opacity: .9; }

.ecv2-body {
  padding: 32px 36px;
  display: flex; flex-direction: column; justify-content: center; position: relative;
}
.ecv2-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
.ecv2-pill {
  padding: 4px 12px; border-radius: 99px; font-size: .72rem; font-weight: 700;
  letter-spacing: .03em;
}
.ecv2-pill-type { background: #ede9fe; color: #6366f1; }
.ecv2-pill-reg  { background: #dcfce7; color: #16a34a; }
.ecv2-pill-soon { background: #fef2f2; color: #dc2626; animation: pulse-pill 2s ease infinite; }
@keyframes pulse-pill { 0%,100%{opacity:1}50%{opacity:.65} }
.ecv2-pill-month { background: #fff7ed; color: #ea580c; }

.ecv2-body h3 {
  font-family: var(--font-display); font-size: 1.35rem; font-weight: 800;
  color: #1e293b; margin: 0 0 10px; letter-spacing: -.025em;
}
.ecv2-body p { font-size: .9rem; color: #64748b; line-height: 1.7; margin: 0 0 18px; }
.ecv2-meta { display: flex; flex-wrap: wrap; gap: 18px; margin-bottom: 24px; }
.ecv2-meta span {
  display: flex; align-items: center; gap: 6px;
  font-size: .82rem; color: #475569;
}
.ecv2-meta i { color: #6366f1; }
.ecv2-meta span.attendees i { color: #10b981; }
.ecv2-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.ecv2-reg-btn {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 22px; background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: #fff; border-radius: 10px; font-weight: 700; font-size: .86rem;
  text-decoration: none; transition: all .22s ease;
  box-shadow: 0 4px 14px rgba(99,102,241,.3);
}
.ecv2-reg-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,.4); color: #fff; }
.ecv2-detail-btn {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 22px; border: 1.5px solid #e2e8f0;
  color: #475569; border-radius: 10px; font-weight: 600; font-size: .86rem;
  cursor: pointer; background: #fff; transition: all .22s ease; font-family: var(--font);
}
.ecv2-detail-btn:hover { border-color: #6366f1; color: #6366f1; }

.ecv2-pill-past { background: #f1f5f9; color: #475569; }
.event-card-v2.past { border-color: #e2e8f0; box-shadow: 0 2px 10px rgba(0,0,0,.04); }
.event-card-v2.past:hover { box-shadow: 0 16px 48px rgba(0,0,0,.08); }
.ecv2-actions.past .ecv2-reg-btn { display: none; }
.ecv2-actions.past .ecv2-detail-btn { border-color: #e2e8f0; color: #475569; background: #fff; }

/* ── Past Events Grid (like gallery/project cards) ── */
.past-events-grid {
  display: grid; grid-template-columns: 1fr; gap: 24px;
}

/* ── Event Detail Modal ── */
.event-modal-overlay {
  position: fixed; inset: 0; z-index: 8888;
  background: rgba(15,23,42,.65); backdrop-filter: blur(8px);
  display: flex; align-items: center; justify-content: center; padding: 20px;
  opacity: 0; visibility: hidden; transition: all .3s ease;
}
.event-modal-overlay.open { opacity: 1; visibility: visible; }
.event-modal {
  background: #fff; border-radius: 24px; max-width: 680px; width: 100%;
  max-height: 90vh; overflow-y: auto;
  box-shadow: 0 40px 100px rgba(0,0,0,.25);
  transform: scale(.92) translateY(20px); transition: transform .3s ease;
  position: relative;
}
.event-modal-overlay.open .event-modal { transform: scale(1) translateY(0); }
.em-img {
  width: 100%; height: 260px; object-fit: cover;
  border-radius: 24px 24px 0 0;
}
.em-no-img {
  height: 180px; background: linear-gradient(135deg, #ede9fe, #dbeafe);
  display: flex; align-items: center; justify-content: center;
  font-size: 3.5rem; color: #a5b4fc; border-radius: 24px 24px 0 0;
}
.em-close {
  position: absolute; top: 16px; right: 16px;
  width: 40px; height: 40px; border-radius: 50%; border: none;
  background: rgba(255,255,255,.9); backdrop-filter: blur(8px);
  cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center;
  color: #1e293b; box-shadow: 0 4px 16px rgba(0,0,0,.15); transition: background .2s;
}
.em-close:hover { background: #fef2f2; color: #dc2626; }
.em-body { padding: 32px 36px; }
.em-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
.em-body h2 { font-family: var(--font-display); font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 0 0 12px; }
.em-body .em-desc { font-size: .9rem; color: #64748b; line-height: 1.75; margin-bottom: 24px; }
.em-info-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 28px;
}
.em-info-item {
  display: flex; align-items: flex-start; gap: 12px;
  background: #f8faff; border-radius: 12px; padding: 14px 16px;
  border: 1px solid #e2e8f0;
}
.em-info-icon {
  width: 36px; height: 36px; border-radius: 10px;
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: .8rem; flex-shrink: 0;
}
.em-info-icon.green { background: linear-gradient(135deg, #10b981, #06b6d4); }
.em-info-item label { font-size: .7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .05em; display: block; margin-bottom: 2px; }
.em-info-item span { font-size: .88rem; font-weight: 600; color: #1e293b; }
.em-actions { display: flex; gap: 12px; flex-wrap: wrap; }
.em-reg-btn {
  flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  padding: 14px 24px; background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: #fff; border-radius: 12px; font-weight: 700; font-size: .9rem;
  text-decoration: none; transition: all .22s ease;
  box-shadow: 0 4px 16px rgba(99,102,241,.35);
}
.em-reg-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,.45); color: #fff; }
.em-share-btn {
  padding: 14px 20px; border: 1.5px solid #e2e8f0; border-radius: 12px;
  font-weight: 600; font-size: .88rem; cursor: pointer; background: #fff;
  color: #475569; transition: all .2s; font-family: var(--font);
  display: flex; align-items: center; gap: 7px;
}
.em-share-btn:hover { border-color: #6366f1; color: #6366f1; }

/* Empty state */
.ev-empty {
  text-align: center; padding: 80px 20px;
  background: #f8faff; border-radius: 20px; border: 1.5px dashed #e2e8f0;
}
.ev-empty-icon {
  width: 80px; height: 80px; background: #ede9fe; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 20px; font-size: 2rem; color: #6366f1;
}
.ev-empty h3 { font-family: var(--font-display); color: #1e293b; margin-bottom: 8px; }
.ev-empty p { color: #64748b; }

/* Tab panels */
.events-panel { display: none; }
.events-panel.active { display: block; }

/* Responsive */
@media(max-width:900px){
  .event-card-v2 { grid-template-columns: 1fr; }
  .ecv2-img, .ecv2-no-img { height: 220px; }
  .past-events-grid { grid-template-columns: 1fr; }
  .em-info-grid { grid-template-columns: 1fr; }
}
@media(max-width:560px){
  .past-events-grid { grid-template-columns: 1fr; }
  .ecv2-body { padding: 20px; }
  .em-body { padding: 22px 20px; }
  .etab-btn { padding: 10px 18px; font-size: .82rem; }
}
</style>

<!-- Hero -->
<section class="page-hero" style="padding:70px 0 50px;">
  <div class="eh-grid-lines"></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="breadcrumb"><a href="index.php">Home</a> <i class="fas fa-chevron-right" style="font-size:.6rem;"></i> Events</div>
    <h1 style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.2rem);font-weight:800;margin-bottom:12px;color:#FFFFFF;">
      Events &amp; <span style="color:#fff;">Workshops</span>
    </h1>
    <p style="color:rgba(255,255,255,.9);max-width:540px;font-size:.95rem;">Join AI-Solutions at our upcoming events to see our technology in action and connect with industry leaders.</p>
    <div style="display:flex;gap:20px;margin-top:24px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #e2e8f0;padding:8px 16px;border-radius:10px;font-size:.84rem;color:#475569;box-shadow:0 2px 8px rgba(0,0,0,.05);">
        <i class="fas fa-calendar-check" style="color:#6366f1;"></i> <strong style="color:#1e293b;"><?php echo count($upcoming); ?></strong> Upcoming Events
      </div>
      <div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #e2e8f0;padding:8px 16px;border-radius:10px;font-size:.84rem;color:#475569;box-shadow:0 2px 8px rgba(0,0,0,.05);">
        <i class="fas fa-clock-rotate-left" style="color:#10b981;"></i> <strong style="color:#1e293b;"><?php echo count($past); ?></strong> Past Events
      </div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">

    <!-- Tab Bar -->
    <div class="events-tab-bar">
      <div class="events-tab-inner">
        <button class="etab-btn active" onclick="switchTab('upcoming',this)">
          <i class="fas fa-calendar-check"></i> Upcoming Events
          <span class="etab-count"><?php echo count($upcoming); ?></span>
        </button>
        <button class="etab-btn" onclick="switchTab('past',this)">
          <i class="fas fa-clock-rotate-left"></i> Past Events
          <span class="etab-count"><?php echo count($past); ?></span>
        </button>
      </div>
    </div>

    <!-- UPCOMING PANEL -->
    <div id="panel-upcoming" class="events-panel active">
      <?php if(empty($upcoming)): ?>
      <div class="ev-empty anim">
        <div class="ev-empty-icon"><i class="fas fa-calendar"></i></div>
        <h3>No upcoming events right now</h3>
        <p><a href="contact.php" style="color:#6366f1;">Contact us</a> to be notified about future events.</p>
      </div>
      <?php else: ?>
      <?php foreach($upcoming as $idx=>$ev):
        $daysLeft = ceil((strtotime($ev['event_date'])-time())/86400);
        $hasImg = !empty($ev['image_path']) && file_exists(__DIR__.'/'.$ev['image_path']);
        $evJson = htmlspecialchars(json_encode($ev), ENT_QUOTES);
      ?>
      <div class="event-card-v2 anim" onclick="openEventModal(<?php echo $idx; ?>,'upcoming')">
        <div class="ecv2-img">
          <?php if($hasImg): ?>
          <img src="<?php echo htmlspecialchars($ev['image_path']); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?>">
          <?php else: ?>
          <div class="ecv2-no-img">
            <i class="fas fa-calendar-star" style="font-size:3rem;color:#a5b4fc;"></i>
          </div>
          <?php endif; ?>
          <div class="ecv2-date-badge">
            <div class="day"><?php echo date('d',strtotime($ev['event_date'])); ?></div>
            <div class="mon"><?php echo date('M Y',strtotime($ev['event_date'])); ?></div>
          </div>
        </div>
        <div class="ecv2-body">
          <div class="ecv2-pills">
            <?php if(!empty($ev['event_type'])): ?>
            <span class="ecv2-pill ecv2-pill-type"><?php echo htmlspecialchars($ev['event_type']); ?></span>
            <?php else: ?>
            <span class="ecv2-pill ecv2-pill-type">Conference</span>
            <?php endif; ?>
            <?php if($daysLeft<=14): ?>
            <span class="ecv2-pill ecv2-pill-soon"><i class="fas fa-fire"></i> <?php echo $daysLeft; ?> days away</span>
            <?php elseif($daysLeft<=30): ?>
            <span class="ecv2-pill ecv2-pill-month"><i class="fas fa-calendar"></i> This month</span>
            <?php else: ?>
            <span class="ecv2-pill ecv2-pill-reg"><i class="fas fa-circle-check"></i> Registration Open</span>
            <?php endif; ?>
          </div>
          <h3><?php echo htmlspecialchars($ev['title']); ?></h3>
          <p><?php echo htmlspecialchars(mb_substr($ev['description'],0,140)).(strlen($ev['description'])>140?'…':''); ?></p>
          <div class="ecv2-meta">
            <span><i class="fas fa-calendar"></i><?php echo date('F j, Y',strtotime($ev['event_date'])); ?></span>
            <?php if($ev['event_time']): ?><span><i class="fas fa-clock"></i><?php echo date('g:i A',strtotime($ev['event_time'])); ?></span><?php endif; ?>
            <?php if($ev['location']): ?><span><i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($ev['location']); ?></span><?php endif; ?>
            <?php if(!empty($ev['max_attendees'])): ?><span class="attendees"><i class="fas fa-users"></i><?php echo $ev['max_attendees']; ?> attendees</span><?php endif; ?>
          </div>
          <div class="ecv2-actions">
            <a href="contact.php" class="ecv2-reg-btn" onclick="event.stopPropagation()"><i class="fas fa-ticket"></i> Register Now <i class="fas fa-arrow-right" style="font-size:.7rem;"></i></a>
            <button class="ecv2-detail-btn"><i class="fas fa-info-circle"></i> View Details</button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- PAST PANEL -->
    <div id="panel-past" class="events-panel">
      <?php if(empty($past)): ?>
      <div class="ev-empty anim">
        <div class="ev-empty-icon"><i class="fas fa-clock-rotate-left"></i></div>
        <h3>No past events to show</h3>
        <p>Check back after our upcoming events!</p>
      </div>
      <?php else: ?>
      <div class="past-events-grid">
        <?php foreach($past as $idx=>$ev):
          $hasImg = !empty($ev['image_path']) && file_exists(__DIR__.'/'.$ev['image_path']);
        ?>
        <div class="event-card-v2 past anim" onclick="openEventModal(<?php echo $idx; ?>,'past')">
          <div class="ecv2-img">
            <?php if($hasImg): ?>
            <img src="<?php echo htmlspecialchars($ev['image_path']); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?>">
            <?php else: ?>
            <div class="ecv2-no-img">
              <i class="fas fa-calendar-star" style="font-size:3rem;color:#a5b4fc;"></i>
            </div>
            <?php endif; ?>
            <div class="ecv2-date-badge">
              <div class="day"><?php echo date('d',strtotime($ev['event_date'])); ?></div>
              <div class="mon"><?php echo date('M Y',strtotime($ev['event_date'])); ?></div>
            </div>
          </div>
          <div class="ecv2-body">
            <div class="ecv2-pills">
              <?php if(!empty($ev['event_type'])): ?>
              <span class="ecv2-pill ecv2-pill-type"><?php echo htmlspecialchars($ev['event_type']); ?></span>
              <?php endif; ?>
              <span class="ecv2-pill ecv2-pill-past"><i class="fas fa-clock-rotate-left"></i> Past Event</span>
            </div>
            <h3><?php echo htmlspecialchars($ev['title']); ?></h3>
            <p><?php echo htmlspecialchars(mb_substr($ev['description'],0,120)).(strlen($ev['description'])>120?'…':''); ?></p>
            <div class="ecv2-meta">
              <span><i class="fas fa-calendar"></i><?php echo date('F j, Y',strtotime($ev['event_date'])); ?></span>
              <?php if($ev['event_time']): ?><span><i class="fas fa-clock"></i><?php echo date('g:i A',strtotime($ev['event_time'])); ?></span><?php endif; ?>
              <?php if($ev['location']): ?><span><i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($ev['location']); ?></span><?php endif; ?>
              <?php if(!empty($ev['max_attendees'])): ?><span class="attendees"><i class="fas fa-users"></i><?php echo $ev['max_attendees']; ?> attendees</span><?php endif; ?>
            </div>
            <div class="ecv2-actions past">
              <button class="ecv2-detail-btn"><i class="fas fa-info-circle"></i> Event Summary</button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- Event Detail Modal -->
<div class="event-modal-overlay" id="eventModal" onclick="closeEventModal(event)">
  <div class="event-modal" id="eventModalBox">
    <button class="em-close" onclick="closeEventModal()"><i class="fas fa-xmark"></i></button>
    <div id="emImgWrap"></div>
    <div class="em-body">
      <div class="em-pills" id="emPills"></div>
      <h2 id="emTitle"></h2>
      <p class="em-desc" id="emDesc"></p>
      <div class="em-info-grid" id="emInfoGrid"></div>
      <div class="em-actions">
        <a href="contact.php" class="em-reg-btn" id="emRegBtn"><i class="fas fa-ticket"></i> Register Now <i class="fas fa-arrow-right" style="font-size:.72rem;"></i></a>
        <button class="em-share-btn" onclick="shareEvent()"><i class="fas fa-share-nodes"></i> Share</button>
      </div>
    </div>
  </div>
</div>

<section class="cta-strip">
  <div class="container">
    <h2>Can't Make It to an Event?</h2>
    <p>Schedule a private demo at a time that suits you — personalised and completely free.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn btn-light btn-lg"><i class="fas fa-calendar-check"></i> Book Private Demo</a>
    </div>
  </div>
</section>

<script>
const upcomingEvents = <?php echo json_encode($upcoming); ?>;
const pastEvents     = <?php echo json_encode($past); ?>;

function switchTab(tab, btn) {
  document.querySelectorAll('.etab-btn').forEach(b=>b.classList.remove('active'));
  document.querySelectorAll('.events-panel').forEach(p=>p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('panel-'+tab).classList.add('active');
}

function openEventModal(idx, type) {
  const ev = type==='upcoming' ? upcomingEvents[idx] : pastEvents[idx];
  if(!ev) return;

  const hasImg = ev.image_path && ev.image_path.length > 0;
  const imgWrap = document.getElementById('emImgWrap');
  if(hasImg) {
    imgWrap.innerHTML = `<img class="em-img" src="${ev.image_path}" alt="${ev.title}">`;
  } else {
    imgWrap.innerHTML = `<div class="em-no-img"><i class="fas fa-calendar-star"></i></div>`;
  }

  document.getElementById('emTitle').textContent = ev.title || '';
  document.getElementById('emDesc').textContent = ev.description || '';

  // Pills
  const pillsEl = document.getElementById('emPills');
  let pills = '';
  if(ev.event_type) pills += `<span class="ecv2-pill ecv2-pill-type">${ev.event_type}</span>`;
  if(type==='upcoming') pills += `<span class="ecv2-pill ecv2-pill-reg"><i class="fas fa-circle-check"></i> Registration Open</span>`;
  else pills += `<span class="ecv2-pill" style="background:#f1f5f9;color:#64748b;">Past Event</span>`;
  pillsEl.innerHTML = pills;

  // Info grid
  const grid = document.getElementById('emInfoGrid');
  let info = '';
  if(ev.event_date) info += `<div class="em-info-item"><div class="em-info-icon"><i class="fas fa-calendar"></i></div><div><label>Date</label><span>${new Date(ev.event_date).toLocaleDateString('en-GB',{weekday:'long',year:'numeric',month:'long',day:'numeric'})}</span></div></div>`;
  if(ev.event_time) info += `<div class="em-info-item"><div class="em-info-icon"><i class="fas fa-clock"></i></div><div><label>Time</label><span>${ev.event_time}</span></div></div>`;
  if(ev.location)   info += `<div class="em-info-item"><div class="em-info-icon green"><i class="fas fa-map-marker-alt"></i></div><div><label>Location</label><span>${ev.location}</span></div></div>`;
  if(ev.max_attendees) info += `<div class="em-info-item"><div class="em-info-icon green"><i class="fas fa-users"></i></div><div><label>Capacity</label><span>${ev.max_attendees} attendees</span></div></div>`;
  grid.innerHTML = info;

  const regBtn = document.getElementById('emRegBtn');
  if(type==='past') { regBtn.style.display='none'; } else { regBtn.style.display='inline-flex'; }

  document.getElementById('eventModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeEventModal(e) {
  if(e && e.target !== document.getElementById('eventModal') && !e.currentTarget.classList?.contains('event-modal-overlay')) return;
  if(e && e.type==='click' && e.target.closest('.event-modal') && e.target !== e.currentTarget) return;
  document.getElementById('eventModal').classList.remove('open');
  document.body.style.overflow = '';
}
// Close when clicking overlay background
document.getElementById('eventModal').addEventListener('click',function(e){
  if(e.target===this) { this.classList.remove('open'); document.body.style.overflow=''; }
});
document.addEventListener('keydown',e=>{ if(e.key==='Escape'){ document.getElementById('eventModal').classList.remove('open'); document.body.style.overflow=''; }});

function shareEvent() {
  if(navigator.share) {
    navigator.share({ title: document.getElementById('emTitle').textContent, url: window.location.href });
  } else {
    navigator.clipboard.writeText(window.location.href);
    alert('Link copied to clipboard!');
  }
}
</script>

<?php include 'includes/footer.php'; ?>
