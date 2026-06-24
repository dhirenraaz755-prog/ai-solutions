<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success=$error='';

if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){
  $db->query("DELETE FROM events WHERE id=".(int)$_GET['delete']);
  header('Location: events.php?msg=deleted'); exit;
}
if(isset($_GET['toggle'])&&is_numeric($_GET['toggle'])){
  $db->query("UPDATE events SET is_visible=1-is_visible WHERE id=".(int)$_GET['toggle']);
  header('Location: events.php?msg=updated'); exit;
}

$edit=null;
if(isset($_GET['edit'])&&is_numeric($_GET['edit'])){
  $r=$db->query("SELECT * FROM events WHERE id=".(int)$_GET['edit']);
  $edit=$r?$r->fetch_assoc():null;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action  =$_POST['action']??'add';
  $title   =$db->real_escape_string(trim($_POST['title']??''));
  $desc    =$db->real_escape_string(trim($_POST['description']??''));
  $date    =$db->real_escape_string($_POST['event_date']??'');
  $time    =$db->real_escape_string($_POST['event_time']??'');
  $location=$db->real_escape_string(trim($_POST['location']??''));
  if(!$title||!$date){ $error='Title and date are required.'; }
  else {
    $imgPath='';
    if(isset($_FILES['image'])&&$_FILES['image']['error']===0){
      $allowed=['image/jpeg','image/png','image/gif','image/webp'];
      if(!in_array($_FILES['image']['type'],$allowed)){ $error='Only JPG/PNG/GIF/WEBP allowed.'; }
      elseif($_FILES['image']['size']>5*1024*1024){ $error='Max 5MB per image.'; }
      else{
        $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
        $fn='event_'.time().'_'.rand(100,999).'.'.$ext;
        $uploadDir='../uploads/events/';
        if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
        if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$fn)){
          $imgPath=$db->real_escape_string('uploads/events/'.$fn);
        } else { $error='Image upload failed.'; }
      }
    }
    if(!$error){
      if($action==='update'&&is_numeric($_POST['id']??'')){
        $imgUpdate=$imgPath?",image_path='$imgPath'":'';
        $db->query("UPDATE events SET title='$title',description='$desc',event_date='$date',event_time='$time',location='$location'$imgUpdate WHERE id=".(int)$_POST['id']);
        $success='Event updated!'; $edit=null;
        header('Location: events.php?msg=updated'); exit;
      } else {
        $db->query("INSERT INTO events (title,description,event_date,event_time,location,image_path) VALUES ('$title','$desc','$date','$time','$location','$imgPath')");
        $success='Event added!';
        header('Location: events.php?msg=added'); exit;
      }
    }
  }
}

$upcoming = $db->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC")->fetch_all(MYSQLI_ASSOC);
$past     = $db->query("SELECT * FROM events WHERE event_date < CURDATE() ORDER BY event_date DESC")->fetch_all(MYSQLI_ASSOC);
$page_title="Events"; include 'includes/header.php';
?>

<style>
.events-layout{display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;}
@media(max-width:1000px){.events-layout{grid-template-columns:1fr;}}

/* Tab system */
.ev-tabs{display:flex;gap:0;border-bottom:2px solid var(--rule);margin-bottom:20px;}
.ev-tab{padding:10px 22px;font-size:.85rem;font-weight:700;font-family:var(--font-d);color:var(--ink-4);
  cursor:pointer;border-bottom:2.5px solid transparent;margin-bottom:-2px;transition:all .2s;
  display:flex;align-items:center;gap:8px;background:none;border-top:none;border-left:none;border-right:none;}
