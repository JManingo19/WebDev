<?php
$pageTitle = 'My Favorites';
require_once 'includes/config.php';
if (!isLoggedIn()) redirect('login.php');

$db = getDB();
$uid = $_SESSION['user_id'];
$favs = $db->query("SELECT p.* FROM favorites f JOIN properties p ON f.property_id=p.id WHERE f.user_id=$uid ORDER BY f.created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="index.php">Home</a></li><li class="breadcrumb-item active">My Favorites</li></ol></nav>
    <h1><i class="bi bi-heart-fill me-2"></i>My Saved Properties</h1>
  </div>
</div>

<div class="container pb-5">
  <?php if (empty($favs)): ?>
  <div class="no-results bg-white rounded-3 border p-5">
    <i class="bi bi-heart d-block" style="font-size:3.5rem;opacity:0.2;"></i>
    <h5 class="mt-3">No saved properties yet</h5>
    <p class="text-muted">Browse properties and click the heart icon to save them here.</p>
    <a href="properties.php" class="btn btn-primary-custom mt-2">Browse Properties</a>
  </div>
  <?php else: ?>
  <p class="text-muted mb-4"><?= count($favs) ?> saved properties</p>
  <div class="row g-4">
    <?php foreach ($favs as $p): ?>
    <div class="col-md-6 col-lg-4">
      <div class="property-card">
        <div class="card-img-wrap">
          <img src="<?= getPropertyImage($p['image']) ?>" alt="<?= sanitize($p['title']) ?>">
          <span class="badge-type"><?= ucfirst($p['property_type']) ?></span>
          <span class="badge-listing badge-<?= $p['listing_type'] ?>"><?= $p['listing_type']==='sale'?'For Sale':'For Rent' ?></span>
          <a href="toggle_favorite.php?id=<?= $p['id'] ?>" class="btn-favorite active" title="Remove from favorites">
            <i class="bi bi-heart-fill"></i>
          </a>
        </div>
        <div class="card-body">
          <div class="price"><?= formatPrice($p['price']) ?></div>
          <p class="location"><i class="bi bi-geo-alt me-1"></i><?= sanitize($p['city']) ?></p>
          <h6 class="property-title"><?= sanitize($p['title']) ?></h6>
          <div class="meta-info">
            <?php if ($p['bedrooms']>0): ?><span><i class="bi bi-house-door"></i><?= $p['bedrooms'] ?> Beds</span><?php endif; ?>
            <?php if ($p['bathrooms']>0): ?><span><i class="bi bi-droplet"></i><?= $p['bathrooms'] ?> Baths</span><?php endif; ?>
          </div>
          <a href="property.php?id=<?= $p['id'] ?>" class="btn btn-primary-custom w-100 mt-3 py-2">View Details</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
