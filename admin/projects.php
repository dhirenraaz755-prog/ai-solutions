<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success=$error='';

if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $db->query("DELETE FROM projects WHERE id=".(int)$_GET['delete']); header('Location: projects.php?msg=deleted'); exit; }
if(isset($_GET['toggle'])&&is_numeric($_GET['toggle'])){ $db->query("UPDATE projects SET is_visible=1-is_visible WHERE id=".(int)$_GET['toggle']); header('Location: projects.php?msg=updated'); exit; }

$edit=null;
if(isset($_GET['edit'])&&is_numeric($_GET['edit'])){ $r=$db->query("SELECT * FROM projects WHERE id=".(int)$_GET['edit']); $edit=$r?$r->fetch_assoc():null; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action  =$_POST['action']??'add';
  $title   =$db->real_escape_string(trim($_POST['title']??''));
  $client  =$db->real_escape_string(trim($_POST['client']??''));
  $industry=$db->real_escape_string(trim($_POST['industry']??''));
  $desc    =$db->real_escape_string(trim($_POST['description']??''));
  $outcome =$db->real_escape_string(trim($_POST['outcome']??''));
  if(!$title||!$desc){ $error='Title and description are required.'; }
  else {
    // Handle image upload
    $imgPath='';
    if(isset($_FILES['image'])&&$_FILES['image']['error']===0){
      $allowed=['image/jpeg','image/png','image/gif','image/webp'];
      if(!in_array($_FILES['image']['type'],$allowed)){ $error='Only JPG/PNG/GIF/WEBP allowed.'; }
      elseif($_FILES['image']['size']>5*1024*1024){ $error='Max 5MB per image.'; }
      else{
        $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
        $fn='project_'.time().'_'.rand(100,999).'.'.$ext;
        $uploadDir='../uploads/projects/';
        if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
        if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$fn)){
          $imgPath=$db->real_escape_string('uploads/projects/'.$fn);
        } else { $error='Image upload failed.'; }
      }
    }
    if(!$error){
      if($action==='update'&&is_numeric($_POST['id']??'')){
        $imgUpdate=$imgPath ? ",image_path='$imgPath'" : '';
        $db->query("UPDATE projects SET title='$title',client='$client',industry='$industry',description='$desc',outcome='$outcome'$imgUpdate WHERE id=".(int)$_POST['id']);
        $success='Project updated!'; $edit=null;
      } else {
        $db->query("INSERT INTO projects (title,client,industry,description,outcome,image_path) VALUES ('$title','$client','$industry','$desc','$outcome','$imgPath')");
        $success='Project added!';
      }
    }
  }
}

