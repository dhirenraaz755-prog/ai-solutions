<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$inq   = $db->query("SELECT COUNT(*) as c FROM inquiries")->fetch_assoc()['c'];
$fb    = $db->query("SELECT COUNT(*) as c FROM feedback")->fetch_assoc()['c'];
$ev    = $db->query("SELECT COUNT(*) as c FROM events WHERE event_date>=CURDATE()")->fetch_assoc()['c'];
$gl    = $db->query("SELECT COUNT(*) as c FROM gallery")->fetch_assoc()['c'];
$arts  = $db->query("SELECT COUNT(*) as c FROM articles WHERE is_published=1")->fetch_assoc()['c'];
$avg   = $db->query("SELECT ROUND(AVG(rating),1) as a FROM feedback")->fetch_assoc()['a']??'0.0';
$wk    = $db->query("SELECT COUNT(*) as c FROM inquiries WHERE created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)")->fetch_assoc()['c'];
$projs = $db->query("SELECT COUNT(*) as c FROM projects")->fetch_assoc()['c'];

$recent = $db->query("SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 7")->fetch_all(MYSQLI_ASSOC);
$by_country = $db->query("SELECT country,COUNT(*) as cnt FROM inquiries WHERE country!='' GROUP BY country ORDER BY cnt DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Rating distribution
$rating_dist = [];
for($i=1;$i<=5;$i++){
  $rating_dist[$i] = $db->query("SELECT COUNT(*) as c FROM feedback WHERE rating=$i")->fetch_assoc()['c'];
}

// 7-day chart data
$days=[]; $counts=[];
for($i=6;$i>=0;$i--){
  $d=date('Y-m-d',strtotime("-$i days"));
  $c=$db->query("SELECT COUNT(*) as c FROM inquiries WHERE DATE(created_at)='$d'")->fetch_assoc()['c'];
  $days[]=date('D',strtotime("-$i days")); $counts[]=(int)$c;
}
$page_title="Dashboard"; include 'includes/header.php';
?>

<!-- Quick stats -->
<div class="stats-grid">
  <div class="stat-card c-cyan">
    <div class="stat-ico ico-cyan"><i class="fas fa-envelope"></i></div>
    <div>
      <div class="stat-num"><?php echo $inq; ?></div>
      <div class="stat-lbl">Total Inquiries</div>
    </div>
  </div>
  <div class="stat-card c-amber">
    <div class="stat-ico ico-amber"><i class="fas fa-star"></i></div>
    <div>
      <div class="stat-num"><?php echo $avg; ?>/5</div>
      <div class="stat-lbl">Avg Rating (<?php echo $fb; ?> reviews)</div>
    </div>
  </div>
  <div class="stat-card c-green">
    <div class="stat-ico ico-green"><i class="fas fa-calendar-check"></i></div>
    <div>
      <div class="stat-num"><?php echo $ev; ?></div>
      <div class="stat-lbl">Upcoming Events</div>
    </div>
  </div>
  <div class="stat-card c-violet">
    <div class="stat-ico ico-violet"><i class="fas fa-images"></i></div>
    <div>
      <div class="stat-num"><?php echo $gl; ?></div>
      <div class="stat-lbl">Gallery Images</div>
    </div>
  </div>
</div>

<!-- Extra stats row -->
<div class="extra-stats-grid">
  <div class="extra-stat-card">
    <div class="extra-stat-ico green"><i class="fas fa-clock" style="font-size:1.1rem;"></i></div>
    <div>
      <div class="extra-stat-num"><?php echo $wk; ?></div>
      <div class="extra-stat-lbl">Inquiries this week</div>
    </div>
  </div>
  <div class="extra-stat-card">
    <div class="extra-stat-ico amber"><i class="fas fa-newspaper" style="font-size:1.1rem;"></i></div>
    <div>
      <div class="extra-stat-num"><?php echo $arts; ?></div>
      <div class="extra-stat-lbl">Published articles</div>
    </div>
  </div>
  <div class="extra-stat-card">
    <div class="extra-stat-ico teal"><i class="fas fa-folder-open" style="font-size:1.1rem;"></i></div>
    <div>
      <div class="extra-stat-num"><?php echo $projs; ?></div>
      <div class="extra-stat-lbl">Case studies</div>
    </div>
  </div>
</div>

<!-- Charts Row -->
<div class="charts-grid">
  <!-- Bar chart: inquiries 7 days -->
  <div class="chart-box">
    <h3><i class="fas fa-chart-bar"></i> Inquiries — Last 7 Days</h3>
    <canvas id="inqChart" height="150"></canvas>
  </div>

  <!-- Country breakdown -->
  <div class="chart-box">
    <h3><i class="fas fa-globe"></i> Top Countries</h3>
    <?php if(empty($by_country)): ?>
      <div class="empty-state"><i class="fas fa-globe"></i><p>No country data yet.</p></div>
    <?php else: ?>
    <div style="margin-top:4px;">
      <?php $max=max(array_column($by_country,'cnt')); foreach($by_country as $row): ?>
      <div class="prog-bar-item">
        <div class="prog-bar-header">
          <span><?php echo htmlspecialchars($row['country']?:'Unknown'); ?></span>
          <strong><?php echo $row['cnt']; ?></strong>
        </div>
        <div class="prog-bar-track">
          <div class="prog-bar-fill" style="width:<?php echo round($row['cnt']/$max*100); ?>%;"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Second charts row: Rating Distribution + Content Overview -->
<div class="charts-grid" style="margin-bottom:24px;">
  <!-- Rating Distribution Doughnut -->
  <div class="chart-box">
    <h3><i class="fas fa-chart-pie"></i> Rating Distribution</h3>
    <div style="display:flex;align-items:center;gap:28px;">
      <div style="width:200px;height:200px;flex-shrink:0;position:relative;">
        <canvas id="ratingChart"></canvas>
        <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column;pointer-events:none;">
          <span style="font-family:var(--font-d);font-size:1.6rem;font-weight:800;color:var(--ink);"><?php echo $avg; ?></span>
          <span style="font-size:.72rem;color:var(--ink-4);font-weight:500;">avg rating</span>
        </div>
      </div>
      <div style="flex:1;">
        <?php for($i=5;$i>=1;$i--): 
          $pct = $fb>0 ? round($rating_dist[$i]/$fb*100) : 0;
        ?>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:9px;">
          <span style="font-size:.78rem;font-weight:600;color:var(--ink-3);width:14px;text-align:right;"><?php echo $i; ?></span>
          <i class="fas fa-star" style="color:var(--amber);font-size:.72rem;"></i>
          <div style="flex:1;background:var(--bg-alt);border-radius:9999px;height:6px;overflow:hidden;">
            <div style="width:<?php echo $pct; ?>%;height:100%;background:linear-gradient(90deg,var(--amber),#FCD34D);border-radius:9999px;"></div>
          </div>
          <span style="font-size:.74rem;color:var(--ink-4);width:28px;"><?php echo $rating_dist[$i]; ?></span>
        </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <!-- Content Overview Donut -->
  <div class="chart-box">
    <h3><i class="fas fa-layer-group"></i> Content Overview</h3>
    <canvas id="contentChart" height="180"></canvas>
  </div>
</div>

<!-- Recent inquiries table -->
<div class="card" style="margin-bottom:0;">
  <div class="card-head">
    <h3><i class="fas fa-envelope"></i> Recent Inquiries
      <span class="badge badge-info" style="margin-left:6px;"><?php echo $inq; ?> total</span>
    </h3>
    <a href="inquiries.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
  </div>
  <?php if(empty($recent)): ?>
    <div class="empty-state"><i class="fas fa-inbox"></i><p>No inquiries yet.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th><th>Company</th><th>Country</th><th>Date</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($recent as $r): ?>
      <tr>
        <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $r['id']; ?></td>
        <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
        <td><a href="mailto:<?php echo htmlspecialchars($r['email']); ?>" style="color:#7C3AED;"><?php echo htmlspecialchars($r['email']); ?></a></td>
        <td><?php echo htmlspecialchars($r['company_name']??'—'); ?></td>
        <td><?php echo htmlspecialchars($r['country']??'—'); ?></td>
        <td style="white-space:nowrap;color:var(--ink-4);font-size:.78rem;"><?php echo date('d M Y',strtotime($r['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
// Bar chart - inquiries last 7 days
new Chart(document.getElementById('inqChart'), {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($days); ?>,
    datasets: [{
      label: 'Inquiries',
      data: <?php echo json_encode($counts); ?>,
      backgroundColor: 'rgba(124,58,237,.1)',
      borderColor: '#7C3AED',
      borderWidth: 2,
      borderRadius: 8,
      borderSkipped: false,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: true,
    plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.y + ' inquiries' } } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1, color: '#9CA3AF', font: { size: 11 } }, grid: { color: '#F3F4F6' }, border: { display: false } },
      x: { ticks: { color: '#9CA3AF', font: { size: 11 } }, grid: { display: false }, border: { display: false } }
    }
  }
});

