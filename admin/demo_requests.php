<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();

// Ensure table exists
$db->query("CREATE TABLE IF NOT EXISTS demo_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  company VARCHAR(150),
  job_title VARCHAR(150),
  preferred_date DATE,
  preferred_time VARCHAR(20),
  message TEXT,
  status VARCHAR(20) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Actions
if(isset($_GET['approve']) && is_numeric($_GET['approve'])){
  $db->query("UPDATE demo_requests SET status='approved' WHERE id=".(int)$_GET['approve']);
  header('Location: demo_requests.php?msg=approved'); exit;
}
if(isset($_GET['deny']) && is_numeric($_GET['deny'])){
  $db->query("UPDATE demo_requests SET status='denied' WHERE id=".(int)$_GET['deny']);
  header('Location: demo_requests.php?msg=denied'); exit;
}
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
  $db->query("DELETE FROM demo_requests WHERE id=".(int)$_GET['delete']);
  header('Location: demo_requests.php?msg=deleted'); exit;
}

$status_filter = $_GET['status']??'';
$where = $status_filter && in_array($status_filter,['pending','approved','denied']) ? "WHERE status='$status_filter'" : '';
$rows = $db->query("SELECT * FROM demo_requests $where ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$total   = $db->query("SELECT COUNT(*) as c FROM demo_requests")->fetch_assoc()['c'];
$pending = $db->query("SELECT COUNT(*) as c FROM demo_requests WHERE status='pending'")->fetch_assoc()['c'];
$approved= $db->query("SELECT COUNT(*) as c FROM demo_requests WHERE status='approved'")->fetch_assoc()['c'];
$denied  = $db->query("SELECT COUNT(*) as c FROM demo_requests WHERE status='denied'")->fetch_assoc()['c'];

$page_title="Demo Requests"; include 'includes/header.php';
?>

<?php $msgs=['approved'=>['success','check-circle','Demo request approved.'],'denied'=>['warning','times-circle','Demo request denied.'],'deleted'=>['error','trash','Request deleted.']];
if(isset($_GET['msg'])&&isset($msgs[$_GET['msg']])): $m=$msgs[$_GET['msg']]; ?>
<div class="alert alert-<?php echo $m[0]; ?>"><i class="fas fa-<?php echo $m[1]; ?>"></i> <?php echo $m[2]; ?></div>
<?php endif; ?>

<div class="page-hd">
  <div>
    <h1><i class="fas fa-calendar-check" style="color:var(--mint-dim);margin-right:8px;"></i>Demo Requests</h1>
    <p>Review and manage schedule-a-demo requests submitted by visitors.</p>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <?php $sums=[
    ['Total Requests',$total,'fas fa-calendar','c-cyan','ico-cyan'],
    ['Pending',$pending,'fas fa-clock','c-amber','ico-amber'],
    ['Approved',$approved,'fas fa-check-circle','c-green','ico-green'],
    ['Denied',$denied,'fas fa-times-circle','c-purple','ico-purple'],
  ]; foreach($sums as $s): ?>
  <div class="stat-card <?php echo $s[3]; ?>">
    <div class="stat-ico <?php echo $s[4]; ?>"><i class="<?php echo $s[2]; ?>"></i></div>
    <div><div class="stat-num"><?php echo $s[1]; ?></div><div class="stat-lbl"><?php echo $s[0]; ?></div></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Filter tabs -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
  <?php $tabs=[['','All',$total],['pending','Pending',$pending],['approved','Approved',$approved],['denied','Denied',$denied]];
  foreach($tabs as $t): $active=($status_filter===$t[0]); ?>
  <a href="?status=<?php echo $t[0]; ?>" style="padding:6px 16px;border-radius:20px;font-size:.8rem;font-weight:600;text-decoration:none;border:1px solid;<?php echo $active?'background:var(--mint-dim);color:#fff;border-color:var(--mint-dim);':'background:transparent;color:var(--ink-3);border-color:var(--border);'; ?>">
    <?php echo $t[1]; ?> <span style="<?php echo $active?'background:rgba(255,255,255,.2);':'background:var(--bg-alt);'; ?>padding:1px 7px;border-radius:10px;font-size:.75rem;margin-left:4px;"><?php echo $t[2]; ?></span>
  </a>
  <?php endforeach; ?>
</div>

<?php if(empty($rows)): ?>
<div style="text-align:center;padding:60px 0;color:var(--ink-4);">
  <i class="fas fa-calendar-xmark" style="font-size:2.5rem;margin-bottom:12px;display:block;"></i>
  No demo requests found.
</div>
<?php else: ?>
<div class="table-wrap">
  <table>
    <thead><tr>
      <th>#</th><th>Name</th><th>Email</th><th>Company</th>
      <th>Preferred Date/Time</th><th>Message</th><th>Status</th><th>Received</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach($rows as $r):
      $sc = ['pending'=>'c-amber','approved'=>'c-green','denied'=>'c-purple'][$r['status']]??'c-amber';
    ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td>
        <div style="font-weight:600;color:var(--ink);"><?php echo htmlspecialchars($r['name']); ?></div>
        <?php if($r['phone']): ?><div style="font-size:.75rem;color:var(--ink-4);"><?php echo htmlspecialchars($r['phone']); ?></div><?php endif; ?>
      </td>
      <td><a href="mailto:<?php echo htmlspecialchars($r['email']); ?>" style="color:var(--mint-dim);"><?php echo htmlspecialchars($r['email']); ?></a></td>
      <td>
        <?php echo htmlspecialchars($r['company']??'—'); ?>
        <?php if($r['job_title']): ?><div style="font-size:.75rem;color:var(--ink-4);"><?php echo htmlspecialchars($r['job_title']); ?></div><?php endif; ?>
      </td>
      <td>
        <?php if($r['preferred_date'] && $r['preferred_date']!='0000-00-00'): ?>
          <div><?php echo date('d M Y', strtotime($r['preferred_date'])); ?></div>
        <?php endif; ?>
        <?php if($r['preferred_time']): ?><div style="font-size:.75rem;color:var(--ink-4);"><?php echo htmlspecialchars($r['preferred_time']); ?></div><?php endif; ?>
        <?php if(!$r['preferred_date'] && !$r['preferred_time']): ?><span style="color:var(--ink-4);">Flexible</span><?php endif; ?>
      </td>
      <td style="max-width:200px;">
        <?php if($r['message']): ?>
        <div style="font-size:.8rem;color:var(--ink-3);white-space:normal;line-height:1.5;"><?php echo htmlspecialchars(mb_substr($r['message'],0,100)).(mb_strlen($r['message'])>100?'…':''); ?></div>
        <?php else: ?><span style="color:var(--ink-4);">—</span><?php endif; ?>
      </td>
      <td><span class="badge <?php echo $sc; ?>" style="text-transform:capitalize;"><?php echo htmlspecialchars($r['status']); ?></span></td>
      <td style="font-size:.78rem;color:var(--ink-4);"><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
      <td>
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
          <?php if($r['status']!=='approved'): ?>
          <a href="?approve=<?php echo $r['id']; ?>" class="btn-act green" title="Approve" onclick="return confirm('Approve this demo request?')"><i class="fas fa-check"></i> Approve</a>
          <?php endif; ?>
          <?php if($r['status']!=='denied'): ?>
          <a href="?deny=<?php echo $r['id']; ?>" class="btn-act amber" title="Deny" onclick="return confirm('Deny this demo request?')"><i class="fas fa-times"></i> Deny</a>
          <?php endif; ?>
          <a href="?delete=<?php echo $r['id']; ?>" class="btn-act red" title="Delete" onclick="return confirm('Delete permanently?')"><i class="fas fa-trash"></i></a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>


<?php



?>
<?php include 'includes/footer.php'; ?>
