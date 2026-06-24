<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();

// Filters
$filter_action = $db->real_escape_string($_GET['action'] ?? '');
$filter_user   = $db->real_escape_string($_GET['user'] ?? '');
$filter_date   = $db->real_escape_string($_GET['date'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$per  = 25;
$offset = ($page - 1) * $per;

$where = [];
if($filter_action) $where[] = "action='$filter_action'";
if($filter_user)   $where[] = "admin_username LIKE '%$filter_user%'";
if($filter_date)   $where[] = "DATE(created_at)='$filter_date'";
$whereSQL = $where ? 'WHERE '.implode(' AND ', $where) : '';

$total = $db->query("SELECT COUNT(*) as c FROM admin_activity_log $whereSQL")->fetch_assoc()['c'] ?? 0;
$logs  = $db->query("SELECT * FROM admin_activity_log $whereSQL ORDER BY created_at DESC LIMIT $per OFFSET $offset")->fetch_all(MYSQLI_ASSOC);
$pages = ceil($total / $per);

// Manual session lock request
if(isset($_GET['lock_session']) && $_GET['lock_session']==='1'){
    if(isset($_SESSION['admin_id'], $_SESSION['admin_username'])){
        $uid = (int)$_SESSION['admin_id'];
        $uname = $db->real_escape_string($_SESSION['admin_username']);
        $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '');
        $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address) VALUES ($uid,'$uname','session_locked','Admin manually locked the session','$ip')");
    }
    header('Location: logout.php'); exit;
}

