<?php ?>
<!-- FOOTER - Light Theme -->
<footer class="footer-light">
  <!-- Wave Divider -->
  <div class="footer-wave">
    <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#f0f9ff"/>
    </svg>
  </div>

  <div class="footer-light-inner">
    <!-- Newsletter Strip -->
    <div class="footer-newsletter-strip">
      <div class="container">
        <div class="fnl-wrap">
          <div class="fnl-text">
            <div class="fnl-icon"><i class="fas fa-paper-plane"></i></div>
            <div>
              <h3>Stay in the loop</h3>
              <p>Get the latest AI insights and event invites straight to your inbox.</p>
            </div>
          </div>
          <form class="fnl-form" onsubmit="handleNewsletter(event)">
            <input type="email" placeholder="Enter your email address" id="nlEmail">
            <button type="submit"><i class="fas fa-arrow-right"></i> Subscribe</button>
          </form>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="footer-light-grid">

        <!-- Brand Column -->
        <div class="fl-brand-col">
          <a href="<?php echo $base_path??''; ?>index.php" class="fl-logo">
            <div class="fl-logo-mark">
              <svg viewBox="0 0 20 20" fill="none">
                <circle cx="10" cy="10" r="4" fill="#6366f1"/>
                <path d="M10 2v4M10 14v4M2 10h4M14 10h4" stroke="#6366f1" stroke-width="2" stroke-linecap="round"/>
                <circle cx="10" cy="10" r="8.5" stroke="rgba(99,102,241,.3)" stroke-width="1"/>
              </svg>
            </div>
            <span class="fl-logo-text">AI<span>Solutions</span></span>
          </a>
          <p class="fl-tagline">Leveraging AI to innovate, promote, and deliver the future of the digital employee experience.</p>
          
          <!-- Trust Badges -->
          <div class="fl-trust-badges">
            <div class="fl-badge"><i class="fas fa-shield-halved"></i> ISO Certified</div>
            <div class="fl-badge"><i class="fas fa-star"></i> 5-Star Rated</div>
            <div class="fl-badge"><i class="fas fa-award"></i> Award Winning</div>
          </div>

          <div class="fl-socials">
            <a href="#" aria-label="LinkedIn" class="fl-social fl-social-linkedin"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="X/Twitter" class="fl-social fl-social-twitter"><i class="fab fa-x-twitter"></i></a>
            <a href="#" aria-label="Facebook" class="fl-social fl-social-facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="YouTube" class="fl-social fl-social-youtube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <!-- Navigation -->
        <div class="fl-links-col">
          <h4 class="fl-col-title"><span class="fl-col-dot"></span> Navigation</h4>
          <ul class="fl-links">
            <li><a href="<?php echo $base_path??''; ?>index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
            <li><a href="<?php echo $base_path??''; ?>services.php"><i class="fas fa-chevron-right"></i> Services</a></li>
            <li><a href="<?php echo $base_path??''; ?>projects.php"><i class="fas fa-chevron-right"></i> Case Studies</a></li>
            <li><a href="<?php echo $base_path??''; ?>gallery.php"><i class="fas fa-chevron-right"></i> Gallery</a></li>
            <li><a href="<?php echo $base_path??''; ?>events.php"><i class="fas fa-chevron-right"></i> <span class="fl-hot">Events</span></a></li>
            <li><a href="<?php echo $base_path??''; ?>blog.php"><i class="fas fa-chevron-right"></i> Blog</a></li>
          </ul>
        </div>

        <!-- Solutions -->
        <div class="fl-links-col">
          <h4 class="fl-col-title"><span class="fl-col-dot" style="background:#00D084;"></span> Solutions</h4>
          <ul class="fl-links">
            <li><a href="<?php echo $base_path??''; ?>services.php#virtual-assistant"><i class="fas fa-chevron-right"></i> AI Virtual Assistant</a></li>
            <li><a href="<?php echo $base_path??''; ?>services.php#prototyping"><i class="fas fa-chevron-right"></i> Rapid Prototyping</a></li>
            <li><a href="<?php echo $base_path??''; ?>services.php#automation"><i class="fas fa-chevron-right"></i> Process Automation</a></li>
            <li><a href="<?php echo $base_path??''; ?>services.php#analytics"><i class="fas fa-chevron-right"></i> Data Analytics</a></li>
            <li><a href="<?php echo $base_path??''; ?>contact.php"><i class="fas fa-chevron-right"></i> Schedule Demo</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="fl-links-col">
          <h4 class="fl-col-title"><span class="fl-col-dot" style="background:#f59e0b;"></span> Contact</h4>
          <ul class="fl-contact">
            <li>
              <div class="fl-contact-icon" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);"><i class="fas fa-map-marker-alt"></i></div>
              <div><strong>Office</strong><br>Sunderland, Tyne and Wear, UK</div>
            </li>
            <li>
              <div class="fl-contact-icon" style="background:linear-gradient(135deg,#10b981,#06b6d4);"><i class="fas fa-phone"></i></div>
              <div><strong>Phone</strong><br><a href="tel:+9779821767325">+977 9821767325</a></div>
            </li>
            <li>
              <div class="fl-contact-icon" style="background:linear-gradient(135deg,#f59e0b,#ef4444);"><i class="fas fa-envelope"></i></div>
              <div><strong>Email</strong><br><a href="mailto:Dhiren@ai-solutions.com">Dhiren@ai-solutions.com</a></div>
            </li>
            <li>
              <div class="fl-contact-icon" style="background:linear-gradient(135deg,#06b6d4,#3b82f6);"><i class="fas fa-clock"></i></div>
              <div><strong>Hours</strong><br>Mon–Fri: 9am – 6pm GMT</div>
            </li>
          </ul>
          <a href="<?php echo $base_path??''; ?>contact.php" class="fl-cta-btn">
            <i class="fas fa-calendar-check"></i> Book a Free Demo
          </a>
        </div>

      </div>

      <!-- Footer Bottom -->
      <div class="fl-bottom">
        <div class="fl-bottom-left">
          <span>&copy; <?php echo date('Y'); ?> AI-Solutions Ltd. All rights reserved.</span>
          <span class="fl-divider">·</span>
          <a href="#">Privacy Policy</a>
          <span class="fl-divider">·</span>
          <a href="#">Terms of Service</a>
        </div>
        <div class="fl-bottom-right">
          <span class="fl-made-with"><i class="fas fa-heart"></i> Made with AI</span>
          <a href="<?php echo $base_path??''; ?>admin/login.php" class="fl-admin-link"><i class="fas fa-shield-halved"></i> Admin Panel</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Newsletter success toast -->
