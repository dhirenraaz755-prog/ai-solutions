<?php
session_start();
require_once '../includes/db.php';
$db = getDB();
$recaptcha_site_key = '6LfbJ_8sAAAAALwtWNdGSBHU5DFR8cpMoARquSI-';
$recaptcha_secret_key = '6LfbJ_8sAAAAAIk7O_PfNuJb_gtklm-wBjB2zeXF';
if(isset($_SESSION['admin_logged_in'])){ header('Location: dashboard.php'); exit; }

$error = '';
$error_type = ''; // 'username' | 'password' | 'locked' | 'general'
$lock_minutes = 0;

if($_SERVER['REQUEST_METHOD']==='POST'){
  $recaptcha_token = $_POST['recaptcha_token'] ?? '';
  $recaptcha_result = null;
  if($recaptcha_token){
    $recaptcha_result_raw = null;
    if(function_exists('curl_version')){
      $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['secret'=>$recaptcha_secret_key,'response'=>$recaptcha_token]));
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_TIMEOUT, 10);
      $recaptcha_result_raw = @curl_exec($ch);
      curl_close($ch);
    }
    if(!$recaptcha_result_raw && ini_get('allow_url_fopen')){
      $verify_url = 'https://www.google.com/recaptcha/api/siteverify?secret='.urlencode($recaptcha_secret_key).'&response='.urlencode($recaptcha_token);
      $recaptcha_result_raw = @file_get_contents($verify_url);
    }
    $recaptcha_result = $recaptcha_result_raw ? json_decode($recaptcha_result_raw, true) : null;
    if(!$recaptcha_result){ $error='reCAPTCHA verification failed.'; $error_type='general'; }
    elseif(empty($recaptcha_result['success'])){
      $codesArr = $recaptcha_result['error-codes'] ?? [];
      $is_local = (isset($_SERVER['REMOTE_ADDR']) && in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1']))
               || (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'],'localhost')!==false)
               || (php_sapi_name()==='cli');
      if(!($is_local && in_array('invalid-input-response',$codesArr,true))){
        $error='reCAPTCHA failed: '.implode(', ',$codesArr); $error_type='general';
      }
    }
  } else { $error='reCAPTCHA token missing.'; $error_type='general'; }

  $u = trim($db->real_escape_string($_POST['username']??''));
  $p = $_POST['password']??'';

  if(!$error){
    if(!$u && !$p){ $error='Please fill up username and password first.'; $error_type='credentials'; }
    elseif(!$u){ $error='Please enter your username.'; $error_type='username'; }
    elseif(!$p){ $error='Please enter your password.'; $error_type='password'; }
    else {
      // Check if user exists
      $r = $db->query("SELECT * FROM admin_users WHERE username='$u' LIMIT 1");
      $admin = $r ? $r->fetch_assoc() : null;

      if(!$admin){
        $error='No account found with that username.'; $error_type='username';
        if($u){
          $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR']??'');
          $ua = $db->real_escape_string(substr($_SERVER['HTTP_USER_AGENT']??'',0,300));
          $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address,user_agent) VALUES (0,'$u','failed_login','Username not found','$ip','$ua')");
        }
      } else {
        // Clear expired lockouts so the user can retry normally after the lock period ends.
        if(!empty($admin['locked_until']) && strtotime($admin['locked_until']) <= time()){
          $db->query("UPDATE admin_users SET failed_attempts=0, locked_until=NULL WHERE id=".(int)$admin['id']);
          $admin['failed_attempts'] = 0;
          $admin['locked_until'] = null;
        }

        // Check lockout
        if(!empty($admin['locked_until']) && strtotime($admin['locked_until']) > time()){
          $remaining = ceil((strtotime($admin['locked_until']) - time()) / 60);
          $lock_minutes = $remaining;
          $error = "Account locked. Try again in {$remaining} minute".($remaining==1?'':'s').".";
          $error_type='locked';
        } else {
          // Verify password
          $hash = $admin['password_hash'] ?? '';
          $hash2b = str_replace('$2y$','$2b$',$hash);
          $verified = password_verify($p,$hash) || password_verify($p,$hash2b);

          if($verified){
            // Reset failed attempts, set last_login
            $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR']??'');
            $db->query("UPDATE admin_users SET failed_attempts=0, locked_until=NULL, last_login=NOW() WHERE id=".(int)$admin['id']);
            // Log the login
            $ua = $db->real_escape_string(substr($_SERVER['HTTP_USER_AGENT']??'',0,300));
            $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address,user_agent) VALUES (".(int)$admin['id'].",'$u','login','Successful login','$ip','$ua')");
            $_SESSION['admin_logged_in']=true;
            $_SESSION['admin_id']=$admin['id'];
            $_SESSION['admin_username']=$admin['username'];
            $_SESSION['last_activity']=time();
            header('Location: dashboard.php?msg=login_success'); exit;
          } else {
            // Increment failed attempts
            $attempts = (int)$admin['failed_attempts'] + 1;
            if($attempts >= 5){
              $lockUntil = date('Y-m-d H:i:s', time() + 600); // 10 min
              $db->query("UPDATE admin_users SET failed_attempts=$attempts, locked_until='$lockUntil' WHERE id=".(int)$admin['id']);
              $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR']??'');
              $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address) VALUES (".(int)$admin['id'].",'$u','account_locked','Account locked after 5 failed attempts','$ip')");
              $error='Too many failed attempts. Account locked for 10 minutes.';
              $error_type='locked'; $lock_minutes=10;
            } else {
              $db->query("UPDATE admin_users SET failed_attempts=$attempts WHERE id=".(int)$admin['id']);
              $remaining_tries = 5 - $attempts;
              $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR']??'');
              $ua = $db->real_escape_string(substr($_SERVER['HTTP_USER_AGENT']??'',0,300));
              $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address,user_agent) VALUES (".(int)$admin['id'].",'$u','failed_login','Incorrect password, $remaining_tries attempts remaining','$ip','$ua')");
              $error='Incorrect password. '.$remaining_tries.' attempt'.($remaining_tries==1?'':'s').' remaining.';
              $error_type='password';
            }
          }
        }
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login | AI-Solutions</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo $recaptcha_site_key; ?>"></script>
<style>
:root{--v:#7C3AED;--c:#06B6D4;--ink:#0A0E1A;--err:#EF4444;--warn:#F59E0B;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{min-height:100vh;display:flex;align-items:center;justify-content:center;
  background-image:url('Image.jpg');
  background-size:cover;background-position:center;background-repeat:no-repeat;
  background-attachment:fixed;background-blend-mode:overlay;
  background-color:rgba(8,18,32,.18);font-family:'DM Sans',sans-serif;color:var(--ink);padding:20px;position:relative;}
