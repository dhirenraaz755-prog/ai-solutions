<?php
require_once 'includes/db.php';
$db = getDB();

// Ensure demo_requests table exists
$db->query("CREATE TABLE IF NOT EXISTS demo_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  company VARCHAR(150),
  job_title VARCHAR(150),
  preferred_date DATE,
  preferred_time VARCHAR(20),
  message TEXT,
  status VARCHAR(20) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$success = $error = '';
$demo_success = $demo_error = '';

// Contact form
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['form_type']) && $_POST['form_type']==='contact'){
  $name     = trim($db->real_escape_string($_POST['name']??''));
  $email    = trim($db->real_escape_string($_POST['email']??''));
  $phone    = trim($db->real_escape_string($_POST['phone']??''));
  $company  = trim($db->real_escape_string($_POST['company_name']??''));
  $country  = trim($db->real_escape_string($_POST['country']??''));
  $jobtitle = trim($db->real_escape_string($_POST['job_title']??''));
  $details  = trim($db->real_escape_string($_POST['job_details']??''));
  if(!$name||!$email||!$details){ $error='Please fill in all required fields.'; }
  elseif(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){ $error='Please enter a valid email address.'; }
  else {
    $db->query("INSERT INTO inquiries (name,email,phone,company_name,country,job_title,job_details) VALUES ('$name','$email','$phone','$company','$country','$jobtitle','$details')");
    $success="Thank you, $name! Your enquiry has been received. We'll respond within 24 hours.";
  }
}

// Demo request form
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['form_type']) && $_POST['form_type']==='demo'){
  $name  = trim($db->real_escape_string($_POST['demo_name']??''));
  $email = trim($db->real_escape_string($_POST['demo_email']??''));
  $phone = trim($db->real_escape_string($_POST['demo_phone']??''));
  $co    = trim($db->real_escape_string($_POST['demo_company']??''));
  $jt    = trim($db->real_escape_string($_POST['demo_job_title']??''));
  $pdate = trim($db->real_escape_string($_POST['demo_date']??''));
  $ptime = trim($db->real_escape_string($_POST['demo_time']??''));
  $msg   = trim($db->real_escape_string($_POST['demo_message']??''));
  if(!$name||!$email){ $demo_error='Please provide your name and email.'; }
  elseif(!filter_var($_POST['demo_email'],FILTER_VALIDATE_EMAIL)){ $demo_error='Please enter a valid email address.'; }
  else {
    $preferredDateValue = $pdate ? "'$pdate'" : 'NULL';
    $db->query("INSERT INTO demo_requests (name,email,phone,company,job_title,preferred_date,preferred_time,message) VALUES ('$name','$email','$phone','$co','$jt',$preferredDateValue,'$ptime','$msg')");
    $demo_success="Thank you $name! Your demo request has been received. We'll confirm your session within 24 hours.";
  }
}

$countries=['United Kingdom','United States','Canada','Australia','Germany','France','UAE','India','Singapore','Nepal','Other'];
$page_title="Contact Us"; include 'includes/header.php';
?>

