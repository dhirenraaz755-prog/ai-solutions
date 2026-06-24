<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';
$db = getDB();
$success=$error='';

// Delete
if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){
  $id=(int)$_GET['delete'];
  $r=$db->query("SELECT image_path FROM gallery WHERE id=$id")->fetch_assoc();
  if($r&&!empty($r['image_path'])&&file_exists('../'.$r['image_path'])) @unlink('../'.$r['image_path']);
  $db->query("DELETE FROM gallery WHERE id=$id");
  header('Location: gallery.php?msg=deleted'); exit;
}
// Toggle
if(isset($_GET['toggle'])&&is_numeric($_GET['toggle'])){ $db->query("UPDATE gallery SET is_visible=1-is_visible WHERE id=".(int)$_GET['toggle']); header('Location: gallery.php?msg=updated'); exit; }

// Add
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='add'){
  $title =$db->real_escape_string(trim($_POST['title']??''));
  $desc  =$db->real_escape_string(trim($_POST['description']??''));
  $cat   =$db->real_escape_string(trim($_POST['category']??'General'));
  if(!$title){ $error='Title is required.'; }
  elseif(isset($_FILES['image'])&&$_FILES['image']['error']===0){
    $allowed=['image/jpeg','image/png','image/gif','image/webp'];
    if(!in_array($_FILES['image']['type'],$allowed)){ $error='Only JPG/PNG/GIF/WEBP allowed.'; }
    elseif($_FILES['image']['size']>5*1024*1024){ $error='Max 5MB per image.'; }
    else{
      $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
      $fn='gallery_'.time().'_'.rand(100,999).'.'.$ext;
      $uploadDir='../uploads/gallery/';
      if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
      $dest=$uploadDir.$fn;
      if(move_uploaded_file($_FILES['image']['tmp_name'],$dest)){
        $path=$db->real_escape_string('uploads/gallery/'.$fn);
        $db->query("INSERT INTO gallery (title,description,image_path,category) VALUES ('$title','$desc','$path','$cat')");
        $success='Image uploaded and added!';
      } else { $error='Upload failed. Check folder permissions.'; }
    }
  } else {
    $db->query("INSERT INTO gallery (title,description,image_path,category) VALUES ('$title','$desc','','$cat')");
    $success='Gallery entry added (no image).';
  }
}

// Edit (save)
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])&&$_POST['action']==='edit'){
  $id=(int)$_POST['edit_id'];
  $title=$db->real_escape_string(trim($_POST['title']??''));
  $desc=$db->real_escape_string(trim($_POST['description']??''));
  $cat=$db->real_escape_string(trim($_POST['category']??'General'));
  if(!$title){ $error='Title is required.'; }
  else {
    // Handle new image upload on edit
    if(isset($_FILES['image'])&&$_FILES['image']['error']===0){
      $allowed=['image/jpeg','image/png','image/gif','image/webp'];
      if(!in_array($_FILES['image']['type'],$allowed)){ $error='Only JPG/PNG/GIF/WEBP allowed.'; }
      elseif($_FILES['image']['size']>5*1024*1024){ $error='Max 5MB.'; }
      else{
        $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
        $fn='gallery_'.time().'_'.rand(100,999).'.'.$ext;
        $uploadDir='../uploads/gallery/';
        if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
        if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$fn)){
          $path=$db->real_escape_string('uploads/gallery/'.$fn);
          $db->query("UPDATE gallery SET title='$title',description='$desc',category='$cat',image_path='$path' WHERE id=$id");
          $success='Gallery item updated with new image!';
        } else { $error='Upload failed.'; }
      }
    } else {
      $db->query("UPDATE gallery SET title='$title',description='$desc',category='$cat' WHERE id=$id");
      $success='Gallery item updated!';
    }
  }
}

