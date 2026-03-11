<?php
$pageTitle = 'All Properties';
require_once 'header.php';
$db = getDB();

$search = sanitize($_GET['search'] ?? '');
$filter_type = sanitize($_GET['type'] ?? '');
$filter_status = sanitize($_GET['status'] ?? '');

$where = ['1=1'];
$params = []; $types = '';

if ($search) { $where[] = "(title LIKE ? OR city LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $types .= 'ss'; }
if ($filter_type) { $where[] = "property_type=?"; $params[] = $filter_type; $types .= 's'; }
if ($filter_status) { $where[] = "status=?"; $params[] = $filter_status; $types .= 's'; }

$sql = "SELECT p.*, u.full_name as agent FROM properties p JOIN users u ON p.user_id=u.id WHERE " . implode(' AND ', $where) . " ORDER BY p.created_at DESC";

if (!empty($params)) {
    $stmt = $db->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $props = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $props = $db->query($sql)->fetch_all(MYSQLI_ASSOC);
}
?>

<div class="admin-card mb-4">
  <div class="card-header d-flex flex-wrap gap-3 justify-content-between align-items-center">
    <span><i class="bi bi-buildings me-2"></i>Properties (<?= count($props) ?>)</span>
    <a href="property_add.php" class="btn btn-sm btn-primary-custom"><i class="bi bi-plus me-1"></i>Add Property</a>
  </div>
  <div class="p-3 border-bottom bg-light">
    <form method="GET" class="row g-2">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search title or city..." value="<?= sanitize($search) ?>">
      </div>
      <div class="col-md-2">
        <select name="type" class="form-select form-select-sm">
          <option value="">All Types</option>
          <?php foreach (['house','apartment','condo','villa','land','commercial'] as $t): ?>
          <option value="<?= $t ?>" <?= $filter_type===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">All Status</option>
          <option value="available" <?= $filter_status==='available'?'selected':'' ?>>Available</option>
          <option value="sold" <?= $filter_status==='sold'?'selected':'' ?>>Sold</option>
          <option value="rented" <?= $filter_status==='rented'?'selected':'' ?>>Rented</option>
          <option value="pending" <?= $filter_status==='pending'?'selected':'' ?>>Pending</option>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-sm btn-primary me-1">Filter</button>
        <a href="properties.php" class="btn btn-sm btn-outline-secondary">Clear</a>
      </div>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>Property</th><th>Type</th><th>Price</th><th>Listing</th><th>Status</th><th>Featured</th><th>Agent</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($props)): ?>
        <tr><td colspan="9" class="text-center py-4 text-muted">No properties found.</td></tr>
        <?php else: ?>
        <?php foreach ($props as $p): ?>
        <tr>
          <td class="text-muted small"><?= $p['id'] ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <img src="<?= getPropertyImage($p['image']) ?>" style="width:44px;height:36px;object-fit:cover;border-radius:6px;">
              <div>
                <div class="fw-semibold small"><?= sanitize($p['title']) ?></div>
                <div class="text-muted" style="font-size:0.73rem;"><?= sanitize($p['city']) ?></div>
              </div>
            </div>
          </td>
          <td><span class="badge bg-secondary small"><?= ucfirst($p['property_type']) ?></span></td>
          <td class="fw-semibold small"><?= formatPrice($p['price']) ?></td>
          <td><span class="badge <?= $p['listing_type']==='sale'?'bg-warning text-dark':'bg-success' ?>"><?= ucfirst($p['listing_type']) ?></span></td>
          <td>
            <?php $sc=['available'=>'success','sold'=>'danger','rented'=>'warning','pending'=>'secondary']; ?>
            <span class="badge bg-<?= $sc[$p['status']]??'secondary' ?>"><?= ucfirst($p['status']) ?></span>
          </td>
          <td class="text-center">
            <?= $p['featured'] ? '<i class="bi bi-star-fill text-warning"></i>' : '<i class="bi bi-star text-muted"></i>' ?>
          </td>
          <td class="small text-muted"><?= sanitize($p['agent']) ?></td>
          <td class="table-actions">
            <a href="<?= SITE_URL ?>/property.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="View"><i class="bi bi-eye"></i></a>
            <a href="property_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
            <a href="property_delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm" title="Delete"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'footer.php'; ?>
