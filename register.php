<?php
$pageTitle = 'Register';
require_once 'includes/config.php';

if (isLoggedIn()) redirect('index.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['full_name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $db = getDB();
        $check = $db->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $db->prepare("INSERT INTO users (full_name, email, password, phone) VALUES (?,?,?,?)");
            $ins->bind_param('ssss', $name, $email, $hash, $phone);
            if ($ins->execute()) {
                flash('Account created! Please log in.', 'success');
                redirect('login.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div style="min-height:85vh;background:var(--bg-light);display:flex;align-items:center;padding:3rem 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="text-center mb-4">
          <a href="index.php" class="text-decoration-none">
            <h3 style="font-family:'Playfair Display',serif;color:var(--primary);"><i class="bi bi-buildings-fill text-warning me-2"></i><?= SITE_NAME ?></h3>
          </a>
          <p class="text-muted">Create your free account</p>
        </div>
        <div class="form-card">
          <?php if ($error): ?><div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?= $error ?></div><?php endif; ?>
          <form method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="full_name" class="form-control" placeholder="Juan dela Cruz" required value="<?= sanitize($_POST['full_name'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Email Address <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" placeholder="juan@email.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Phone Number</label>
              <input type="text" name="phone" class="form-control" placeholder="09XX-XXX-XXXX" value="<?= sanitize($_POST['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Password <span class="text-danger">*</span></label>
              <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
              <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3">
              <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
            <p class="text-center text-muted small mb-0">
              Already have an account? <a href="login.php" class="text-primary fw-semibold">Login here</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