<!-- Demo Modal -->
<div class="demo-modal-overlay" id="demoModal" role="dialog" aria-modal="true" aria-labelledby="demoModalTitle">
  <div class="demo-modal">
    <div class="demo-modal-head">
      <div>
        <h3 id="demoModalTitle"><i class="fas fa-calendar-check" style="margin-right:8px;"></i>Schedule a Free 30-Min Demo</h3>
        <p>Tell us about your business and we'll tailor a personalised AI demo just for you.</p>
      </div>
      <button class="demo-modal-close" id="demoModalClose" aria-label="Close"><i class="fas fa-times"></i></button>
    </div>
    <div class="demo-modal-body">
      <?php if($demo_error): ?>
      <div class="alert alert-error" style="margin-bottom:16px;"><i class="fas fa-circle-exclamation"></i> <?php echo htmlspecialchars($demo_error); ?></div>
      <?php endif; ?>

      <div class="demo-success" id="demoSuccess" <?php if($demo_success) echo 'style="display:block;"'; ?>>
        <div class="success-icon"><i class="fas fa-check"></i></div>
        <h4>Demo Request Received!</h4>
        <p><?php echo $demo_success ? htmlspecialchars($demo_success) : "We'll be in touch within 24 hours to confirm your session."; ?></p>
      </div>

      <form method="POST" id="demoForm" <?php if($demo_success) echo 'style="display:none;"'; ?>>
        <input type="hidden" name="form_type" value="demo">
        <div class="form-row">
          <div class="form-group">
            <label>Full Name <span class="req" style="color:#ef4444;">*</span></label>
            <input type="text" name="demo_name" required placeholder="Your full name" value="<?php echo htmlspecialchars($_POST['demo_name']??''); ?>">
          </div>
          <div class="form-group">
            <label>Email Address <span class="req" style="color:#ef4444;">*</span></label>
            <input type="email" name="demo_email" required placeholder="you@company.com" value="<?php echo htmlspecialchars($_POST['demo_email']??''); ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="demo_phone" placeholder="+44 191 000 0000" value="<?php echo htmlspecialchars($_POST['demo_phone']??''); ?>">
          </div>
          <div class="form-group">
            <label>Company</label>
            <input type="text" name="demo_company" placeholder="Your company name" value="<?php echo htmlspecialchars($_POST['demo_company']??''); ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Job Title</label>
            <input type="text" name="demo_job_title" placeholder="e.g. CTO, Head of IT" value="<?php echo htmlspecialchars($_POST['demo_job_title']??''); ?>">
          </div>
          <div class="form-group">
            <label>Preferred Date</label>
            <input type="date" name="demo_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo htmlspecialchars($_POST['demo_date']??''); ?>">
          </div>
        </div>
        <div class="form-group">
          <label>Preferred Time Slot</label>
          <select name="demo_time">
            <option value="">Select a time…</option>
            <option value="09:00">9:00 AM – 9:30 AM</option>
            <option value="10:00">10:00 AM – 10:30 AM</option>
            <option value="11:00">11:00 AM – 11:30 AM</option>
            <option value="14:00">2:00 PM – 2:30 PM</option>
            <option value="15:00">3:00 PM – 3:30 PM</option>
            <option value="16:00">4:00 PM – 4:30 PM</option>
          </select>
        </div>
        <div class="form-group">
          <label>What would you like to see in the demo?</label>
          <textarea name="demo_message" rows="3" placeholder="e.g. Customer support automation, HR chatbot, data analytics…"><?php echo htmlspecialchars($_POST['demo_message']??''); ?></textarea>
        </div>
        <button type="submit" class="demo-submit-btn">
          <i class="fas fa-calendar-check"></i> Request My Free Demo
        </button>
        <p class="demo-privacy"><i class="fas fa-lock" style="color:var(--violet);"></i> Your data is handled securely and never shared.</p>
      </form>
    </div>
  </div>
</div>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> <i class="fas fa-chevron-right"></i> Contact</div>
    <h1>Get in Touch</h1>
    <p>Tell us about your project, schedule a demo, or just ask a question. We respond within 24 hours.</p>
  </div>
</section>

