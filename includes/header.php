<?php
// ============================================================
//  includes/header.php  –  Shared HTML header + sidebar
//  Usage: include once per page AFTER setting $pageTitle & $activePage
// ============================================================
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'ESTI CGMS') ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&family=Merriweather:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<div class="app-layout">

  <!-- ── SIDEBAR ─────────────────────────────────────────── -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo">🎓</div>
      <div class="brand-text">
        <div class="brand-name">ESTI</div>
        <div class="brand-sub">COLLEGE GRADING<br>MANAGEMENT SYSTEM</div>
      </div>
    </div>

    <div class="sidebar-section-label">Admin Portal</div>

    <?php
    $navItems = [
      ['href'=>'dashboard.php', 'icon'=>'🏠', 'label'=>'Dashboard',         'key'=>'dashboard'],
      ['href'=>'students.php',  'icon'=>'👥', 'label'=>'Student',            'key'=>'students'],
      ['href'=>'subjects.php',  'icon'=>'📚', 'label'=>'Subject',            'key'=>'subjects'],
      ['href'=>'classes.php',   'icon'=>'🏫', 'label'=>'Class and Section',  'key'=>'classes'],
      ['href'=>'departments.php','icon'=>'🏢','label'=>'Department',         'key'=>'departments'],
      ['href'=>'faculty.php',   'icon'=>'👤', 'label'=>'Faculty',            'key'=>'faculty'],
    ];
    foreach ($navItems as $item):
      $isActive = ($activePage ?? '') === $item['key'] ? 'active' : '';
    ?>
      <a href="<?= BASE_URL . $item['href'] ?>" class="nav-item <?= $isActive ?>">
        <span class="nav-icon"><?= $item['icon'] ?></span>
        <?= $item['label'] ?>
      </a>
    <?php endforeach; ?>

    <div class="sidebar-spacer"></div>
    <a href="<?= BASE_URL ?>logout.php" class="nav-item nav-logout">
      <span class="nav-icon">🚪</span> Logout
    </a>
  </aside>

  <!-- ── MAIN AREA ─────────────────────────────────────────── -->
  <div class="main-area">

    <!-- Top Bar -->
    <div class="topbar">
      <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? '') ?></div>
      <div class="topbar-user">
        <div class="user-info">
          <div class="user-name"><?= htmlspecialchars($user['full_name']) ?></div>
          <div class="user-role"><?= ucfirst($user['role']) ?></div>
        </div>
        <div class="user-avatar">👤</div>
      </div>
    </div>

    <!-- Page Content Starts Here -->
    <div class="page-content">