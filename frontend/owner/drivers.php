<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner - Drivers</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-owner" data-page="owner-drivers">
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
      <div class="sidebar-footer">Driver management</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Drivers</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-title="Invite driver" data-modal-body="Send an invite to a driver with shift details and onboarding steps." data-modal-cta="Send invite"><i class="fa fa-envelope"></i> Invite driver</button>
          <button class="btn btn-primary" data-modal-title="Add driver" data-modal-body="Add driver profile info, documents, and assign a vehicle." data-modal-cta="Add details"><i class="fa fa-plus"></i> Add driver</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Driver team</h1>
            <div class="page-subtitle">Assign vehicles, track shifts, and monitor ratings.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Active</span>
            <span class="pill">On leave</span>
            <span class="pill">New</span>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Team stats</h3>
              <span class="badge badge-success">Stable</span>
            </div>
            <div class="kpi">
              <small>Active drivers</small>
              <strong>12</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 70%"></div>
              </div>
            </div>
            <div class="kpi" style="margin-top: 12px;">
              <small>Average rating</small>
              <strong>4.8</strong>
              <div class="progress-track">
                <div class="progress-fill" style="width: 86%"></div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Shift coverage</h3>
              <span class="badge badge-warning">Evening gap</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Morning shift</span>
                <span class="badge badge-success">Filled</span>
              </div>
              <div class="action-item">
                <span>Afternoon shift</span>
                <span class="badge badge-success">Filled</span>
              </div>
              <div class="action-item">
                <span>Evening shift</span>
                <span class="badge badge-warning">Need 2 drivers</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Driver roster</h3>
            <button class="btn btn-soft btn-xs" data-modal-title="Assign vehicles" data-modal-body="Map drivers to vehicles, routes, and shift timings." data-modal-cta="Assign">Assign vehicles</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Vehicle</th>
                  <th>Shift</th>
                  <th>Status</th>
                  <th>Rating</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Rajesh T.</td>
                  <td>Swift Dzire</td>
                  <td>Morning</td>
                  <td><span class="badge badge-success">Active</span></td>
                  <td>4.9</td>
                </tr>
                <tr>
                  <td>Neha P.</td>
                  <td>Innova</td>
                  <td>Afternoon</td>
                  <td><span class="badge badge-success">Active</span></td>
                  <td>4.8</td>
                </tr>
                <tr>
                  <td>Arun R.</td>
                  <td>Baleno</td>
                  <td>Evening</td>
                  <td><span class="badge badge-warning">Standby</span></td>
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
</body>
</html>