<!-- Quick-info bar -->
<div style="background:var(--green-pale);padding:0;border-bottom:1px solid var(--green-soft);">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0;" class="contact-info-grid">
      <?php $infos=[
        ['fa-map-marker-alt','Location','Sunderland, UK'],
        ['fa-phone','Phone','+977 9821767325'],
        ['fa-envelope','Email','Dhiren@ai-solutions.com'],
        ['fa-clock','Hours','Mon–Fri 9am–6pm GMT'],
      ]; foreach($infos as $i=>$inf): ?>
      <div style="display:flex;gap:12px;align-items:center;padding:18px 20px;<?php echo $i<3?'border-right:1px solid rgba(15,23,42,.08);':''; ?>">
        <i class="fas <?php echo $inf[0]; ?>" style="color:var(--green);font-size:1rem;flex-shrink:0;"></i>
        <div>
          <div style="font-size:.66rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:var(--ink-3);margin-bottom:2px;"><?php echo $inf[1]; ?></div>
          <div style="font-size:.86rem;color:var(--ink);font-weight:500;"><?php echo $inf[2]; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<section class="section" style="padding-top:36px; padding-bottom:12px;">
  <div class="container">
    <div class="section-header centered anim" style="margin-bottom:24px;">
      <div class="eyebrow"><i class="fas fa-briefcase"></i> Our Services</div>
      <h2>Solutions We Can Help You With</h2>
      <p>From AI virtual assistants to process automation, our contact team can connect you with the right service and next steps.</p>
    </div>
    <div class="grid-3" style="gap:18px;">
      <?php $contactServices=[
        ['fa-robot','AI Virtual Assistant','Natural language understanding, 24/7 support, intelligent escalation, branded conversational flow.','virtual-assistant'],
        ['fa-rocket','Rapid Prototyping','Fast proof-of-concept delivery, interactive feedback, scalable architecture, deployment-ready demos.','prototyping'],
        ['fa-gears','Process Automation','Automate workflows, approvals, data capture, and reporting with intelligent automation.','automation'],
      ]; foreach($contactServices as $svc): ?>
      <div class="service-card anim" style="padding:22px;">
        <div class="card-icon ci-green"><i class="fas <?php echo $svc[0]; ?>"></i></div>
        <h3 style="margin:18px 0 12px; font-size:1.05rem;"><?php echo $svc[1]; ?></h3>
        <p style="margin:0 0 16px; color:var(--ink-3);"><?php echo $svc[2]; ?></p>
        <a href="services.php#<?php echo $svc[3]; ?>" class="service-link">See Details <i class="fas fa-arrow-right"></i></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">

      <!-- Left side info -->
      <div class="anim">
        <div class="eyebrow"><i class="fas fa-comments"></i> Talk to Us</div>
        <h2 style="font-family:var(--font-display);font-size:1.9rem;font-weight:800;color:var(--ink);margin-bottom:14px;letter-spacing:-.03em;line-height:1.2;">Let's Build Something<br><span style="color:var(--green);">Remarkable Together</span></h2>
        <p style="font-size:.92rem;color:var(--ink-3);margin-bottom:28px;line-height:1.75;">Whether you need an AI virtual assistant, rapid prototype, or full digital transformation — our team is ready to help you find the right solution.</p>

        <!-- Demo invite box — clickable, opens modal -->
        <div class="demo-invite-box" id="openDemoBtn" role="button" tabindex="0" aria-label="Open schedule demo form" style="margin-bottom:24px;">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
            <div style="width:38px;height:38px;background:rgba(167,139,250,.2);border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fas fa-calendar-check" style="color:var(--green-glow);"></i>
            </div>
            <strong style="font-family:var(--font-display);font-size:.98rem;">Schedule a Free 30-Min Demo</strong>
            <i class="fas fa-arrow-right" style="margin-left:auto;color:rgba(255,255,255,.4);font-size:.8rem;"></i>
          </div>
          <p style="font-size:.84rem;color:rgba(255,255,255,.55);line-height:1.65;margin:0;">Click to book a personalised session. We'll show you exactly what AI can do for your business — no obligation, completely free.</p>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php $contacts=[
            ['fa-envelope','Email Us','Dhiren@ai-solutions.com'],
            ['fa-phone','Call Us','+977 9821767325'],
            ['fa-map-marker-alt','Visit Us','AI-Solutions Ltd, Sunderland SR1 1AA, UK'],
          ]; foreach($contacts as $c): ?>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="fas <?php echo $c[0]; ?>"></i></div>
            <div class="ci-text">
              <strong><?php echo $c[1]; ?></strong>
              <span><?php echo $c[2]; ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Social links -->
        <div style="margin-top:24px;">
          <div style="font-family:var(--font-display);font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--ink-4);margin-bottom:12px;">Follow Us</div>
          <div style="display:flex;gap:10px;">
            <?php $socials=[['fab fa-linkedin-in','#0A66C2','LinkedIn'],['fab fa-twitter','#1DA1F2','Twitter'],['fab fa-facebook-f','#1877F2','Facebook'],['fab fa-instagram','#E4405F','Instagram']]; ?>
            <?php foreach($socials as $s): ?>
            <a href="#" aria-label="<?php echo $s[2]; ?>" style="width:40px;height:40px;border-radius:var(--r-sm);background:var(--bg-alt);border:1.5px solid var(--rule);display:flex;align-items:center;justify-content:center;color:var(--ink-3);font-size:.9rem;transition:all .2s;" onmouseover="this.style.background='<?php echo $s[1]; ?>';this.style.color='#fff';this.style.borderColor='<?php echo $s[1]; ?>'" onmouseout="this.style.background='var(--bg-alt)';this.style.color='var(--ink-3)';this.style.borderColor='var(--rule)'"><i class="<?php echo $s[0]; ?>"></i></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Right side form -->
      <div class="contact-form-card anim">
        <h3>Send Us a Message</h3>
        <p>Fill in the form below and we'll respond within 24 hours.</p>

        <?php if($error): ?>
        <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if($success): ?>
        <div class="alert alert-success"><i class="fas fa-circle-check"></i><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" id="contactForm">
          <input type="hidden" name="form_type" value="contact">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name <span class="req">*</span></label>
              <input type="text" name="name" required placeholder="Your full name" value="<?php echo htmlspecialchars($_POST['name']??''); ?>">
            </div>
            <div class="form-group">
              <label>Email Address <span class="req">*</span></label>
              <input type="email" name="email" required placeholder="your@email.com" value="<?php echo htmlspecialchars($_POST['email']??''); ?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Phone Number</label>
              <input type="tel" name="phone" placeholder="+44 191 000 0000" value="<?php echo htmlspecialchars($_POST['phone']??''); ?>">
            </div>
            <div class="form-group">
              <label>Company Name</label>
              <input type="text" name="company_name" placeholder="Your company" value="<?php echo htmlspecialchars($_POST['company_name']??''); ?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Country</label>
              <select name="country">
                <option value="">Select country…</option>
                <?php foreach($countries as $c): ?><option value="<?php echo $c; ?>"<?php echo(($_POST['country']??'')===$c)?' selected':''; ?>><?php echo $c; ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Job Title</label>
              <input type="text" name="job_title" placeholder="e.g. CTO, Head of IT" value="<?php echo htmlspecialchars($_POST['job_title']??''); ?>">
            </div>
          </div>
          <div class="form-group">
            <label>How Can We Help? <span class="req">*</span></label>
            <textarea name="job_details" required placeholder="Tell us about your project, challenge, or question…" style="min-height:140px;"><?php echo htmlspecialchars($_POST['job_details']??''); ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:.95rem;padding:13px;">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
          <p style="text-align:center;font-size:.76rem;color:var(--ink-4);margin-top:12px;"><i class="fas fa-lock" style="color:var(--green);"></i> Your data is handled securely and never shared. <a href="#" style="color:var(--green);">Privacy Policy</a></p>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Map section -->
