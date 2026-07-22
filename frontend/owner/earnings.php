<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner - Earnings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-owner" data-page="owner-earnings">
  <div class="overlay"></div>
  <div class="layout">
    <aside class="sidebar">
      <div>
        <div class="logo">Ghar<span>Ride</span></div>
        <div class="role-badge"><span class="role-dot"></span>Site Owner</div>
      </div>
      <nav class="sidebar-nav">
        <a href="index.php" data-page="owner-dashboard"><i class="fa fa-pie-chart"></i>Dashboard</a>
        <a href="fleet.php" data-page="owner-fleet"><i class="fa fa-building"></i>Fleet</a>
        <a href="drivers.php" data-page="owner-drivers"><i class="fa fa-id-badge"></i>Drivers</a>
        <a href="bookings.php" data-page="owner-bookings"><i class="fa fa-calendar"></i>Bookings</a>
        <a href="earnings.php" data-page="owner-earnings"><i class="fa fa-inr"></i>Earnings</a>
        <a href="promos.php" data-page="owner-promos"><i class="fa fa-bullhorn"></i>Promos</a>
        <a href="settings.php" data-page="owner-settings"><i class="fa fa-cog"></i>Settings</a>
      </nav>
      <div class="sidebar-footer">Payout insights</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Earnings</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-calendar"></i> Range</button>
          <button class="btn btn-primary"><i class="fa fa-download"></i> Download</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Earnings summary</h1>
            <div class="page-subtitle">Track payouts, commissions, and growth.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Monthly</span>
            <span class="pill">Weekly</span>
            <span class="pill">Daily</span>
          </div>
        </div>

        <div class="kpi-grid">
          <div class="kpi">
            <small>Gross earnings</small>
            <strong>INR 4.8L</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 78%"></div>
            </div>
          </div>
          <div class="kpi">
            <small>Pending payout</small>
            <strong>INR 62k</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 26%"></div>
            </div>
          </div>
          <div class="kpi">
            <small>Commission paid</small>
            <strong>INR 48k</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 18%"></div>
            </div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Revenue trend</h3>
              <span class="badge badge-success">+12%</span>
            </div>
            <div class="chart-bars">
              <div class="bar" style="height: 52%"></div>
              <div class="bar" style="height: 66%"></div>
              <div class="bar" style="height: 74%"></div>
              <div class="bar" style="height: 58%"></div>
              <div class="bar" style="height: 88%"></div>
              <div class="bar" style="height: 72%"></div>
              <div class="bar" style="height: 82%"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Next payout</h3>
              <span class="badge badge-warning">Processing</span>
            </div>
            <p><strong>INR 48,200</strong></p>
            <p class="page-subtitle">Scheduled for Apr 28, 2026 to HDFC - 1624.</p>
            <div class="callout">Complete GST details to avoid payout delays.</div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Payout history</h3>
            <button class="btn btn-soft btn-xs">View statements</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Payout ID</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Apr 20</td>
                  <td>PO-4412</td>
                  <td>INR 32,600</td>
                  <td><span class="badge badge-success">Paid</span></td>
                </tr>
                <tr>
                  <td>Apr 13</td>
                  <td>PO-4387</td>
                  <td>INR 28,900</td>
                  <td><span class="badge badge-success">Paid</span></td>
                </tr>
                <tr>
                  <td>Apr 06</td>
                  <td>PO-4351</td>
                  <td>INR 26,200</td>
                  <td><span class="badge badge-success">Paid</span></td>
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
</body>
</html>

