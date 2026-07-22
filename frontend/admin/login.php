<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
</head>
<body class="auth-body" style="background: var(--cream);">
  <div class="auth-shell" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <section class="auth-card" style="max-width: 480px; width: 100%;">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Admin login</h2>
          <span class="badge badge-neutral">Restricted</span>
        </div>
        <div class="auth-meta">Only authorized admins may access the console.</div>
        <form id="adminLoginForm">
          <div class="form-group">
            <label>Email address</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
              <input type="email" class="form-control" id="adminEmail" required />
            </div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-lock"></i></span>
              <input type="password" class="form-control" id="adminPassword" required />
            </div>
          </div>
          <button class="btn btn-primary" type="submit" style="width: 100%;">Login</button>
        </form>
      </div>
    </section>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      var form = document.getElementById('adminLoginForm');
      var email = document.getElementById('adminEmail');
      var pass = document.getElementById('adminPassword');

      if (!form) return;

      form.addEventListener('submit', function (event) {
        event.preventDefault();
        fetch('../../backend/api/admin_login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: email.value.trim(), password: pass.value })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data.success) {
            window.ghrAlert('Login failed', data.message || 'Invalid credentials', 'error');
            return;
          }
          window.ghrAlert('Login successful', 'Redirecting to admin dashboard.', 'success');
          setTimeout(function () {
            window.location.href = 'index.php';
          }, 800);
        })
        .catch(function () {
          window.ghrAlert('Login error', 'Please try again.', 'error');
        });
      });
    })();
  </script>
</body>
</html>

