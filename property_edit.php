<?php
$pageTitle = 'Edit Property';
require_once 'header.php';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$p = $db->query("SELECT * FROM properties WHERE id=$id")->fetch_assoc();
if (!$p) { flash('Property not found.', 'danger'); redirect('properties.php'); }
if (!isAdmin() && $p['user_id'] != $_SESSION['user_id']) {
    flash('You can only edit your own properties.', 'danger');
    redirect('properties.php');
}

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
    $imageName   = $p['image'];

    if (!$title || !$price || !$city || !$type || !$listing) {
        $error = 'Please fill in all required fields.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) { $error = 'Invalid image type.'; }
            elseif ($_FILES['image']['size'] > 5*1024*1024) { $error = 'Image too large (max 5MB).'; }
            else {
                $newName = uniqid('prop_') . '.' . $ext;
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $newName)) {
                    if ($imageName && file_exists(UPLOAD_DIR . $imageName)) @unlink(UPLOAD_DIR . $imageName);
                    $imageName = $newName;
                }
            }
        }

        if (!$error) {
            $stmt = $db->prepare("UPDATE properties SET title=?,description=?,price=?,location=?,city=?,bedrooms=?,bathrooms=?,area_sqft=?,property_type=?,listing_type=?,status=?,image=?,featured=? WHERE id=?");
            $stmt->bind_param('ssdssiiidsssi i', $title, $description, $price, $location, $city, $bedrooms, $bathrooms, $area, $type, $listing, $status, $imageName, $featured, $id);
            // Use individual bind to avoid type string errors
            $stmt->bind_param('ssdssiidssssii',
                $title, $description, $price, $location, $city,
                $bedrooms, $bathrooms, $area,
                $type, $listing, $status, $imageName, $featured, $id
            );
            if ($stmt->execute()) {
                flash('Property updated successfully!', 'success');
                redirect('properties.php');
            } else {
                $error = 'Update failed: ' . $stmt->error;
            }
        }
    }
    // Merge post data for repopulation
    $p = array_merge($p, [
        'title'=>$_POST['title'],'description'=>$_POST['description'],
        'price'=>$_POST['price'],'location'=>$_POST['location'],'city'=>$_POST['city'],
        'bedrooms'=>$_POST['bedrooms'],'bathrooms'=>$_POST['bathrooms'],
        'area_sqft'=>$_POST['area_sqft'],'property_type'=>$_POST['property_type'],
        'listing_type'=>$_POST['listing_type'],'status'=>$_POST['status']
    ]);
}
?>

<div class="admin-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="bi bi-pencil me-2"></i>Edit Property #<?= $id ?> — <?= sanitize($p['title']) ?></span>
    <a href="properties.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
  </div>
  <div class="p-4">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-4">
        <div class="col-12">
          <label class="form-label">Property Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control" required value="<?= sanitize($p['title']) ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="5"><?= sanitize($p['description']) ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Price (₱) <span class="text-danger">*</span></label>
          <input type="number" name="price" class="form-control" step="0.01" required value="<?= $p['price'] ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Area (sq ft)</label>
          <input type="number" name="area_sqft" class="form-control" step="0.01" value="<?= $p['area_sqft'] ?>">
        </div>
        <div class="col-md-8">
          <label class="form-label">Full Address / Location</label>
          <input type="text" name="location" class="form-control" value="<?= sanitize($p['location']) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">City <span class="text-danger">*</span></label>
          <input type="text" name="city" class="form-control" required value="<?= sanitize($p['city']) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">Bedrooms</label>
          <select name="bedrooms" class="form-select">
            <?php for ($i=0;$i<=10;$i++): ?><option value="<?= $i ?>" <?= $p['bedrooms']==$i?'selected':'' ?>><?= $i ?></option><?php endfor; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Bathrooms</label>
          <select name="bathrooms" class="form-select">
            <?php for ($i=0;$i<=10;$i++): ?><option value="<?= $i ?>" <?= $p['bathrooms']==$i?'selected':'' ?>><?= $i ?></option><?php endfor; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Property Type <span class="text-danger">*</span></label>
          <select name="property_type" class="form-select" required>
            <?php foreach (['house','apartment','condo','villa','land','commercial'] as $t): ?>
            <option value="<?= $t ?>" <?= $p['property_type']===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Listing Type <span class="text-danger">*</span></label>
          <select name="listing_type" class="form-select" required>
            <option value="sale" <?= $p['listing_type']==='sale'?'selected':'' ?>>For Sale</option>
            <option value="rent" <?= $p['listing_type']==='rent'?'selected':'' ?>>For Rent</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['available','pending','sold','rented'] as $s): ?>
            <option value="<?= $s ?>" <?= $p['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label">Change Image</label>
          <?php if ($p['image']): ?>
          <div class="mb-2">
            <img src="<?= getPropertyImage($p['image']) ?>" style="height:80px;border-radius:8px;border:1px solid var(--border);" alt="Current">
            <small class="text-muted d-block mt-1">Current image — upload new to replace</small>
          </div>
          <?php endif; ?>
          <input type="file" name="image" id="property_image" class="form-control" accept="image/*">
          <img id="image_preview" src="" style="display:none;max-height:80px;margin-top:8px;border-radius:8px;">
        </div>
        <div class="col-12">
          <div class="form-check">
            <input type="checkbox" name="featured" id="featured" class="form-check-input" <?= $p['featured']?'checked':'' ?>>
            <label for="featured" class="form-check-label fw-semibold"><i class="bi bi-star-fill text-warning me-1"></i>Mark as Featured</label>
          </div>
        </div>
        <div class="col-12 d-flex gap-3">
          <button type="submit" class="btn btn-primary-custom px-5"><i class="bi bi-check-circle me-2"></i>Update Property</button>
          <a href="properties.php" class="btn btn-outline-secondary px-4">Cancel</a>
          <a href="property_delete.php?id=<?= $id ?>" class="btn btn-outline-danger ms-auto btn-delete-confirm"><i class="bi bi-trash me-1"></i>Delete</a>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once 'footer.php'; ?>
