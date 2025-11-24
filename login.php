<?php
session_start();
include 'koneksi.php';
$error = '';

// Create default user if not exists
// Create default user if not exists
try {
    $check_user = $conn->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
    if ($check_user) {
        $user_exists = $check_user->fetch_assoc()['count'];
        
        if ($user_exists == 0) {
            $default_password = password_hash('admin123', PASSWORD_DEFAULT);
            $insert_result = $conn->query("INSERT INTO users (username, password) VALUES ('admin', '$default_password')");
            
            if (!$insert_result) {
                error_log("Gagal membuat user default: " . $conn->error);
            }
        }
    }
} catch (Exception $e) {
    error_log("Error checking user: " . $e->getMessage());
}// Create default user if not exists
try {
    $check_user = $conn->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
    if ($check_user) {
        $user_exists = $check_user->fetch_assoc()['count'];
        
        if ($user_exists == 0) {
            $default_password = password_hash('admin123', PASSWORD_DEFAULT);
            $insert_result = $conn->query("INSERT INTO users (username, password) VALUES ('admin', '$default_password')");
            
            if (!$insert_result) {
                error_log("Gagal membuat user default: " . $conn->error);
            }
        }
    }
} catch (Exception $e) {
    error_log("Error checking user: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Prepared statement untuk keamanan
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['login_time'] = time();
                header("Location: index.php");
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        } else {
            $error = "Username atau password salah!";
        }
        $stmt->close();
    } else {
        $error = "Username dan password wajib diisi!";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - Simbadag</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .error-message {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #dc2626;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }
    .demo-info {
      background: rgba(255, 255, 255, 0.2);
      padding: 12px;
      border-radius: 8px;
      margin-top: 20px;
      font-size: 12px;
    }
  </style>
</head>
<body class="gradient-bg">
  <div class="page">
    <div class="container">
      <!-- Left: logo & branding -->
      <section class="logo-section" aria-label="Branding">
        <svg class="logo-icon" width="120" height="120" viewBox="0 0 120 120" aria-hidden="true">
          <path d="M20 60 L60 20 L100 60 L100 100 L20 100 Z"
                fill="currentColor" stroke="rgba(255,255,255,0.18)" stroke-width="2" />
          <g fill="white">
            <rect x="45" y="40" width="4" height="40" />
            <polygon points="52,40 52,44 65,44 52,58 52,62 58,62 70,48 70,44 58,44 58,40" />
            <polygon points="58,62 52,62 52,66 65,66 52,80 58,80 75,66 75,62" />
          </g>
        </svg>

        <h1 class="brand-title">simbadag</h1>
        <p class="brand-sub">PT. RIZKY JAYA BADAI</p>
      </section>

      <!-- Right: login form -->
      <section class="form-section" aria-label="Login form">
        <div class="login-card" role="region" aria-labelledby="login-heading">
          <h2 id="login-heading" class="form-title">Masuk ke Akun</h2>

          <form class="form-space" method="POST" action="login.php">
            <?php if (!empty($error)) : ?>
              <div class="error-message">
                <?= htmlspecialchars($error) ?>
              </div>
            <?php endif; ?>

            <div class="form-group">
              <label for="username">Username</label>
              <div class="input-wrapper">
                <input id="username" name="username" class="input-field" type="text" placeholder="Masukkan username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required />
                <div class="icon-right" aria-hidden="true">
                  <svg class="icon" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                  </svg>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="password">Password</label>
              <div class="input-wrapper">
                <input id="password" name="password" class="input-field" type="password" placeholder="Masukkan password" required />
                <button type="button" class="icon-right button-icon" onclick="togglePassword()" aria-label="Tampilkan/Sembunyikan password">
                  <svg id="eye-icon" class="icon" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                  </svg>
                </button>
              </div>
            </div>

            <div class="button-row">
              <button type="submit" id="login-button" class="login-btn">
                <svg class="btn-icon" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-2 0V4H5v12h10v-2a1 1 0 112 0v3a1 1 0 01-1 1H4a1 1 0 01-1-1V3z" clip-rule="evenodd"/>
                  <path fill-rule="evenodd" d="M6 10a1 1 0 011-1h6l-2-2a1 1 0 112-2l4 4a1 1 0 010 2l-4 4a1 1 0 11-2-2l2-2H7a1 1 0 01-1-1z" clip-rule="evenodd"/>
                </svg>
                <span id="login-text">LOG IN</span>
              </button>
            </div>
          </form>

          <div class="demo-info">
            <p><strong>Default Login:</strong></p>
            <p>Username: <strong>admin</strong></p>
            <p>Password: <strong>admin123</strong></p>
          </div>
        </div>
      </section>
    </div>
  </div>

  <script>
    function togglePassword() {
      const pwd = document.getElementById('password');
      const eye = document.getElementById('eye-icon');
      if (!pwd) return;
      if (pwd.type === 'password') {
        pwd.type = 'text';
        eye.innerHTML = '<path d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z"/><path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z"/>';
      } else {
        pwd.type = 'password';
        eye.innerHTML = '<path d="M10 12a2 2 0 100-4 2 2 0 000 4z" /><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>';
      }
    }

    // Prevent form resubmission
    if (window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  </script>
</body>
</html>