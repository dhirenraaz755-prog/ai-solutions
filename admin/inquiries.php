<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();

// Handle actions
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
  $db->query("DELETE FROM inquiries WHERE id=".(int)$_GET['delete']);
  header('Location: inquiries.php?msg=deleted'); exit;
}
if(isset($_GET['accept']) && is_numeric($_GET['accept'])){
  $db->query("UPDATE inquiries SET status='accepted' WHERE id=".(int)$_GET['accept']);
  header('Location: inquiries.php?msg=accepted'); exit;
}
if(isset($_GET['reject']) && is_numeric($_GET['reject'])){
  $db->query("UPDATE inquiries SET status='rejected' WHERE id=".(int)$_GET['reject']);
  header('Location: inquiries.php?msg=rejected'); exit;
}

// Add status column if not exists
$db->query("ALTER TABLE inquiries ADD COLUMN IF NOT EXISTS status VARCHAR(20) DEFAULT 'pending'");

$search = trim($db->real_escape_string($_GET['q']??''));
$status_filter = $_GET['status']??'';
$where_parts = [];
if($search) $where_parts[] = "(name LIKE '%$search%' OR email LIKE '%$search%' OR company_name LIKE '%$search%' OR country LIKE '%$search%')";
if($status_filter && in_array($status_filter,['pending','accepted','rejected'])) $where_parts[] = "status='$status_filter'";
$where = $where_parts ? 'WHERE '.implode(' AND ',$where_parts) : '';

$per_page = 15;
$total = $db->query("SELECT COUNT(*) as c FROM inquiries $where")->fetch_assoc()['c'];
$pages = max(1,ceil($total/$per_page));
$page  = max(1,min($pages,(int)($_GET['page']??1)));
$offset= ($page-1)*$per_page;
$rows  = $db->query("SELECT * FROM inquiries $where ORDER BY created_at DESC LIMIT $per_page OFFSET $offset")->fetch_all(MYSQLI_ASSOC);

// Counts for stats
$total_all = $db->query("SELECT COUNT(*) as c FROM inquiries")->fetch_assoc()['c'];
$pending_c = $db->query("SELECT COUNT(*) as c FROM inquiries WHERE status='pending'")->fetch_assoc()['c'];
$accepted_c= $db->query("SELECT COUNT(*) as c FROM inquiries WHERE status='accepted'")->fetch_assoc()['c'];
$rejected_c= $db->query("SELECT COUNT(*) as c FROM inquiries WHERE status='rejected'")->fetch_assoc()['c'];

$page_title="Inquiries"; include 'includes/header.php';
?>

<?php 
$msgs=['deleted'=>['error','trash','Inquiry deleted successfully.'],'accepted'=>['success','check-circle','Inquiry accepted.'],'rejected'=>['warning','times-circle','Inquiry rejected.']];
if(isset($_GET['msg'])&&isset($msgs[$_GET['msg']])): $m=$msgs[$_GET['msg']]; ?>
<div class="alert alert-<?php echo $m[0]; ?>"><i class="fas fa-<?php echo $m[1]; ?>"></i> <?php echo $m[2]; ?></div>
<?php endif; ?>

