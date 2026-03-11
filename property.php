<?php
require_once 'includes/config.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT p.*, u.full_name as agent_name, u.phone as agent_phone, u.email as agent_email FROM properties p JOIN users u ON p.user_id = u.id WHERE p.id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) { redirect('properties.php'); }
$pageTitle = $p['title'];

// Handle inquiry form
$inquiryMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_inquiry'])) {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $ins = $db->prepare("INSERT INTO inquiries (property_id, sender_name, sender_email, sender_phone, message) VALUES (?,?,?,?,?)");
        $ins->bind_param('issss', $id, $name, $email, $phone, $message);
        if ($ins->execute()) {
            flash('Your inquiry has been sent! The agent will contact you soon.', 'success');
            redirect("property.php?id=$id");
        }
    } else {
        $inquiryMsg = 'Please fill in all required fields.';
    }
}

// Similar properties
$similar = $db->query("SELECT * FROM properties WHERE property_type='{$p['property_type']}' AND id!={$p['id']} AND status='available' LIMIT 3")->fetch_all(MYSQLI_ASSOC);

require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="properties.php">Properties</a></li>
        <li class="breadcrumb-item active"><?= sanitize($p['title']) ?></li>
      </ol>
    </nav>
    <h1><?= sanitize($p['title']) ?></h1>
    <p class="mb-0 text-white-50"><i class="bi bi-geo-alt me-1"></i><?= sanitize($p['location']) ?>, <?= sanitize($p['city']) ?></p>
  </div>
</div>

