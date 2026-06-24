<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success=$error='';

if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $db->query("DELETE FROM feedback WHERE id=".(int)$_GET['delete']); header('Location: feedback.php?msg=deleted'); exit; }
if(isset($_GET['toggle'])&&is_numeric($_GET['toggle'])){ $db->query("UPDATE feedback SET is_visible=1-is_visible WHERE id=".(int)$_GET['toggle']); header('Location: feedback.php?msg=updated'); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='add'){
  $name=$db->real_escape_string(trim($_POST['customer_name']??''));
  $co  =$db->real_escape_string(trim($_POST['company']??''));
  $rat =(int)($_POST['rating']??5);
  $rev =$db->real_escape_string(trim($_POST['review']??''));
  if(!$name||!$rev||$rat<1||$rat>5){ $error='Name, rating and review are required.'; }
  else{ $db->query("INSERT INTO feedback (customer_name,company,rating,review) VALUES ('$name','$co',$rat,'$rev')"); $success='Review added successfully!'; }
}

$rows = $db->query("SELECT * FROM feedback ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$avg  = count($rows) ? round(array_sum(array_column($rows,'rating'))/count($rows),1) : 0;
$page_title="Feedback & Reviews"; include 'includes/header.php';
?>

<?php if(isset($_GET['msg'])): ?><div class="alert alert-<?php echo $_GET['msg']==='deleted'?'error':'success'; ?>"><i class="fas fa-<?php echo $_GET['msg']==='deleted'?'trash':'check'; ?>"></i><?php echo $_GET['msg']==='deleted'?'Review deleted.':'Updated successfully.'; ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check"></i><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i><?php echo $error; ?></div><?php endif; ?>

<div class="page-hd">
  <div>
    <h1><i class="fas fa-star" style="color:var(--amber);margin-right:8px;"></i>Feedback & Reviews</h1>
    <p>Manage customer reviews and control what's visible on the website.</p>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card c-amber"><div class="stat-ico ico-amber"><i class="fas fa-star"></i></div><div><div class="stat-num"><?php echo $avg; ?>/5</div><div class="stat-lbl">Average Rating</div></div></div>
  <div class="stat-card c-cyan"><div class="stat-ico ico-cyan"><i class="fas fa-comments"></i></div><div><div class="stat-num"><?php echo count($rows); ?></div><div class="stat-lbl">Total Reviews</div></div></div>
  <div class="stat-card c-green"><div class="stat-ico ico-green"><i class="fas fa-eye"></i></div><div><div class="stat-num"><?php echo count(array_filter($rows,fn($r)=>$r['is_visible'])); ?></div><div class="stat-lbl">Visible Reviews</div></div></div>
  <div class="stat-card c-purple"><div class="stat-ico ico-purple"><i class="fas fa-trophy"></i></div><div><div class="stat-num"><?php echo count(array_filter($rows,fn($r)=>$r['rating']==5)); ?></div><div class="stat-lbl">5-Star Reviews</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

  <!-- Reviews table -->
  <div class="card">
    <div class="card-head">
      <h3><i class="fas fa-star"></i>Customer Reviews
        <?php if(count($rows)>0): ?><span class="badge badge-info"><?php echo count($rows); ?></span><?php endif; ?>
      </h3>
    </div>
    <?php if(empty($rows)): ?>
    <div class="empty-state"><i class="fas fa-star"></i><p>No reviews yet. Add one using the form.</p></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Customer</th><th>Company</th><th>Rating</th><th>Review</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach($rows as $f): ?>
        <tr>
          <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $f['id']; ?></td>
          <td><strong><?php echo htmlspecialchars($f['customer_name']); ?></strong></td>
          <td style="color:var(--ink-3);"><?php echo htmlspecialchars($f['company']??'—'); ?></td>
          <td>
            <span style="color:var(--amber);font-size:.85rem;letter-spacing:1px;">
              <?php echo str_repeat('★',$f['rating']).str_repeat('☆',5-$f['rating']); ?>
            </span>
          </td>
          <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--ink-3);" title="<?php echo htmlspecialchars($f['review']); ?>">
            <?php echo htmlspecialchars(substr($f['review'],0,60)); ?>…
          </td>
          <td>
            <span class="badge <?php echo $f['is_visible']?'badge-success':'badge-error'; ?>">
              <i class="fas fa-<?php echo $f['is_visible']?'eye':'eye-slash'; ?>"></i>
              <?php echo $f['is_visible']?'Visible':'Hidden'; ?>
            </span>
          </td>
          <td style="white-space:nowrap;color:var(--ink-4);font-size:.76rem;"><?php echo date('d M Y',strtotime($f['created_at'])); ?></td>
          <td>
            <div style="display:flex;gap:5px;">
              <a href="?toggle=<?php echo $f['id']; ?>" class="btn btn-<?php echo $f['is_visible']?'warning':'success'; ?> btn-sm" title="<?php echo $f['is_visible']?'Hide':'Show'; ?>">
                <i class="fas fa-<?php echo $f['is_visible']?'eye-slash':'eye'; ?>"></i>
              </a>
              <a href="?delete=<?php echo $f['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this review?')" title="Delete">
                <i class="fas fa-trash"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Add review form -->
  <div class="form-card">
    <h3><i class="fas fa-plus"></i>Add Review</h3>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label>Customer Name *</label>
        <input type="text" name="customer_name" placeholder="Full name" required>
      </div>
      <div class="form-group">
        <label>Company</label>
        <input type="text" name="company" placeholder="Company name">
      </div>
      <div class="form-group">
        <label>Rating *</label>
        <select name="rating" required>
          <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
          <option value="4">⭐⭐⭐⭐ Very Good</option>
          <option value="3">⭐⭐⭐ Good</option>
          <option value="2">⭐⭐ Fair</option>
          <option value="1">⭐ Poor</option>
        </select>
      </div>
      <div class="form-group">
        <label>Review *</label>
        <textarea name="review" placeholder="Customer's review text…" required style="min-height:90px;"></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Add Review</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