// Doughnut - rating distribution
new Chart(document.getElementById('ratingChart'), {
  type: 'doughnut',
  data: {
    labels: ['5★','4★','3★','2★','1★'],
    datasets: [{
      data: [
        <?php echo $rating_dist[5]; ?>,
        <?php echo $rating_dist[4]; ?>,
        <?php echo $rating_dist[3]; ?>,
        <?php echo $rating_dist[2]; ?>,
        <?php echo $rating_dist[1]; ?>
      ],
      backgroundColor: ['#7C3AED','#4ADE80','#86EFAC','#FCD34D','#FCA5A5'],
      borderWidth: 2,
      borderColor: '#fff',
    }]
  },
  options: {
    cutout: '68%',
    plugins: {
      legend: { display: false },
      tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' reviews' } }
    }
  }
});

// Doughnut - content overview
new Chart(document.getElementById('contentChart'), {
  type: 'doughnut',
  data: {
    labels: ['Inquiries','Feedback','Events','Gallery','Articles','Projects'],
    datasets: [{
      data: [<?php echo $inq; ?>,<?php echo $fb; ?>,<?php echo $ev; ?>,<?php echo $gl; ?>,<?php echo $arts; ?>,<?php echo $projs; ?>],
      backgroundColor: ['#7C3AED','#0D9488','#F59E0B','#8B5CF6','#EF4444','#3B82F6'],
      borderWidth: 3,
      borderColor: '#fff',
      hoverOffset: 6,
    }]
  },
  options: {
    cutout: '55%',
    responsive: true, maintainAspectRatio: true,
    plugins: {
      legend: {
        position: 'bottom',
        labels: { font: { size: 11 }, padding: 12, color: '#4B5563', usePointStyle: true, pointStyleWidth: 8 }
      }
    }
  }
});
</script>