<div class="container pb-5">
  <div class="row g-4">

    <!-- LEFT: Property Details -->
    <div class="col-lg-8">
      <!-- Image -->
      <img src="<?= getPropertyImage($p['image']) ?>" alt="<?= sanitize($p['title']) ?>" class="property-detail-img mb-4">

      <!-- Badges & Price -->
      <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
        <span class="detail-badge" style="background:var(--primary);color:#fff;"><?= ucfirst($p['property_type']) ?></span>
        <span class="detail-badge badge-<?= $p['listing_type'] ?>"><?= $p['listing_type']==='sale'?'For Sale':'For Rent' ?></span>
        <?php
        $statusColors = ['available'=>'success','sold'=>'danger','rented'=>'warning','pending'=>'secondary'];
        $sc = $statusColors[$p['status']] ?? 'secondary';
        ?>
        <span class="badge bg-<?= $sc ?> px-3 py-2 fs-7"><?= ucfirst($p['status']) ?></span>
        <span class="ms-auto" style="font-size:1.8rem;font-weight:700;color:var(--primary);font-family:'Playfair Display',serif;">
          <?= formatPrice($p['price']) ?><?= $p['listing_type']==='rent' ? '<small class="text-muted fw-normal fs-6">/month</small>' : '' ?>
        </span>
      </div>

      <!-- Specs -->
      <div class="row g-3 mb-4">
        <?php if ($p['bedrooms'] > 0): ?>
        <div class="col-6 col-md-3">
          <div class="spec-item flex-column text-center">
            <i class="bi bi-door-open"></i>
            <div class="spec-value"><?= $p['bedrooms'] ?></div>
            <div class="spec-label">Bedrooms</div>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($p['bathrooms'] > 0): ?>
        <div class="col-6 col-md-3">
          <div class="spec-item flex-column text-center">
            <i class="bi bi-droplet-half"></i>
            <div class="spec-value"><?= $p['bathrooms'] ?></div>
            <div class="spec-label">Bathrooms</div>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($p['area_sqft'] > 0): ?>
        <div class="col-6 col-md-3">
          <div class="spec-item flex-column text-center">
            <i class="bi bi-aspect-ratio"></i>
            <div class="spec-value"><?= number_format($p['area_sqft'],0) ?></div>
            <div class="spec-label">Sq. Feet</div>
          </div>
        </div>
        <?php endif; ?>
        <div class="col-6 col-md-3">
          <div class="spec-item flex-column text-center">
            <i class="bi bi-calendar3"></i>
            <div class="spec-value" style="font-size:0.85rem;"><?= date('M Y', strtotime($p['created_at'])) ?></div>
            <div class="spec-label">Listed</div>
          </div>
        </div>
      </div>

      <!-- Description -->
      <div class="admin-card p-4 mb-4">
        <h5 class="fw-bold mb-3">Property Description</h5>
        <p class="text-muted lh-lg"><?= nl2br(sanitize($p['description'])) ?></p>
      </div>

      <!-- Map placeholder -->
      <div class="admin-card p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2"></i>Location</h5>
        <p class="text-muted mb-3"><i class="bi bi-pin-map me-1"></i><?= sanitize($p['location']) ?>, <?= sanitize($p['city']) ?></p>
        <div style="background:var(--bg-light);border-radius:10px;height:200px;display:flex;align-items:center;justify-content:center;border:2px dashed var(--border);">
          <div class="text-center text-muted">
            <i class="bi bi-map" style="font-size:2.5rem;opacity:0.4;"></i>
            <p class="mt-2 small">Map integration available with Google Maps API key</p>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Agent + Inquiry -->
    <div class="col-lg-4">
      <!-- Agent Card -->
      <div class="admin-card p-4 mb-4">
        <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:0.75rem;letter-spacing:0.1em;">Listed By</h6>
        <div class="d-flex align-items-center gap-3 mb-3">
          <div style="width:52px;height:52px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.3rem;font-weight:700;flex-shrink:0;">
            <?= strtoupper(substr($p['agent_name'], 0, 1)) ?>
          </div>
          <div>
            <div class="fw-bold"><?= sanitize($p['agent_name']) ?></div>
            <div class="text-muted small">Property Agent</div>
          </div>
        </div>
        <?php if ($p['agent_phone']): ?>
        <a href="tel:<?= $p['agent_phone'] ?>" class="btn btn-outline-primary w-100 mb-2 btn-sm">
          <i class="bi bi-telephone me-2"></i><?= sanitize($p['agent_phone']) ?>
        </a>
        <?php endif; ?>
        <a href="mailto:<?= sanitize($p['agent_email']) ?>" class="btn btn-outline-secondary w-100 btn-sm">
          <i class="bi bi-envelope me-2"></i>Email Agent
        </a>
      </div>

      <!-- Inquiry Form -->
      <div class="admin-card p-4">
        <h5 class="fw-bold mb-4">Send an Inquiry</h5>
        <?php if ($inquiryMsg): ?><div class="alert alert-danger small"><?= $inquiryMsg ?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Your Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required value="<?= isLoggedIn() ? sanitize($_SESSION['full_name']) : '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required value="<?= isLoggedIn() ? sanitize($_SESSION['email']) : '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" placeholder="Optional">
          </div>
          <div class="mb-3">
            <label class="form-label">Message <span class="text-danger">*</span></label>
            <textarea name="message" class="form-control" rows="4" required>I am interested in this property. Please contact me with more details.</textarea>
          </div>
          <button type="submit" name="send_inquiry" class="btn btn-primary-custom w-100 py-2">
            <i class="bi bi-send me-2"></i>Send Inquiry
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Similar Properties -->
  <?php if (!empty($similar)): ?>
  <div class="mt-5">
    <h3 class="section-title mb-4">Similar Properties</h3>
    <div class="row g-4">
      <?php foreach ($similar as $sp): ?>
      <div class="col-md-4">
        <div class="property-card">
          <div class="card-img-wrap">
            <img src="<?= getPropertyImage($sp['image']) ?>" alt="<?= sanitize($sp['title']) ?>">
            <span class="badge-type"><?= ucfirst($sp['property_type']) ?></span>
            <span class="badge-listing badge-<?= $sp['listing_type'] ?>"><?= $sp['listing_type']==='sale'?'For Sale':'For Rent' ?></span>
          </div>
          <div class="card-body">
            <div class="price"><?= formatPrice($sp['price']) ?></div>
            <p class="location"><i class="bi bi-geo-alt me-1"></i><?= sanitize($sp['city']) ?></p>
            <h6 class="property-title"><?= sanitize($sp['title']) ?></h6>
            <a href="property.php?id=<?= $sp['id'] ?>" class="btn btn-primary-custom w-100 mt-2 py-2">View Details</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