.ev-tab:hover{color:var(--ink);}
.ev-tab.active{color:var(--mint-dim);border-bottom-color:var(--mint-dim);}
.ev-tab .ev-count{background:var(--mint-soft);color:var(--mint-dim);border-radius:999px;padding:1px 8px;font-size:.7rem;}
.ev-tab.past-tab.active{color:#7C3AED;border-bottom-color:#7C3AED;}
.ev-tab.past-tab .ev-count{background:#EDE9FE;color:#7C3AED;}
.ev-panel{display:none;}
.ev-panel.active{display:block;}

/* Event cards grid */
.ev-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;}
@media(max-width:600px){.ev-cards{grid-template-columns:1fr;}}
.ev-card{background:var(--card-bg);border:1.5px solid var(--rule);border-radius:var(--radius-lg);
  overflow:hidden;box-shadow:var(--shadow-sm);transition:all .2s;}
.ev-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);}
.ev-card-img{height:140px;background:linear-gradient(135deg,var(--mint-soft),var(--teal-pale));
  display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;}
.ev-card-img img{width:100%;height:100%;object-fit:cover;}
.ev-card-img .no-img{font-size:2rem;color:var(--ink-4);opacity:.5;}
.ev-card-status{position:absolute;top:10px;right:10px;}
.ev-card-body{padding:16px;}
.ev-card-date{display:flex;align-items:center;gap:6px;font-size:.75rem;color:var(--ink-4);margin-bottom:6px;}
.ev-card-title{font-family:var(--font-d);font-size:.92rem;font-weight:700;color:var(--ink);margin-bottom:6px;line-height:1.3;}
.ev-card-loc{font-size:.78rem;color:var(--ink-3);display:flex;align-items:center;gap:5px;margin-bottom:12px;}
.ev-card-desc{font-size:.78rem;color:var(--ink-4);line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:12px;}
.ev-card-actions{display:flex;gap:8px;}
.ev-card-actions .btn{flex:1;justify-content:center;font-size:.76rem!important;}

/* Past events style */
.ev-card.past .ev-card-img{filter:grayscale(.35);}
.ev-card.past .ev-card-title{color:var(--ink-3);}

/* Form card */
.form-card{background:var(--card-bg);border:1.5px solid var(--rule);border-radius:var(--radius-lg);
  padding:24px;box-shadow:var(--shadow-sm);position:sticky;top:80px;}
