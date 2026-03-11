<?php
$pageTitle = 'Home';
require_once 'includes/header.php';
$db = getDB();

// Featured properties
$featuredResult = $db->query("SELECT * FROM properties WHERE featured=1 AND status='available' ORDER BY created_at DESC LIMIT 6");
$featured = $featuredResult->fetch_all(MYSQLI_ASSOC);

// Stats
$totalProps = $db->query("SELECT COUNT(*) FROM properties")->fetch_row()[0];
$forSale = $db->query("SELECT COUNT(*) FROM properties WHERE listing_type='sale'")->fetch_row()[0];
$forRent = $db->query("SELECT COUNT(*) FROM properties WHERE listing_type='rent'")->fetch_row()[0];
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0];
?>

<!-- HERO -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-content">
        <div class="hero-badge"><i class="bi bi-stars me-1"></i> #1 Real Estate Platform</div>
        <h1 class="hero-title">Find Your Dream <span class="text-warning">Property</span> Today</h1>
        <p class="hero-subtitle mt-3 mb-4">Discover thousands of properties for sale and rent across the Philippines. Your perfect home is just a search away.</p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="properties.php?listing=sale" class="btn btn-accent btn-lg px-4">Browse For Sale</a>
          <a href="properties.php?listing=rent" class="btn btn-outline-light btn-lg px-4">For Rent</a>
        </div>
        <div class="mt-4 d-flex gap-4 flex-wrap">
          <div class="text-white"><span class="fw-bold fs-5 text-warning"><?= $totalProps ?>+</span><br><small class="opacity-75">Properties</small></div>
          <div class="text-white"><span class="fw-bold fs-5 text-warning"><?= $forSale ?>+</span><br><small class="opacity-75">For Sale</small></div>
          <div class="text-white"><span class="fw-bold fs-5 text-warning"><?= $forRent ?>+</span><br><small class="opacity-75">For Rent</small></div>
        </div>
      </div>
      <div class="col-lg-6 hero-content">
        <!-- Search Box -->
        <div class="search-box">
          <h5 class="fw-bold mb-4 text-dark" style="font-family:'Playfair Display',serif;">Search Properties</h5>
          <form action="properties.php" method="GET">
            <div class="mb-3">
              <label class="form-label fw-semibold small">Location / City</label>
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                <input type="text" name="city" class="form-control border-start-0 ps-0" placeholder="e.g. Makati, BGC, Pasig...">
              </div>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label fw-semibold small">Property Type</label>
                <select name="type" class="form-select">
                  <option value="">All Types</option>
                  <option value="house">House</option>
                  <option value="apartment">Apartment</option>
                  <option value="condo">Condo</option>
                  <option value="villa">Villa</option>
                  <option value="land">Land</option>
                  <option value="commercial">Commercial</option>
                </select>
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Listing</label>
                <select name="listing" class="form-select">
                  <option value="">Sale &amp; Rent</option>
                  <option value="sale">For Sale</option>
                  <option value="rent">For Rent</option>
                </select>
              </div>
            </div>
            <div class="row g-2 mb-4">
              <div class="col-6">
                <label class="form-label fw-semibold small">Min Price</label>
                <input type="number" name="min_price" class="form-control" placeholder="₱ Min">
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Max Price</label>
                <input type="number" name="max_price" class="form-control" placeholder="₱ Max">
              </div>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 py-3">
              <i class="bi bi-search me-2"></i>Search Properties
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED PROPERTIES -->
<section class="py-6" style="padding:5rem 0;">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-5">
      <div>
        <div class="section-label"><i class="bi bi-star-fill me-1"></i>Featured</div>
        <h2 class="section-title mb-0">Top Property Listings</h2>
        <div class="section-divider"></div>
      </div>
      <a href="properties.php" class="btn btn-outline-primary rounded-pill px-4">View All <i class="bi bi-arrow-right ms-1"></i></a>
    </div>

    <?php if (empty($featured)): ?>
    <div class="no-results">
      <i class="bi bi-building"></i>
      <h5>No featured listings yet</h5>
      <p>Properties marked as featured will appear here.</p>
    </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($featured as $p): ?>
      <div class="col-lg-4 col-md-6">
        <div class="property-card">
          <div class="card-img-wrap">
            <img src="<?= getPropertyImage($p['image']) ?>" alt="<?= sanitize($p['title']) ?>">
            <span class="badge-type"><?= ucfirst($p['property_type']) ?></span>
            <span class="badge-listing badge-<?= $p['listing_type'] ?>"><?= $p['listing_type'] === 'sale' ? 'For Sale' : 'For Rent' ?></span>
            <?php if (isLoggedIn()): ?>
            <a href="toggle_favorite.php?id=<?= $p['id'] ?>" class="btn-favorite fav-btn" data-id="<?= $p['id'] ?>">
              <i class="bi bi-heart"></i>
            </a>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <div class="price"><?= formatPrice($p['price']) ?><?= $p['listing_type']==='rent' ? '<small class="text-muted fw-normal fs-6">/mo</small>' : '' ?></div>
            <p class="location"><i class="bi bi-geo-alt me-1"></i><?= sanitize($p['city']) ?></p>
            <h6 class="property-title"><?= sanitize($p['title']) ?></h6>
            <div class="meta-info">
              <?php if ($p['bedrooms'] > 0): ?><span><i class="bi bi-house-door"></i><?= $p['bedrooms'] ?> Beds</span><?php endif; ?>
              <?php if ($p['bathrooms'] > 0): ?><span><i class="bi bi-droplet"></i><?= $p['bathrooms'] ?> Baths</span><?php endif; ?>
              <?php if ($p['area_sqft'] > 0): ?><span><i class="bi bi-rulers"></i><?= number_format($p['area_sqft'],0) ?> sqft</span><?php endif; ?>
            </div>
            <a href="property.php?id=<?= $p['id'] ?>" class="btn btn-primary-custom w-100 mt-3 py-2">View Details</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- STATS SECTION -->
