<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success = $error = '';

$db->query("CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  icon VARCHAR(100) DEFAULT 'fa-gears',
  is_visible TINYINT(1) DEFAULT 1,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
  $db->query("DELETE FROM services WHERE id=".(int)$_GET['delete']);
  header('Location: services.php?msg=deleted');
  exit;
}

if(isset($_GET['toggle']) && is_numeric($_GET['toggle'])){
  $db->query("UPDATE services SET is_visible = 1 - is_visible WHERE id=".(int)$_GET['toggle']);
  header('Location: services.php?msg=updated');
  exit;
}

$edit = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])){
  $r = $db->query("SELECT * FROM services WHERE id=".(int)$_GET['edit']);
  $edit = $r ? $r->fetch_assoc() : null;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = $_POST['action'] ?? 'add';
  $title = $db->real_escape_string(trim($_POST['title'] ?? ''));
  $description = $db->real_escape_string(trim($_POST['description'] ?? ''));
  $icon = $db->real_escape_string(trim($_POST['icon'] ?? 'fa-gears'));
  $is_visible = isset($_POST['is_visible']) ? 1 : 0;
  $sort_order = intval($_POST['sort_order'] ?? 0);

  if(!$title || !$description){
    $error = 'Title and description are required.';
  } else {
    if($action === 'update' && is_numeric($_POST['id'] ?? '')){
      $id = (int)$_POST['id'];
      $db->query("UPDATE services SET title='$title', description='$description', icon='$icon', is_visible=$is_visible, sort_order=$sort_order WHERE id=$id");
      $success = 'Service updated successfully!';
      $edit = null;
    } else {
      $db->query("INSERT INTO services (title, description, icon, is_visible, sort_order) VALUES ('$title', '$description', '$icon', $is_visible, $sort_order)");
      $success = 'New service added successfully!';
    }
  }
}

$services = $db->query("SELECT * FROM services ORDER BY sort_order DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
$page_title = 'Services'; include 'includes/header.php';
?>

<?php if(isset($_GET['msg'])): ?><div class="alert alert-<?php echo $_GET['msg'] === 'deleted' ? 'error' : 'success'; ?>"><i class="fas fa-<?php echo $_GET['msg'] === 'deleted' ? 'trash' : 'check'; ?>"></i> <?php echo $_GET['msg'] === 'deleted' ? 'Service deleted.' : 'Updated.'; ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i> <?php echo $error; ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px;">
  <div class="stat-card c-cyan"><div class="stat-ico ico-cyan"><i class="fas fa-gear"></i></div><div><div class="stat-num"><?php echo count($services); ?></div><div class="stat-lbl">Total Services</div></div></div>
  <div class="stat-card c-green"><div class="stat-ico ico-green"><i class="fas fa-circle-check"></i></div><div><div class="stat-num"><?php echo count(array_filter($services, fn($s) => $s['is_visible'])); ?></div><div class="stat-lbl">Visible</div></div></div>
  <div class="stat-card c-amber"><div class="stat-ico ico-amber"><i class="fas fa-eye-slash"></i></div><div><div class="stat-num"><?php echo count(array_filter($services, fn($s) => !$s['is_visible'])); ?></div><div class="stat-lbl">Hidden</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 420px;gap:20px;align-items:start;">
  <div class="card">
    <div class="card-head">
      <h3><i class="fas fa-gear"></i> Services</h3>
    </div>
    <?php if(empty($services)): ?>
      <div class="empty-state"><i class="fas fa-gear"></i><p>No services have been added yet. Use the form to create one.</p></div>
    <?php else: ?>
      <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Title</th><th>Icon</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($services as $service): ?>
            <tr>
              <td style="color:var(--ink-4);font-size:.76rem;">#<?php echo $service['id']; ?></td>
              <td class="td-clip" style="max-width:220px;"><strong style="color:var(--ink);"><?php echo htmlspecialchars($service['title']); ?></strong></td>
              <td style="color:var(--ink-3);"><i class="fas <?php echo htmlspecialchars($service['icon']); ?>"></i> <?php echo htmlspecialchars($service['icon']); ?></td>
              <td>
                <a href="?toggle=<?php echo $service['id']; ?>">
                  <span class="badge <?php echo $service['is_visible'] ? 'badge-success' : 'badge-warning'; ?>">
                    <i class="fas fa-<?php echo $service['is_visible'] ? 'circle-check' : 'eye-slash'; ?>"></i>
                    <?php echo $service['is_visible'] ? 'Visible' : 'Hidden'; ?>
                  </span>
                </a>
              </td>
              <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $service['sort_order']; ?></td>
              <td style="display:flex;gap:5px;">
                <a href="?edit=<?php echo $service['id']; ?>" class="btn btn-outline btn-sm"><i class="fas fa-pen"></i></a>
                <a href="?toggle=<?php echo $service['id']; ?>" class="btn btn-<?php echo $service['is_visible'] ? 'warning' : 'success'; ?> btn-sm"><i class="fas fa-eye<?php echo $service['is_visible'] ? '-slash' : ''; ?>"></i></a>
                <a href="?delete=<?php echo $service['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this service?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="form-card">
    <h3><i class="fas fa-<?php echo $edit ? 'pen' : 'plus'; ?>"></i> <?php echo $edit ? 'Edit Service' : 'Add Service'; ?></h3>
    <form method="POST">
      <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
      <?php if($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>
      <div class="form-group"><label>Title *</label><input type="text" name="title" required placeholder="Service title" value="<?php echo htmlspecialchars($edit['title'] ?? ''); ?>"></div>
      <div class="form-group"><label>Description *</label><textarea name="description" required placeholder="Describe this service" style="min-height:140px;"><?php echo htmlspecialchars($edit['description'] ?? ''); ?></textarea></div>
      <div class="form-group"><label>Icon Class</label><input type="text" name="icon" placeholder="e.g. fa-gears" value="<?php echo htmlspecialchars($edit['icon'] ?? 'fa-gears'); ?>"></div>
      <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" value="<?php echo htmlspecialchars($edit['sort_order'] ?? 0); ?>"></div>
      <div class="form-group" style="display:flex;align-items:center;gap:10px;"><label style="margin:0;">Visible</label><input type="checkbox" name="is_visible" <?php echo ($edit['is_visible'] ?? 1) ? 'checked' : ''; ?>></div>
      <div style="display:flex;gap:8px;align-items:center;">
        <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;"><i class="fas fa-save"></i> <?php echo $edit ? 'Update' : 'Add'; ?></button>
        <?php if($edit): ?><a href="services.php" class="btn btn-ghost"><i class="fas fa-xmark"></i></a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

</div>
<?php include 'includes/footer.php'; ?>
