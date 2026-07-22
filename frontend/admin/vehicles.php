<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Vehicles</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-vehicles">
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
      <div class="sidebar-footer">Vehicle listings registry</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Vehicles</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-title="Segment" data-modal-body="Segment vehicles by city, status, or category." data-modal-cta="Apply segment"><i class="fa fa-filter"></i> Segment</button>
          <button class="btn btn-primary" data-modal-title="Add vehicle" data-modal-body="Add a new vehicle listing and assign ownership." data-modal-cta="Add details"><i class="fa fa-plus"></i> Add vehicle</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Vehicle inventory</h1>
            <div class="page-subtitle">Monitor availability, compliance, and owner mapping.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Cars</span>
            <span class="pill">Bikes</span>
            <span class="pill">Premium</span>
            <span class="pill">Under review</span>
          </div>
        </div>

        <div class="listing-grid">
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1549924231-f129b911e442?w=800" alt="Car" />
            <div class="listing-card-body">
              <strong>Swift Dzire</strong>
              <div class="listing-meta">
                <span>Delhi</span>
                <span class="badge badge-success">Active</span>
              </div>
              <div class="listing-meta">
                <span>Owner: Aman L.</span>
                <span>INR 1,200/day</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?w=800" alt="SUV" />
            <div class="listing-card-body">
              <strong>Innova Crysta</strong>
              <div class="listing-meta">
                <span>Pune</span>
                <span class="badge badge-warning">Review</span>
              </div>
              <div class="listing-meta">
                <span>Owner: Meera S.</span>
                <span>INR 2,800/day</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1471478331149-c72f17e33c73?w=800" alt="Bike" />
            <div class="listing-card-body">
              <strong>Royal Enfield</strong>
              <div class="listing-meta">
                <span>Jaipur</span>
                <span class="badge badge-success">Active</span>
              </div>
              <div class="listing-meta">
                <span>Owner: Kabir J.</span>
                <span>INR 650/day</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1493238792000-8113da705763?w=800" alt="Car" />
            <div class="listing-card-body">
              <strong>Baleno</strong>
              <div class="listing-meta">
                <span>Bhopal</span>
                <span class="badge badge-danger">Hold</span>
              </div>
              <div class="listing-meta">
                <span>Owner: Ritu M.</span>
                <span>INR 980/day</span>
              </div>
            </div>
          </div>
        </div>

        <div class="split-grid" style="margin-top: 24px;">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Compliance checklist</h3>
              <span class="badge badge-warning">24 pending</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Insurance renewal due</span>
                <span class="badge badge-warning">18</span>
              </div>
              <div class="action-item">
                <span>Pollution certificate</span>
                <span class="badge badge-neutral">9</span>
              </div>
              <div class="action-item">
                <span>Vehicle photos missing</span>
                <span class="badge badge-danger">6</span>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Fleet health</h3>
              <span class="badge badge-success">On track</span>
            </div>
            <div class="kpi">
              <small>Active fleet</small>
              <strong>1,482</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 78%"></div>
              </div>
            </div>
            <div class="kpi" style="margin-top: 12px;">
              <small>Avg. utilization</small>
              <strong>71%</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 71%"></div>
              </div>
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