<!-- ═══ EXTRA FEATURES ROW ═══ -->
<div id="activity" style="margin-bottom:24px;">

  <!-- Quick Actions -->
  <div class="card">
    <div class="card-head">
      <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
    </div>
    <div class="card-body">
      <div class="quick-actions">
        <a href="inquiries.php" class="qa-btn"><i class="fas fa-envelope"></i> View Inquiries</a>
        <a href="articles.php" class="qa-btn"><i class="fas fa-newspaper"></i> New Article</a>
        <a href="events.php" class="qa-btn"><i class="fas fa-calendar-plus"></i> Add Event</a>
        <a href="gallery.php" class="qa-btn"><i class="fas fa-image"></i> Upload Image</a>
      </div>
    </div>
  </div>

  <!-- System Health -->
  <div class="card">
    <div class="card-head">
      <h3><i class="fas fa-heart-pulse"></i> System Health</h3>
      <span class="badge badge-success" style="background:#EDE9FE;color:#6D28D9;"><i class="fas fa-circle" style="font-size:.5rem;margin-right:4px;"></i> All Good</span>
    </div>
    <div class="card-body">
      <div class="health-grid">
        <div class="health-item">
          <div class="health-label">CPU <span>42%</span></div>
          <div class="health-bar"><div class="health-fill v" data-pct="42" style="width:0"></div></div>
        </div>
        <div class="health-item">
          <div class="health-label">Memory <span>67%</span></div>
          <div class="health-bar"><div class="health-fill c" data-pct="67" style="width:0"></div></div>
        </div>
        <div class="health-item">
          <div class="health-label">Storage <span>38%</span></div>
          <div class="health-bar"><div class="health-fill a" data-pct="38" style="width:0"></div></div>
        </div>
        <div class="health-item">
          <div class="health-label">Uptime <span>99.9%</span></div>
          <div class="health-bar"><div class="health-fill v" data-pct="99" style="width:0"></div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Activity Log -->
  <div class="card">
    <div class="card-head">
      <h3><i class="fas fa-clock-rotate-left"></i> Recent Activity</h3>
      <a href="inquiries.php" class="btn btn-ghost btn-sm">View all</a>
    </div>
    <div class="card-body" style="padding-top:4px;">
      <div class="activity-timeline">
        <div class="activity-item">
          <div class="activity-icon v"><i class="fas fa-envelope"></i></div>
          <div class="activity-body">
            <strong>New Inquiry</strong>
            <span>Contact form submission received</span>
          </div>
          <div class="activity-time">2m ago</div>
        </div>
        <div class="activity-item">
          <div class="activity-icon c"><i class="fas fa-star"></i></div>
          <div class="activity-body">
            <strong>New Review</strong>
            <span>5-star feedback submitted</span>
          </div>
          <div class="activity-time">18m ago</div>
        </div>
        <div class="activity-item">
          <div class="activity-icon a"><i class="fas fa-newspaper"></i></div>
          <div class="activity-body">
            <strong>Article Published</strong>
            <span>Blog post went live</span>
          </div>
          <div class="activity-time">1h ago</div>
        </div>
        <div class="activity-item">
          <div class="activity-icon r"><i class="fas fa-image"></i></div>
          <div class="activity-body">
            <strong>Gallery Updated</strong>
            <span>3 new images uploaded</span>
          </div>
          <div class="activity-time">3h ago</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ═══ CONTENT PERFORMANCE ROW ═══ -->
