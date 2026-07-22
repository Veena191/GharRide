<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-dashboard">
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
      <div class="sidebar-footer">System status: All services online</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Admin Dashboard</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-bell"></i> Alerts</button>
          <a class="btn btn-outline" href="../../gharride_landing.php">View Landing</a>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Operations snapshot</h1>
            <div class="page-subtitle">Live activity across properties, rides, and support.</div>
          </div>
          <div class="topbar-actions">
            <button class="btn btn-primary"><i class="fa fa-plus"></i> New Announcement</button>
            <button class="btn btn-outline">Export</button>
          </div>
        </div>

        <div class="stat-grid">
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-users"></i></div>
            <div>
              <div class="stat-value">48,210</div>
              <div class="stat-label">Active users</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-calendar-check-o"></i></div>
            <div>
              <div class="stat-value">1,284</div>
              <div class="stat-label">Bookings today</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-inr"></i></div>
            <div>
              <div class="stat-value">12.4L</div>
              <div class="stat-label">GMV this week</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-life-ring"></i></div>
            <div>
              <div class="stat-value">92%</div>
              <div class="stat-label">Tickets resolved</div>
            </div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Recent bookings</h3>
              <span class="badge badge-success">Live</span>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Listing</th>
                    <th>Status</th>
                    <th>Value</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>#GR-4821</td>
                    <td>Meera K.</td>
                    <td>Indore Studio</td>
                    <td><span class="badge badge-success">Confirmed</span></td>
                    <td>INR 3,200</td>
                  </tr>
                  <tr>
                    <td>#GR-4819</td>
                    <td>Arjun V.</td>
                    <td>Swift Ride</td>
                    <td><span class="badge badge-warning">Pending</span></td>
                    <td>INR 1,150</td>
                  </tr>
                  <tr>
                    <td>#GR-4813</td>
                    <td>Zoya R.</td>
                    <td>Pune 2BHK</td>
                    <td><span class="badge badge-success">Confirmed</span></td>
                    <td>INR 8,900</td>
                  </tr>
                  <tr>
                    <td>#GR-4808</td>
                    <td>Neeraj S.</td>
                    <td>Activa Ride</td>
                    <td><span class="badge badge-danger">Dispute</span></td>
                    <td>INR 620</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Ops timeline</h3>
              <button class="btn btn-soft">View log</button>
            </div>
            <div class="timeline">
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                  <strong>Verification batch closed</strong>
                  <div class="page-subtitle">120 listings approved in 18 minutes.</div>
                </div>
              </div>
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                  <strong>Payment gateway latency</strong>
                  <div class="page-subtitle">Auto retry set for failed payouts.</div>
                </div>
              </div>
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                  <strong>Support surge in Jaipur</strong>
                  <div class="page-subtitle">Agent pool reassigned for the next 4 hours.</div>
                </div>
              </div>
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                  <strong>New promo launched</strong>
                  <div class="page-subtitle">Weekend rides in 6 cities.</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Weekly demand</h3>
              <span class="badge badge-neutral">Bookings</span>
            </div>
            <div class="chart-bars">
              <div class="bar" style="height: 30%"></div>
              <div class="bar" style="height: 55%"></div>
              <div class="bar" style="height: 42%"></div>
              <div class="bar" style="height: 75%"></div>
              <div class="bar" style="height: 58%"></div>
              <div class="bar" style="height: 82%"></div>
              <div class="bar" style="height: 64%"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Risk signals</h3>
              <span class="badge badge-warning">Monitor</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Chargeback queue</span>
                <span class="badge badge-danger">14 cases</span>
              </div>
              <div class="action-item">
                <span>Driver document expiry</span>
                <span class="badge badge-warning">29 drivers</span>
              </div>
              <div class="action-item">
                <span>Inactive listings</span>
                <span class="badge badge-neutral">152 listings</span>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Revenue split</h3>
              <span class="badge badge-success">Healthy</span>
            </div>
            <div class="kpi">
              <small>Owner payouts</small>
              <strong>68%</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 68%"></div>
              </div>
            </div>
            <div class="kpi" style="margin-top: 12px;">
              <small>Platform fees</small>
              <strong>32%</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 32%"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="footer-note">Last sync 2 minutes ago. Data shown is a frontend mock.</div>
      </section>
    </main>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script src="../assets/js/admin-auth.js"></script>
</body>
</html>

