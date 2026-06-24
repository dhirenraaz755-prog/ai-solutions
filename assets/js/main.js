/* AI-Solutions — Main JS v8 — Background particles + Typewriter */

document.addEventListener('DOMContentLoaded', () => {

  /* ════════════════════════════════════
     1. HERO BACKGROUND — Vanta.NET
     Use Vanta.net for animated network background (dark neon palette)
  ════════════════════════════════════ */
  const hero = document.querySelector('.hero');
  if (hero) {
    const initVanta = () => {
      try {
        // destroy previous instance if present
        if (window.vantaEffect && typeof window.vantaEffect.destroy === 'function') {
          window.vantaEffect.destroy();
          window.vantaEffect = null;
        }
        if (window.VANTA && typeof VANTA.NET === 'function') {
          window.vantaEffect = VANTA.NET({
            el: hero,
            mouseControls: true,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.00,
            minWidth: 200.00,
            scale: 1.00,
            scaleMobile: 1.00,
            backgroundColor: 0x0b0718,
            color: 0x7c3aed,
            color2: 0x22d3ee,
            points: 14.00,
            maxDistance: 28.00,
            spacing: 22.00,
            showDots: true,
            size: 1.1
          });
        } else {
          // Vanta not loaded yet — retry shortly
          setTimeout(initVanta, 250);
        }
      } catch (e) { console.error('VANTA init error', e); }
    };
    initVanta();
  }

  /* ════════════════════════════════════
     2. TYPEWRITER on hero h1 .accent
  ════════════════════════════════════ */
  const accentEl = document.querySelector('.hero h1 .accent');
  if (accentEl) {
    const words = ['Customer', 'Digital Employee', 'Business', 'Digital'];
    let wi = 0, ci = 0, deleting = false;
    const speed = { type: 80, delete: 45, pause: 2200, pauseShort: 400 };
    let pausing = false;

    const tick = () => {
      const word = words[wi];
      if (pausing) { pausing = false; return setTimeout(tick, deleting ? speed.pauseShort : speed.pause); }
      if (!deleting) {
        accentEl.textContent = word.slice(0, ci + 1);
        ci++;
        if (ci === word.length) { deleting = true; pausing = true; return setTimeout(tick, speed.pause); }
        setTimeout(tick, speed.type);
      } else {
        accentEl.textContent = word.slice(0, ci - 1);
        ci--;
        if (ci === 0) {
          deleting = false; wi = (wi + 1) % words.length; pausing = true;
          return setTimeout(tick, speed.pauseShort);
        }
        setTimeout(tick, speed.delete);
      }
    };
    // Start after 600ms
    setTimeout(tick, 600);

    // Cursor handled via home-effects.css .page-home .hero h1 .accent::after
  }

  /* ════════════════════════════════════
     3. NAVBAR SCROLL
  ════════════════════════════════════ */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });

  /* ════════════════════════════════════
     4. MOBILE NAV TOGGLE
  ════════════════════════════════════ */
  const navBtn   = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navBtn && navLinks) {
    navBtn.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      navBtn.setAttribute('aria-expanded', open);
      navBtn.classList.toggle('open', open);
    });
    document.addEventListener('click', e => {
      if (!navBtn.contains(e.target) && !navLinks.contains(e.target)) {
        navLinks.classList.remove('open');
        navBtn.setAttribute('aria-expanded', false);
        navBtn.classList.remove('open');
      }
    });
  }

  /* ════════════════════════════════════
     5. SCROLL-IN ANIMATIONS
  ════════════════════════════════════ */
  const animEls = document.querySelectorAll('.anim');
  if (animEls.length) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
      });
    }, { threshold: 0.10, rootMargin: '0px 0px -40px 0px' });
    animEls.forEach(el => obs.observe(el));
  }

  /* ════════════════════════════════════
     6. COUNT-UP NUMBERS
  ════════════════════════════════════ */
  document.querySelectorAll('.count-up').forEach(el => {
    const countObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (!e.isIntersecting) return;
        const target = parseFloat(el.dataset.target || 0);
        const suffix = el.dataset.suffix || '';
        const dur = 1800, start = performance.now();
        const isDecimal = target % 1 !== 0;
        const tick = (now) => {
          const p = Math.min((now - start) / dur, 1);
          const ease = 1 - Math.pow(1 - p, 3);
          el.textContent = (isDecimal ? (target * ease).toFixed(1) : Math.round(target * ease)) + suffix;
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
        countObs.unobserve(el);
      });
    }, { threshold: 0.5 });
    countObs.observe(el);
  });

  /* ════════════════════════════════════
     7. BACK TO TOP
  ════════════════════════════════════ */
  const btt = document.querySelector('.back-top');
  if (btt) {
    window.addEventListener('scroll', () => btt.classList.toggle('vis', window.scrollY > 400), { passive: true });
    btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ════════════════════════════════════
     8. CHATBOT
  ════════════════════════════════════ */
  const fab     = document.querySelector('.chatbot-fab');
  const win     = document.querySelector('.chatbot-window');
  const closeB  = document.querySelector('.chat-head-close');
  if (fab && win) {
    fab.addEventListener('click', () => win.classList.toggle('open'));
    closeB?.addEventListener('click', () => win.classList.remove('open'));
  }
  const chatSend  = document.querySelector('.chat-inp button');
  const chatInput = document.querySelector('.chat-inp input');
  const chatMsgs  = document.querySelector('.chat-msgs');
  if (chatSend && chatInput && chatMsgs) {
    const addMsg = (text, isUser) => {
      const d = document.createElement('div');
      d.className = 'cmsg ' + (isUser ? 'user' : 'bot');
      d.innerHTML = `<div class="cmsg-bub">${text}</div>`;
      chatMsgs.appendChild(d);
      chatMsgs.scrollTop = chatMsgs.scrollHeight;
    };
    const replies = [
      "Great question! Our AI solutions are tailored to your exact needs. 🤖",
      "We'd love to set up a free demo — shall I book a slot for you?",
      "Our team typically responds within 2 minutes. How can we help?",
      "AI-Solutions has helped 150+ businesses reduce costs by up to 67%!",
      "I'll connect you with our team right away. What's the best time to call?"
    ];
    let ri = 0;
    const send = () => {
      const t = chatInput.value.trim(); if (!t) return;
      addMsg(t, true); chatInput.value = '';
      setTimeout(() => addMsg(replies[ri++ % replies.length], false), 800);
    };
    chatSend.addEventListener('click', send);
    chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') send(); });
    document.querySelectorAll('.chat-qr button').forEach(b => {
      b.addEventListener('click', () => {
        if (!chatInput) return;
        chatInput.value = b.dataset.msg || b.textContent;
        send();
      });
    });
  }

  /* ════════════════════════════════════
     9. GALLERY FILTER
  ════════════════════════════════════ */
  document.querySelectorAll('.gfb-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.gfb-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.cat;
      document.querySelectorAll('.gallery-item[data-cat]').forEach(item => {
        const show = cat === 'all' || item.dataset.cat === cat;
        item.style.display = show ? '' : 'none';
        if (show) item.style.animation = 'fadeInUp .4s ease forwards';
      });
    });
  });

  /* ════════════════════════════════════
     10. LIGHTBOX
  ════════════════════════════════════ */
  window.openLightbox = (src, caption) => {
    let lb = document.querySelector('.lightbox');
    if (!lb) {
      lb = document.createElement('div');
      lb.className = 'lightbox';
      lb.innerHTML = `<button class="lightbox-close" onclick="closeLightbox()"><i class="fas fa-xmark"></i></button><img src="" alt=""><div class="lightbox-caption"></div>`;
      document.body.appendChild(lb);
      lb.addEventListener('click', e => { if (e.target === lb) closeLightbox(); });
    }
    lb.querySelector('img').src = src;
    lb.querySelector('.lightbox-caption').textContent = caption || '';
    lb.classList.add('open');
    document.body.style.overflow = 'hidden';
  };
  window.closeLightbox = () => {
    const lb = document.querySelector('.lightbox');
    if (lb) lb.classList.remove('open');
    document.body.style.overflow = '';
  };
  document.addEventListener('keydown', e => { if (e.key === 'Escape') window.closeLightbox?.(); });

  /* ════════════════════════════════════
     11. NEWSLETTER TOAST
  ════════════════════════════════════ */
  document.querySelector('.fnl-form')?.addEventListener('submit', e => {
    e.preventDefault();
    const toast = document.createElement('div');
    toast.className = 'nl-toast';
    toast.innerHTML = '<i class="fas fa-check-circle"></i> You\'re subscribed! Welcome aboard 🎉';
    document.body.appendChild(toast);
    requestAnimationFrame(() => { toast.style.opacity='1'; toast.style.transform='translateX(-50%) translateY(0)'; });
    setTimeout(() => { toast.style.opacity='0'; setTimeout(()=>toast.remove(),500); }, 3500);
    e.target.reset();
  });

  /* ════════════════════════════════════
     12. DEMO MODAL
  ════════════════════════════════════ */
  const demoInvite  = document.querySelector('.demo-invite-box');
  const demoOverlay = document.querySelector('.demo-modal-overlay');
  const demoClose   = document.querySelector('.demo-modal-close');
  if (demoInvite && demoOverlay) {
    demoInvite.addEventListener('click', () => demoOverlay.classList.add('open'));
    demoClose?.addEventListener('click', () => demoOverlay.classList.remove('open'));
    demoOverlay.addEventListener('click', e => { if(e.target===demoOverlay) demoOverlay.classList.remove('open'); });
  }

  /* ════════════════════════════════════
     13. SMOOTH ANCHOR SCROLL
  ════════════════════════════════════ */
  document.querySelectorAll('a[href*="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href').split('#')[1];
      if (!id) return;
      const target = document.getElementById(id);
      if (target) { e.preventDefault(); window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - 80, behavior:'smooth' }); }
    });
  });

  /* ════════════════════════════════════
     14. CARD TILT
  ════════════════════════════════════ */
  document.querySelectorAll('.service-card,.testimonial-card').forEach(card => {
    card.addEventListener('mousemove', e => {
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width  - 0.5;
      const y = (e.clientY - r.top)  / r.height - 0.5;
      card.style.transform = `translateY(-8px) rotateX(${-y*4}deg) rotateY(${x*4}deg)`;
    });
    card.addEventListener('mouseleave', () => { card.style.transform = ''; });
  });

  /* ════════════════════════════════════
     15. HERO PANEL CHAT LOOP ANIMATION
  ════════════════════════════════════ */
  // Make the typing dots re-animate periodically
  const typingDots = document.querySelector('.chat-typing-dots');
  if (typingDots) {
    setInterval(() => {
      typingDots.style.opacity = '0';
      setTimeout(() => { typingDots.style.opacity = '1'; }, 600);
    }, 3000);
  }

  /* ════════════════════════════════════
     16. STAT STRIP — stagger reveal
  ════════════════════════════════════ */
  document.querySelectorAll('.stat-item').forEach((el, i) => {
    el.style.transitionDelay = (i * 0.12) + 's';
  });

  /* ════════════════════════════════════
     17. HERO PARTICLE CANVAS ANIMATION
  ════════════════════════════════════ */
  (function() {
    const canvas = document.getElementById('hero-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let W, H, particles, animId;

    function resize() {
      const hero = canvas.parentElement;
      W = canvas.width  = hero.offsetWidth;
      H = canvas.height = hero.offsetHeight;
    }

    function createParticles() {
      particles = [];
      const count = Math.floor((W * H) / 9000);
      for (let i = 0; i < count; i++) {
        particles.push({
          x: Math.random() * W,
          y: Math.random() * H,
          r: Math.random() * 2 + 0.5,
          vx: (Math.random() - 0.5) * 0.35,
          vy: (Math.random() - 0.5) * 0.35,
          alpha: Math.random() * 0.6 + 0.2,
          color: Math.random() > 0.5 ? '139,92,246' : '6,182,212'
        });
      }
    }

    function drawFrame() {
      ctx.clearRect(0, 0, W, H);

      // Draw connection lines
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const dx = particles[i].x - particles[j].x;
          const dy = particles[i].y - particles[j].y;
          const dist = Math.sqrt(dx*dx + dy*dy);
          if (dist < 120) {
            const opacity = (1 - dist / 120) * 0.25;
            ctx.beginPath();
            ctx.strokeStyle = `rgba(139,92,246,${opacity})`;
            ctx.lineWidth = 0.7;
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }

      // Draw particles
      particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${p.color},${p.alpha})`;
        ctx.fill();

        p.x += p.vx;
        p.y += p.vy;
        if (p.x < 0) p.x = W;
        if (p.x > W) p.x = 0;
        if (p.y < 0) p.y = H;
        if (p.y > H) p.y = 0;
      });

      animId = requestAnimationFrame(drawFrame);
    }

    resize();
    createParticles();
    drawFrame();

    window.addEventListener('resize', () => {
      cancelAnimationFrame(animId);
      resize();
      createParticles();
      drawFrame();
    });
  })();

  /* ════════════════════════════════════
     18. HOME PAGE — SECTION FADE-UP & CARD STAGGER
  ════════════════════════════════════ */
  if (document.body.classList.contains('page-home')) {

    // Section headers fade-up
    document.querySelectorAll('.section-header.anim, .section-header.centered.anim').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(16px)';
      const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            e.target.style.transition = 'opacity .65s ease, transform .65s ease';
            e.target.style.transform = 'translateY(0)';
            e.target.style.opacity = '1';
            obs.unobserve(e.target);
          }
        });
      }, { threshold: 0.15 });
      obs.observe(el);
    });

    // Cards stagger fade-up
    document.querySelectorAll('.service-card, .testimonial-card, .blog-card, .project-card, .event-card, .stat-item').forEach((card, i) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            setTimeout(() => {
              e.target.style.transition = 'opacity .55s ease, transform .55s cubic-bezier(.22,.68,0,1.2)';
              e.target.style.opacity = '1';
              e.target.style.transform = 'translateY(0)';
            }, (i % 4) * 90);
            obs.unobserve(e.target);
          }
        });
      }, { threshold: 0.10 });
      obs.observe(card);
    });
  }

});

/* ════════════════════════════════════
   GLOBAL FUNCTIONS (called from inline onclick in HTML)
════════════════════════════════════ */

// Chatbot toggle
window.toggleChat = function() {
  const w = document.getElementById('chatWindow');
  if (w) w.classList.toggle('open');
};

// Chat replies data
const _chatReplies = [
  "Great question! Our AI solutions are tailored to your exact needs. 🤖",
  "We'd love to set up a free demo — shall I book a slot for you?",
  "Our team typically responds within 2 minutes. How can we help?",
  "AI-Solutions has helped 150+ businesses reduce costs by up to 67%!",
  "I'll connect you with our team right away. What's the best time to call?"
];
let _chatRi = 0;

function getChatbotReply(text) {
  const normalized = text.trim().toLowerCase();
  if (normalized === 'hi') {
    return 'Hi there! 👋 I\'m **Aiden**, the AI-Solutions virtual assistant. How can I help you today?';
  }
  if (normalized === 'tell me about your services' || normalized === 'our services' || normalized === 'services') {
    return 'We offer AI virtual assistants, rapid prototyping, process automation, data analytics and digital security. Ask me for a demo or visit the Services page to explore each solution in detail.';
  }
  if (normalized === 'book a demo' || normalized === 'book demo') {
    return 'I can arrange a free 30-minute demo for you. Please tell me your preferred date or head to the contact page to request a session.';
  }
  if (normalized === 'how do i contact you?' || normalized === 'contact' || normalized === 'contact us') {
    return 'You can contact us through the Contact page or schedule a demo. Visit the contact page to send a message, or use the phone and email details listed there.';
  }
  return 'Sorry, I can only answer the quick chat buttons right now. Please use Hi, Our Services, Book Demo, or Contact.';
}

window.sendChat = function() {
  const input = document.getElementById('chatInput');
  const msgs  = document.getElementById('chatMsgs');
  if (!input || !msgs) return;
  const t = input.value.trim();
  if (!t) return;
  const ud = document.createElement('div');
  ud.className = 'cmsg user';
  ud.innerHTML = `<div class="cmsg-bub">${t}</div>`;
  msgs.appendChild(ud);
  msgs.scrollTop = msgs.scrollHeight;
  input.value = '';
  setTimeout(() => {
    const bd = document.createElement('div');
    bd.className = 'cmsg bot';
    bd.innerHTML = `<div class="cmsg-bub">${getChatbotReply(t)}</div>`;
    msgs.appendChild(bd);
    msgs.scrollTop = msgs.scrollHeight;
  }, 800);
};

window.quickReply = function(text) {
  const input = document.getElementById('chatInput');
  if (input) { input.value = text; window.sendChat(); }
};

// Lightbox (global aliases)
window.openLightbox = window.openLightbox || function(src, caption) {
  let lb = document.querySelector('.lightbox');
  if (!lb) { lb = document.createElement('div'); lb.className = 'lightbox'; lb.innerHTML = `<button class="lightbox-close" onclick="closeLightbox()"><i class="fas fa-xmark"></i></button><img src="" alt=""><div class="lightbox-caption"></div>`; document.body.appendChild(lb); lb.addEventListener('click', e => { if (e.target === lb) window.closeLightbox(); }); }
  lb.querySelector('img').src = src;
  lb.querySelector('.lightbox-caption').textContent = caption || '';
  lb.classList.add('open');
  document.body.style.overflow = 'hidden';
};
window.closeLightbox = window.closeLightbox || function() {
  const lb = document.querySelector('.lightbox');
  if (lb) lb.classList.remove('open');
  document.body.style.overflow = '';
};
