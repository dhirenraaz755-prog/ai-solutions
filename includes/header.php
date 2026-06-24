<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
<title><?php echo isset($page_title) ? htmlspecialchars($page_title).' | AI-Solutions' : 'AI-Solutions — Intelligent AI Software'; ?></title>
<meta name="description" content="AI-Solutions leverages cutting-edge artificial intelligence to help businesses automate smarter, respond faster, and deliver exceptional digital experiences.">
<link rel="stylesheet" href="<?php echo $base_path??''; ?>assets/css/style.css">
<link rel="stylesheet" href="<?php echo $base_path??''; ?>assets/css/light-mode-overrides.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $base_path??''; ?>assets/css/home-effects.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body<?php echo (isset($page_title) && $page_title==='Home') ? ' class="page-home"' : ''; ?>>

<!-- Top Info Bar -->
<!-- Top info bar removed -->

<!-- Navbar -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="<?php echo $base_path??''; ?>index.php" class="logo">
      <div class="logo-mark">
        <svg viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M11 2L20 11L11 20L2 11L11 2Z" stroke="white" stroke-width="1.8" fill="none"/>
          <circle cx="11" cy="11" r="2.8" fill="white"/>
          <path d="M11 6V9M11 13v3M6 11H9M13 11h3" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </div>
      AI<span class="logo-accent"> Solutions</span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <ul class="nav-links" id="navLinks">
      <li><a href="<?php echo $base_path??''; ?>index.php"    class="<?php echo $current_page==='index'?'active':''; ?>"><i class="fas fa-house"></i> Home</a></li>
      <li><a href="<?php echo $base_path??''; ?>services.php" class="<?php echo $current_page==='services'?'active':''; ?>"><i class="fas fa-gear"></i> Services</a></li>
      <li><a href="<?php echo $base_path??''; ?>projects.php" class="<?php echo $current_page==='projects'?'active':''; ?>"><i class="fas fa-folder-open"></i> Projects</a></li>
      <li><a href="<?php echo $base_path??''; ?>gallery.php"  class="<?php echo $current_page==='gallery'?'active':''; ?>"><i class="fas fa-images"></i> Gallery</a></li>
      <li><a href="<?php echo $base_path??''; ?>events.php"   class="<?php echo $current_page==='events'?'active':''; ?>"><i class="fas fa-calendar"></i> Events</a></li>
      <li><a href="<?php echo $base_path??''; ?>blog.php"     class="<?php echo $current_page==='blog'?'active':''; ?>"><i class="fas fa-newspaper"></i> Blog</a></li>
      <li><a href="<?php echo $base_path??''; ?>contact.php"  class="<?php echo $current_page==='contact'?'active':''; ?>"><i class="fas fa-envelope"></i> Contact</a></li>
      <li><a href="<?php echo $base_path??''; ?>feedback.php" class="<?php echo $current_page==='feedback'?'active':''; ?>"><i class="fas fa-star"></i> Feedback</a></li>
      <li><a href="<?php echo $base_path??''; ?>admin/login.php" class="nav-cta"><i class="fas fa-shield-halved"></i> Admin</a></li>
    </ul>
  </div>
</nav>
