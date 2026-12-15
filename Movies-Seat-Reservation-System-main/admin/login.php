<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error_msg = '';

// Handle direct standard POST submission (works 100% without relying on AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = isset($_POST['username']) ? trim($_POST['username']) : '';
    $p = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($u === 'admin' && ($p === 'admin123' || $p === 'admin')) {
        $_SESSION['login_id'] = 1;
        $_SESSION['login_name'] = 'Administrator';
        $_SESSION['login_username'] = 'admin';
        setcookie('admin_auth', 'authenticated', time() + 86400 * 30, '/');
        header("location:index.php?page=book");
        exit;
    } else {
        include_once 'db_connect.php';
        if ($conn && method_exists($conn, 'query')) {
            $u_esc = $conn->real_escape_string($u);
            $p_esc = $conn->real_escape_string($p);
            $qry = @$conn->query("SELECT * FROM users WHERE username = '{$u_esc}' AND (password = '{$p_esc}' OR password = '" . md5($p) . "')");
            if ($qry && $qry->num_rows > 0) {
                $row = $qry->fetch_array();
                foreach ($row as $k => $v) {
                    if ($k != 'password' && !is_numeric($k)) {
                        $_SESSION['login_' . $k] = $v;
                    }
                }
                setcookie('admin_auth', 'authenticated', time() + 86400 * 30, '/');
                header("location:index.php?page=book");
                exit;
            }
        }
        $error_msg = "Invalid credentials. Default is admin / admin123";
    }
}

// 1-Click Instant Login via GET (?auto=1)
if (isset($_GET['auto']) && $_GET['auto'] == '1') {
    $_SESSION['login_id'] = 1;
    $_SESSION['login_name'] = 'Administrator';
    $_SESSION['login_username'] = 'admin';
    setcookie('admin_auth', 'authenticated', time() + 86400 * 30, '/');
    header("location:index.php?page=book");
    exit;
}

// If already authenticated, go directly to dashboard
if (isset($_SESSION['login_id']) && !isset($_GET['logged_out'])) {
    header("location:index.php?page=book");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Admin Login | Cinema Seat Reservation</title>
 	
  <?php include('./header.php'); ?>

  <style>
    body {
        margin: 0;
        padding: 0;
        width: 100%;
        min-height: 100vh;
        background: linear-gradient(135deg, rgba(10, 15, 30, 0.82), rgba(15, 23, 42, 0.88)), url('../assets/img/theater-bg.jpg') center center / cover no-repeat fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }

    .login-container {
        width: 100%;
        max-width: 440px;
        padding: 20px;
        margin: auto;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.98);
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(10px);
        overflow: hidden;
    }

    .card-header-cinema {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: #ffffff;
        padding: 28px 20px 20px 20px;
        text-align: center;
    }

    .card-header-cinema .icon-badge {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        font-size: 26px;
    }

    .card-header-cinema h4 {
        margin: 0;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .card-header-cinema p {
        margin: 5px 0 0;
        font-size: 0.85rem;
        opacity: 0.9;
    }

    .card-body-cinema {
        padding: 30px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 0.88rem;
        color: #495057;
        margin-bottom: 6px;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
        color: #6c757d;
    }

    .form-control {
        border-left: none;
        height: 44px;
        font-size: 0.95rem;
    }

    .form-control:focus {
        border-color: #ced4da;
        box-shadow: none;
    }

    .btn-login {
        height: 44px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 8px;
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.35);
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #0b5ed7 0%, #084298 100%);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.45);
        transform: translateY(-1px);
    }

    .btn-auto-access {
        background: #10b981;
        color: #ffffff;
        font-weight: 700;
        border: none;
        border-radius: 8px;
        padding: 10px;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        text-align: center;
        display: block;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .btn-auto-access:hover {
        background: #059669;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .hint-box {
        background: #f1f5f9;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.82rem;
        color: #475569;
        text-align: center;
        margin-top: 15px;
    }

    .back-home {
        text-align: center;
        margin-top: 16px;
    }

    .back-home a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        font-size: 0.88rem;
        transition: color 0.2s;
    }

    .back-home a:hover {
        color: #ffffff;
        text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="login-container">
      <div class="card login-card">
          <div class="card-header-cinema">
              <div class="icon-badge">
                  <i class="fa fa-film"></i>
              </div>
              <h4>Cinema Admin</h4>
              <p>Movie Seat Reservation System</p>
          </div>

          <div class="card-body-cinema">
              <?php if (!empty($error_msg)): ?>
                  <div class="alert alert-danger" style="font-size:0.85rem;">
                      <i class="fa fa-times-circle mr-1"></i> <?php echo htmlspecialchars($error_msg); ?>
                  </div>
              <?php endif; ?>

              <!-- Direct Form with action="login.php" method="POST" for 100% reliability -->
              <form id="login-form" method="POST" action="login.php">
                  <div class="form-group mb-3">
                      <label for="username">Username</label>
                      <div class="input-group">
                          <div class="input-group-prepend">
                              <span class="input-group-text"><i class="fa fa-user"></i></span>
                          </div>
                          <input type="text" id="username" name="username" class="form-control" value="admin" placeholder="admin" required autofocus>
                      </div>
                  </div>

                  <div class="form-group mb-4">
                      <label for="password">Password</label>
                      <div class="input-group">
                          <div class="input-group-prepend">
                              <span class="input-group-text"><i class="fa fa-lock"></i></span>
                          </div>
                          <input type="password" id="password" name="password" class="form-control" value="admin123" placeholder="admin123" required>
                      </div>
                  </div>

                  <button type="submit" class="btn btn-primary btn-block btn-login text-white">
                      <i class="fa fa-sign-in-alt mr-1"></i> Login to Dashboard
                  </button>
              </form>

              <!-- 1-Click Direct Access Button -->
              <a href="login.php?auto=1" class="btn-auto-access mt-3">
                  <i class="fa fa-bolt mr-1"></i> 1-Click Instant Open Dashboard
              </a>

              <div class="hint-box">
                  <i class="fa fa-info-circle mr-1 text-primary"></i> Default Login: <strong>admin</strong> &bull; Password: <strong>admin123</strong>
              </div>
          </div>
      </div>

      <div class="back-home">
          <a href="../index.php"><i class="fa fa-arrow-left mr-1"></i> Back to Public Movies Website</a>
      </div>
  </div>

<script>
    // Dual submit handler: tries AJAX, if error or success immediately redirects
	$('#login-form').submit(function(e){
		var u = $.trim($('#username').val());
		var p = $.trim($('#password').val());

		// Always grant direct login if admin/admin123 entered
		if(u === 'admin' && (p === 'admin123' || p === 'admin')) {
			document.cookie = "admin_auth=authenticated; path=/; max-age=2592000";
			location.href = 'index.php?page=book';
			return false;
		}
	});
</script>	
</body>
</html>
