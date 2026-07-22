<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Sign Up</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/gharride-core.css" />
  <link rel="stylesheet" href="assets/css/gharride-dashboard.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
  <style>
    .auth-body {
      background: var(--cream);
      min-height: 100vh;
    }

    .auth-shell {
      min-height: 100vh;
      display: flex;
      align-items: stretch;
    }

    .auth-visual {
      flex: 0.95;
      padding: 64px 7vw;
      background:
        linear-gradient(125deg, rgba(201, 168, 76, 0.45), rgba(26, 26, 46, 0.92)),
        url("https://images.unsplash.com/photo-1523217582562-09d0def993a6?w=1600");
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
      font-size: clamp(2.2rem, 3vw, 3rem);
      margin: 40px 0 12px;
      line-height: 1.1;
    }

    .auth-visual p {
      max-width: 420px;
      color: rgba(255, 255, 255, 0.72);
    }

    .auth-card {
      flex: 1.05;
      padding: 64px 6vw;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: rgba(250, 248, 243, 0.95);
      backdrop-filter: blur(8px);
    }

    .auth-card .card {
      max-width: 520px;
      margin: 0 auto;
      padding: 28px 32px 32px;
      border-radius: 18px;
      box-shadow: 0 18px 40px rgba(26, 26, 46, 0.08);
    }

    .auth-card h2 {
      font-family: var(--ff-head);
      font-size: 2.1rem;
      margin: 0 0 8px;
    }

    .auth-meta {
      color: var(--ink-soft);
      margin-bottom: 22px;
    }

    .form-rows {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group label {
      display: block;
      font-weight: 600;
      letter-spacing: 0.01em;
      color: var(--ink);
      margin-bottom: 6px;
    }

    .form-control,
    .select2-container--default .select2-selection--single {
      height: 46px;
      border-radius: 10px;
      border: 1px solid var(--border);
      box-shadow: 0 8px 18px rgba(26, 26, 46, 0.04);
      padding: 10px 12px;
    }

    .input-group .form-control {
      height: 46px;
    }

    .input-group-addon {
      border-radius: 10px 0 0 10px;
    }

    .select2-container {
      width: 100% !important;
    }

    .page-subtitle {
      display: block;
      margin-top: 6px;
      color: var(--ink-soft);
      font-size: 0.85rem;
    }

    #signupNotice {
      border-radius: 12px;
      padding: 12px 14px;
    }

    .form-group .btn {
      padding: 12px 22px;
      border-radius: 999px;
      font-weight: 600;
      letter-spacing: 0.02em;
    }

    .input-group-addon {
      background: var(--sky-lt);
      border-color: var(--border);
      color: var(--sky);
    }

    .auth-footer {
      text-align: center;
      margin-top: 16px;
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
      margin-top: 20px;
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.75);
    }

    .auth-links a {
      color: #fff;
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

    @media (max-width: 720px) {
      .auth-card .card {
        padding: 22px 20px 26px;
      }

      .form-rows {
        grid-template-columns: 1fr;
        gap: 12px;
      }
    }
  </style>
</head>
<body class="auth-body">
  <div class="auth-shell">
    <section class="auth-card">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Create your account</h2>
          <span class="badge badge-success">Start in minutes</span>
        </div>
        <div class="auth-meta">Join GharRide to book stays, rent vehicles, and manage listings.</div>

        <form id="signupForm">
          <div class="form-rows">
            <div class="form-group">
              <label>First name</label>
              <input class="form-control" id="firstName" name="first_name" placeholder="Priya" required />
            </div>
            <div class="form-group">
              <label>Last name</label>
              <input class="form-control" id="lastName" name="last_name" placeholder="Sharma" required />
            </div>
          </div>

          <div class="form-group">
            <label>Email address</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
              <input type="email" class="form-control" id="signupEmail" name="email" placeholder="you@email.com" required />
            </div>
          </div>

          <div class="form-group">
            <label>Phone number</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-phone"></i></span>
              <input class="form-control" id="phone" name="phone" placeholder="+91 98765 22110" required />
            </div>
          </div>

          <div class="form-rows">
            <div class="form-group">
              <label>Role</label>
              <select class="form-control js-select2" id="roleSelect" name="role" required>
                <option value="customer">Customer</option>
                <option value="owner">Site Owner</option>
              </select>
              <small class="page-subtitle">You will be redirected to your dashboard after signup.</small>
            </div>
            <div class="form-group">
              <label>City</label>
              <input class="form-control" id="city" name="city" placeholder="Indore" />
            </div>
          </div>

          <div class="form-rows">
            <div class="form-group">
              <label>Password</label>
              <input type="password" class="form-control" id="signupPassword" name="password" placeholder="Create a password" required />
            </div>
            <div class="form-group">
              <label>Confirm password</label>
              <input type="password" class="form-control" id="signupPasswordConfirm" placeholder="Repeat password" required />
            </div>
          </div>

          <div id="signupNotice" class="note-card" style="display:none; margin-top:12px;"></div>

          <div class="form-group" style="margin-top:16px; text-align:center;">
            <button type="submit" class="btn btn-primary" style="min-width:180px;">Create account</button>
          </div>

        </form>
      </div>
    </section>
    <section class="auth-visual">
      <div class="auth-brand logo"><span class="logo-text">Ghar<span>Ride</span></span></div>
      <div>
        <h1>Get started</h1>
        <p>Sign up to start booking and managing listings.</p>
      </div>
      <div class="auth-links">
        <span><i class="fa fa-phone"></i> +91 98765 22110</span>
        <a href="login.php">Back to login</a>
      </div>
    </section>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="assets/js/gharride-ui.js"></script>

  <script>
    (function () {
      var form = document.getElementById('signupForm');
      var roleSelect = document.getElementById('roleSelect');
      var emailInput = document.getElementById('signupEmail');
      var passInput = document.getElementById('signupPassword');
      var passConfirm = document.getElementById('signupPasswordConfirm');
      var notice = document.getElementById('signupNotice');

      if (!form) return;

      if (window.jQuery && jQuery.fn.select2) {
        jQuery('.js-select2').select2({ minimumResultsForSearch: Infinity });
      }

      form.addEventListener('submit', function (event) {
        event.preventDefault();

        var first = document.getElementById('firstName').value.trim();
        var last = document.getElementById('lastName').value.trim();
        var email = emailInput.value.trim();
        var phone = document.getElementById('phone').value.trim();
        var city = document.getElementById('city').value.trim();
        var role = roleSelect.value;
        var password = passInput.value;
        var digits = phone.replace(/\D+/g, '');

        if (!first || !last || !email || !phone || !role || !password) {
          window.ghrAlert('Missing details', 'Please complete all required fields.', 'error');
          return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          window.ghrAlert('Invalid email', 'Enter a valid email address.', 'error');
          return;
        }

        if (digits.length < 7) {
          window.ghrAlert('Invalid phone', 'Enter a valid phone number.', 'error');
          return;
        }

        if (password.length < 8 || !/[0-9]/.test(password)) {
          window.ghrAlert('Weak password', 'Use at least 8 characters and include a number.', 'error');
          return;
        }

        if (password !== passConfirm.value) {
          window.ghrAlert('Password mismatch', 'Passwords do not match.', 'error');
          return;
        }

        var payload = {
          first_name: first,
          last_name: last,
          email: email,
          phone: phone,
          city: city,
          role: role,
          password: password
        };

        fetch('../backend/api/auth_signup.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data || data.success === false) {
            if (notice) {
              notice.style.display = 'block';
              notice.textContent = (data && data.message) ? data.message : 'Signup failed.';
            }
            window.ghrAlert('Signup failed', (data && data.message) ? data.message : 'Please check your details.', 'error');
            return;
          }

          var target = roleSelect.value === 'owner' ? 'owner/index.php' : 'customer/index.php';

          if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
              title: 'You are successfully signed up.',
              icon: 'success',
              confirmButtonText: 'OK'
            }).then(function () {
              window.location.href = target;
            });
            return;
          }

          window.ghrAlert('You are successfully signed up.', 'Redirecting to your dashboard.', 'success');
          setTimeout(function () {
            window.location.href = target;
          }, 700);
        })
        .catch(function () {
          window.ghrAlert('Signup error', 'Please try again.', 'error');
        });
      });
    })();
  </script>
</body>
</html>

