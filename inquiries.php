<?php
$pageTitle = 'Inquiries';
require_once 'header.php';
$db = getDB();

// Mark as read when viewing
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $db->query("UPDATE inquiries SET status='read' WHERE id=$vid");
}

$inquiries = $db->query("SELECT i.*, p.title as property_title, p.id as pid FROM inquiries i JOIN properties p ON i.property_id=p.id ORDER BY i.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$newCount = $db->query("SELECT COUNT(*) FROM inquiries WHERE status='new'")->fetch_row()[0];

// Selected inquiry detail
$selected = null;
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $selected = $db->query("SELECT i.*, p.title as property_title, p.id as pid FROM inquiries i JOIN properties p ON i.property_id=p.id WHERE i.id=$vid")->fetch_assoc();
}
?>

<?php if ($newCount > 0): ?>
<div class="alert alert-warning py-2 mb-4"><i class="bi bi-bell me-2"></i><strong><?= $newCount ?></strong> new unread <?= $newCount===1?'inquiry':'inquiries' ?>.</div>
<?php endif; ?>

<div class="row g-4">
  <!-- Inquiry List -->
  <div class="col-lg-5">
    <div class="admin-card">
      <div class="card-header"><i class="bi bi-chat-dots me-2"></i>All Inquiries (<?= count($inquiries) ?>)</div>
      <div style="max-height:600px;overflow-y:auto;">
        <?php if (empty($inquiries)): ?>
        <div class="p-4 text-center text-muted">No inquiries yet.</div>
        <?php else: ?>
        <?php foreach ($inquiries as $inq): ?>
        <a href="inquiries.php?view=<?= $inq['id'] ?>" class="d-flex gap-3 p-3 border-bottom text-decoration-none <?= ($selected && $selected['id']==$inq['id']) ? 'bg-light' : '' ?> <?= $inq['status']==='new' ? 'bg-warning-subtle' : '' ?>" style="transition:background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='<?= $inq['status']==='new' ? '#fffbeb' : (($selected && $selected['id']==$inq['id']) ? '#f8fafc' : '#fff') ?>'">
          <div style="width:42px;height:42px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;flex-shrink:0;">
            <?= strtoupper(substr($inq['sender_name'],0,1)) ?>
          </div>
          <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between">
              <span class="fw-semibold small text-dark"><?= sanitize($inq['sender_name']) ?></span>
              <span class="text-muted" style="font-size:0.7rem;"><?= timeAgo($inq['created_at']) ?></span>
            </div>
            <div class="text-primary-custom small text-truncate"><?= sanitize($inq['property_title']) ?></div>
            <div class="text-muted small text-truncate"><?= sanitize($inq['message']) ?></div>
            <?php if ($inq['status']==='new'): ?><span class="badge bg-danger mt-1" style="font-size:0.62rem;">NEW</span><?php endif; ?>
          </div>
        </a>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Inquiry Detail -->
  <div class="col-lg-7">
    <?php if ($selected): ?>
    <div class="admin-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Inquiry Detail</span>
        <a href="<?= SITE_URL ?>/property.php?id=<?= $selected['pid'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View Property</a>
      </div>
      <div class="p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div style="width:56px;height:56px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.3rem;font-weight:700;">
            <?= strtoupper(substr($selected['sender_name'],0,1)) ?>
          </div>
          <div>
            <h5 class="mb-0 fw-bold"><?= sanitize($selected['sender_name']) ?></h5>
            <small class="text-muted"><?= timeAgo($selected['created_at']) ?> &bull; <?= date('M d, Y H:i', strtotime($selected['created_at'])) ?></small>
          </div>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <div class="p-3 rounded-3" style="background:var(--bg-light);">
              <div class="text-muted small mb-1"><i class="bi bi-envelope me-1"></i>Email</div>
              <a href="mailto:<?= sanitize($selected['sender_email']) ?>" class="fw-semibold text-primary small"><?= sanitize($selected['sender_email']) ?></a>
            </div>
          </div>
          <?php if ($selected['sender_phone']): ?>
          <div class="col-sm-6">
            <div class="p-3 rounded-3" style="background:var(--bg-light);">
              <div class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i>Phone</div>
              <a href="tel:<?= sanitize($selected['sender_phone']) ?>" class="fw-semibold small"><?= sanitize($selected['sender_phone']) ?></a>
            </div>
          </div>
          <?php endif; ?>
          <div class="col-12">
            <div class="p-3 rounded-3" style="background:var(--bg-light);">
              <div class="text-muted small mb-1"><i class="bi bi-building me-1"></i>Property</div>
              <span class="fw-semibold small"><?= sanitize($selected['property_title']) ?></span>
            </div>
          </div>
        </div>

        <div class="p-3 rounded-3 mb-4" style="background:#f0f7ff;border-left:4px solid var(--primary-light);">
          <div class="text-muted small mb-2 fw-semibold">Message</div>
          <p class="mb-0"><?= nl2br(sanitize($selected['message'])) ?></p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
          <a href="mailto:<?= sanitize($selected['sender_email']) ?>" class="btn btn-primary-custom btn-sm"><i class="bi bi-reply me-1"></i>Reply via Email</a>
          <a href="inquiries.php?delete=<?= $selected['id'] ?>" class="btn btn-outline-danger btn-sm btn-delete-confirm"><i class="bi bi-trash me-1"></i>Delete</a>
        </div>
      </div>
    </div>
    <?php else: ?>
    <div style="background:#fff;border-radius:14px;border:2px dashed var(--border);padding:4rem 2rem;text-align:center;color:var(--text-muted);">
      <i class="bi bi-chat-left-dots" style="font-size:3rem;opacity:0.3;"></i>
      <p class="mt-3">Select an inquiry from the list to view details.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php
// Handle delete
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $db->query("DELETE FROM inquiries WHERE id=$did");
    flash('Inquiry deleted.', 'success');
    redirect('inquiries.php');
}
?>

<?php require_once 'footer.php'; ?>
