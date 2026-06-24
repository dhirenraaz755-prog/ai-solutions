<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success=$error='';

if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $db->query("DELETE FROM articles WHERE id=".(int)$_GET['delete']); header('Location: articles.php?msg=deleted'); exit; }
if(isset($_GET['toggle'])&&is_numeric($_GET['toggle'])){ $db->query("UPDATE articles SET is_published=1-is_published WHERE id=".(int)$_GET['toggle']); header('Location: articles.php?msg=updated'); exit; }

$edit=null;
if(isset($_GET['edit'])&&is_numeric($_GET['edit'])){ $r=$db->query("SELECT * FROM articles WHERE id=".(int)$_GET['edit']); $edit=$r?$r->fetch_assoc():null; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action =$_POST['action']??'add';
  $title  =$db->real_escape_string(trim($_POST['title']??''));
  $content=$db->real_escape_string(trim($_POST['content']??''));
  $author =$db->real_escape_string(trim($_POST['author']??'AI-Solutions Team'));
  if(!$title||!$content){ $error='Title and content are required.'; }
  else {
    // Handle image upload
    $imgPath='';
    if(isset($_FILES['image'])&&$_FILES['image']['error']===0){
      $allowed=['image/jpeg','image/png','image/gif','image/webp'];
      if(!in_array($_FILES['image']['type'],$allowed)){ $error='Only JPG/PNG/GIF/WEBP allowed.'; }
      elseif($_FILES['image']['size']>5*1024*1024){ $error='Max 5MB per image.'; }
      else{
        $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
        $fn='article_'.time().'_'.rand(100,999).'.'.$ext;
        $uploadDir='../uploads/articles/';
        if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
        if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$fn)){
          $imgPath=$db->real_escape_string('uploads/articles/'.$fn);
        } else { $error='Image upload failed.'; }
      }
    }
    if(!$error){
      if($action==='update'&&is_numeric($_POST['id']??'')){
        $imgUpdate=$imgPath ? ",image_path='$imgPath'" : '';
        $db->query("UPDATE articles SET title='$title',content='$content',author='$author'$imgUpdate WHERE id=".(int)$_POST['id']);
        $success='Article updated!'; $edit=null;
      } else {
        $db->query("INSERT INTO articles (title,content,author,image_path) VALUES ('$title','$content','$author','$imgPath')");
        $success='Article published!';
      }
    }
  }
}

