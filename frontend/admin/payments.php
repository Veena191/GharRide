<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Payments</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-payments">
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
      <div class="sidebar-footer">Payment control center</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Payments</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-refresh"></i> Sync</button>
          <button class="btn btn-primary"><i class="fa fa-send"></i> Release payouts</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Payments overview</h1>
            <div class="page-subtitle">Track settlements, refunds, and payout queues.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Today</span>
            <span class="pill">This week</span>
            <span class="pill">Chargebacks</span>
          </div>
        </div>

        <div class="kpi-grid">
          <div class="kpi">
            <small>Total volume</small>
            <strong>INR 24.6L</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 72%"></div>
            </div>
          </div>
          <div class="kpi">
            <small>Pending payouts</small>
            <strong>INR 3.2L</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 30%"></div>
            </div>
          </div>
          <div class="kpi">
            <small>Refunds issued</small>
            <strong>INR 42k</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 12%"></div>
            </div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Transaction log</h3>
              <button class="btn btn-soft btn-xs">Export</button>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Txn ID</th>
                    <th>Booking</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>TXN-7741</td>
                    <td>#GR-4875</td>
                    <td>Payment</td>
                    <td><span class="badge badge-success">Settled</span></td>
                    <td>INR 6,400</td>
                  </tr>
                  <tr>
                    <td>TXN-7734</td>
                    <td>#GR-4868</td>
                    <td>Refund</td>
                    <td><span class="badge badge-warning">Processing</span></td>
                    <td>INR 1,120</td>
                  </tr>
                  <tr>
                    <td>TXN-7719</td>
                    <td>#GR-4856</td>
                    <td>Payout</td>
                    <td><span class="badge badge-success">Sent</span></td>
                    <td>INR 28,900</td>
                  </tr>
                  <tr>
                    <td>TXN-7703</td>
                    <td>#GR-4849</td>
                    <td>Chargeback</td>
                    <td><span class="badge badge-danger">Dispute</span></td>
                    <td>INR 2,300</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Payout queue</h3>
              <span class="badge badge-warning">13 owners</span>
            </div>
            <div class="ticket-list">
              <div class="ticket">
                <div class="ticket-meta">
                  <strong>CityStay Homes</strong>
                  <span class="page-subtitle">INR 78,200 due</span>
                </div>
                <button class="btn btn-soft btn-xs">Review</button>
              </div>
              <div class="ticket">
                <div class="ticket-meta">
                  <strong>RideCraft Motors</strong>
                  <span class="page-subtitle">INR 32,480 due</span>
                </div>
                <button class="btn btn-soft btn-xs">Review</button>
              </div>
              <div class="ticket">
                <div class="ticket-meta">
                  <strong>GreenLeaf Rentals</strong>
                  <span class="page-subtitle">INR 18,920 due</span>
                </div>
                <button class="btn btn-soft btn-xs">Review</button>
              </div>
            </div>
            <div class="note-card" style="margin-top: 16px;">Auto payout runs at 5:30 PM daily for verified owners.</div>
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

