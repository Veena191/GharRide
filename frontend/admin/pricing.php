<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Pricing</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-pricing">
  <div class="overlay"></div>
  <div class="layout">
    <aside class="sidebar">
      <div>
        <div class="logo">Ghar<span>Ride</span></div>
        <div class="role-badge"><span class="role-dot"></span>Admin Console</div>
      </div>
      <nav class="sidebar-nav">
        <a href="index.php" data-page="admin-dashboard"><i class="fa fa-pie-chart"></i>Dashboard</a>
        <a href="users.php" data-page="admin-users"><i class="fa fa-users"></i>Users</a>
        <a href="drivers.php" data-page="admin-drivers"><i class="fa fa-id-badge"></i>Drivers</a>
        <a href="vehicles.php" data-page="admin-vehicles"><i class="fa fa-car"></i>Vehicles</a>
        <a href="bookings.php" data-page="admin-bookings"><i class="fa fa-calendar"></i>Bookings</a>
        <a href="pricing.php" data-page="admin-pricing"><i class="fa fa-tags"></i>Pricing</a>
        <a href="payments.php" data-page="admin-payments"><i class="fa fa-credit-card"></i>Payments</a>
        <a href="reports.php" data-page="admin-reports"><i class="fa fa-line-chart"></i>Reports</a>
        <a href="support.php" data-page="admin-support"><i class="fa fa-life-ring"></i>Support</a>
      </nav>
      <div class="sidebar-footer">Pricing control panel</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Pricing</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-clock-o"></i> Schedule</button>
          <button class="btn btn-primary" data-modal-body="Pricing rules have been saved for this session."><i class="fa fa-save"></i> Save rules</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Pricing rules</h1>
            <div class="page-subtitle">Manage commissions, surge, and promotional discounts.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Homes</span>
            <span class="pill">Cars</span>
            <span class="pill">Bikes</span>
            <span class="pill">City wise</span>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Home rentals</h3>
              <span class="badge badge-success">Default</span>
            </div>
            <form class="form-section">
              <div>
                <label>Platform fee (%)</label>
                <input class="form-control" value="10" />
              </div>
              <div>
                <label>Cleaning fee (INR)</label>
                <input class="form-control" value="450" />
              </div>
              <div>
                <label>Peak day markup (%)</label>
                <input class="form-control" value="18" />
              </div>
              <div>
                <label>Weekend discount (%)</label>
                <input class="form-control" value="6" />
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Car rentals</h3>
              <span class="badge badge-warning">Surge enabled</span>
            </div>
            <form class="form-section">
              <div>
                <label>Platform fee (%)</label>
                <input class="form-control" value="12" />
              </div>
              <div>
                <label>Security deposit (INR)</label>
                <input class="form-control" value="2000" />
              </div>
              <div>
                <label>Surge cap (%)</label>
                <input class="form-control" value="30" />
              </div>
              <div>
                <label>Fuel surcharge (INR)</label>
                <input class="form-control" value="120" />
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Bike rentals</h3>
              <span class="badge badge-neutral">Balanced</span>
            </div>
            <form class="form-section">
              <div>
                <label>Platform fee (%)</label>
                <input class="form-control" value="8" />
              </div>
              <div>
                <label>Damage waiver (INR)</label>
                <input class="form-control" value="150" />
              </div>
              <div>
                <label>Surge cap (%)</label>
                <input class="form-control" value="22" />
              </div>
              <div>
                <label>Weekend discount (%)</label>
                <input class="form-control" value="4" />
              </div>
            </form>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Dynamic pricing rules</h3>
            <button class="btn btn-soft btn-xs" data-modal-title="Add rule" data-modal-body="Create a new pricing rule with conditions, caps, and eligible categories." data-modal-cta="Create rule">Add rule</button>
          </div>
          <div class="action-list">
            <div class="action-item">
              <span>Increase car rates by 12% in Delhi on Fridays</span>
              <span class="badge badge-success">Active</span>
            </div>
            <div class="action-item">
              <span>PG listings drop by 6% for 7+ day stays</span>
              <span class="badge badge-success">Active</span>
            </div>
            <div class="action-item">
              <span>Bike rentals surge 20% during rain alerts</span>
              <span class="badge badge-warning">Review</span>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script src="../assets/js/admin-auth.js"></script>
</body>
</html>

