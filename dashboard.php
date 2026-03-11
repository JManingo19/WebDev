<?php
$pageTitle = 'Dashboard';
require_once 'header.php';
$db = getDB();

$totalProps    = $db->query("SELECT COUNT(*) FROM properties")->fetch_row()[0];
$available     = $db->query("SELECT COUNT(*) FROM properties WHERE status='available'")->fetch_row()[0];
$newInquiries  = $db->query("SELECT COUNT(*) FROM inquiries WHERE status='new'")->fetch_row()[0];
$totalUsers    = $db->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$forSale       = $db->query("SELECT COUNT(*) FROM properties WHERE listing_type='sale'")->fetch_row()[0];
$forRent       = $db->query("SELECT COUNT(*) FROM properties WHERE listing_type='rent'")->fetch_row()[0];

$recentProps  = $db->query("SELECT * FROM properties ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recentInqs   = $db->query("SELECT i.*, p.title FROM inquiries i JOIN properties p ON i.property_id=p.id ORDER BY i.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<!-- Stats Row -->
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-widget">
      <div class="icon-wrap" style="background:#dbeafe;"><i class="bi bi-buildings text-primary fs-4"></i></div>
      <div><div class="stat-val"><?= $totalProps ?></div><div class="stat-desc">Total Properties</div></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-widget">
      <div class="icon-wrap" style="background:#dcfce7;"><i class="bi bi-check-circle text-success fs-4"></i></div>
      <div><div class="stat-val"><?= $available ?></div><div class="stat-desc">Available</div></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-widget">
      <div class="icon-wrap" style="background:#fef9c3;"><i class="bi bi-chat-dots" style="color:#ca8a04;font-size:1.4rem;"></i></div>
      <div>
        <div class="stat-val"><?= $newInquiries ?> <?php if ($newInquiries > 0): ?><span class="badge bg-danger fs-8" style="font-size:0.65rem;">NEW</span><?php endif; ?></div>
        <div class="stat-desc">New Inquiries</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-widget">
      <div class="icon-wrap" style="background:#fce7f3;"><i class="bi bi-people text-danger fs-4"></i></div>
      <div><div class="stat-val"><?= $totalUsers ?></div><div class="stat-desc">Registered Users</div></div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-6">
    <div class="stat-widget">
      <div class="icon-wrap" style="background:#fee2e2;"><i class="bi bi-house-check text-danger fs-4"></i></div>
      <div><div class="stat-val"><?= $forSale ?></div><div class="stat-desc">For Sale</div></div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="stat-widget">
      <div class="icon-wrap" style="background:#d1fae5;"><i class="bi bi-key text-success fs-4"></i></div>
      <div><div class="stat-val"><?= $forRent ?></div><div class="stat-desc">For Rent</div></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Recent Properties -->
  <div class="col-lg-7">
    <div class="admin-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-buildings me-2"></i>Recent Properties</span>
        <a href="properties.php" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Title</th><th>Type</th><th>Price</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($recentProps as $p): ?>
            <tr>
              <td>
                <div class="fw-semibold small"><?= sanitize($p['title']) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><i class="bi bi-geo-alt"></i> <?= sanitize($p['city']) ?></div>
              </td>
              <td><span class="badge bg-secondary"><?= ucfirst($p['property_type']) ?></span></td>
              <td class="fw-semibold small"><?= formatPrice($p['price']) ?></td>
              <td>
                <?php
                $sc = ['available'=>'success','sold'=>'danger','rented'=>'warning','pending'=>'secondary'];
                echo '<span class="badge bg-'.($sc[$p['status']]??'secondary').'">'.ucfirst($p['status']).'</span>';
                ?>
              </td>
              <td class="table-actions">
                <a href="<?= SITE_URL ?>/property.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-eye"></i></a>
                <a href="property_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="property_delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="bi bi-trash"></i></a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Recent Inquiries -->
  <div class="col-lg-5">
    <div class="admin-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-chat-dots me-2"></i>Recent Inquiries</span>
        <a href="inquiries.php" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="p-0">
        <?php if (empty($recentInqs)): ?>
        <div class="p-4 text-center text-muted small">No inquiries yet.</div>
        <?php else: ?>
        <?php foreach ($recentInqs as $inq): ?>
        <div class="p-3 border-bottom d-flex gap-3">
          <div style="width:38px;height:38px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.9rem;flex-shrink:0;">
            <?= strtoupper(substr($inq['sender_name'],0,1)) ?>
          </div>
          <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between align-items-start">
              <span class="fw-semibold small"><?= sanitize($inq['sender_name']) ?></span>
              <span class="text-muted" style="font-size:0.7rem;"><?= timeAgo($inq['created_at']) ?></span>
            </div>
            <div class="text-muted small text-truncate"><?= sanitize($inq['title']) ?></div>
            <?php if ($inq['status']==='new'): ?><span class="badge bg-danger" style="font-size:0.65rem;">NEW</span><?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="mt-4">
  <a href="property_add.php" class="btn btn-primary-custom me-2"><i class="bi bi-plus-circle me-2"></i>Add New Property</a>
  <a href="<?= SITE_URL ?>/properties.php" class="btn btn-outline-primary" target="_blank"><i class="bi bi-globe me-2"></i>View Live Site</a>
</div>

<?php require_once 'footer.php'; ?>