<div class="page-hd">
  <div>
    <h1><i class="fas fa-envelope" style="color:var(--mint-dim);margin-right:8px;"></i>Customer Inquiries</h1>
    <p>Manage and review all customer enquiries submitted via the website.</p>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <?php $sums=[
    ['Total Inquiries',$total_all,'fas fa-envelope','c-cyan','ico-cyan'],
    ['Pending',$pending_c,'fas fa-clock','c-amber','ico-amber'],
    ['Accepted',$accepted_c,'fas fa-check-circle','c-green','ico-green'],
    ['Rejected',$rejected_c,'fas fa-times-circle','c-purple','ico-purple'],
  ]; foreach($sums as $s): ?>
  <div class="stat-card <?php echo $s[3]; ?>">
    <div class="stat-ico <?php echo $s[4]; ?>"><i class="<?php echo $s[2]; ?>"></i></div>
    <div><div class="stat-num"><?php echo $s[1]; ?></div><div class="stat-lbl"><?php echo $s[0]; ?></div></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Filter tabs -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center;">
  <?php $tabs=[['','All',$total_all],['pending','Pending',$pending_c],['accepted','Accepted',$accepted_c],['rejected','Rejected',$rejected_c]];
  foreach($tabs as $t): $active=($status_filter===$t[0]); ?>
  <a href="?status=<?php echo $t[0]; ?>&q=<?php echo urlencode($search); ?>" 
     style="padding:6px 14px;border-radius:20px;font-size:.8rem;font-weight:600;text-decoration:none;border:1px solid;
     <?php echo $active?'background:var(--mint-dim);color:#fff;border-color:var(--mint-dim);':'background:transparent;color:var(--ink-3);border-color:var(--border);'; ?>">
    <?php echo $t[1]; ?> <span style="opacity:.7;">(<?php echo $t[2]; ?>)</span>
  </a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-head">
    <h3><i class="fas fa-envelope"></i>Inquiries
      <?php if($total>0): ?><span class="badge badge-info"><?php echo $total; ?></span><?php endif; ?>
    </h3>
    <form method="GET" class="search-actions">
      <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" name="q" placeholder="Search name, email, company…" value="<?php echo htmlspecialchars($search); ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Search</button>
      <?php if($search||$status_filter): ?>
      <a href="inquiries.php" class="btn btn-outline btn-sm"><i class="fas fa-xmark"></i> Clear</a>
      <?php endif; ?>
    </form>
  </div>

  <?php if(empty($rows)): ?>
  <div class="empty-state"><i class="fas fa-inbox"></i><p>No inquiries found<?php echo $search?' for "'.htmlspecialchars($search).'"':''; ?>.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Company</th>
          <th>Country</th><th>Status</th><th>Date</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php $row_num = $offset + 1; foreach($rows as $r): 
        $status = $r['status']??'pending';
        $status_badges=['pending'=>'badge-warn','accepted'=>'badge-success','rejected'=>'badge-error'];
        $status_icons=['pending'=>'clock','accepted'=>'check-circle','rejected'=>'times-circle'];
      ?>
      <tr>
        <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $row_num++; ?></td>
        <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
        <td><a href="mailto:<?php echo htmlspecialchars($r['email']); ?>" style="color:var(--mint-dim);"><?php echo htmlspecialchars($r['email']); ?></a></td>
        <td style="color:var(--ink-3);"><?php echo htmlspecialchars($r['phone']??'—'); ?></td>
        <td><?php echo htmlspecialchars($r['company_name']??'—'); ?></td>
        <td>
          <?php if($r['country']): ?>
          <span class="badge badge-info"><?php echo htmlspecialchars($r['country']); ?></span>
          <?php else: ?>—<?php endif; ?>
        </td>
        <td>
          <span class="badge <?php echo $status_badges[$status]??'badge-info'; ?>">
            <i class="fas fa-<?php echo $status_icons[$status]??'clock'; ?>"></i>
            <?php echo ucfirst($status); ?>
          </span>
        </td>
        <td style="white-space:nowrap;color:var(--ink-4);font-size:.76rem;"><?php echo date('d M Y',strtotime($r['created_at'])); ?></td>
        <td>
          <div style="display:flex;gap:4px;flex-wrap:nowrap;">
            <!-- View Details -->
            <button onclick="viewInquiry(<?php echo htmlspecialchars(json_encode($r)); ?>)" class="btn btn-outline btn-sm" title="View Details">
              <i class="fas fa-eye"></i>
            </button>
            <?php if($status!=='accepted'): ?>
            <a href="?accept=<?php echo $r['id']; ?>&status=<?php echo urlencode($status_filter); ?>&q=<?php echo urlencode($search); ?>" class="btn btn-success btn-sm" title="Accept" onclick="return confirm('Accept this inquiry?')">
              <i class="fas fa-check"></i>
            </a>
            <?php endif; ?>
            <?php if($status!=='rejected'): ?>
            <a href="?reject=<?php echo $r['id']; ?>&status=<?php echo urlencode($status_filter); ?>&q=<?php echo urlencode($search); ?>" class="btn btn-warning btn-sm" title="Reject" onclick="return confirm('Reject this inquiry?')">
              <i class="fas fa-times"></i>
            </a>
            <?php endif; ?>
            <a href="?delete=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this inquiry?')" title="Delete">
              <i class="fas fa-trash"></i>
            </a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if($pages>1): ?>
  <div class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
    <a href="?page=<?php echo $i; ?>&q=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>" class="pg-btn <?php echo $i===$page?'active':''; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<!-- View Details Modal -->
<div id="inqModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
  <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:16px;max-width:560px;width:90%;max-height:85vh;overflow-y:auto;padding:28px;position:relative;box-shadow:0 30px 60px rgba(0,0,0,.4);">
    <button onclick="document.getElementById('inqModal').style.display='none'" style="position:absolute;top:14px;right:14px;background:none;border:none;color:var(--ink-3);font-size:1.2rem;cursor:pointer;"><i class="fas fa-xmark"></i></button>
    <h3 style="margin:0 0 20px;display:flex;align-items:center;gap:8px;"><i class="fas fa-envelope" style="color:var(--mint-dim);"></i> Inquiry Details</h3>
    <div id="inqContent"></div>
  </div>
</div>

<script>
function viewInquiry(r){
  const statusColors={pending:'#f59e0b',accepted:'#22c55e',rejected:'#ef4444'};
  const status = r.status||'pending';
  document.getElementById('inqContent').innerHTML=`
    <div style="display:grid;gap:12px;">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Full Name</div>
          <div style="font-weight:600;color:var(--ink);">${esc(r.name)}</div>
        </div>
        <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Status</div>
          <div style="font-weight:600;color:${statusColors[status]||'#888'};">${status.charAt(0).toUpperCase()+status.slice(1)}</div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Email</div>
          <div><a href="mailto:${esc(r.email)}" style="color:var(--mint-dim);font-size:.88rem;">${esc(r.email)}</a></div>
        </div>
        <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Phone</div>
          <div style="color:var(--ink-3);">${esc(r.phone||'—')}</div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Company</div>
          <div style="color:var(--ink-3);">${esc(r.company_name||'—')}</div>
        </div>
        <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Country</div>
          <div style="color:var(--ink-3);">${esc(r.country||'—')}</div>
        </div>
      </div>
      <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
        <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:4px;">Job Title</div>
        <div style="color:var(--ink-3);">${esc(r.job_title||'—')}</div>
      </div>
      <div style="background:var(--surface-2,rgba(255,255,255,.04));border-radius:10px;padding:14px;">
        <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-4);margin-bottom:8px;">Job Details / Message</div>
        <div style="color:var(--ink);line-height:1.7;font-size:.9rem;white-space:pre-wrap;">${esc(r.job_details||'No details provided.')}</div>
      </div>
      <div style="color:var(--ink-4);font-size:.76rem;text-align:right;">Submitted: ${esc(r.created_at)}</div>
    </div>`;
  document.getElementById('inqModal').style.display='flex';
}
function esc(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
document.getElementById('inqModal').addEventListener('click',function(e){if(e.target===this)this.style.display='none';});
</script>
<?php include 'includes/footer.php'; ?>