<div id="nlToast" class="nl-toast" style="display:none;">
  <i class="fas fa-check-circle"></i> Thanks for subscribing! We'll be in touch.
</div>



<!-- CHATBOT -->
<div class="chatbot-fab" onclick="toggleChat()" id="chatFab" title="Chat with Aiden">
  <i class="fas fa-robot" id="chatFabIcon"></i>
</div>
<div class="chatbot-window" id="chatWindow">
  <div class="chat-head">
    <div class="chat-head-av"><i class="fas fa-robot"></i></div>
    <div>
      <strong>Aiden</strong>
      <small>AI Virtual Assistant · <span style="color:#4ADE80;">Online</span></small>
    </div>
    <button class="chat-head-close" onclick="toggleChat()"><i class="fas fa-xmark"></i></button>
  </div>
  <div class="chat-msgs" id="chatMsgs">
    <div class="cmsg bot">
      <div class="cmsg-bub">Hi there! 👋 I'm <b>Aiden</b>, the AI-Solutions virtual assistant. How can I help you today?</div>
    </div>
    <div class="chat-qr">
      <button type="button" data-msg="Hi">Hi</button>
      <button type="button" data-msg="Tell me about your services">Our Services</button>
      <button type="button" data-msg="Book a demo">Book Demo</button>
      <button type="button" data-msg="How do I contact you?">Contact</button>
    </div>
  </div>
  <div class="chat-inp">
    <input type="text" id="chatInput" placeholder="Type a message…" onkeypress="if(event.key==='Enter')sendChat()">
    <button onclick="sendChat()"><i class="fas fa-paper-plane"></i></button>
  </div>