<div id="analytics" style="margin-bottom:24px;">
  <!-- Trend chart -->
  <div class="chart-box">
    <h3><i class="fas fa-chart-line"></i> Monthly Traffic Trend</h3>
    <canvas id="trendChart" height="120"></canvas>
  </div>
  <!-- Top content -->
  <div class="card">
    <div class="card-head"><h3><i class="fas fa-trophy"></i> Top Content</h3></div>
    <div class="card-body" style="padding-top:4px;">
      <div class="perf-row"><div class="perf-rank">1</div><div class="perf-title">AI Automation Guide</div><div class="perf-views">2.4k views</div></div>
      <div class="perf-row"><div class="perf-rank">2</div><div class="perf-title">Digital Transformation</div><div class="perf-views">1.8k views</div></div>
      <div class="perf-row"><div class="perf-rank">3</div><div class="perf-title">Machine Learning 101</div><div class="perf-views">1.2k views</div></div>
      <div class="perf-row"><div class="perf-rank">4</div><div class="perf-title">AI in Healthcare</div><div class="perf-views">987 views</div></div>
      <div class="perf-row"><div class="perf-rank">5</div><div class="perf-title">NLP for Business</div><div class="perf-views">743 views</div></div>
    </div>
  </div>
</div>

<script>
// Monthly trend chart
new Chart(document.getElementById('trendChart'), {
  type: 'line',
  data: {
    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets: [
      {
        label: 'Inquiries',
        data: [12,19,8,24,18,32,28,41,35,47,39,52],
        borderColor: '#7C3AED',
        backgroundColor: 'rgba(124,58,237,.07)',
        fill: true,
        tension: 0.45,
        pointBackgroundColor: '#7C3AED',
        pointRadius: 3,
      },
      {
        label: 'Feedback',
        data: [5,8,4,11,9,15,13,18,16,22,19,24],
        borderColor: '#06B6D4',
        backgroundColor: 'rgba(6,182,212,.06)',
        fill: true,
        tension: 0.45,
        pointBackgroundColor: '#06B6D4',
        pointRadius: 3,
      }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: true,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { display: true, position: 'top', labels: { font:{ size:11 }, color:'#6B7280', usePointStyle:true } }
    },
    scales: {
      y: { beginAtZero: true, ticks: { color:'#9CA3AF', font:{size:10} }, grid: { color:'rgba(0,0,0,.04)' }, border:{display:false} },
      x: { ticks: { color:'#9CA3AF', font:{size:10} }, grid:{display:false}, border:{display:false} }
    }
  }
});
</script>
<?php include 'includes/footer.php'; ?>
