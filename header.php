<?php
require_once dirname(__DIR__) . '/includes/config.php';
if (!isAgent()) { flash('Access denied. Please login as Admin or Agent.', 'danger'); redirect('../login.php'); }
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? $pageTitle . ' | Admin | ' : 'Admin | ' ?><?= SITE_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body style="padding-top:0;">

<!-- Sidebar -->
<nav class="admin-sidebar">
  <a href="<?= SITE_URL ?>/admin/dashboard.php" class="sidebar-brand">
    <i class="bi bi-buildings-fill me-2"></i><?= SITE_NAME ?>
  </a>

  <div class="sidebar-section">Main</div>
  <a href="<?= SITE_URL ?>/admin/dashboard.php" class="nav-link <?= $currentPage==='dashboard'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>

  <div class="sidebar-section">Properties</div>
  <a href="<?= SITE_URL ?>/admin/properties.php" class="nav-link <?= $currentPage==='properties'?'active':'' ?>"><i class="bi bi-buildings"></i> All Properties</a>
  <a href="<?= SITE_URL ?>/admin/property_add.php" class="nav-link <?= $currentPage==='property_add'?'active':'' ?>"><i class="bi bi-plus-circle"></i> Add Property</a>

  <div class="sidebar-section">CRM</div>
  <a href="<?= SITE_URL ?>/admin/inquiries.php" class="nav-link <?= $currentPage==='inquiries'?'active':'' ?>"><i class="bi bi-chat-dots"></i> Inquiries</a>

  <?php if (isAdmin()): ?>
  <div class="sidebar-section">Admin</div>
  <a href="<?= SITE_URL ?>/admin/users.php" class="nav-link <?= $currentPage==='users'?'active':'' ?>"><i class="bi bi-people"></i> Users</a>
  <?php endif; ?>

  <div class="sidebar-section">Site</div>
  <a href="<?= SITE_URL ?>/index.php" class="nav-link" target="_blank"><i class="bi bi-globe"></i> View Site</a>
  <a href="<?= SITE_URL ?>/logout.php" class="nav-link text-danger-soft"><i class="bi bi-box-arrow-left"></i> Logout</a>
</nav>

<!-- Main -->
<div class="admin-main">
  <!-- Top Bar -->
  <div class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
        <i class="bi bi-list"></i>
      </button>
      <h6 class="mb-0 fw-bold"><?= $pageTitle ?? 'Dashboard' ?></h6>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span class="badge bg-<?= isAdmin()?'danger':'primary' ?>"><?= ucfirst($_SESSION['role']) ?></span>
      <span class="text-muted small"><?= sanitize($_SESSION['full_name']) ?></span>
    </div>
  </div>

  <div class="admin-content">
  <?php if ($flash): ?>
  <div class="alert alert-<?= $flash['type']==='error'?'danger':$flash['type'] ?> alert-dismissible fade show mb-4">
    <?= $flash['msg'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>
