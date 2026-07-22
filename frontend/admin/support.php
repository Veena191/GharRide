<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Support</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-support">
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
      <div class="sidebar-footer">Support hub</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Support</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-sliders"></i> SLA</button>
          <button class="btn btn-primary"><i class="fa fa-headphones"></i> Assign agents</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Support operations</h1>
            <div class="page-subtitle">Monitor ticket queues and resolution timelines.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Open</span>
            <span class="pill">Escalated</span>
            <span class="pill">Resolved</span>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Open tickets</h3>
              <span class="badge badge-warning">28</span>
            </div>
            <div class="ticket-list">
              <div class="ticket">
                <div class="ticket-meta">
                  <strong>#SUP-2201 Missing payout</strong>
                  <span class="page-subtitle">Owner - 3 hours ago</span>
                </div>
                <span class="badge badge-warning">Urgent</span>
              </div>
              <div class="ticket">
                <div class="ticket-meta">
                  <strong>#SUP-2194 Booking dispute</strong>
                  <span class="page-subtitle">Customer - 6 hours ago</span>
                </div>
                <span class="badge badge-danger">Escalated</span>
              </div>
              <div class="ticket">
                <div class="ticket-meta">
                  <strong>#SUP-2188 Driver behavior</strong>
                  <span class="page-subtitle">Customer - 1 day ago</span>
                </div>
                <span class="badge badge-neutral">Standard</span>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Ticket detail</h3>
              <button class="btn btn-soft btn-xs">View history</button>
            </div>
            <p><strong>#SUP-2194 Booking dispute</strong></p>
            <p class="page-subtitle">Customer claims late check-in. Owner responded within 2 hours.</p>
            <div class="callout">Suggested action: Offer partial refund and update trust score.</div>
            <form style="margin-top: 12px;">
              <label>Resolution note</label>
              <textarea class="form-control" rows="4" placeholder="Type a response..."></textarea>
              <button class="btn btn-primary" style="margin-top: 10px;">Resolve ticket</button>
            </form>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">SLA tracker</h3>
            <span class="badge badge-success">Healthy</span>
          </div>
          <div class="kpi-grid">
            <div class="kpi">
              <small>First response</small>
              <strong>7 min</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 84%"></div>
              </div>
            </div>
            <div class="kpi">
              <small>Resolution time</small>
              <strong>2.4 hrs</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 68%"></div>
              </div>
            </div>
            <div class="kpi">
              <small>CSAT score</small>
              <strong>4.6</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 78%"></div>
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