$items = $db->query("SELECT * FROM gallery ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$page_title="Gallery"; include 'includes/header.php';
?>

<?php if(isset($_GET['msg'])): ?><div class="alert alert-<?php echo $_GET['msg']==='deleted'?'error':'success'; ?>"><i class="fas fa-<?php echo $_GET['msg']==='deleted'?'trash':'check'; ?>"></i> <?php echo $_GET['msg']==='deleted'?'Image deleted.':'Updated successfully.'; ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><i class="fas fa-xmark"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="page-hd">
  <div>
    <h1><i class="fas fa-images" style="color:var(--mint-dim);margin-right:8px;"></i>Gallery</h1>
    <p>Manage images displayed in the public gallery. Toggle visibility, edit, or delete entries.</p>
  </div>
  <div style="display:flex;align-items:center;gap:10px;">
    <span class="badge badge-info" style="font-size:.82rem;padding:6px 12px;"><?php echo count($items); ?> Images</span>
    <span class="badge badge-success" style="font-size:.82rem;padding:6px 12px;"><?php echo count(array_filter($items,fn($i)=>$i['is_visible'])); ?> Visible</span>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">

  <!-- Gallery list -->
  <div class="card">
    <div class="card-head">
      <h3><i class="fas fa-images"></i>Gallery Images</h3>
    </div>
    <?php if(empty($items)): ?>
    <div class="empty-state"><i class="fas fa-images"></i><p>No images yet. Upload one using the form!</p></div>
    <?php else: ?>
    <div class="gallery-admin-grid" style="padding:16px;">
      <?php
      $cat_colors=['Events'=>'badge-success','Team'=>'badge-info','Solutions'=>'badge-warn','General'=>'badge-info','Awards'=>'badge-warn'];
      $num=1; foreach($items as $img): ?>
      <div class="ga-item">
        <div class="ga-thumb" style="position:relative;">
          <?php if(!empty($img['image_path'])&&file_exists('../'.$img['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>">
          <?php else: ?>
            <i class="fas fa-image"></i>
          <?php endif; ?>
          <span style="position:absolute;top:4px;left:4px;background:rgba(0,0,0,.6);color:#fff;font-size:.65rem;font-weight:700;padding:2px 6px;border-radius:4px;"><?php echo $num++; ?></span>
          <span style="position:absolute;top:4px;right:4px;">
            <span class="badge <?php echo $img['is_visible']?'badge-success':'badge-error'; ?>" style="font-size:.62rem;padding:2px 6px;"><?php echo $img['is_visible']?'On':'Off'; ?></span>
          </span>
        </div>
        <div class="ga-info">
          <div class="ga-title"><?php echo htmlspecialchars($img['title']); ?></div>
          <?php if($img['description']): ?>
          <div style="font-size:.73rem;color:var(--ink-4);margin-bottom:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?php echo htmlspecialchars($img['description']); ?>"><?php echo htmlspecialchars(substr($img['description'],0,50)); ?></div>
          <?php endif; ?>
          <div class="ga-cat">
            <span class="badge <?php echo $cat_colors[$img['category']]??'badge-info'; ?>" style="font-size:.65rem;"><?php echo htmlspecialchars($img['category']); ?></span>
          </div>
          <div class="ga-actions" style="flex-wrap:wrap;gap:4px;">
            <!-- Edit button -->
            <button onclick="openEdit(<?php echo htmlspecialchars(json_encode($img)); ?>)" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;" title="Edit">
              <i class="fas fa-pencil"></i> Edit
            </button>
            <a href="?toggle=<?php echo $img['id']; ?>" class="btn btn-<?php echo $img['is_visible']?'warning':'success'; ?> btn-sm" style="flex:1;justify-content:center;" title="<?php echo $img['is_visible']?'Hide':'Show'; ?>">
              <i class="fas fa-<?php echo $img['is_visible']?'eye-slash':'eye'; ?>"></i> <?php echo $img['is_visible']?'Hide':'Show'; ?>
            </a>
            <a href="?delete=<?php echo $img['id']; ?>" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;" onclick="return confirm('Delete this image?')" title="Delete">
              <i class="fas fa-trash"></i> Delete
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Upload form -->
  <div class="form-card" id="addForm">
    <h3><i class="fas fa-cloud-arrow-up"></i>Upload Image</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label>Title *</label>
        <input type="text" name="title" placeholder="Image title" required>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category">
          <option value="Events">Events</option>
          <option value="Team">Team</option>
          <option value="Solutions">Solutions</option>
          <option value="General">General</option>
          <option value="Awards">Awards</option>
        </select>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" placeholder="Optional description…" style="min-height:60px;"></textarea>
      </div>
      <div class="form-group">
        <label>Image File <span style="font-size:.72rem;color:var(--ink-4);font-weight:400;">(JPG/PNG/WEBP · max 5MB)</span></label>
        <label class="file-drop" for="imgFile">
          <input type="file" id="imgFile" name="image" accept="image/*" onchange="previewImg(this,'previewEl','fileLabel','imgPreview')">
          <i class="fas fa-cloud-arrow-up"></i>
          <strong>Click to browse</strong>
          <p id="fileLabel">or drag and drop here</p>
        </label>
        <div id="imgPreview" style="display:none;margin-top:8px;">
          <img id="previewEl" style="width:100%;border-radius:var(--radius-md);max-height:150px;object-fit:cover;">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Add to Gallery</button>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
  <div style="background:#ffffff;border:1.5px solid #e5e7eb;border-radius:16px;max-width:480px;width:90%;max-height:88vh;overflow-y:auto;padding:28px;position:relative;box-shadow:0 30px 60px rgba(0,0,0,.4);">
    <button onclick="document.getElementById('editModal').style.display='none'" style="position:absolute;top:14px;right:14px;background:none;border:none;color:var(--ink-3);font-size:1.2rem;cursor:pointer;"><i class="fas fa-xmark"></i></button>
    <h3 style="margin:0 0 20px;display:flex;align-items:center;gap:8px;"><i class="fas fa-pencil" style="color:var(--mint-dim);"></i> Edit Gallery Item</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="edit_id" id="edit_id">
      <div id="editCurrentImg" style="margin-bottom:14px;"></div>
      <div class="form-group">
        <label>Title *</label>
        <input type="text" name="title" id="edit_title" placeholder="Image title" required>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category" id="edit_category">
          <option value="Events">Events</option>
          <option value="Team">Team</option>
          <option value="Solutions">Solutions</option>
          <option value="General">General</option>
          <option value="Awards">Awards</option>
        </select>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" id="edit_description" placeholder="Optional description…" style="min-height:60px;"></textarea>
      </div>
      <div class="form-group">
        <label>Replace Image <span style="font-size:.72rem;color:var(--ink-4);font-weight:400;">(leave empty to keep current)</span></label>
        <label class="file-drop" for="editImgFile">
          <input type="file" id="editImgFile" name="image" accept="image/*" onchange="previewImg(this,'editPreviewEl','editFileLabel','editImgPreview')">
          <i class="fas fa-cloud-arrow-up"></i>
          <strong>Click to browse</strong>
          <p id="editFileLabel">or drag and drop here</p>
        </label>
        <div id="editImgPreview" style="display:none;margin-top:8px;">
          <img id="editPreviewEl" style="width:100%;border-radius:var(--radius-md);max-height:140px;object-fit:cover;">
        </div>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-save"></i> Save Changes</button>
        <button type="button" onclick="document.getElementById('editModal').style.display='none'" class="btn btn-outline" style="flex:1;">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function previewImg(input,imgId,labelId,wrapId){
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{
      document.getElementById(imgId).src=e.target.result;
      document.getElementById(wrapId).style.display='block';
      document.getElementById(labelId).textContent=input.files[0].name;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
function openEdit(img){
  document.getElementById('edit_id').value=img.id;
  document.getElementById('edit_title').value=img.title||'';
  document.getElementById('edit_description').value=img.description||'';
  document.getElementById('edit_category').value=img.category||'General';
  // Show current image
  const wrap=document.getElementById('editCurrentImg');
  if(img.image_path){
    wrap.innerHTML=`<div style="margin-bottom:4px;font-size:.75rem;color:var(--ink-4);font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Current Image</div><img src="../${img.image_path}" style="width:100%;max-height:120px;object-fit:cover;border-radius:8px;">`;
  } else { wrap.innerHTML=''; }
  // Reset file inputs
  document.getElementById('editImgFile').value='';
  document.getElementById('editImgPreview').style.display='none';
  document.getElementById('editFileLabel').textContent='or drag and drop here';
  document.getElementById('editModal').style.display='flex';
}
document.getElementById('editModal').addEventListener('click',function(e){if(e.target===this)this.style.display='none';});
</script>
<?php include 'includes/footer.php'; ?>
