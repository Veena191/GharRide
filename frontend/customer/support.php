<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Customer - Support</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-customer" data-page="customer-support">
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
      <div class="sidebar-footer">Help center</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Support</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-comment"></i> Live chat</button>
          <button class="btn btn-primary"><i class="fa fa-envelope"></i> New ticket</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Need help?</h1>
            <div class="page-subtitle">We are here 24/7 to help with stays and rides.</div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Quick topics</h3>
              <span class="badge badge-neutral">Popular</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Cancel or modify a booking</span>
                <button class="btn btn-soft btn-xs">View</button>
              </div>
              <div class="action-item">
                <span>Refund status</span>
                <button class="btn btn-soft btn-xs">View</button>
              </div>
              <div class="action-item">
                <span>Safety tips and support</span>
                <button class="btn btn-soft btn-xs">View</button>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Create a ticket</h3>
              <span class="badge badge-success">Avg response 12 min</span>
            </div>
            <form class="form-section">
              <div>
                <label>Booking ID</label>
                <input class="form-control" placeholder="GR-4875" />
              </div>
              <div>
                <label>Issue type</label>
                <select class="form-control">
                  <option>Payment</option>
                  <option>Check-in</option>
                  <option>Vehicle issue</option>
                  <option>Safety</option>
                </select>
              </div>
              <div>
                <label>Message</label>
                <textarea class="form-control" rows="4" placeholder="Describe the issue"></textarea>
              </div>
            </form>
            <button class="btn btn-primary" style="margin-top: 12px;">Submit ticket</button>
          </div>
        </div>

        <div class="card" style="margin-top: 24px;">
          <div class="card-header">
            <h3 class="card-title">Recent tickets</h3>
            <button class="btn btn-soft btn-xs">View all</button>
          </div>
          <div class="ticket-list">
            <div class="ticket">
              <div class="ticket-meta">
                <strong>#SUP-2134 Refund follow-up</strong>
                <span class="page-subtitle">Processing</span>
              </div>
              <span class="badge badge-warning">Open</span>
            </div>
            <div class="ticket">
              <div class="ticket-meta">
                <strong>#SUP-2108 Driver delay</strong>
                <span class="page-subtitle">Resolved</span>
              </div>
              <span class="badge badge-success">Closed</span>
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

