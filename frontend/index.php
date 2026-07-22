<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Frontend Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/gharride-core.css" />
  <link rel="stylesheet" href="assets/css/gharride-dashboard.css" />
</head>
<body>
  <div class="page" style="max-width: 1100px; margin: 0 auto;">
    <div class="page-header">
      <div>
        <h1>GharRide Frontend Portal</h1>
        <div class="page-subtitle">Choose a role to preview the full frontend experience.</div>
      </div>
      <a class="btn btn-outline" href="../gharride_landing.php">View Landing Page</a>
    </div>

    <div class="section-grid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Admin Console</h3>
          <span class="badge badge-warning">Operations</span>
        </div>
        <p class="page-subtitle">Platform monitoring, pricing, payments, and support.</p>
        <a class="btn btn-primary" href="admin/index.php">Open Admin</a>
      </div>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Site Owner Dashboard</h3>
          <span class="badge badge-success">Portfolio</span>
        </div>
        <p class="page-subtitle">Manage listings, drivers, bookings, and earnings.</p>
        <a class="btn btn-primary" href="owner/index.php">Open Owner</a>
      </div>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Customer Experience</h3>
          <span class="badge badge-neutral">Bookings</span>
        </div>
        <p class="page-subtitle">Explore listings, book trips, and manage profiles.</p>
        <a class="btn btn-primary" href="customer/index.php">Open Customer</a>
      </div>
    </div>

    <div class="card" style="margin-top: 24px;">
      <div class="card-header">
        <h3 class="card-title">What is included</h3>
        <span class="badge badge-neutral">Frontend only</span>
      </div>
      <div class="stepper">
        <div class="step">Admin: users, drivers, vehicles, bookings, pricing, payments, reports, support</div>
        <div class="step">Owner: fleet, drivers, bookings, earnings, promos, settings</div>
        <div class="step">Customer: explore, booking flow, trips, payments, profile, support</div>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="assets/js/gharride-ui.js"></script>
</body>
</html>