// Stats
$logins_today = $db->query("SELECT COUNT(*) as c FROM admin_activity_log WHERE action='login' AND DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$failed_today = $db->query("SELECT COUNT(*) as c FROM admin_users WHERE failed_attempts>0")->fetch_assoc()['c'] ?? 0;
$failed_login_events_today = $db->query("SELECT COUNT(*) as c FROM admin_activity_log WHERE action='failed_login' AND DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$failed_attempts_total = $db->query("SELECT COUNT(*) as c FROM admin_activity_log WHERE action='failed_login'")->fetch_assoc()['c'] ?? 0;
$locked_now   = $db->query("SELECT COUNT(*) as c FROM admin_users WHERE locked_until > NOW()")->fetch_assoc()['c'] ?? 0;
$lock_events_today = $db->query("SELECT COUNT(*) as c FROM admin_activity_log WHERE action='account_locked' AND DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$locked_accounts_today = $db->query("SELECT COUNT(DISTINCT admin_id) as c FROM admin_activity_log WHERE action='account_locked' AND DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$total_events = $db->query("SELECT COUNT(*) as c FROM admin_activity_log")->fetch_assoc()['c'] ?? 0;
$actions_list = $db->query("SELECT DISTINCT action FROM admin_activity_log ORDER BY action")->fetch_all(MYSQLI_ASSOC);

$page_title = "Logs & Monitoring";
include 'includes/header.php';
?>
<style>
.log-filters{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;margin-bottom:20px;}
.log-filters .fg{display:flex;flex-direction:column;gap:4px;}
.log-filters label{font-size:.74rem;font-weight:700;color:var(--ink-3);text-transform:uppercase;letter-spacing:.06em;}
.log-filters input,.log-filters select{border:1.5px solid var(--rule);border-radius:var(--radius-md);padding:8px 12px;font-size:.84rem;color:var(--ink);background:#fff;min-width:150px;}
.log-filters input:focus,.log-filters select:focus{outline:none;border-color:var(--mint-dim);}
.action-pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;}
.pill-login{background:#DCFCE7;color:#166534;}
.pill-logout{background:#EDE9FE;color:#6D28D9;}
.pill-locked{background:#FEE2E2;color:#991B1B;}
.pill-create,.pill-add{background:#DBEAFE;color:#1E40AF;}
.pill-update,.pill-edit{background:#FEF9C3;color:#92400E;}
.pill-delete{background:#FEE2E2;color:#991B1B;}
.pill-default{background:var(--bg-alt);color:var(--ink-3);}
.ip-badge{font-size:.72rem;color:var(--ink-4);font-family:monospace;background:var(--bg-alt);padding:2px 7px;border-radius:6px;}
.monitor-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
@media(max-width:900px){.monitor-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:500px){.monitor-grid{grid-template-columns:1fr 1fr;}}
.mon-card{background:var(--card-bg);border:1.5px solid var(--rule);border-radius:var(--radius-lg);padding:18px 20px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-sm);}
.mon-ico{width:44px;height:44px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:1.05rem;flex-shrink:0;}
.mon-num{font-family:var(--font-d);font-size:1.55rem;font-weight:800;color:var(--ink);line-height:1;}
.mon-desc{font-size:.78rem;color:var(--ink-4);margin-top:6px;line-height:1.4;}
.mon-lbl{font-size:.73rem;color:var(--ink-4);margin-top:3px;font-weight:500;}
.pager{display:flex;gap:6px;align-items:center;justify-content:center;margin-top:20px;flex-wrap:wrap;}
.pager a,.pager span{padding:6px 13px;border-radius:8px;font-size:.82rem;font-weight:600;border:1.5px solid var(--rule);color:var(--ink-3);text-decoration:none;transition:all .15s;}
.pager a:hover{border-color:var(--mint-dim);color:var(--mint-dim);background:var(--mint-pale);}
.pager .active{background:var(--mint-dim);color:#fff;border-color:var(--mint-dim);}
</style>

<!-- Monitoring Stats -->
<div class="monitor-grid">
  <div class="mon-card">
    <div class="mon-ico" style="background:var(--mint-soft);color:var(--mint-dim);"><i class="fas fa-right-to-bracket"></i></div>
    <div><div class="mon-num"><?php echo $logins_today; ?></div><div class="mon-lbl">Logins Today</div></div>
  </div>
  <a class="mon-card" href="logs.php?action=account_locked" style="text-decoration:none;color:inherit;">
    <div class="mon-ico" style="background:var(--amber-pale);color:var(--amber);"><i class="fas fa-lock"></i></div>
    <div>
      <div class="mon-num"><?php echo $lock_events_today; ?></div>
      <div class="mon-lbl">Accounts Locked Today</div>
      <div class="mon-desc">Lock events recorded today: <?php echo $lock_events_today; ?></div>
      <div class="mon-desc">Distinct accounts locked: <?php echo $locked_accounts_today; ?></div>
    </div>
  </a>
  <div class="mon-card">
    <div class="mon-ico" style="background:var(--coral-pale);color:var(--coral);"><i class="fas fa-exclamation-triangle"></i></div>
    <div>
      <div class="mon-num"><?php echo $failed_login_events_today; ?></div>
      <div class="mon-lbl">Failed Login Events Today</div>
      <div class="mon-desc">Accounts with failed attempts: <?php echo $failed_today; ?></div>
    </div>
  </div>
  <div class="mon-card">
    <div class="mon-ico" style="background:var(--violet-pale);color:var(--violet);"><i class="fas fa-user-lock"></i></div>
    <div>
      <div class="mon-num"><?php echo $locked_now; ?></div>
      <div class="mon-lbl">Currently Locked</div>
      <div class="mon-desc">Active locked accounts right now.</div>
    </div>
  </div>
  <div class="mon-card">
    <div class="mon-ico" style="background:var(--violet-pale);color:var(--violet);"><i class="fas fa-list-check"></i></div>
    <div><div class="mon-num"><?php echo $total_events; ?></div><div class="mon-lbl">Total Log Entries</div></div>
  </div>
  <div class="mon-card" style="display:flex;flex-direction:column;justify-content:center;align-items:flex-start;gap:12px;">
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="mon-ico" style="background:#FEE2E2;color:#991B1B;"><i class="fas fa-lock"></i></div>
      <div>
        <div class="mon-num" style="font-size:1.2rem;">Lock Session</div>
        <div class="mon-lbl">Manual admin lock</div>
      </div>
    </div>
    <a href="logs.php?lock_session=1" class="btn btn-danger btn-sm" style="padding:8px 14px;">Lock Session</a>
  </div>
</div>

<!-- Locked Accounts Alert -->
<?php
$locked_users = $db->query("SELECT username,failed_attempts,locked_until FROM admin_users WHERE locked_until > NOW()")->fetch_all(MYSQLI_ASSOC);
if($locked_users):
?>
<div style="background:#FEF2F2;border:1.5px solid rgba(239,68,68,.25);border-radius:var(--radius-lg);padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
  <i class="fas fa-lock" style="color:var(--coral);font-size:1.1rem;flex-shrink:0;"></i>
  <div style="flex:1;min-width:220px;">
    <strong style="color:#991b1b;font-size:.88rem;">Locked Accounts:</strong>
    <?php foreach($locked_users as $lu): ?>
    <span style="margin-left:10px;background:#FEE2E2;color:#991b1b;padding:2px 10px;border-radius:999px;font-size:.78rem;font-weight:700;display:inline-flex;align-items:center;margin-top:6px;">
      <?php echo htmlspecialchars($lu['username']); ?> &mdash; until <?php echo date('H:i',strtotime($lu['locked_until'])); ?>
    </span>
    <?php endforeach; ?>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
    <a href="users.php" class="btn btn-outline btn-sm" style="flex-shrink:0;">Manage</a>
    <a href="logs.php?lock_session=1" class="btn btn-danger btn-sm" style="flex-shrink:0;">Lock Session</a>
  </div>
</div>
<?php endif; ?>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-head"><h3><i class="fas fa-filter"></i> Filters</h3></div>
  <div class="card-body">
    <form method="GET" class="log-filters">
      <div class="fg">
        <label>Action</label>
        <select name="action">
          <option value="">All Actions</option>
          <?php foreach($actions_list as $a): ?>
          <option value="<?php echo htmlspecialchars($a['action']); ?>" <?php echo $filter_action===$a['action']?'selected':''; ?>>
            <?php echo ucfirst(str_replace('_',' ',$a['action'])); ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg">
        <label>Username</label>
        <input type="text" name="user" placeholder="Search user..." value="<?php echo htmlspecialchars($filter_user); ?>">
      </div>
      <div class="fg">
        <label>Date</label>
        <input type="date" name="date" value="<?php echo htmlspecialchars($filter_date); ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm" style="align-self:flex-end;"><i class="fas fa-search"></i> Filter</button>
      <a href="logs.php" class="btn btn-ghost btn-sm" style="align-self:flex-end;"><i class="fas fa-xmark"></i> Clear</a>
    </form>
  </div>
</div>

<!-- Log Table -->
<div class="card">
  <div class="card-head">
    <h3><i class="fas fa-scroll"></i> Activity Log <span class="badge badge-info" style="margin-left:6px;"><?php echo $total; ?> entries</span></h3>
  </div>
  <?php if(empty($logs)): ?>
  <div class="empty-state"><i class="fas fa-scroll"></i><p>No log entries found.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Time</th><th>User</th><th>Action</th><th>Details</th><th>IP Address</th></tr>
      </thead>
      <tbody>
      <?php foreach($logs as $log):
        $action = $log['action'];
        $pill = 'pill-default';
        if($action==='login') $pill='pill-login';
        elseif($action==='logout') $pill='pill-logout';
        elseif($action==='account_locked') $pill='pill-locked';
        elseif(strpos($action,'delete')!==false) $pill='pill-delete';
        elseif(strpos($action,'update')!==false||strpos($action,'edit')!==false) $pill='pill-update';
        elseif(strpos($action,'create')!==false||strpos($action,'add')!==false||strpos($action,'insert')!==false) $pill='pill-create';
      ?>
      <tr>
        <td style="color:var(--ink-4);font-size:.74rem;"><?php echo $log['id']; ?></td>
        <td style="white-space:nowrap;font-size:.78rem;color:var(--ink-3);"><?php echo date('d M Y H:i:s',strtotime($log['created_at'])); ?></td>
        <td><strong style="font-size:.84rem;"><?php echo htmlspecialchars($log['admin_username']??'—'); ?></strong></td>
        <td><span class="action-pill <?php echo $pill; ?>"><?php echo htmlspecialchars(str_replace('_',' ',$action)); ?></span></td>
        <td style="font-size:.82rem;color:var(--ink-3);max-width:300px;"><?php echo htmlspecialchars($log['details']??'—'); ?></td>
        <td><span class="ip-badge"><?php echo htmlspecialchars($log['ip_address']??'—'); ?></span></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if($pages > 1): ?>
  <div class="pager">
    <?php if($page>1): ?><a href="?p=<?php echo $page-1; ?>&action=<?php echo urlencode($filter_action); ?>&user=<?php echo urlencode($filter_user); ?>&date=<?php echo urlencode($filter_date); ?>"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
    <?php for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++): ?>
    <<?php echo $i===$page?'span class="active"':'a href="?p='.$i.'&action='.urlencode($filter_action).'&user='.urlencode($filter_user).'&date='.urlencode($filter_date).'"'; ?>><?php echo $i; ?></<?php echo $i===$page?'span':'a'; ?>>
    <?php endfor; ?>
    <?php if($page<$pages): ?><a href="?p=<?php echo $page+1; ?>&action=<?php echo urlencode($filter_action); ?>&user=<?php echo urlencode($filter_user); ?>&date=<?php echo urlencode($filter_date); ?>"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
