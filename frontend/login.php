<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/gharride-core.css" />
  <link rel="stylesheet" href="assets/css/gharride-dashboard.css" />
  <style>
    .auth-body {
      background: var(--cream);
      min-height: 100vh;
    }

    .auth-shell {
      min-height: 100vh;
      display: flex;
      align-items: stretch;
      gap: 0;
    }

    .auth-visual {
      flex: 1.05;
      padding: 64px 7vw;
      background:
        linear-gradient(120deg, rgba(26, 26, 46, 0.92), rgba(26, 26, 46, 0.5)),
        url("https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=1600");
      background-size: cover;
      background-position: center;
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .auth-brand {
      font-family: var(--ff-head);
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: -0.5px;
    }

    .auth-brand span {
      color: var(--gold);
    }

    .auth-visual h1 {
      font-family: var(--ff-head);
      font-size: clamp(2.4rem, 3.4vw, 3.2rem);
      margin: 40px 0 12px;
      line-height: 1.1;
    }

    .auth-visual p {
      max-width: 420px;
      color: rgba(255, 255, 255, 0.7);
    }

    .trust-list {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 20px;
    }

    .trust-pill {
      padding: 6px 12px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      font-size: 0.8rem;
      letter-spacing: 0.03em;
    }

    .auth-card {
      flex: 0.85;
      padding: 64px 6vw;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: rgba(250, 248, 243, 0.9);
      backdrop-filter: blur(8px);
    }

    .auth-card .card {
      max-width: 460px;
      margin: 0 auto;
    }

    .auth-card h2 {
      font-family: var(--ff-head);
      font-size: 2.1rem;
      margin: 0 0 8px;
    }

    .auth-meta {
      color: var(--ink-soft);
      margin-bottom: 20px;
    }

    .input-group-addon {
      background: var(--sky-lt);
      border-color: var(--border);
      color: var(--sky);
    }

    .auth-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 12px;
      font-size: 0.85rem;
    }

    .auth-footer {
      text-align: center;
      margin-top: 18px;
      font-size: 0.9rem;
      color: var(--ink-soft);
    }

    .auth-footer a {
      color: var(--sky);
      font-weight: 600;
    }

    .auth-links {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
      font-size: 0.85rem;
      color: var(--ink-soft);
    }

    .auth-links a {
      color: var(--ink);
      font-weight: 600;
    }

    @media (max-width: 992px) {
      .auth-shell {
        flex-direction: column;
      }

      .auth-visual {
        padding: 48px 10vw;
      }

      .auth-card {
        padding: 48px 10vw 64px;
      }
    }
  </style>
</head>
<body class="auth-body">
  <div class="auth-shell">
    <section class="auth-visual">
      <div class="auth-brand logo"><span class="logo-text">Ghar<span>Ride</span></span></div>
      <div>
        <h1>Welcome back to broker-free rentals.</h1>
        <p>Sign in to manage bookings, listings, and trips across homes and vehicles with the same trusted GharRide experience.</p>
        <div class="trust-list">
          <span class="trust-pill">Verified owners</span>
          <span class="trust-pill">Secure payments</span>
          <span class="trust-pill">24/7 support</span>
        </div>
      </div>
      <div class="auth-links">
        <span><i class="fa fa-phone"></i> +91 98765 22110</span>
        <a href="index.php">Back to portal</a>
      </div>
    </section>

    <section class="auth-card">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Sign in</h2>
          <span class="badge badge-neutral">Account access</span>
        </div>
        <div class="auth-meta">Use your email and password to continue.</div>

        <form id="loginForm">
          <div class="form-group">
            <label>Email address</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
              <input type="email" class="form-control" id="loginEmail" name="email" placeholder="you@email.com" required />
            </div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-lock"></i></span>
              <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter your password" required />
            </div>
          </div>

          <div class="auth-actions">
            <label class="checkbox-inline"><input type="checkbox" /> Remember me</label>
            <a href="#">Forgot password?</a>
          </div>

          <button class="btn btn-primary" type="submit" style="width: 100%; margin-top: 16px;">Login</button>
        </form>

        <div id="loginNotice" class="note-card" style="display: none; margin-top: 12px;"></div>

        <div class="auth-footer">
          New to GharRide? <a href="signup.php">Create an account</a>
        </div>
      </div>
    </section>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      var form = document.getElementById('loginForm');
      var emailInput = document.getElementById('loginEmail');
      var passInput = document.getElementById('loginPassword');
      var notice = document.getElementById('loginNotice');

      if (!form || !emailInput || !passInput) {
        return;
      }

      form.addEventListener('submit', function (event) {
        event.preventDefault();

        var payload = {
          email: emailInput.value.trim(),
          password: passInput.value
        };

        fetch('../backend/api/auth_login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data.success) {
            if (notice) {
              notice.style.display = 'block';
              notice.textContent = data.message || 'Login failed.';
            }
            window.ghrAlert('Login failed', data.message || 'Invalid credentials', 'error');
            return;
          }
          if (notice) {
            notice.style.display = 'block';
            notice.textContent = 'Welcome back. Redirecting...';
          }
          window.ghrAlert('Login successful', 'Redirecting to your dashboard.', 'success');
          setTimeout(function () {
            window.location.href = data.redirect;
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

