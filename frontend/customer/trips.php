<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Customer - Trips</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-customer" data-page="customer-trips">
  <div class="overlay"></div>
  <div class="layout">
    <aside class="sidebar">
      <div>
        <div class="logo">Ghar<span>Ride</span></div>
        <div class="role-badge"><span class="role-dot"></span>Customer</div>
      </div>
      <nav class="sidebar-nav">
        <a href="index.php" data-page="customer-home"><i class="fa fa-compass"></i>Explore</a>
        <a href="booking.php" data-page="customer-booking"><i class="fa fa-calendar"></i>Book now</a>
        <a href="trips.php" data-page="customer-trips"><i class="fa fa-suitcase"></i>Trips</a>
        <a href="payments.php" data-page="customer-payments"><i class="fa fa-credit-card"></i>Payments</a>
        <a href="profile.php" data-page="customer-profile"><i class="fa fa-user"></i>Profile</a>
        <a href="support.php" data-page="customer-support"><i class="fa fa-life-ring"></i>Support</a>
      </nav>
      <div class="sidebar-footer">Your travel history</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Trips</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-filter"></i> Filter</button>
          <button class="btn btn-primary"><i class="fa fa-repeat"></i> Rebook</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Upcoming trips</h1>
            <div class="page-subtitle">All your confirmed stays and rides.</div>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="media-row">
              <div class="media-avatar"><i class="fa fa-home"></i></div>
              <div>
                <strong>Indore Studio</strong>
                <div class="page-subtitle">Apr 27 - Apr 29 · 2 guests</div>
              </div>
            </div>
            <div class="pill-list" style="margin-top: 12px;">
              <span class="pill">Self check-in</span>
              <span class="pill">Wi-Fi</span>
              <span class="pill">Kitchen</span>
            </div>
          </div>
          <div class="card">
            <div class="media-row">
              <div class="media-avatar"><i class="fa fa-car"></i></div>
              <div>
                <strong>Swift Dzire Ride</strong>
                <div class="page-subtitle">Apr 30 · 9:00 AM - 6:00 PM</div>
              </div>
            </div>
            <div class="pill-list" style="margin-top: 12px;">
              <span class="pill">Full fuel</span>
              <span class="pill">Driver included</span>
            </div>
          </div>
        </div>

        <div class="card" style="margin-top: 24px;">
          <div class="card-header">
            <h3 class="card-title">Past trips</h3>
            <button class="btn btn-soft btn-xs">Download invoices</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Booking</th>
                  <th>Type</th>
                  <th>Dates</th>
                  <th>Status</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>#GR-4741</td>
                  <td>Home stay</td>
                  <td>Mar 10 - Mar 12</td>
                  <td><span class="badge badge-success">Completed</span></td>
                  <td>INR 5,200</td>
                </tr>
                <tr>
                  <td>#GR-4698</td>
                  <td>Car rental</td>
                  <td>Feb 24</td>
                  <td><span class="badge badge-success">Completed</span></td>
                  <td>INR 1,300</td>
                </tr>
                <tr>
                  <td>#GR-4620</td>
                  <td>Bike rental</td>
                  <td>Jan 15</td>
                  <td><span class="badge badge-neutral">Reviewed</span></td>
                  <td>INR 620</td>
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

