<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success=$error='';
$current_user_id = $_SESSION['admin_id']??0;

// Ensure lockout columns exist
$db->query("ALTER TABLE admin_users ADD COLUMN IF NOT EXISTS failed_attempts INT DEFAULT 0");
$db->query("ALTER TABLE admin_users ADD COLUMN IF NOT EXISTS locked_until DATETIME NULL");
$db->query("ALTER TABLE admin_users ADD COLUMN IF NOT EXISTS last_login DATETIME NULL");

// Unlock account
if(isset($_GET["unlock"])&&is_numeric($_GET["unlock"])){
  $db->query("UPDATE admin_users SET failed_attempts=0, locked_until=NULL WHERE id=".(int)$_GET["unlock"]);
  header("Location: users.php?msg=Account+unlocked+successfully"); exit;
}

// Ensure email column exists
$db->query("ALTER TABLE admin_users ADD COLUMN IF NOT EXISTS email VARCHAR(150)");
$db->query("ALTER TABLE admin_users ADD COLUMN IF NOT EXISTS role VARCHAR(20) DEFAULT 'admin'");

// Delete user (cannot delete self)
if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){
  $did=(int)$_GET['delete'];
  if($did===$current_user_id){ $error='You cannot delete your own account.'; }
  else { $db->query("DELETE FROM admin_users WHERE id=$did"); header('Location: users.php?msg=deleted'); exit; }
}

// Add user
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='add'){
  $uname=$db->real_escape_string(trim($_POST['username']??''));
  $email=$db->real_escape_string(trim($_POST['email']??''));
  $role=$db->real_escape_string(trim($_POST['role']??'admin'));
  $pass=$_POST['password']??'';
  $pass2=$_POST['password2']??'';
  if(!$uname||!$pass){ $error='Username and password are required.'; }
  elseif(strlen($pass)<6){ $error='Password must be at least 6 characters.'; }
  elseif($pass!==$pass2){ $error='Passwords do not match.'; }
  else {
    $check=$db->query("SELECT id FROM admin_users WHERE username='$uname'")->fetch_assoc();
    if($check){ $error='Username already exists.'; }
    else {
      $hash=$db->real_escape_string(password_hash($pass,PASSWORD_BCRYPT));
      $db->query("INSERT INTO admin_users (username,email,password_hash,role) VALUES ('$uname','$email','$hash','$role')");
      $success='User added successfully!';
    }
  }
}

// Change own password
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='change_password'){
  $old=$_POST['old_password']??'';
  $new=$_POST['new_password']??'';
  $new2=$_POST['new_password2']??'';
  $me=$db->query("SELECT * FROM admin_users WHERE id=$current_user_id")->fetch_assoc();
  if(!password_verify($old,$me['password_hash'])){ $error='Current password is incorrect.'; }
  elseif(strlen($new)<6){ $error='New password must be at least 6 characters.'; }
  elseif($new!==$new2){ $error='New passwords do not match.'; }
  else {
    $hash=$db->real_escape_string(password_hash($new,PASSWORD_BCRYPT));
    $db->query("UPDATE admin_users SET password_hash='$hash' WHERE id=$current_user_id");
    $success='Password changed successfully!';
  }
}

// Change username
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='change_username'){
  $new_user=$db->real_escape_string(trim($_POST['new_username']??''));
  $new_email=$db->real_escape_string(trim($_POST['new_email']??''));
  if(!$new_user){ $error='Username cannot be empty.'; }
  else {
    $check=$db->query("SELECT id FROM admin_users WHERE username='$new_user' AND id!=$current_user_id")->fetch_assoc();
    if($check){ $error='That username is already taken.'; }
    else {
      $db->query("UPDATE admin_users SET username='$new_user',email='$new_email' WHERE id=$current_user_id");
      $_SESSION['admin_username']=$new_user;
      $success='Profile updated!';
    }
  }
}

