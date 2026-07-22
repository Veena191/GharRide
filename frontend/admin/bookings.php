<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Bookings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-bookings">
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
      <div class="sidebar-footer">Booking control room</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Bookings</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-search"></i> Search</button>
          <button class="btn btn-primary"><i class="fa fa-calendar"></i> New booking</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Booking pipeline</h1>
            <div class="page-subtitle">Filter by status, city, and category.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Today</span>
            <span class="pill">This week</span>
            <span class="pill">Refunds</span>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Quick filters</h3>
            <span class="badge badge-neutral">Live</span>
          </div>
          <form class="form-section">
            <div>
              <label>Status</label>
              <select class="form-control">
                <option>All</option>
                <option>Confirmed</option>
                <option>Pending</option>
                <option>Cancelled</option>
              </select>
            </div>
            <div>
              <label>Category</label>
              <select class="form-control">
                <option>All</option>
                <option>Homes</option>
                <option>Cars</option>
                <option>Bikes</option>
              </select>
            </div>
            <div>
              <label>City</label>
              <input class="form-control" placeholder="Search city" />
            </div>
            <div>
              <label>Date range</label>
              <input class="form-control" placeholder="10 Apr - 17 Apr" />
            </div>
          </form>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Bookings list</h3>
            <button class="btn btn-soft btn-xs">Export CSV</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Booking</th>
                  <th>Customer</th>
                  <th>Owner</th>
                  <th>Status</th>
                  <th>Schedule</th>
                  <th>Value</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>#GR-4881</td>
                  <td>Vani D.</td>
                  <td>Ajay Rentals</td>
                  <td><span class="badge badge-success">Confirmed</span></td>
                  <td>Apr 25, 10:00 AM</td>
                  <td>INR 2,600</td>
                </tr>
                <tr>
                  <td>#GR-4875</td>
                  <td>Suhani P.</td>
                  <td>HomeNest</td>
                  <td><span class="badge badge-warning">Pending</span></td>
                  <td>Apr 25, 12:30 PM</td>
                  <td>INR 6,400</td>
                </tr>
                <tr>
                  <td>#GR-4868</td>
                  <td>Ravi T.</td>
                  <td>RideCraft</td>
                  <td><span class="badge badge-danger">Cancelled</span></td>
                  <td>Apr 24, 06:00 PM</td>
                  <td>INR 1,120</td>
                </tr>
                <tr>
                  <td>#GR-4861</td>
                  <td>Ishita R.</td>
                  <td>CityStay</td>
                  <td><span class="badge badge-success">Confirmed</span></td>
                  <td>Apr 24, 02:00 PM</td>
                  <td>INR 9,800</td>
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

