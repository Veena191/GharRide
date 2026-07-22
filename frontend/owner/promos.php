<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner - Promos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-owner" data-page="owner-promos">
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
      <div class="sidebar-footer">Campaign planner</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Promos</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-bullhorn"></i> Templates</button>
          <button class="btn btn-primary"><i class="fa fa-plus"></i> New promo</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Promo campaigns</h1>
            <div class="page-subtitle">Drive demand with limited-time offers.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Active</span>
            <span class="pill">Scheduled</span>
            <span class="pill">Expired</span>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Running promos</h3>
              <span class="badge badge-success">3 active</span>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Usage</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>APRILSTAY</td>
                    <td>12% off</td>
                    <td>82/200</td>
                    <td><span class="badge badge-success">Live</span></td>
                  </tr>
                  <tr>
                    <td>CARWEEKEND</td>
                    <td>INR 300</td>
                    <td>41/120</td>
                    <td><span class="badge badge-success">Live</span></td>
                  </tr>
                  <tr>
                    <td>BIKERIDE</td>
                    <td>8% off</td>
                    <td>19/80</td>
                    <td><span class="badge badge-warning">Scheduled</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Create promo</h3>
              <span class="badge badge-neutral">Draft</span>
            </div>
            <form class="form-section">
              <div>
                <label>Promo code</label>
                <input class="form-control" placeholder="SPRINGSTAY" />
              </div>
              <div>
                <label>Discount type</label>
                <select class="form-control">
                  <option>Percentage</option>
                  <option>Flat amount</option>
                </select>
              </div>
              <div>
                <label>Value</label>
                <input class="form-control" placeholder="10" />
              </div>
              <div>
                <label>Max redemptions</label>
                <input class="form-control" placeholder="200" />
              </div>
              <div>
                <label>Start date</label>
                <input class="form-control" placeholder="2026-04-28" />
              </div>
              <div>
                <label>End date</label>
                <input class="form-control" placeholder="2026-05-10" />
              </div>
            </form>
            <button class="btn btn-primary" style="margin-top: 12px;">Save promo</button>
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