.form-card h3{font-family:var(--font-d);font-size:.95rem;font-weight:700;color:var(--ink);
  margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.form-card h3 i{color:var(--mint-dim);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:480px){.form-row{grid-template-columns:1fr;}}

/* Empty state */
.ev-empty{text-align:center;padding:48px 20px;color:var(--ink-4);}
.ev-empty i{font-size:2.5rem;margin-bottom:12px;opacity:.4;}
.ev-empty p{font-size:.88rem;}

/* Upcoming timeline accent */
.upcoming-accent{border-left:3px solid var(--mint-dim);}
.past-accent{border-left:3px solid #8B5CF6;}
</style>

<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="page-hd">
  <div>
    <h1><i class="fas fa-calendar-days" style="color:var(--mint-dim);margin-right:8px;"></i>Events Manager</h1>
    <p><?php echo count($upcoming); ?> upcoming &bull; <?php echo count($past); ?> past</p>
  </div>
</div>

<div class="events-layout">

  <!-- Left: Tabs + Cards -->
  <div>
    <div class="ev-tabs">
      <button class="ev-tab active" onclick="switchTab('upcoming',this)">
        <i class="fas fa-calendar-check"></i> Upcoming
        <span class="ev-count"><?php echo count($upcoming); ?></span>
      </button>
      <button class="ev-tab past-tab" onclick="switchTab('past',this)">
        <i class="fas fa-calendar-xmark"></i> Past Events
        <span class="ev-count"><?php echo count($past); ?></span>
      </button>
    </div>

    <!-- Upcoming Panel -->
    <div class="ev-panel active" id="panel-upcoming">
      <?php if(empty($upcoming)): ?>
      <div class="ev-empty">
        <i class="fas fa-calendar-plus"></i>
        <p>No upcoming events. Add one using the form!</p>
      </div>
      <?php else: ?>
      <div class="ev-cards">
        <?php foreach($upcoming as $ev): ?>
        <div class="ev-card upcoming-accent">
          <div class="ev-card-img">
            <?php if(!empty($ev['image_path'])&&file_exists('../'.$ev['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($ev['image_path']); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?>">
            <?php else: ?>
            <i class="fas fa-calendar-star no-img"></i>
            <?php endif; ?>
            <div class="ev-card-status">
              <span class="badge <?php echo $ev['is_visible']?'badge-success':'badge-error'; ?>" style="font-size:.65rem!important;">
                <?php echo $ev['is_visible']?'Visible':'Hidden'; ?>
              </span>
            </div>
          </div>
          <div class="ev-card-body">
            <div class="ev-card-date">
              <i class="fas fa-calendar" style="color:var(--mint-dim);"></i>
              <?php echo date('D, d M Y',strtotime($ev['event_date'])); ?>
              <?php if($ev['event_time']): ?>&nbsp;&bull;&nbsp;<i class="fas fa-clock"></i> <?php echo date('g:i A',strtotime($ev['event_time'])); ?><?php endif; ?>
            </div>
            <div class="ev-card-title"><?php echo htmlspecialchars($ev['title']); ?></div>
            <?php if(!empty($ev['location'])): ?>
            <div class="ev-card-loc"><i class="fas fa-location-dot" style="color:var(--coral);"></i><?php echo htmlspecialchars($ev['location']); ?></div>
            <?php endif; ?>
            <?php if(!empty($ev['description'])): ?>
            <div class="ev-card-desc"><?php echo htmlspecialchars($ev['description']); ?></div>
            <?php endif; ?>
            <div class="ev-card-actions">
              <a href="?edit=<?php echo $ev['id']; ?>" class="btn btn-outline btn-sm"><i class="fas fa-pen"></i> Edit</a>
              <a href="?toggle=<?php echo $ev['id']; ?>" class="btn btn-ghost btn-sm" title="Toggle visibility"><i class="fas fa-eye<?php echo $ev['is_visible']?'':'-slash'; ?>"></i></a>
              <a href="?delete=<?php echo $ev['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this event?')"><i class="fas fa-trash"></i></a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Past Events Panel -->
    <div class="ev-panel" id="panel-past">
      <?php if(empty($past)): ?>
      <div class="ev-empty">
        <i class="fas fa-calendar-xmark"></i>
        <p>No past events recorded yet.</p>
      </div>
      <?php else: ?>
      <div class="ev-cards">
        <?php foreach($past as $ev): ?>
        <div class="ev-card past past-accent">
          <div class="ev-card-img">
            <?php if(!empty($ev['image_path'])&&file_exists('../'.$ev['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($ev['image_path']); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?>">
            <?php else: ?>
            <i class="fas fa-calendar-check no-img"></i>
            <?php endif; ?>
            <div class="ev-card-status">
              <span class="badge" style="background:#EDE9FE;color:#6D28D9;font-size:.65rem!important;">Past</span>
            </div>
          </div>
          <div class="ev-card-body">
            <div class="ev-card-date">
              <i class="fas fa-calendar" style="color:#8B5CF6;"></i>
              <?php echo date('D, d M Y',strtotime($ev['event_date'])); ?>
              <?php if($ev['event_time']): ?>&nbsp;&bull;&nbsp;<i class="fas fa-clock"></i> <?php echo date('g:i A',strtotime($ev['event_time'])); ?><?php endif; ?>
            </div>
            <div class="ev-card-title"><?php echo htmlspecialchars($ev['title']); ?></div>
            <?php if(!empty($ev['location'])): ?>
            <div class="ev-card-loc"><i class="fas fa-location-dot" style="color:var(--coral);"></i><?php echo htmlspecialchars($ev['location']); ?></div>
            <?php endif; ?>
            <?php if(!empty($ev['description'])): ?>
            <div class="ev-card-desc"><?php echo htmlspecialchars($ev['description']); ?></div>
            <?php endif; ?>
            <div class="ev-card-actions">
              <a href="?edit=<?php echo $ev['id']; ?>" class="btn btn-outline btn-sm"><i class="fas fa-pen"></i> Edit</a>
              <a href="?delete=<?php echo $ev['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this event?')"><i class="fas fa-trash"></i></a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right: Form -->
  <div class="form-card">
    <h3><i class="fas fa-<?php echo $edit?'pen':'calendar-plus'; ?>"></i><?php echo $edit?'Edit Event':'Add New Event'; ?></h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="<?php echo $edit?'update':'add'; ?>">
      <?php if($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>

      <div class="form-group">
        <label>Event Title <span style="color:var(--coral);">*</span></label>
        <input type="text" name="title" required placeholder="e.g. AI Innovation Summit" value="<?php echo htmlspecialchars($edit['title']??''); ?>">
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Event details and agenda…"><?php echo htmlspecialchars($edit['description']??''); ?></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Date <span style="color:var(--coral);">*</span></label>
          <input type="date" name="event_date" required value="<?php echo htmlspecialchars($edit['event_date']??''); ?>">
        </div>
        <div class="form-group">
          <label>Time</label>
          <input type="time" name="event_time" value="<?php echo htmlspecialchars($edit['event_time']??''); ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" placeholder="Venue name or Online" value="<?php echo htmlspecialchars($edit['location']??''); ?>">
      </div>
      <div class="form-group">
        <label>Event Image <span style="font-size:.72rem;color:var(--ink-4);font-weight:400;">(JPG/PNG/WEBP · max 5MB)</span></label>
        <?php if($edit&&!empty($edit['image_path'])&&file_exists('../'.$edit['image_path'])): ?>
        <div style="margin-bottom:8px;"><img src="../<?php echo htmlspecialchars($edit['image_path']); ?>" style="max-height:70px;border-radius:var(--radius-md);border:1px solid var(--rule);object-fit:cover;"></div>
        <?php endif; ?>
        <label class="file-drop" for="evtImgFile" style="cursor:pointer;">
          <input type="file" id="evtImgFile" name="image" accept="image/*" onchange="previewEvtImg(this)">
          <i class="fas fa-cloud-arrow-up"></i>
          <strong>Click to browse</strong>
          <p id="evtFileLabel" style="font-size:.75rem;margin:0;">or drag and drop</p>
        </label>
        <div id="evtImgPreview" style="display:none;margin-top:8px;">
          <img id="evtPreviewEl" style="width:100%;border-radius:var(--radius-md);max-height:110px;object-fit:cover;">
        </div>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
          <i class="fas fa-<?php echo $edit?'save':'plus'; ?>"></i><?php echo $edit?' Update Event':' Add Event'; ?>
        </button>
        <?php if($edit): ?><a href="events.php" class="btn btn-ghost"><i class="fas fa-xmark"></i></a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<script>
function switchTab(name, btn){
  document.querySelectorAll('.ev-tab').forEach(function(t){t.classList.remove('active');});
  document.querySelectorAll('.ev-panel').forEach(function(p){p.classList.remove('active');});
  btn.classList.add('active');
  document.getElementById('panel-'+name).classList.add('active');
}
function previewEvtImg(input){
  var preview=document.getElementById('evtImgPreview'),el=document.getElementById('evtPreviewEl'),label=document.getElementById('evtFileLabel');
  if(input.files&&input.files[0]){
    var reader=new FileReader();
    reader.onload=function(e){el.src=e.target.result;preview.style.display='block';label.textContent=input.files[0].name;};
    reader.readAsDataURL(input.files[0]);
  }
}
// If editing a past event, switch to past tab
<?php if($edit && strtotime($edit['event_date']??'today') < strtotime('today')): ?>
document.addEventListener('DOMContentLoaded',function(){
  switchTab('past', document.querySelector('.past-tab'));
});
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