body::before{content:'';position:fixed;inset:0;background:rgba(8,18,32,.25);z-index:-1;}

/* Toast */
.toast-wrap{position:fixed;top:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:12px;pointer-events:none;max-width:420px;}
.toast{display:flex;align-items:flex-start;gap:14px;padding:18px 22px;border-radius:18px;
  box-shadow:0 10px 38px rgba(0,0,0,.18);backdrop-filter:blur(14px);
  animation:toastIn .35s cubic-bezier(.34,1.56,.64,1) both;pointer-events:all;min-width:320px;}
.toast.toast-error{background:rgba(254,242,242,.98);border:1.5px solid rgba(239,68,68,.3);color:#991b1b;}
.toast.toast-warn{background:rgba(255,251,235,.98);border:1.5px solid rgba(245,158,11,.3);color:#92400E;}
.toast.toast-lock{background:rgba(239,68,68,.12);border:1.5px solid rgba(239,68,68,.3);color:#7f1d1d;}
.toast .toast-icon{font-size:1.25rem;flex-shrink:0;margin-top:2px;}
.toast .toast-body{flex:1;}
.toast .toast-title{font-weight:700;font-size:.98rem;margin-bottom:4px;}
.toast .toast-msg{font-size:.92rem;opacity:.95;line-height:1.5;}
.toast .toast-close{background:none;border:none;cursor:pointer;opacity:.6;font-size:1rem;padding:0;margin-left:6px;flex-shrink:0;}
.toast .toast-close:hover{opacity:1;}
@keyframes toastIn{from{opacity:0;transform:translateX(24px)}to{opacity:1;transform:translateX(0)}}

/* Lock countdown */
.lock-countdown{display:inline-flex;align-items:center;gap:6px;background:rgba(239,68,68,.1);
  border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:6px 12px;font-size:.8rem;font-weight:600;color:#991b1b;margin-top:8px;}
.lock-countdown i{font-size:.85rem;}

/* Card */
.login-wrap{width:100%;max-width:480px;}
.login-card{background:rgba(255,255,255,.98);border:1.5px solid rgba(229,231,235,.9);
  border-radius:24px;padding:48px 44px;box-shadow:0 24px 80px rgba(15,23,42,.12);backdrop-filter:blur(12px);}
@media(max-width:520px){.login-card{padding:36px 24px;}}

.login-logo{text-align:center;margin-bottom:36px;}
.login-icon{width:80px;height:80px;background:linear-gradient(135deg,var(--v),var(--c));
  border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;
  box-shadow:0 12px 32px rgba(124,58,237,.3);}
.login-icon svg{width:38px;height:38px;}
.login-logo h1{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.85rem;font-weight:800;color:var(--ink);margin:0 0 8px;}
.login-logo p{color:rgba(10,14,26,.55);font-size:.88rem;}

.form-group{margin-bottom:20px;}
.form-group label{display:block;font-size:.84rem;font-weight:700;color:rgba(10,14,26,.7);margin-bottom:7px;letter-spacing:.02em;}
.input-wrap{position:relative;}
.input-wrap i.lead{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(10,14,26,.35);font-size:.9rem;pointer-events:none;}
.input-wrap input{width:100%;background:#fff;border:1.5px solid #E5E7EB;border-radius:12px;
  padding:13px 46px 13px 44px;color:var(--ink);font-size:.95rem;font-family:'DM Sans',sans-serif;
  transition:border .15s,box-shadow .15s,background .15s;box-sizing:border-box;}
.input-wrap input:focus{outline:none;border-color:var(--v);box-shadow:0 0 0 4px rgba(124,58,237,.1);}
.input-wrap input.field-error{border-color:var(--err)!important;box-shadow:0 0 0 4px rgba(239,68,68,.08)!important;}
.input-wrap input::placeholder{color:#9CA3AF;}
.toggle-pw{position:absolute;right:10px;top:50%;transform:translateY(-50%);
  background:transparent;border:none;width:34px;height:34px;display:flex;align-items:center;justify-content:center;
  color:rgba(10,14,26,.4);cursor:pointer;font-size:.95rem;border-radius:8px;}
.field-hint{font-size:.75rem;margin-top:5px;padding:0 4px;}
.field-hint.err{color:var(--err);}
.field-hint.warn{color:var(--warn);}

.btn-login{width:100%;background:linear-gradient(135deg,var(--v),var(--c));color:#fff;border:none;
  border-radius:14px;padding:15px;font-size:1rem;font-weight:800;font-family:'Plus Jakarta Sans',sans-serif;
  cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;
  transition:opacity .12s,transform .12s,box-shadow .12s;box-shadow:0 6px 24px rgba(124,58,237,.3);}
.btn-login:hover:not(:disabled){opacity:.95;transform:translateY(-1px);box-shadow:0 10px 32px rgba(124,58,237,.4);}
.btn-login:disabled{opacity:.6;cursor:not-allowed;}

.divider{text-align:center;margin:22px 0 0;font-size:.78rem;color:rgba(10,14,26,.4);}
.divider a{color:var(--v);text-decoration:none;font-weight:600;}
.divider a:hover{text-decoration:underline;}
</style>
</head>
<body>

<!-- Toast notifications -->
<div class="toast-wrap" id="toastWrap"></div>

<?php
// Prepare toast data for JS
$toast_data = null;
if($error){
  if($error_type === 'locked'){
    $toast_data = ['type'=>'toast-lock','icon'=>'fa-lock','title'=>'Account Locked','msg'=>$error];
  } elseif($error_type === 'credentials'){
    $toast_data = ['type'=>'toast-error','icon'=>'fa-circle-xmark','title'=>'Missing Credentials','msg'=>$error];
  } elseif($error_type === 'username'){
    $toast_data = ['type'=>'toast-error','icon'=>'fa-circle-xmark','title'=>'Username Not Found','msg'=>$error];
  } elseif($error_type === 'password'){
    $toast_data = ['type'=>'toast-warn','icon'=>'fa-triangle-exclamation','title'=>'Wrong Password','msg'=>$error];
  } else {
    $toast_data = ['type'=>'toast-error','icon'=>'fa-circle-xmark','title'=>'Login Failed','msg'=>$error];
  }
} elseif(!empty($_GET['msg'])) {
  if($_GET['msg'] === 'logout_success'){
    $toast_data = ['type'=>'toast-success','icon'=>'fa-right-from-bracket','title'=>'Logged Out','msg'=>'You have successfully logged out.'];
  }
}
?>

<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-icon">
        <svg viewBox="0 0 26 26" fill="none"><circle cx="13" cy="13" r="5" fill="#fff"/><path d="M13 3v5M13 18v5M3 13h5M18 13h3" stroke="#fff" stroke-width="2" stroke-linecap="round"/><circle cx="13" cy="13" r="11" stroke="rgba(255,255,255,.4)" stroke-width="1.5"/></svg>
      </div>
      <h1>AI-Solutions</h1>
      <p>Admin Control Panel &mdash; Secure Login</p>
    </div>

    <?php if($error_type === 'locked' && $lock_minutes > 0): ?>
    <div style="background:rgba(239,68,68,.07);border:1.5px solid rgba(239,68,68,.2);border-radius:12px;padding:14px 18px;margin-bottom:20px;text-align:center;">
      <div style="font-size:.88rem;font-weight:700;color:#991b1b;margin-bottom:6px;"><i class="fas fa-lock" style="margin-right:6px;"></i>Account Temporarily Locked</div>
      <div class="lock-countdown" style="margin:0 auto;display:inline-flex;" id="lockTimer">
        <i class="fas fa-clock"></i> <span id="lockTimerText"><?php echo $lock_minutes; ?> min remaining</span>
      </div>
    </div>
    <?php endif; ?>

    <form id="adminLoginForm" method="POST" autocomplete="on" novalidate>
      <input type="hidden" name="recaptcha_token" id="recaptchaToken" value="">

      <div class="form-group">
        <label for="usernameField">Username</label>
        <div class="input-wrap">
          <i class="fas fa-user lead"></i>
          <input type="text" id="usernameField" name="username" placeholder="Enter username" autocomplete="username"
            value="<?php echo htmlspecialchars($_POST['username']??''); ?>"
            class="<?php echo in_array($error_type,['username','credentials'])? 'field-error':'' ?>"
            <?php echo $error_type==='locked'?'disabled':''; ?>>
        </div>
        <?php if($error_type==='username'): ?>
        <div class="field-hint err"><i class="fas fa-circle-xmark" style="font-size:.7rem;margin-right:3px;"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="adminPassword">Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock lead"></i>
          <input type="password" id="adminPassword" name="password" placeholder="Enter password" autocomplete="current-password"
            class="<?php echo in_array($error_type,['password','credentials'])? 'field-error':'' ?>"
            <?php echo $error_type==='locked'?'disabled':''; ?>>
          <button type="button" class="toggle-pw" id="togglePassword" title="Show/hide password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
        <?php if($error_type==='password'): ?>
        <div class="field-hint warn"><i class="fas fa-triangle-exclamation" style="font-size:.7rem;margin-right:3px;"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn-login" id="loginBtn" <?php echo $error_type==='locked'?'disabled':''; ?>>
        <i class="fas fa-shield-halved"></i> Sign In to Admin
      </button>
    </form>

    <div class="divider">
      <a href="../index.php"><i class="fas fa-arrow-left" style="font-size:.7rem;margin-right:4px;"></i>Back to Website</a>
    </div>
  </div>
</div>

<script>
// Toast system
function showToast(type, icon, title, msg, duration){
  var wrap = document.getElementById('toastWrap');
  var t = document.createElement('div');
  t.className = 'toast ' + type;
  t.innerHTML = '<i class="fas ' + icon + ' toast-icon"></i>'
    + '<div class="toast-body"><div class="toast-title">' + title + '</div><div class="toast-msg">' + msg + '</div></div>'
    + '<button class="toast-close" onclick="this.parentNode.remove()"><i class="fas fa-xmark"></i></button>';
  wrap.appendChild(t);
  setTimeout(function(){ if(t.parentNode) t.style.animation='toastIn .3s reverse both'; setTimeout(function(){ t.remove(); }, 300); }, duration || 5000);
}

<?php if($toast_data): ?>
window.addEventListener('DOMContentLoaded', function(){
  showToast(
    '<?php echo $toast_data['type']; ?>',
    '<?php echo $toast_data['icon']; ?>',
    '<?php echo addslashes($toast_data['title']); ?>',
    '<?php echo addslashes($toast_data['msg']); ?>',
    <?php echo $error_type==='locked' ? 8000 : 5000; ?>
  );
});
<?php endif; ?>

// reCAPTCHA & submit
(function(){
  var form = document.getElementById('adminLoginForm');
  if(!form) return;
  form.addEventListener('submit', function(evt){
    evt.preventDefault();
    var usernameValue = document.getElementById('usernameField').value.trim();
    var passwordValue = document.getElementById('adminPassword').value;
    if(!usernameValue && !passwordValue){
      showToast('toast-error','fa-circle-xmark','Missing Credentials','Please fill up username and password first.',5000);
      return;
    }
    if(!usernameValue){
      showToast('toast-error','fa-circle-xmark','Missing Username','Please enter your username.',5000);
      return;
    }
    if(!passwordValue){
      showToast('toast-error','fa-circle-xmark','Missing Password','Please enter your password.',5000);
      return;
    }
    var btn = document.getElementById('loginBtn');
    if(typeof window.grecaptcha==='undefined'||typeof window.grecaptcha.ready!=='function'){
      showToast('toast-error','fa-circle-xmark','reCAPTCHA Error','Please refresh the page and try again.',5000);
      return;
    }
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
    grecaptcha.ready(function(){
      grecaptcha.execute('<?php echo $recaptcha_site_key; ?>',{action:'admin_login'}).then(function(token){
        document.getElementById('recaptchaToken').value = token;
        form.submit();
      }).catch(function(){
        showToast('toast-error','fa-circle-xmark','reCAPTCHA Error','Verification failed. Please refresh.',5000);
        btn.disabled=false;
        btn.innerHTML='<i class="fas fa-shield-halved"></i> Sign In to Admin';
      });
    });
  });
})();

// Password toggle
(function(){
  var btn=document.getElementById('togglePassword'), pwd=document.getElementById('adminPassword');
  if(!btn||!pwd) return;
  btn.addEventListener('click',function(){
    var icon=btn.querySelector('i');
    if(pwd.type==='password'){pwd.type='text';icon.classList.replace('fa-eye','fa-eye-slash');}
    else{pwd.type='password';icon.classList.replace('fa-eye-slash','fa-eye');}
    pwd.focus();
  });
})();

// Lock countdown timer
<?php if($error_type==='locked' && $lock_minutes > 0): ?>
(function(){
  var secs = <?php echo $lock_minutes * 60; ?>;
  var el = document.getElementById('lockTimerText');
  if(!el) return;
  var t = setInterval(function(){
    secs--;
    if(secs <= 0){ clearInterval(t); el.textContent='Refresh the page to try again.'; return; }
    var m = Math.floor(secs/60), s = secs%60;
    el.textContent = (m>0 ? m+'m ':'')+s+'s remaining';
  }, 1000);
})();
<?php endif; ?>
</script>
</body>
</html>