// Edit another user password (by admin)
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='reset_user_pass'){
  $uid=(int)$_POST['uid'];
  $np=$_POST['new_pass']??'';
  if(strlen($np)<6){ $error='Password must be at least 6 characters.'; }
  else {
    $hash=$db->real_escape_string(password_hash($np,PASSWORD_BCRYPT));
    $db->query("UPDATE admin_users SET password_hash='$hash' WHERE id=$uid");
    $success='User password reset!';
  }
}

$users = $db->query("SELECT id,username,email,role,created_at FROM admin_users ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$me = $db->query("SELECT * FROM admin_users WHERE id=$current_user_id")->fetch_assoc();
$page_title="User Management"; include 'includes/header.php';
?>

<?php $msgs=['deleted'=>['error','trash','User deleted.']]; 
if(isset($_GET['msg'])&&isset($msgs[$_GET['msg']])): $m=$msgs[$_GET['msg']]; ?>
<div class="alert alert-<?php echo $m[0]; ?>"><i class="fas fa-<?php echo $m[1]; ?>"></i> <?php echo $m[2]; ?></div>
<?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="page-hd">
  <div>
    <h1><i class="fas fa-users" style="color:var(--mint-dim);margin-right:8px;"></i>User Management</h1>
    <p>Manage admin users, change passwords, and add new administrators.</p>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">

  <!-- User list -->
  <div>
    <!-- All Users Table -->
    <div class="card" style="margin-bottom:20px;">
      <div class="card-head">
        <h3><i class="fas fa-users"></i> All Admin Users <span class="badge badge-info"><?php echo count($users); ?></span></h3>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Created</th><th>Actions</th></tr>
          </thead>
          <tbody>
          <?php $n=1; foreach($users as $u): $isSelf=($u['id']==$current_user_id); ?>
          <tr style="<?php echo $isSelf?'background:rgba(34,197,94,.05);':''; ?>">
            <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $n++; ?></td>
            <td>
              <strong><?php echo htmlspecialchars($u['username']); ?></strong>
              <?php if($isSelf): ?><span class="badge badge-success" style="font-size:.6rem;margin-left:4px;">You</span><?php endif; ?>
            </td>
            <td style="color:var(--ink-3);"><?php echo htmlspecialchars($u['email']??'—'); ?></td>
            <td><span class="badge badge-info"><?php echo htmlspecialchars($u['role']??'admin'); ?></span></td>
            <td><?php $isLocked=!empty($u['locked_until'])&&strtotime($u['locked_until'])>time(); if($isLocked):?><span class="badge badge-error"><i class="fas fa-lock" style="font-size:.6rem;margin-right:3px;"></i>Locked</span><?php else:?><span class="badge badge-success">Active</span><?php endif;?></td>
            <td style="color:var(--ink-4);font-size:.75rem;"><?php echo !empty($u['last_login'])?date('d M Y H:i',strtotime($u['last_login'])):'Never'; ?></td>
            <td style="color:var(--ink-4);font-size:.76rem;"><?php echo date('d M Y',strtotime($u['created_at'])); ?></td>
            <td>
              <div style="display:flex;gap:4px;">
                <?php if(!$isSelf): ?>
                <?php if($isLocked): ?><a href="?unlock=<?php echo $u['id']; ?>" class="btn btn-success btn-sm" title="Unlock Account" onclick="return confirm('Unlock this account?')"><i class="fas fa-lock-open"></i></a><?php endif; ?>
                <button onclick="openResetPass(<?php echo $u['id']; ?>, '<?php echo htmlspecialchars($u['username']); ?>')" class="btn btn-warning btn-sm" title="Reset Password">
                  <i class="fas fa-key"></i>
                </button>
                <a href="?delete=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete user <?php echo htmlspecialchars($u['username']); ?>? This cannot be undone.')" title="Delete">
                  <i class="fas fa-trash"></i>
                </a>
                <?php else: ?>
                <span style="font-size:.76rem;color:var(--ink-4);padding:4px 8px;">Current session</span>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- My Profile / Change credentials -->
    <div class="card">
      <div class="card-head"><h3><i class="fas fa-user-pen"></i> My Profile & Credentials</h3></div>
      <div style="padding:20px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <!-- Change username/email -->
        <div>
          <h4 style="margin:0 0 14px;font-size:.9rem;color:var(--ink-3);">Update Username / Email</h4>
          <form method="POST">
            <input type="hidden" name="action" value="change_username">
            <div class="form-group">
              <label>Username</label>
              <input type="text" name="new_username" value="<?php echo htmlspecialchars($me['username']??''); ?>" required>
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="new_email" value="<?php echo htmlspecialchars($me['email']??''); ?>" placeholder="your@email.com">
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save Profile</button>
          </form>
        </div>
        <!-- Change password -->
        <div>
          <h4 style="margin:0 0 14px;font-size:.9rem;color:var(--ink-3);">Change My Password</h4>
          <form method="POST">
            <input type="hidden" name="action" value="change_password">
            <div class="form-group">
              <label>Current Password</label>
              <input type="password" name="old_password" placeholder="••••••••" required>
            </div>
            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="new_password" placeholder="Min 6 characters" required>
            </div>
            <div class="form-group">
              <label>Confirm New Password</label>
              <input type="password" name="new_password2" placeholder="Repeat new password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-lock"></i> Change Password</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Add new user -->
  <div class="form-card">
    <h3><i class="fas fa-user-plus"></i> Add New User</h3>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label>Username *</label>
        <input type="text" name="username" placeholder="e.g. johndoe" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="user@ai-solutions.com">
      </div>
      <div class="form-group">
        <label>Role</label>
        <select name="role">
          <option value="admin">Admin</option>
          <option value="editor">Editor</option>
          <option value="viewer">Viewer</option>
        </select>
      </div>
      <div class="form-group">
        <label>Password *</label>
        <input type="password" name="password" placeholder="Min 6 characters" required>
      </div>
      <div class="form-group">
        <label>Confirm Password *</label>
        <input type="password" name="password2" placeholder="Repeat password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-user-plus"></i> Add User</button>
    </form>
  </div>
</div>

<!-- Reset password modal -->
<div id="resetPassModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
  <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:16px;max-width:380px;width:90%;padding:28px;position:relative;box-shadow:0 30px 60px rgba(0,0,0,.4);">
    <button onclick="document.getElementById('resetPassModal').style.display='none'" style="position:absolute;top:14px;right:14px;background:none;border:none;color:var(--ink-3);font-size:1.2rem;cursor:pointer;"><i class="fas fa-xmark"></i></button>
    <h3 style="margin:0 0 6px;display:flex;align-items:center;gap:8px;"><i class="fas fa-key" style="color:var(--amber);"></i> Reset Password</h3>
    <p id="resetPassLabel" style="color:var(--ink-3);font-size:.85rem;margin-bottom:20px;"></p>
    <form method="POST">
      <input type="hidden" name="action" value="reset_user_pass">
      <input type="hidden" name="uid" id="resetUid">
      <div class="form-group">
        <label>New Password *</label>
        <input type="password" name="new_pass" placeholder="Min 6 characters" required>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-key"></i> Reset</button>
        <button type="button" onclick="document.getElementById('resetPassModal').style.display='none'" class="btn btn-outline" style="flex:1;">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openResetPass(uid, username){
  document.getElementById('resetUid').value=uid;
  document.getElementById('resetPassLabel').textContent='Resetting password for: '+username;
  document.getElementById('resetPassModal').style.display='flex';
}
document.getElementById('resetPassModal').addEventListener('click',function(e){if(e.target===this)this.style.display='none';});
</script>
<?php include 'includes/footer.php'; ?>
