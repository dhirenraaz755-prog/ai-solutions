<?php
require_once 'includes/db.php';
$db = getDB();
$feedback_success=$feedback_error='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='submit_review'){
  $name=$db->real_escape_string(trim($_POST['customer_name']??''));
  $company=$db->real_escape_string(trim($_POST['company']??''));
  $rating=(int)($_POST['rating']??5);
  $review=$db->real_escape_string(trim($_POST['review']??''));
  if(!$name||!$review||$rating<1||$rating>5){
    $feedback_error='Please fill in your name, rating, and review.';
  } else {
    $db->query("INSERT INTO feedback (customer_name,company,rating,review,is_visible) VALUES ('$name','$company',$rating,'$review',0)");
    $feedback_success='Thank you for your review! It will appear after approval.';
  }
}
$feedbacks = $db->query("SELECT * FROM feedback WHERE is_visible=1 ORDER BY id DESC LIMIT 9")->fetch_all(MYSQLI_ASSOC);
$page_title = "Feedback";
include 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> <i class="fas fa-chevron-right"></i> Feedback</div>
    <h1>Share Your Experience</h1>
    <p>Your feedback helps us improve and supports other organisations in choosing the right AI partner.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">

      <!-- Left: info + why reviews matter -->
      <div class="anim">
        <div class="eyebrow"><i class="fas fa-star"></i> Customer Feedback</div>
        <h2 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:var(--ink);margin-bottom:16px;letter-spacing:-.03em;line-height:1.2;">
          What Our Clients <span style="color:var(--green);">Say</span>
        </h2>
        <p style="font-size:.92rem;color:var(--ink-3);margin-bottom:28px;line-height:1.8;">
          We value honest feedback. Submit your review below and our team will publish it after approval so other clients can learn from your experience.
        </p>

        <div style="display:flex;flex-direction:column;gap:14px;">
          <div style="display:flex;gap:14px;align-items:flex-start;padding:18px;background:var(--green-soft);border-radius:14px;border:1px solid rgba(124,58,237,.12);">
            <div style="width:36px;height:36px;background:var(--violet);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;font-size:.9rem;">
              <i class="fas fa-lightbulb"></i>
            </div>
            <div>
              <div style="font-weight:700;color:var(--ink);margin-bottom:4px;font-size:.9rem;">Help Us Improve</div>
              <p style="font-size:.84rem;color:var(--ink-3);margin:0;line-height:1.65;">Your reviews directly shape our product roadmap and service quality.</p>
            </div>
          </div>

          <div style="display:flex;gap:14px;align-items:flex-start;padding:18px;background:var(--teal-pale);border-radius:14px;border:1px solid rgba(6,182,212,.12);">
            <div style="width:36px;height:36px;background:var(--cyan);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;font-size:.9rem;">
              <i class="fas fa-users"></i>
            </div>
            <div>
              <div style="font-weight:700;color:var(--ink);margin-bottom:4px;font-size:.9rem;">Guide Future Clients</div>
              <p style="font-size:.84rem;color:var(--ink-3);margin:0;line-height:1.65;">Real experiences help other businesses make confident decisions about AI adoption.</p>
            </div>
          </div>

          <div style="display:flex;gap:14px;align-items:flex-start;padding:18px;background:var(--gold-soft);border-radius:14px;border:1px solid rgba(245,158,11,.12);">
            <div style="width:36px;height:36px;background:var(--gold);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;font-size:.9rem;">
              <i class="fas fa-shield-halved"></i>
            </div>
            <div>
              <div style="font-weight:700;color:var(--ink);margin-bottom:4px;font-size:.9rem;">Review Approval</div>
              <p style="font-size:.84rem;color:var(--ink-3);margin:0;line-height:1.65;">Reviews are moderated and published within 24 hours once they meet our guidelines.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: form -->
      <div class="feedback-form-card anim">
        <div style="margin-bottom:22px;">
          <h3 style="font-family:var(--font-display);font-size:1.3rem;font-weight:800;color:var(--ink);margin:0 0 6px;">Leave a Review</h3>
          <p style="font-size:.87rem;color:var(--ink-3);margin:0;">Tell us about your experience working with AI-Solutions.</p>
        </div>

        <?php if($feedback_success): ?>
        <div class="alert alert-success" style="margin-bottom:20px;display:flex;align-items:center;gap:10px;">
          <i class="fas fa-circle-check"></i><?php echo htmlspecialchars($feedback_success); ?>
        </div>
        <?php endif; ?>
        <?php if($feedback_error): ?>
        <div class="alert alert-error" style="margin-bottom:20px;display:flex;align-items:center;gap:10px;">
          <i class="fas fa-circle-exclamation"></i><?php echo htmlspecialchars($feedback_error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
          <input type="hidden" name="action" value="submit_review">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
            <div class="form-group">
              <label>Your Name <span class="req">*</span></label>
              <input type="text" name="customer_name" required placeholder="Full name">
            </div>
            <div class="form-group">
              <label>Company</label>
              <input type="text" name="company" placeholder="Company name">
            </div>
          </div>

          <div class="form-group" style="margin-bottom:18px;">
            <label>Rating <span class="req">*</span></label>
            <div class="star-rating-wrap" id="starRating">
              <?php for($i=1;$i<=5;$i++): ?>
              <input type="radio" name="rating" id="rating-<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo $i===5 ? 'checked' : ''; ?> onchange="selectStar(<?php echo $i; ?>)">
              <label for="rating-<?php echo $i; ?>" id="star<?php echo $i; ?>" onmouseover="hoverStar(<?php echo $i; ?>)" onmouseout="unhoverStar()" onclick="selectStar(<?php echo $i; ?>)">★</label>
              <?php endfor; ?>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:20px;">
            <label>Your Review <span class="req">*</span></label>
            <textarea name="review" required placeholder="Share your experience with AI-Solutions — what challenge did we solve, what results did you see?" style="min-height:130px;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
            <i class="fas fa-paper-plane"></i> Submit Review
          </button>
          <p style="font-size:.76rem;color:var(--ink-4);text-align:center;margin-top:12px;">
            <i class="fas fa-lock" style="color:var(--violet);"></i> Reviews are moderated before being displayed publicly.
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<?php if(!empty($feedbacks)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-header centered anim">
      <div class="eyebrow"><i class="fas fa-comments"></i> Testimonials</div>
      <h2>Recent Client <span>Reviews</span></h2>
      <p>See what other clients have said about working with AI-Solutions.</p>
    </div>
    <div class="grid-3" style="gap:20px;">
      <?php foreach($feedbacks as $f): ?>
      <div class="testimonial-card anim">
        <div class="t-stars">
          <?php for($i=1;$i<=5;$i++): ?>
          <i class="fas fa-star" style="color:<?php echo $i<=$f['rating']?'var(--gold-light)':'#d1d5db'; ?>;"></i>
          <?php endfor; ?>
        </div>
        <p class="t-text">"<?php echo htmlspecialchars($f['review']); ?>"</p>
        <div class="t-author">
          <div class="t-avatar"><?php echo strtoupper(substr($f['customer_name'],0,1)); ?></div>
          <div>
            <div class="t-name"><?php echo htmlspecialchars($f['customer_name']); ?></div>
            <div class="t-co"><?php echo htmlspecialchars($f['company']??''); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<style>
.form-group { margin-bottom:0; }
.form-group label {
  display:block; font-size:.76rem; font-weight:700; text-transform:uppercase;
  letter-spacing:.08em; color:var(--ink-3); margin-bottom:7px;
}
.form-group input,
.form-group textarea {
  width:100%; padding:11px 14px; border:1.5px solid var(--rule);
  border-radius:10px; font-family:var(--font); font-size:.9rem;
  color:var(--ink); background:#fff; transition:border-color .2s,box-shadow .2s;
}
.form-group input:focus,
.form-group textarea:focus {
  border-color:var(--violet); outline:none;
  box-shadow:0 0 0 3px rgba(124,58,237,.1);
}
.star-rating-wrap {
  display:flex;
  gap:8px;
  align-items:center;
  flex-wrap:wrap;
  width:100%;
  box-sizing:border-box;
}
.feedback-form-card {
  background:#fff;
  border:2px solid #7C3AED;
  border-radius:22px;
  padding:32px;
  box-shadow:0 20px 60px rgba(124,58,237,.08);
  position:relative;
  overflow:hidden;
}
.star-rating-wrap input[type="radio"] {
  position:absolute;
  width:1px;
  height:1px;
  margin:-1px;
  padding:0;
  overflow:hidden;
  clip:rect(0 0 0 0);
  border:0;
}
.star-rating-wrap label {
  position:relative;
  z-index:1;
  font-size:2rem;
  color:#d1d5db;
  cursor:pointer;
  transition:color .15s,transform .1s;
  display:inline-block;
  border:none;
}
.star-rating-wrap label.active,
.star-rating-wrap input[type="radio"]:checked + label {
  color:#f59e0b !important;
}
.star-rating-wrap label:hover {
  color:#f59e0b;
  transform:scale(1.15);
}
.star-rating-wrap input[type="radio"]:focus + label {
  outline:none;
  box-shadow:none;
}
@media(max-width:768px){
  .feedback-form-card { padding:24px !important; }
  section .container > div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr !important; }
}
</style>

<script>
var selectedStar = 5;
function updateStarColors(n){
  for(var i=1;i<=5;i++){
    var star = document.getElementById('star'+i);
    if(star){
      var isActive = i<=n;
      star.style.color = isActive ? '#f59e0b' : '#d1d5db';
      star.classList.toggle('active', isActive);
    }
  }
}
function hoverStar(n){ updateStarColors(n); }
function unhoverStar(){ updateStarColors(selectedStar); }
function selectStar(n){
  selectedStar = parseInt(n, 10) || 1;
  var radio = document.getElementById('rating-' + selectedStar);
  if(radio){ radio.checked = true; }
  updateStarColors(selectedStar);
}
window.addEventListener('load', function(){
  var radio = document.getElementById('rating-5');
  if(radio){ radio.checked = true; }
  selectStar(5);
});
</script>

<?php include 'includes/footer.php'; ?>
