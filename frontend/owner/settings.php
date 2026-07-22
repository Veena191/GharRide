<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner - Settings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-owner" data-page="owner-settings">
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
      <div class="sidebar-footer">Account settings</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Settings</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-body="Two-factor authentication, password and session settings."><i class="fa fa-shield"></i> Security</button>
          <button class="btn btn-primary" data-modal-body="Your changes are saved for this preview session."><i class="fa fa-save"></i> Save</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Account settings</h1>
            <div class="page-subtitle">Manage profile, payout method, and notifications.</div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Business profile</h3>
              <span class="badge badge-neutral">Owner</span>
            </div>
            <form class="form-section">
              <div>
                <label>Business name</label>
                <input class="form-control" value="CityStay Homes" />
              </div>
              <div>
                <label>Primary contact</label>
                <input class="form-control" value="Meera Singh" />
              </div>
              <div>
                <label>Email</label>
                <input class="form-control" value="owner@gharride.com" />
              </div>
              <div>
                <label>Phone</label>
                <input class="form-control" value="+91 99888 77665" />
              </div>
              <div>
                <label>City</label>
                <input class="form-control" value="Indore" />
              </div>
              <div>
                <label>Support hours</label>
                <input class="form-control" value="09:00 AM - 08:00 PM" />
              </div>
            </form>
          </div>

          <div>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Payout method</h3>
                <span class="badge badge-success">Verified</span>
              </div>
              <form class="form-section">
                <div>
                  <label>Bank name</label>
                  <input class="form-control" value="HDFC" />
                </div>
                <div>
                  <label>Account number</label>
                  <input class="form-control" value="XXXX-1624" />
                </div>
                <div>
                  <label>IFSC</label>
                  <input class="form-control" value="HDFC000103" />
                </div>
                <div>
                  <label>UPI ID</label>
                  <input class="form-control" value="citystay@upi" />
                </div>
              </form>
            </div>
            <div class="card" style="margin-top: 18px;">
              <div class="card-header">
                <h3 class="card-title">Notifications</h3>
              </div>
              <div class="action-list">
                <div class="action-item">
                  <span>New booking alerts</span>
                  <span class="badge badge-success">On</span>
                </div>
                <div class="action-item">
                  <span>Driver updates</span>
                  <span class="badge badge-success">On</span>
                </div>
                <div class="action-item">
                  <span>Marketing tips</span>
                  <span class="badge badge-neutral">Off</span>
                </div>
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
</body>
</html>

