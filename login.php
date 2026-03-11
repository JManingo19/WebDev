<?php
$pageTitle = 'Login';
require_once 'includes/config.php';

if (isLoggedIn()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];
            flash('Welcome back, ' . $user['full_name'] . '!', 'success');
            redirect(isAgent() ? 'admin/dashboard.php' : 'index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

require_once 'includes/header.php';
?>

<div style="min-height:85vh;background:var(--bg-light);display:flex;align-items:center;padding:3rem 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
          <a href="index.php" class="text-decoration-none">
            <h3 style="font-family:'Playfair Display',serif;color:var(--primary);"><i class="bi bi-buildings-fill text-warning me-2"></i><?= SITE_NAME ?></h3>
          </a>
          <p class="text-muted">Sign in to your account</p>
        </div>
        <div class="form-card">
          <?php if ($error): ?><div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?= $error ?></div><?php endif; ?>
          <form method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                <input type="email" name="email" class="form-control" placeholder="you@email.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Your password" required>
              </div>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3">
              <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
            <p class="text-center text-muted small mb-0">
              Don't have an account? <a href="register.php" class="text-primary fw-semibold">Register here</a>
            </p>
          </form>
        </div>

        <!-- Demo credentials -->
        <div class="mt-3 p-3 bg-white border rounded-3 small">
          <div class="fw-semibold mb-2 text-muted">Demo Credentials:</div>
          <div><strong>Admin:</strong> admin@realestate.com</div>
          <div><strong>Agent:</strong> agent@realestate.com</div>
          <div><strong>Password:</strong> password</div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
