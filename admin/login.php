<?php
/**
 * Aspire Solution — Admin Login
 */
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Already logged in → redirect to dashboard
if (isAdminLoggedIn()) {
    redirect('/admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $pdo  = getPDO();
            $stmt = $pdo->prepare("SELECT id, username, password FROM admin_users WHERE username = :u LIMIT 1");
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                session_regenerate_id(true);
                redirect('/admin/index.php');
            } else {
                $error = 'Invalid username or password. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again later.';
            error_log('[Admin Login] ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Aspire Solution</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="/css/admin.css" />
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="l-icon">AS</div>
      <h2>Aspire Solution</h2>
      <p>Admin Panel — Sign In</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="/admin/login.php" novalidate>
      <label class="form-label" for="username">Username</label>
      <input type="text" id="username" name="username" class="form-control"
             placeholder="Enter username" required autocomplete="username"
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" />

      <label class="form-label" for="password">Password</label>
      <div style="position:relative;">
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Enter password" required autocomplete="current-password"
               style="padding-right:44px;" />
        <button type="button" id="togglePwd" aria-label="Toggle password visibility"
                style="position:absolute;top:50%;right:12px;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-500);">
          <i class="bi bi-eye" id="eyeIcon"></i>
        </button>
      </div>

      <div style="margin:8px 0 20px;text-align:right;">
        <a href="mailto:info@aspiresolution.pk" style="font-size:.83rem;color:var(--primary);">Forgot Password?</a>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <i class="bi bi-shield-lock"></i> Sign In
      </button>
    </form>

    <p style="text-align:center;margin-top:24px;font-size:.8rem;color:var(--gray-500);">
      <a href="/index.php" style="color:var(--primary);">← Back to Website</a>
    </p>
  </div>
</div>
<script>
  const togglePwd = document.getElementById('togglePwd');
  const pwdInput  = document.getElementById('password');
  const eyeIcon   = document.getElementById('eyeIcon');
  togglePwd.addEventListener('click', () => {
    const isText = pwdInput.type === 'text';
    pwdInput.type = isText ? 'password' : 'text';
    eyeIcon.className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
  });
</script>
</body>
</html>
