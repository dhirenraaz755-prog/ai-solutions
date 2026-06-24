  </main>
</div>
<script>
// Mobile sidebar toggle
document.getElementById('menuToggle')?.addEventListener('click',()=>{
  document.getElementById('sidebar')?.classList.toggle('open');
});
// Auto-dismiss alerts
setTimeout(()=>{
  document.querySelectorAll('.alert').forEach(el=>{
    el.style.transition='opacity .4s';
    el.style.opacity='0';
    setTimeout(()=>el.remove(),400);
  });
},4500);

// Animate health bars on load
document.querySelectorAll('.health-fill[data-pct]').forEach(el => {
  setTimeout(() => { el.style.width = el.dataset.pct + '%'; }, 300);
});
</script>
<style>
/* ── DARK MODE for admin ── */
body.dark-mode {
  --bg: #0f0a1f !important;
  --bg-white: #1a1030 !important;
  --bg-alt: #231840 !important;
  --ink: #f1f0f7 !important;
  --ink-2: #e2e0ef !important;
  --ink-3: #a09cc0 !important;
  --ink-4: #6b6690 !important;
  --rule: rgba(255,255,255,.09) !important;
}
body.dark-mode .sidebar { background: #130f28 !important; border-color: rgba(255,255,255,.07) !important; }
body.dark-mode .topbar { background: #130f28 !important; border-color: rgba(255,255,255,.07) !important; }
body.dark-mode .card, body.dark-mode .chart-box, body.dark-mode .stat-card, body.dark-mode .extra-stat-card {
  background: #1a1030 !important; border-color: rgba(255,255,255,.09) !important;
}
body.dark-mode table thead th { background: #231840 !important; }
body.dark-mode tbody td { color: #e2e0ef !important; border-color: rgba(255,255,255,.07) !important; }
body.dark-mode input, body.dark-mode select, body.dark-mode textarea {
  background: #231840 !important; border-color: rgba(255,255,255,.12) !important; color: #f1f0f7 !important;
}
body.dark-mode .qa-btn { background: #1a1030 !important; border-color: rgba(255,255,255,.1) !important; color: #e2e0ef !important; }
body.dark-mode .health-item { background: #231840 !important; }
body.dark-mode .sb-link { color: #a09cc0 !important; }
body.dark-mode .sb-link:hover { background: rgba(124,58,237,.15) !important; color: #C4B5FD !important; }
body.dark-mode .sb-link.active { background: rgba(124,58,237,.2) !important; color: #C4B5FD !important; }
</style>
</body>
</html>