$arts=$db->query("SELECT * FROM articles ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$page_title="Articles / Blog"; include 'includes/header.php';
?>

<?php if(isset($_GET['msg'])): ?><div class="alert alert-<?php echo $_GET['msg']==='deleted'?'error':'success'; ?>"><i class="fas fa-<?php echo $_GET['msg']==='deleted'?'trash':'check'; ?>"></i><?php echo $_GET['msg']==='deleted'?'Article deleted.':'Updated.'; ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check"></i><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i><?php echo $error; ?></div><?php endif; ?>

<!-- Stats -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px;">
  <div class="stat-card c-cyan"><div class="stat-ico ico-cyan"><i class="fas fa-newspaper"></i></div><div><div class="stat-num"><?php echo count($arts); ?></div><div class="stat-lbl">Total Articles</div></div></div>
  <div class="stat-card c-green"><div class="stat-ico ico-green"><i class="fas fa-circle-check"></i></div><div><div class="stat-num"><?php echo count(array_filter($arts,fn($a)=>$a['is_published'])); ?></div><div class="stat-lbl">Published</div></div></div>
  <div class="stat-card c-amber"><div class="stat-ico ico-amber"><i class="fas fa-file-pen"></i></div><div><div class="stat-num"><?php echo count(array_filter($arts,fn($a)=>!$a['is_published'])); ?></div><div class="stat-lbl">Drafts</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 400px;gap:20px;align-items:start;">

<!-- Table -->
<div class="card">
  <div class="card-head">
    <h3><i class="fas fa-newspaper"></i>Articles</h3>
  </div>
  <?php if(empty($arts)): ?>
  <div class="empty-state"><i class="fas fa-newspaper"></i><p>No articles yet. Write one!</p></div>
  <?php else: ?>
  <div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Title</th><th>Author</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($arts as $a): ?>
    <tr>
      <td style="color:var(--ink-4);font-size:.76rem;"><?php echo $a['id']; ?></td>
      <td class="td-clip" style="max-width:220px;"><strong style="color:var(--ink);"><?php echo htmlspecialchars($a['title']); ?></strong></td>
      <td style="color:var(--ink-3);"><?php echo htmlspecialchars($a['author']); ?></td>
      <td>
        <a href="?toggle=<?php echo $a['id']; ?>">
          <span class="badge <?php echo $a['is_published']?'badge-success':'badge-warning'; ?>">
            <i class="fas fa-<?php echo $a['is_published']?'circle-check':'clock'; ?>"></i>
            <?php echo $a['is_published']?'Published':'Draft'; ?>
          </span>
        </a>
      </td>
      <td style="white-space:nowrap;color:var(--ink-4);font-size:.76rem;"><?php echo date('d M Y',strtotime($a['created_at'])); ?></td>
      <td style="display:flex;gap:5px;">
        <a href="?edit=<?php echo $a['id']; ?>" class="btn btn-outline btn-sm"><i class="fas fa-pen"></i></a>
        <a href="?toggle=<?php echo $a['id']; ?>" class="btn btn-<?php echo $a['is_published']?'warning':'success'; ?> btn-sm">
          <i class="fas fa-<?php echo $a['is_published']?'eye-slash':'eye'; ?>"></i>
        </a>
        <a href="?delete=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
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
  <h3><i class="fas fa-<?php echo $edit?'pen':'pen-nib'; ?>"></i><?php echo $edit?'Edit Article':'Write Article'; ?></h3>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?php echo $edit?'update':'add'; ?>">
    <?php if($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>
    <div class="form-group"><label>Title *</label><input type="text" name="title" required placeholder="Article title" value="<?php echo htmlspecialchars($edit['title']??''); ?>"></div>
    <div class="form-group"><label>Author</label><input type="text" name="author" placeholder="Author name" value="<?php echo htmlspecialchars($edit['author']??'AI-Solutions Team'); ?>"></div>
    <div class="form-group"><label>Content *</label><textarea name="content" required placeholder="Write your article here…" style="min-height:200px;"><?php echo htmlspecialchars($edit['content']??''); ?></textarea></div>
    <div class="form-group">
      <label>Featured Image <span style="font-size:.72rem;color:var(--ink-4);font-weight:400;">(optional · JPG/PNG/WEBP · max 5MB)</span></label>
      <?php if($edit&&!empty($edit['image_path'])&&file_exists('../'.$edit['image_path'])): ?>
      <div style="margin-bottom:8px;"><img src="../<?php echo htmlspecialchars($edit['image_path']); ?>" style="max-height:80px;border-radius:var(--radius-md);border:1px solid var(--rule);object-fit:cover;"></div>
      <p style="font-size:.75rem;color:var(--ink-4);margin-bottom:4px;">Upload a new image to replace the current one.</p>
      <?php endif; ?>
      <label class="file-drop" for="artImgFile">
        <input type="file" id="artImgFile" name="image" accept="image/*" onchange="previewArtImg(this)">
        <i class="fas fa-cloud-arrow-up"></i>
        <strong>Click to browse</strong>
        <p id="artFileLabel">or drag and drop here</p>
      </label>
      <div id="artImgPreview" style="display:none;margin-top:8px;">
        <img id="artPreviewEl" style="width:100%;border-radius:var(--radius-md);max-height:120px;object-fit:cover;">
      </div>
    </div>
    <div style="display:flex;gap:8px;">
      <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
        <i class="fas fa-<?php echo $edit?'save':'paper-plane'; ?>"></i><?php echo $edit?' Update':' Publish'; ?>
      </button>
      <?php if($edit): ?><a href="articles.php" class="btn btn-ghost"><i class="fas fa-xmark"></i></a><?php endif; ?>
    </div>
  </form>
</div>
<script>
function previewArtImg(input){
  const preview=document.getElementById('artImgPreview');
  const el=document.getElementById('artPreviewEl');
  const label=document.getElementById('artFileLabel');
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{el.src=e.target.result;preview.style.display='block';label.textContent=input.files[0].name;};
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

</div>
<?php include 'includes/footer.php'; ?>