<section class="section section-alt" style="padding:48px 0;">
  <div class="container">
    <div class="map-card">
      <div class="map-grid">
        <div class="map-visual">
          <iframe src="https://maps.google.com/maps?q=Sunderland%20SR1%201AA&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="map-details">
          <span class="eyebrow"><i class="fas fa-map-marker-alt"></i> Find Us in Sunderland</span>
          <h3>Find Us in Sunderland</h3>
          <p>We’re based in Sunderland, Tyne and Wear, and serve clients across the UK and internationally. Drop in for a consultation, online demo or strategy session.</p>
          <div class="map-stats">
            <div>
              <strong>Business Hours</strong>
              <p>Mon–Fri 9am – 6pm GMT</p>
            </div>
            <div>
              <strong>Response Time</strong>
              <p>Within 24 hours</p>
            </div>
          </div>
          <a href="tel:+9779821767325" class="btn btn-primary btn-sm"><i class="fas fa-phone"></i> Call Us</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h2>Ready to Get Started?</h2>
    <p>Book a free consultation and see what AI can do for your business.</p>
    <div class="cta-btns">
      <a href="tel:+9779821767325" class="btn btn-light btn-lg"><i class="fas fa-phone"></i> Call Now</a>
      <button class="btn btn-ghost-dark btn-lg" id="openDemoBtnCTA"><i class="fas fa-calendar-check"></i> Schedule a Demo</button>
    </div>
  </div>
</section>

<style>
@media(max-width:640px){
  .contact-info-grid { grid-template-columns:1fr 1fr !important; }
  .contact-info-grid > div { border-right:none !important; border-bottom:1px solid rgba(15,23,42,.06); }
}
@media(max-width:400px){ .contact-info-grid { grid-template-columns:1fr !important; } }
</style>

<script>
// Demo modal open/close
function openDemo(){ document.getElementById('demoModal').classList.add('open'); document.body.style.overflow='hidden'; }
function closeDemo(){ document.getElementById('demoModal').classList.remove('open'); document.body.style.overflow=''; }
document.getElementById('openDemoBtn').addEventListener('click', openDemo);
document.getElementById('openDemoBtn').addEventListener('keydown', function(e){ if(e.key==='Enter'||e.key===' ') openDemo(); });
document.getElementById('demoModalClose').addEventListener('click', closeDemo);
document.getElementById('demoModal').addEventListener('click', function(e){ if(e.target===this) closeDemo(); });
if(document.getElementById('openDemoBtnCTA')) document.getElementById('openDemoBtnCTA').addEventListener('click', openDemo);
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeDemo(); });
<?php if($demo_success): ?>
openDemo();
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