</div>

<!-- BACK TO TOP -->
<button class="back-top" id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to top">
  <i class="fas fa-chevron-up"></i>
</button>

<!-- LIGHTBOX (shared) -->
<div class="lightbox" id="lightbox">
  <button class="lightbox-close" onclick="closeLightbox()"><i class="fas fa-xmark"></i></button>
  <img id="lightboxImg" src="" alt="">
  <div class="lightbox-caption" id="lightboxCap"></div>
</div>

<script>
function handleNewsletter(e) {
  e.preventDefault();
  const email = document.getElementById('nlEmail').value;
  if(!email) return;
  const toast = document.getElementById('nlToast');
  toast.style.display = 'flex';
  setTimeout(() => { toast.style.opacity = '1'; toast.style.transform = 'translateY(0)'; }, 10);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(20px)';
    setTimeout(() => toast.style.display = 'none', 400);
  }, 3500);
  document.getElementById('nlEmail').value = '';
}
</script>

<!-- Three.js (r134) and Vanta.net background -->
<script src="https://cdn.jsdelivr.net/npm/three@0.134.0/build/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@0.5.21/dist/vanta.net.min.js"></script>
<script src="<?php echo $base_path??''; ?>assets/js/main.js"></script>
<script>
(function(){
  const chatFab = document.querySelector('.chatbot-fab');
  const chatWindow = document.getElementById('chatWindow');
  const chatClose = document.querySelector('.chat-head-close');
  const chatSendBtn = document.querySelector('.chat-inp button');
  const chatInput = document.getElementById('chatInput');
  const chatMsgs = document.getElementById('chatMsgs');
  const quickButtons = document.querySelectorAll('.chat-qr button');

  function ensureToggle() {
    if (typeof window.toggleChat !== 'function') {
      window.toggleChat = function() {
        if (chatWindow) chatWindow.classList.toggle('open');
      };
    }
  }

  function ensureSend() {
    if (typeof window.sendChat !== 'function') {
      window.sendChat = function() {
        if (!chatInput || !chatMsgs) return;
        const text = chatInput.value.trim();
        if (!text) return;
        const userMsg = document.createElement('div');
        userMsg.className = 'cmsg user';
        userMsg.innerHTML = '<div class="cmsg-bub">' + text + '</div>';
        chatMsgs.appendChild(userMsg);
        chatMsgs.scrollTop = chatMsgs.scrollHeight;
        chatInput.value = '';
        setTimeout(function(){
          const botMsg = document.createElement('div');
          botMsg.className = 'cmsg bot';
          botMsg.innerHTML = '<div class="cmsg-bub">Thanks for your message! Our AI assistant will follow up shortly.</div>';
          chatMsgs.appendChild(botMsg);
          chatMsgs.scrollTop = chatMsgs.scrollHeight;
        }, 800);
      };
    }
  }

  ensureToggle();
  ensureSend();

  if (chatFab) {
    chatFab.addEventListener('click', function(e) {
      e.stopPropagation();
      window.toggleChat();
    });
  }

  if (chatClose) {
    chatClose.addEventListener('click', function(e) {
      e.stopPropagation();
      window.toggleChat();
    });
  }

  if (chatSendBtn) {
    chatSendBtn.addEventListener('click', function(e) {
      e.preventDefault();
      window.sendChat();
    });
  }

  if (chatInput) {
    chatInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        window.sendChat();
      }
    });
  }
})();
</script>
</body>
</html>
