<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Reports</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-reports">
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
      <div class="sidebar-footer">Insights hub</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Reports</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-calendar"></i> Date range</button>
          <button class="btn btn-primary"><i class="fa fa-download"></i> Export report</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Performance reports</h1>
            <div class="page-subtitle">Measure growth, satisfaction, and revenue by city.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Operations</span>
            <span class="pill">Revenue</span>
            <span class="pill">CX</span>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Booking trend</h3>
              <span class="badge badge-success">+14%</span>
            </div>
            <div class="chart-bars">
              <div class="bar" style="height: 40%"></div>
              <div class="bar" style="height: 65%"></div>
              <div class="bar" style="height: 52%"></div>
              <div class="bar" style="height: 75%"></div>
              <div class="bar" style="height: 86%"></div>
              <div class="bar" style="height: 62%"></div>
              <div class="bar" style="height: 90%"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Revenue mix</h3>
              <span class="badge badge-neutral">Last 30 days</span>
            </div>
            <div class="kpi">
              <small>Homes</small>
              <strong>INR 18.2L</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 68%"></div>
              </div>
            </div>
            <div class="kpi" style="margin-top: 12px;">
              <small>Cars</small>
              <strong>INR 7.4L</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 42%"></div>
              </div>
            </div>
            <div class="kpi" style="margin-top: 12px;">
              <small>Bikes</small>
              <strong>INR 2.1L</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 18%"></div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Customer satisfaction</h3>
              <span class="badge badge-success">4.7 / 5</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Response time under 10 min</span>
                <span class="badge badge-success">92%</span>
              </div>
              <div class="action-item">
                <span>Five star bookings</span>
                <span class="badge badge-success">78%</span>
              </div>
              <div class="action-item">
                <span>Escalations</span>
                <span class="badge badge-warning">3%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Top cities by demand</h3>
            <button class="btn btn-soft btn-xs">Compare</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>City</th>
                  <th>Bookings</th>
                  <th>Growth</th>
                  <th>Avg. rating</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Indore</td>
                  <td>12,480</td>
                  <td><span class="badge badge-success">+18%</span></td>
                  <td>4.8</td>
                </tr>
                <tr>
                  <td>Pune</td>
                  <td>9,610</td>
                  <td><span class="badge badge-success">+11%</span></td>
                  <td>4.7</td>
                </tr>
                <tr>
                  <td>Delhi</td>
                  <td>8,940</td>
                  <td><span class="badge badge-warning">+6%</span></td>
                  <td>4.6</td>
                </tr>
                <tr>
                  <td>Jaipur</td>
                  <td>6,220</td>
                  <td><span class="badge badge-neutral">+3%</span></td>
                  <td>4.5</td>
                </tr>
              </tbody>
            </table>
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

