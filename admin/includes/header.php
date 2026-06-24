<?php $current = basename($_SERVER['PHP_SELF'],'.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo isset($page_title)?$page_title.' | Admin':'Admin'; ?> — AI-Solutions</title>
<link rel="stylesheet" href="<?php echo $admin_base??''; ?>css/admin.css">
<link rel="stylesheet" href="<?php echo $admin_base??''; ?>css/admin-overrides.css">
<link rel="stylesheet" href="<?php echo $admin_base??''; ?>css/admin-violet.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* ── GLOBAL TOAST SYSTEM ── */
.toast-wrap{position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:12px;pointer-events:none;max-width:420px;}
.toast{display:flex;align-items:flex-start;gap:14px;padding:18px 20px;border-radius:16px;
  box-shadow:0 10px 34px rgba(0,0,0,.18);backdrop-filter:blur(12px);
  animation:toastIn .35s cubic-bezier(.34,1.56,.64,1) both;pointer-events:all;}
.toast.t-success{background:rgba(240,253,244,.98);border:1.5px solid rgba(34,197,94,.3);color:#166534;}
.toast.t-error{background:rgba(254,242,242,.98);border:1.5px solid rgba(239,68,68,.3);color:#991b1b;}
.toast.t-warn{background:rgba(255,251,235,.98);border:1.5px solid rgba(245,158,11,.3);color:#92400E;}
.toast.t-info{background:rgba(238,242,255,.98);border:1.5px solid rgba(124,58,237,.3);color:#5B21B6;}
.toast-icon{font-size:1.2rem;flex-shrink:0;margin-top:2px;}
.toast-body{flex:1;font-size:.92rem;line-height:1.5;}
.toast-title{font-weight:700;margin-bottom:3px;font-size:.96rem;}
.toast-close{background:none;border:none;cursor:pointer;opacity:.55;font-size:.95rem;padding:0;margin-left:6px;flex-shrink:0;}
.toast-close:hover{opacity:1;}
@keyframes toastIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}

/* ── MOBILE OVERLAY ── */
.sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:199;backdrop-filter:blur(2px);}
@media(max-width:768px){
  .sb-overlay.show{display:block;}
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .admin-main{margin-left:0!important;}
  .sb-toggle{display:flex!important;}
  .topbar{padding:0 16px;}
  .content{padding:16px!important;}
  .stats-grid{grid-template-columns:1fr 1fr!important;}
  .extra-stats-grid{grid-template-columns:1fr 1fr!important;}
  .charts-grid{grid-template-columns:1fr!important;}
  .tb-user span{display:none;}
  .btn.btn-ghost.btn-sm:not(.keep){display:none;}
}
@media(max-width:420px){
  .stats-grid{grid-template-columns:1fr!important;}
  .extra-stats-grid{grid-template-columns:1fr!important;}
  .login-card{padding:28px 18px!important;}
}

/* ── RESPONSIVE TABLES ── */
@media(max-width:700px){
  .table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
  table{min-width:520px;}
}

/* ── FORM CARD RESPONSIVE ── */
@media(max-width:950px){
  .admin-event-grid{grid-template-columns:1fr!important;}
}

/* ── CONTENT GRID FIX (no overlap) ── */
.content>*{position:relative;z-index:1;}

/* ── FONT SIZE NORMALIZATION ── */
body{font-size:14px;line-height:1.5;}
p,td,li,span,label{font-size:.875rem;}
h1{font-size:1.5rem;}h2{font-size:1.25rem;}h3{font-size:1rem;}
.stat-num{font-size:1.6rem!important;}
.extra-stat-num{font-size:1.5rem!important;}
input,select,textarea,button{font-size:.875rem;}
.btn{font-size:.8rem!important;}
.btn-lg{font-size:.9rem!important;}
.badge{font-size:.68rem!important;}

/* ── TOPBAR USER TEXT FIX ── */
.tb-user .tb-name{color:var(--ink-3);font-size:.82rem;font-weight:500;}
.session-timer{font-size:.86rem;color:#111;background:rgba(255,255,255,.95);border:1px solid rgba(203,213,225,.85);padding:9px 14px;border-radius:999px;margin:0 10px;display:inline-flex;align-items:center;gap:6px;white-space:nowrap;}
.session-timer strong{font-weight:700;color:#111;}

/* ── PAGE HEADER STANDARD ── */
.page-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:10px;}
.page-hd h1{font-family:var(--font-d);font-size:1.35rem;font-weight:800;color:var(--ink);letter-spacing:-.02em;}
.page-hd p{font-size:.82rem;color:var(--ink-3);margin-top:2px;}

/* ── ALERT MESSAGES ── */
.alert{border-radius:12px;padding:12px 16px;font-size:.84rem;margin-bottom:16px;display:flex;align-items:center;gap:9px;border-width:1.5px;border-style:solid;}
.alert-success{background:#F0FDF4;border-color:rgba(34,197,94,.25);color:#166534;}
.alert-error{background:#FEF2F2;border-color:rgba(239,68,68,.2);color:#991b1b;}
.alert-info{background:#EEF2FF;border-color:rgba(124,58,237,.2);color:#5B21B6;}
</style>
</head>
<body>
<div class="toast-wrap" id="globalToastWrap"></div>
<div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-mark">
      <svg viewBox="0 0 18 18" fill="none">
        <circle cx="9" cy="9" r="3.5" fill="#fff"/>
        <path d="M9 2v3M9 13v3M2 9h3M13 9h3" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
      </svg>
    </div>
    <div>
      <div class="sb-logo-text">AI-Solutions</div>
      <div class="sb-logo-sub">Admin Panel</div>
    </div>
  </div>
  <nav class="sb-nav">
    <div class="sb-section">Overview</div>
    <a href="<?php echo $admin_base??''; ?>dashboard.php" class="sb-link <?php echo $current==='dashboard'?'active':''; ?>">
      <i class="fas fa-gauge-high"></i> Dashboard
    </a>
    <div class="sb-section">Content</div>
    <a href="<?php echo $admin_base??''; ?>demo_requests.php" class="sb-link <?php echo $current==='demo_requests'?'active':''; ?>">
      <i class="fas fa-calendar-check"></i> Demo Requests
      <?php if(isset($db)){$dp=$db->query("SELECT COUNT(*) as c FROM demo_requests WHERE status='pending'")->fetch_assoc()['c']??0;if($dp>0)echo '<span class="sb-badge">'.$dp.'</span>';} ?>
    </a>
    <a href="<?php echo $admin_base??''; ?>inquiries.php" class="sb-link <?php echo $current==='inquiries'?'active':''; ?>">
      <i class="fas fa-envelope"></i> Inquiries
      <?php if(isset($db)){$ui=$db->query("SELECT COUNT(*) as c FROM inquiries WHERE created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)")->fetch_assoc()['c']??0;if($ui>0)echo '<span class="sb-badge">'.$ui.'</span>';} ?>
    </a>
    <a href="<?php echo $admin_base??''; ?>feedback.php" class="sb-link <?php echo $current==='feedback'?'active':''; ?>">
      <i class="fas fa-star"></i> Feedback & Reviews
    </a>
    <a href="<?php echo $admin_base??''; ?>gallery.php" class="sb-link <?php echo $current==='gallery'?'active':''; ?>">
      <i class="fas fa-images"></i> Gallery
    </a>
    <a href="<?php echo $admin_base??''; ?>events.php" class="sb-link <?php echo $current==='events'?'active':''; ?>">
      <i class="fas fa-calendar-days"></i> Events
    </a>
    <a href="<?php echo $admin_base??''; ?>articles.php" class="sb-link <?php echo $current==='articles'?'active':''; ?>">
      <i class="fas fa-newspaper"></i> Articles / Blog
    </a>
    <a href="<?php echo $admin_base??''; ?>projects.php" class="sb-link <?php echo $current==='projects'?'active':''; ?>">
      <i class="fas fa-folder-open"></i> Projects
    </a>
    <a href="<?php echo $admin_base??''; ?>services.php" class="sb-link <?php echo $current==='services'?'active':''; ?>">
      <i class="fas fa-gear"></i> Services
    </a>
    <div class="sb-section">Analytics & Monitoring</div>
    <a href="<?php echo $admin_base??''; ?>dashboard.php#analytics" class="sb-link">
      <i class="fas fa-chart-line"></i> Analytics
    </a>
    <a href="<?php echo $admin_base??''; ?>logs.php" class="sb-link <?php echo $current==='logs'?'active':''; ?>">
      <i class="fas fa-shield-halved"></i> Logs & Monitoring
      <?php if(isset($db)){$ln=$db->query("SELECT COUNT(*) as c FROM admin_users WHERE locked_until>NOW()")->fetch_assoc()['c']??0;if($ln>0)echo '<span class="sb-badge" style="background:#EF4444;">'.$ln.'</span>';} ?>
    </a>
    <div class="sb-section">System</div>
    <a href="<?php echo $admin_base??''; ?>users.php" class="sb-link <?php echo $current==='users'?'active':''; ?>">
      <i class="fas fa-users"></i> User Management
    </a>
    <a href="../index.php" target="_blank" class="sb-link">
      <i class="fas fa-globe"></i> View Website
    </a>
  </nav>
  <div class="sb-footer">
    <a href="<?php echo $admin_base??''; ?>logout.php">
      <i class="fas fa-right-from-bracket"></i>
      Logout (<?php echo htmlspecialchars($_SESSION['admin_username']??'Admin'); ?>)
    </a>
  </div>
</aside>

<div class="admin-main">
  <header class="topbar">
    <div class="tb-left">
      <button class="sb-toggle" id="sbToggle" onclick="openSidebar()">
        <i class="fas fa-bars"></i>
      </button>
      <i class="fas fa-gauge-high" style="color:var(--mint-dim);font-size:.95rem;"></i>
      <span style="font-family:var(--font-d);font-weight:700;font-size:.95rem;"><?php echo htmlspecialchars($page_title??'Dashboard'); ?></span>
    </div>
    <div class="tb-right">
      <button class="dark-toggle" id="darkToggle" title="Toggle dark mode"><i class="fas fa-moon"></i></button>
      <a href="../index.php" target="_blank" class="btn btn-ghost btn-sm keep" style="font-size:.78rem!important;"><i class="fas fa-globe"></i> <span class="hide-xs">View Site</span></a>
      <div class="session-timer" id="sessionTimer">Auto logout in <strong id="sessionTimerValue">10:00</strong></div>
      <a href="<?php echo $admin_base??''; ?>logout.php" class="btn btn-primary btn-sm logout-btn"><i class="fas fa-right-from-bracket"></i> <span class="hide-xs">Logout</span></a>
      <div class="tb-user">
        <span class="tb-name">Hello, <?php echo htmlspecialchars($_SESSION['admin_username']??'Admin'); ?></span>
        <a href="users.php" title="Manage Users">
          <div class="tb-avatar"><?php echo strtoupper(substr($_SESSION['admin_username']??'A',0,1)); ?></div>
        </a>
      </div>
    </div>
  </header>
  <main class="content">

<script>
function openSidebar(){
  document.getElementById('sidebar').classList.add('open');
  document.getElementById('sbOverlay').classList.add('show');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sbOverlay').classList.remove('show');
}

// Global toast
function showToast(type,icon,title,msg,duration){
  var wrap=document.getElementById('globalToastWrap');
  var t=document.createElement('div');
  t.className='toast '+type;
  t.innerHTML='<i class="fas '+icon+' toast-icon"></i>'
    +'<div class="toast-body"><div class="toast-title">'+title+'</div><div>'+msg+'</div></div>'
    +'<button class="toast-close" onclick="this.parentNode.remove()"><i class="fas fa-xmark"></i></button>';
  wrap.appendChild(t);
  setTimeout(function(){if(t.parentNode){t.style.animation='toastIn .3s reverse both';setTimeout(function(){t.remove();},300);}},duration||4000);
}

// Auto-show toasts from PHP flash
<?php if(isset($_GET['msg'])): ?>
window.addEventListener('DOMContentLoaded',function(){
  var m='<?php echo addslashes($_GET['msg']); ?>';
  if(m==='deleted') showToast('t-error','fa-trash','Deleted','Record deleted successfully.',3500);
  else if(m==='updated') showToast('t-success','fa-check','Updated','Changes saved successfully.',3500);
  else if(m==='added') showToast('t-success','fa-plus','Added','New record added successfully.',3500);
  else if(m==='login_success') showToast('t-success','fa-check','Logged In','You have successfully logged in.',3500);
  else if(m==='timeout') showToast('t-warn','fa-lock','Session Expired','You were logged out after 10 minutes of inactivity.',4500);
  else showToast('t-info','fa-circle-info','Done',m,3500);
});
<?php endif; ?>

// Admin idle timeout watcher
(function(){
  var timeoutSeconds = 10 * 60;
  var timer = null;
  var countdown = timeoutSeconds;
  var display = document.getElementById('sessionTimerValue');
  function formatTime(sec){
    var m = Math.floor(sec/60), s = sec%60;
    return (m<10?'0'+m:m) + ':' + (s<10?'0'+s:s);
  }
  function updateDisplay(){ if(display) display.textContent = formatTime(countdown); }
  function resetTimer(){ countdown = timeoutSeconds; updateDisplay(); if(timer){ clearInterval(timer); }
    timer = setInterval(function(){
      countdown--;
      if(countdown <= 0){ clearInterval(timer); onIdle(); return; }
      updateDisplay();
    }, 1000);
  }
  function onIdle(){
    showToast('t-warn','fa-lock','Auto Logout','You were inactive for 10 minutes. Redirecting to login.',6000);
    setTimeout(function(){ window.location.href = 'logout.php'; }, 2000);
  }
  ['mousemove','mousedown','keydown','touchstart','scroll'].forEach(function(evt){
    window.addEventListener(evt, resetTimer, true);
  });
  updateDisplay();
  resetTimer();
})();

// Dark mode
(function(){
  var d=document.getElementById('darkToggle');
  if(localStorage.getItem('adminDark')==='1'){document.body.classList.add('dark-mode');if(d)d.innerHTML='<i class="fas fa-sun"></i>';}
  if(d)d.addEventListener('click',function(){
    document.body.classList.toggle('dark-mode');
    var on=document.body.classList.contains('dark-mode');
    localStorage.setItem('adminDark',on?'1':'0');
    d.innerHTML=on?'<i class="fas fa-sun"></i>':'<i class="fas fa-moon"></i>';
  });
})();
</script>