$projs=$db->query("SELECT * FROM projects ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$page_title="Projects / Case Studies"; include 'includes/header.php';
?>

<?php if(isset($_GET['msg'])): ?><div class="alert alert-<?php echo $_GET['msg']==='deleted'?'error':'success'; ?>"><i class="fas fa-<?php echo $_GET['msg']==='deleted'?'trash':'check'; ?>"></i><?php echo $_GET['msg']==='deleted'?'Project deleted.':'Updated.'; ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check"></i><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i><?php echo $error; ?></div><?php endif; ?>

<!-- Stats -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px;">
  <div class="stat-card c-cyan"><div class="stat-ico ico-cyan"><i class="fas fa-folder-open"></i></div><div><div class="stat-num"><?php echo count($projs); ?></div><div class="stat-lbl">Total Projects</div></div></div>
  <div class="stat-card c-green"><div class="stat-ico ico-green"><i class="fas fa-eye"></i></div><div><div class="stat-num"><?php echo count(array_filter($projs,fn($p)=>$p['is_visible'])); ?></div><div class="stat-lbl">Visible</div></div></div>
  <div class="stat-card c-amber"><div class="stat-ico ico-amber"><i class="fas fa-industry"></i></div><div><div class="stat-num"><?php echo count(array_unique(array_filter(array_column($projs,'industry')))); ?></div><div class="stat-lbl">Industries</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">

<!-- Table -->
<div class="card">
  <div class="card-head">
    <h3><i class="fas fa-folder-open"></i>Case Studies</h3>
  </div>
  <?php if(empty($projs)): ?>
  <div class="empty-state"><i class="fas fa-folder-open"></i><p>No projects yet. Add one!</p></div>
  <?php else: ?>
  <div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Title</th><th>Client</th><th>Industry</th><th>Visible</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php
    $ind_colors=['Retail'=>'badge-info','Healthcare'=>'badge-success','Finance'=>'badge-warning','Manufacturing'=>'badge-purple','Logistics'=>'badge-info','Technology'=>'badge-navy','Other'=>'badge-info'];
    foreach($projs as $p): ?>
    <tr>
      <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $p['id']; ?></td>
      <td class="td-clip" style="max-width:200px;"><strong style="color:var(--ink);"><?php echo htmlspecialchars($p['title']); ?></strong></td>
      <td style="color:var(--ink-3);"><?php echo htmlspecialchars($p['client']??'—'); ?></td>
      <td>
        <?php if($p['industry']): ?>
        <span class="badge <?php echo $ind_colors[$p['industry']]??'badge-info'; ?>"><?php echo htmlspecialchars($p['industry']); ?></span>
        <?php else: ?>—<?php endif; ?>
      </td>
      <td>
        <a href="?toggle=<?php echo $p['id']; ?>">
          <span class="badge <?php echo $p['is_visible']?'badge-success':'badge-error'; ?>"><?php echo $p['is_visible']?'Yes':'No'; ?></span>
        </a>
      </td>
      <td style="white-space:nowrap;color:var(--ink-4);font-size:.76rem;"><?php echo date('d M Y',strtotime($p['created_at'])); ?></td>
      <td style="display:flex;gap:5px;">
        <a href="?edit=<?php echo $p['id']; ?>" class="btn btn-outline btn-sm"><i class="fas fa-pen"></i></a>
        <a href="?toggle=<?php echo $p['id']; ?>" class="btn btn-<?php echo $p['is_visible']?'warning':'success'; ?> btn-sm"><i class="fas fa-<?php echo $p['is_visible']?'eye-slash':'eye'; ?>"></i></a>
        <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</div>

<!-- Form -->
<div class="form-card">
  <h3><i class="fas fa-<?php echo $edit?'pen':'plus'; ?>"></i><?php echo $edit?'Edit Project':'Add Project'; ?></h3>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?php echo $edit?'update':'add'; ?>">
    <?php if($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>
    <div class="form-group"><label>Project Title *</label><input type="text" name="title" required placeholder="e.g. AI Customer Support Platform" value="<?php echo htmlspecialchars($edit['title']??''); ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>Client</label><input type="text" name="client" placeholder="Client name" value="<?php echo htmlspecialchars($edit['client']??''); ?>"></div>
      <div class="form-group">
        <label>Industry</label>
        <select name="industry">
          <?php foreach(['Retail','Healthcare','Finance','Manufacturing','Logistics','Education','Technology','Other'] as $ind): ?>
          <option value="<?php echo $ind; ?>" <?php echo (($edit['industry']??'')===$ind)?'selected':''; ?>><?php echo $ind; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-group"><label>Description *</label><textarea name="description" required placeholder="Describe the project and solution…"><?php echo htmlspecialchars($edit['description']??''); ?></textarea></div>
    <div class="form-group"><label>Outcome / Results</label><textarea name="outcome" placeholder="Key results achieved…" style="min-height:70px;"><?php echo htmlspecialchars($edit['outcome']??''); ?></textarea></div>
    <div class="form-group">
      <label>Project Image <span style="font-size:.72rem;color:var(--ink-4);font-weight:400;">(optional · JPG/PNG/WEBP · max 5MB)</span></label>
      <?php if($edit&&!empty($edit['image_path'])&&file_exists('../'.$edit['image_path'])): ?>
      <div style="margin-bottom:8px;"><img src="../<?php echo htmlspecialchars($edit['image_path']); ?>" style="max-height:80px;border-radius:var(--radius-md);border:1px solid var(--rule);object-fit:cover;"></div>
      <p style="font-size:.75rem;color:var(--ink-4);margin-bottom:4px;">Upload a new image to replace the current one.</p>
      <?php endif; ?>
      <label class="file-drop" for="projImgFile">
        <input type="file" id="projImgFile" name="image" accept="image/*" onchange="previewProjImg(this)">
        <i class="fas fa-cloud-arrow-up"></i>
        <strong>Click to browse</strong>
        <p id="projFileLabel">or drag and drop here</p>
      </label>
      <div id="projImgPreview" style="display:none;margin-top:8px;">
        <img id="projPreviewEl" style="width:100%;border-radius:var(--radius-md);max-height:120px;object-fit:cover;">
      </div>
    </div>
    <div style="display:flex;gap:8px;">
      <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;"><i class="fas fa-<?php echo $edit?'save':'plus'; ?>"></i><?php echo $edit?' Update':' Add Project'; ?></button>
      <?php if($edit): ?><a href="projects.php" class="btn btn-ghost"><i class="fas fa-xmark"></i></a><?php endif; ?>
    </div>
  </form>
</div>
<script>
function previewProjImg(input){
  const preview=document.getElementById('projImgPreview');
  const el=document.getElementById('projPreviewEl');
  const label=document.getElementById('projFileLabel');
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{el.src=e.target.result;preview.style.display='block';label.textContent=input.files[0].name;};
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

</div>
<?php include 'includes/footer.php'; ?>
