<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Drivers</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-drivers">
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
      <div class="sidebar-footer">Driver compliance center</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Drivers</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-check"></i> Approvals</button>
          <button class="btn btn-primary"><i class="fa fa-plus"></i> Onboard driver</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Driver onboarding</h1>
            <div class="page-subtitle">Track documents, training, and live performance.</div>
          </div>
          <div class="pill-list">
            <span class="pill">KYC pending</span>
            <span class="pill">Training</span>
            <span class="pill">Live</span>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Onboarding queue</h3>
              <span class="badge badge-warning">15 new</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Vikram S. - License check</span>
                <button class="btn btn-soft btn-xs">Review</button>
              </div>
              <div class="action-item">
                <span>Priya K. - Background</span>
                <button class="btn btn-soft btn-xs">Assign</button>
              </div>
              <div class="action-item">
                <span>Aman N. - Vehicle mapping</span>
                <button class="btn btn-soft btn-xs">Map</button>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Top rated drivers</h3>
              <span class="badge badge-success">4.8 avg</span>
            </div>
            <div class="media-row">
              <div class="media-avatar"><i class="fa fa-star"></i></div>
              <div>
                <strong>Rajesh T.</strong>
                <div class="page-subtitle">4.95 rating, 224 trips</div>
              </div>
            </div>
            <div class="media-row" style="margin-top: 12px;">
              <div class="media-avatar"><i class="fa fa-star"></i></div>
              <div>
                <strong>Ankita M.</strong>
                <div class="page-subtitle">4.92 rating, 198 trips</div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Compliance reminders</h3>
              <span class="badge badge-danger">Urgent</span>
            </div>
            <div class="callout">
              12 licenses expire in the next 10 days. Notify owners and schedule renewals.
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Driver roster</h3>
            <button class="btn btn-soft btn-xs">Export roster</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>City</th>
                  <th>Vehicle</th>
                  <th>Status</th>
                  <th>Trips</th>
                  <th>Rating</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Rishabh P.</td>
                  <td>Delhi</td>
                  <td>Swift Dzire</td>
                  <td><span class="badge badge-success">Active</span></td>
                  <td>112</td>
                  <td>4.7</td>
                </tr>
                <tr>
                  <td>Ankita M.</td>
                  <td>Indore</td>
                  <td>Innova</td>
                  <td><span class="badge badge-success">Active</span></td>
                  <td>198</td>
                  <td>4.9</td>
                </tr>
                <tr>
                  <td>Yash N.</td>
                  <td>Jaipur</td>
                  <td>Baleno</td>
                  <td><span class="badge badge-warning">Training</span></td>
                  <td>22</td>
                  <td>4.5</td>
                </tr>
                <tr>
                  <td>Rhea D.</td>
                  <td>Bhopal</td>
                  <td>Activa</td>
                  <td><span class="badge badge-neutral">Offline</span></td>
                  <td>56</td>
                  <td>4.6</td>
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