<section style="background: linear-gradient(135deg, #1a3c5e, #0f2744); padding: 5rem 0;">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-6 col-md-3">
        <div class="text-white"><div style="font-size:2.5rem;font-family:'Playfair Display',serif;font-weight:700;color:#f59e0b;"><?= $totalProps ?>+</div><div class="opacity-75 mt-1">Total Properties</div></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="text-white"><div style="font-size:2.5rem;font-family:'Playfair Display',serif;font-weight:700;color:#f59e0b;"><?= $forSale ?>+</div><div class="opacity-75 mt-1">For Sale</div></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="text-white"><div style="font-size:2.5rem;font-family:'Playfair Display',serif;font-weight:700;color:#f59e0b;"><?= $forRent ?>+</div><div class="opacity-75 mt-1">For Rent</div></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="text-white"><div style="font-size:2.5rem;font-family:'Playfair Display',serif;font-weight:700;color:#f59e0b;"><?= $totalUsers ?>+</div><div class="opacity-75 mt-1">Registered Users</div></div>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section style="padding:5rem 0;">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-label">Browse By Type</div>
      <h2 class="section-title">Explore Property Categories</h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-3 justify-content-center">
      <?php
      $cats = [
        ['house','house-door','Houses','#1a3c5e'],
        ['apartment','building','Apartments','#2563a8'],
        ['condo','buildings','Condos','#7c3aed'],
        ['villa','umbrella','Villas','#059669'],
        ['commercial','shop','Commercial','#dc2626'],
        ['land','geo','Land','#d97706'],
      ];
      foreach ($cats as [$type,$icon,$label,$color]):
        $cnt = $db->query("SELECT COUNT(*) FROM properties WHERE property_type='$type' AND status='available'")->fetch_row()[0];
      ?>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="properties.php?type=<?= $type ?>" class="d-block text-center text-decoration-none p-4 rounded-3 border h-100" style="transition:all 0.2s;" onmouseover="this.style.background='<?= $color ?>20';this.style.borderColor='<?= $color ?>'" onmouseout="this.style.background='';this.style.borderColor=''">
          <div class="mb-2" style="font-size:2rem;color:<?= $color ?>"><i class="bi bi-<?= $icon ?>-fill"></i></div>
          <div class="fw-semibold small"><?= $label ?></div>
          <div class="text-muted" style="font-size:0.75rem;"><?= $cnt ?> listings</div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<?php if (!isLoggedIn()): ?>
<section style="background:var(--bg-light);padding:5rem 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <h2 class="section-title mb-3">Ready to Find Your Perfect Home?</h2>
        <p class="text-muted mb-4 fs-5">Create a free account to save favorites, send inquiries, and get notified about new listings.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
          <a href="register.php" class="btn btn-accent btn-lg px-5">Get Started Free</a>
          <a href="properties.php" class="btn btn-outline-primary btn-lg px-5">Browse Properties</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
