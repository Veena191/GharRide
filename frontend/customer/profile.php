<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Customer - Profile</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-customer" data-page="customer-profile">
  <div class="overlay"></div>
  <div class="layout">
      <aside class="sidebar">
      <div>
        <a href="/GharRide" class="nav-logo" aria-label="GharRide">
          <img src="/GharRide/frontend/assets/images/gharride_logo.png" alt="GharRide" />
          <span class="logo-text">Ghar<span>Ride</span></span>
        </a>
        <div class="role-badge"><span class="role-dot"></span>Customer</div>
      </div>
      <nav class="sidebar-nav">
        <a href="index.php" data-page="customer-home"><i class="fa fa-compass"></i>Explore</a>
        <a href="booking.php" data-page="customer-booking"><i class="fa fa-calendar"></i>Book now</a>
        <a href="trips.php" data-page="customer-trips"><i class="fa fa-suitcase"></i>Trips</a>
        <a href="payments.php" data-page="customer-payments"><i class="fa fa-credit-card"></i>Payments</a>
        <a href="profile.php" data-page="customer-profile"><i class="fa fa-user"></i>Profile</a>
        <a href="support.php" data-page="customer-support"><i class="fa fa-life-ring"></i>Support</a>
      </nav>
      <div class="sidebar-footer">Account details</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Profile</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-id-card"></i> Verify</button>
          <button class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
          <button id="logoutBtn" class="btn btn-danger"><i class="fa fa-sign-out"></i> Logout</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Your profile</h1>
            <div class="page-subtitle">Keep your information updated for seamless bookings.</div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Personal details</h3>
              <span class="badge badge-success">Verified</span>
            </div>
            <form class="form-section">
              <div>
                <label>Full name</label>
                <input class="form-control" value="Priya Sharma" />
              </div>
              <div>
                <label>Email</label>
                <input class="form-control" value="priya@email.com" />
              </div>
              <div>
                <label>Phone</label>
                <input class="form-control" value="+91 98765 22110" />
              </div>
              <div>
                <label>City</label>
                <input class="form-control" value="Indore" />
              </div>
              <div>
                <label>Government ID</label>
                <input class="form-control" value="Aadhar - Verified" />
              </div>
              <div>
                <label>Emergency contact</label>
                <input class="form-control" value="+91 99221 11880" />
              </div>
            </form>
          </div>

          <div>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Preferences</h3>
              </div>
              <div class="action-list">
                <div class="action-item">
                  <span>Notify on price drops</span>
                  <span class="badge badge-success">On</span>
                </div>
                <div class="action-item">
                  <span>Trip reminders</span>
                  <span class="badge badge-success">On</span>
                </div>
                <div class="action-item">
                  <span>Newsletter</span>
                  <span class="badge badge-neutral">Off</span>
                </div>
              </div>
            </div>
            <div class="card" style="margin-top: 18px;">
              <div class="card-header">
                <h3 class="card-title">Saved addresses</h3>
              </div>
              <div class="action-list">
                <div class="action-item">
                  <span>Home - Vijay Nagar, Indore</span>
                  <button class="btn btn-soft btn-xs" data-modal-title="Edit address" data-modal-body="Update label, landmark, and contact number for this address." data-modal-cta="Save">Edit</button>
                </div>
                <div class="action-item">
                  <span>Office - Palasia, Indore</span>
                  <button class="btn btn-soft btn-xs" data-modal-title="Edit address" data-modal-body="Update label, landmark, and contact number for this address." data-modal-cta="Save">Edit</button>
                </div>
              </div>
              <button class="btn btn-primary" style="margin-top: 12px;" data-modal-title="Add address" data-modal-body="Add a new delivery or pickup address for bookings." data-modal-cta="Add address">Add address</button>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      var btn = document.getElementById('logoutBtn');
      if (!btn) return;
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        btn.disabled = true;
        // correct relative path from frontend/customer/profile.php -> backend/api/
        fetch('../../backend/api/auth_logout.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' }
        })
        .then(function (res) {
          // Try to parse JSON if available, but always redirect to login.
          try { return res.json(); } catch (err) { return null; }
        })
        .then(function () {
          window.location.replace('../login.php');
        })
        .catch(function () {
          // On network error still redirect to login to end local session UX-wise
          window.location.replace('../login.php');
        });
      });
    })();
  </script>
</body>
</html>

