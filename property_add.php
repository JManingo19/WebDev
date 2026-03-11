<?php
$pageTitle = 'Add Property';
require_once 'header.php';
$db = getDB();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $location    = sanitize($_POST['location'] ?? '');
    $city        = sanitize($_POST['city'] ?? '');
    $bedrooms    = (int)($_POST['bedrooms'] ?? 0);
    $bathrooms   = (int)($_POST['bathrooms'] ?? 0);
    $area        = (float)($_POST['area_sqft'] ?? 0);
    $type        = sanitize($_POST['property_type'] ?? '');
    $listing     = sanitize($_POST['listing_type'] ?? '');
    $status      = sanitize($_POST['status'] ?? 'available');
    $featured    = isset($_POST['featured']) ? 1 : 0;
    $uid         = $_SESSION['user_id'];

    if (!$title || !$price || !$city || !$type || !$listing) {
        $error = 'Please fill in all required fields.';
    } else {
        // Handle image upload
        $imageName = null;
        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) {
                $error = 'Invalid image type. Allowed: jpg, png, gif, webp.';
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $error = 'Image too large. Max 5MB.';
            } else {
                $imageName = uniqid('prop_') . '.' . $ext;
                $uploadPath = UPLOAD_DIR . $imageName;
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $error = 'Image upload failed. Check uploads/ folder permissions.';
                    $imageName = null;
                }
            }
        }

        if (!$error) {
            $stmt = $db->prepare("INSERT INTO properties (user_id,title,description,price,location,city,bedrooms,bathrooms,area_sqft,property_type,listing_type,status,image,featured) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param('issdssiiidsssi', $uid,$title,$description,$price,$location,$city,$bedrooms,$bathrooms,$area,$type,$listing,$status,$imageName,$featured);
            if ($stmt->execute()) {
                flash('Property added successfully!', 'success');
                redirect('properties.php');
            } else {
                $error = 'Database error: ' . $db->error;
            }
        }
    }
}
?>

<div class="admin-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="bi bi-plus-circle me-2"></i>Add New Property</span>
    <a href="properties.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
  </div>
  <div class="p-4">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-4">
        <div class="col-12">
          <label class="form-label">Property Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control" required placeholder="e.g. Modern 3-Bedroom House in Quezon City" value="<?= sanitize($_POST['title'] ?? '') ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Description <span class="text-danger">*</span></label>
          <textarea name="description" class="form-control" rows="5" placeholder="Describe the property in detail..."><?= sanitize($_POST['description'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Price (₱) <span class="text-danger">*</span></label>
          <input type="number" name="price" class="form-control" step="0.01" required placeholder="0.00" value="<?= $_POST['price'] ?? '' ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Area (sq ft)</label>
          <input type="number" name="area_sqft" class="form-control" step="0.01" placeholder="0" value="<?= $_POST['area_sqft'] ?? '' ?>">
        </div>
        <div class="col-md-8">
          <label class="form-label">Full Address / Location</label>
          <input type="text" name="location" class="form-control" placeholder="Street, Barangay, Area..." value="<?= sanitize($_POST['location'] ?? '') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">City <span class="text-danger">*</span></label>
          <input type="text" name="city" class="form-control" required placeholder="e.g. Makati" value="<?= sanitize($_POST['city'] ?? '') ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">Bedrooms</label>
          <select name="bedrooms" class="form-select">
            <?php for ($i=0;$i<=10;$i++): ?><option value="<?= $i ?>" <?= (($_POST['bedrooms'] ?? 0) == $i)?'selected':'' ?>><?= $i ?></option><?php endfor; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Bathrooms</label>
          <select name="bathrooms" class="form-select">
            <?php for ($i=0;$i<=10;$i++): ?><option value="<?= $i ?>" <?= (($_POST['bathrooms'] ?? 0) == $i)?'selected':'' ?>><?= $i ?></option><?php endfor; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Property Type <span class="text-danger">*</span></label>
          <select name="property_type" class="form-select" required>
            <option value="">Select...</option>
            <?php foreach (['house','apartment','condo','villa','land','commercial'] as $t): ?>
            <option value="<?= $t ?>" <?= (($_POST['property_type'] ?? '') === $t)?'selected':'' ?>><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Listing Type <span class="text-danger">*</span></label>
          <select name="listing_type" class="form-select" required>
            <option value="">Select...</option>
            <option value="sale" <?= (($_POST['listing_type'] ?? '') === 'sale')?'selected':'' ?>>For Sale</option>
            <option value="rent" <?= (($_POST['listing_type'] ?? '') === 'rent')?'selected':'' ?>>For Rent</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="available">Available</option>
            <option value="pending">Pending</option>
            <option value="sold">Sold</option>
            <option value="rented">Rented</option>
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label">Property Image</label>
          <input type="file" name="image" id="property_image" class="form-control" accept="image/*">
          <small class="text-muted">Max 5MB. Accepted: JPG, PNG, GIF, WebP</small>
          <div class="mt-2">
            <img id="image_preview" src="" style="display:none;max-width:200px;border-radius:8px;border:1px solid var(--border);">
          </div>
        </div>
        <div class="col-12">
          <div class="form-check">
            <input type="checkbox" name="featured" id="featured" class="form-check-input" <?= isset($_POST['featured'])?'checked':'' ?>>
            <label for="featured" class="form-check-label fw-semibold"><i class="bi bi-star-fill text-warning me-1"></i>Mark as Featured (shows on homepage)</label>
          </div>
        </div>
        <div class="col-12 d-flex gap-3">
          <button type="submit" class="btn btn-primary-custom px-5"><i class="bi bi-check-circle me-2"></i>Save Property</button>
          <a href="properties.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once 'footer.php'; ?>
