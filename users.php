<?php
$pageTitle = 'Users';
require_once 'header.php';
if (!isAdmin()) { flash('Admin access required.', 'danger'); redirect('dashboard.php'); }
$db = getDB();

// Handle role change
if (isset($_GET['set_role']) && isset($_GET['uid'])) {
    $uid = (int)$_GET['uid'];
    $role = sanitize($_GET['set_role']);
    if (in_array($role, ['admin','agent','user']) && $uid != $_SESSION['user_id']) {
        $db->query("UPDATE users SET role='$role' WHERE id=$uid");
        flash('User role updated.', 'success');
    }
    redirect('users.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    if ($uid != $_SESSION['user_id']) {
        $db->query("DELETE FROM users WHERE id=$uid");
        flash('User deleted.', 'success');
    } else {
        flash('You cannot delete your own account.', 'danger');
    }
    redirect('users.php');
}

$users = $db->query("SELECT u.*, (SELECT COUNT(*) FROM properties WHERE user_id=u.id) as prop_count FROM users u ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="admin-card">
  <div class="card-header"><i class="bi bi-people me-2"></i>All Users (<?= count($users) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Properties</th><th>Joined</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td class="text-muted small"><?= $u['id'] ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div style="width:34px;height:34px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem;flex-shrink:0;"><?= strtoupper(substr($u['full_name'],0,1)) ?></div>
              <span class="fw-semibold small"><?= sanitize($u['full_name']) ?></span>
            </div>
          </td>
          <td class="small"><?= sanitize($u['email']) ?></td>
          <td class="small text-muted"><?= $u['phone'] ?: '—' ?></td>
          <td>
            <?php
            $rc = ['admin'=>'danger','agent'=>'primary','user'=>'secondary'];
            echo '<span class="badge bg-'.($rc[$u['role']]??'secondary').'">'.ucfirst($u['role']).'</span>';
            ?>
          </td>
          <td class="text-center"><?= $u['prop_count'] ?></td>
          <td class="small text-muted"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
          <td class="table-actions">
            <?php if ($u['id'] != $_SESSION['user_id']): ?>
            <div class="dropdown d-inline-block">
              <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Role</button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="users.php?uid=<?= $u['id'] ?>&set_role=admin">Admin</a></li>
                <li><a class="dropdown-item" href="users.php?uid=<?= $u['id'] ?>&set_role=agent">Agent</a></li>
                <li><a class="dropdown-item" href="users.php?uid=<?= $u['id'] ?>&set_role=user">User</a></li>
              </ul>
            </div>
            <a href="users.php?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="bi bi-trash"></i></a>
            <?php else: ?>
            <span class="text-muted small">You</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'footer.php'; ?>
