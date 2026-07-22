<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner - Bookings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-owner" data-page="owner-bookings">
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
      <div class="sidebar-footer">Booking calendar</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Bookings</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-title="Filters" data-modal-body="Filter bookings by date range, listing, status, and payment state." data-modal-cta="Apply filters"><i class="fa fa-filter"></i> Filters</button>
          <button class="btn btn-primary" data-modal-title="Add booking" data-modal-body="Create a manual booking with guest details and payment status." data-modal-cta="Create booking"><i class="fa fa-calendar"></i> Add booking</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Booking calendar</h1>
            <div class="page-subtitle">Plan check-ins, vehicle pickup, and cleaning gaps.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Week view</span>
            <span class="pill">Month view</span>
            <span class="pill">Requests</span>
          </div>
        </div>

        <div class="card" style="margin-bottom: 18px;">
          <div class="card-header">
            <h3 class="card-title">Search bookings</h3>
          </div>
          <div class="form-section">
            <input class="form-control" id="ownerBookingSearch" placeholder="Search by guest or listing" />
            <button class="btn btn-primary" id="ownerBookingSearchBtn" type="button">Search</button>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Weekly occupancy</h3>
              <span class="badge badge-success">84% filled</span>
            </div>
            <div class="chart-bars">
              <div class="bar" style="height: 70%"></div>
              <div class="bar" style="height: 82%"></div>
              <div class="bar" style="height: 65%"></div>
              <div class="bar" style="height: 90%"></div>
              <div class="bar" style="height: 74%"></div>
              <div class="bar" style="height: 60%"></div>
              <div class="bar" style="height: 55%"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Alerts</h3>
              <span class="badge badge-warning">3 pending</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>2 late check-in requests</span>
                <span class="badge badge-warning">Review</span>
              </div>
              <div class="action-item">
                <span>1 vehicle swap needed</span>
                <span class="badge badge-danger">Urgent</span>
              </div>
              <div class="action-item">
                <span>Cleaning slot conflict</span>
                <span class="badge badge-neutral">Resolve</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Bookings list</h3>
            <button class="btn btn-soft btn-xs">Export</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Guest</th>
                  <th>Listing</th>
                  <th>Dates</th>
                  <th>Status</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody id="ownerBookingResults">
                <tr>
                  <td>Meera K.</td>
                  <td>Indore Studio</td>
                  <td>Apr 26 - Apr 29</td>
                  <td><span class="badge badge-success">Confirmed</span></td>
                  <td>INR 6,300</td>
                </tr>
                <tr>
                  <td>Ravi T.</td>
                  <td>Swift Dzire</td>
                  <td>Apr 27</td>
                  <td><span class="badge badge-warning">Pending</span></td>
                  <td>INR 1,050</td>
                </tr>
                <tr>
                  <td>Aditi M.</td>
                  <td>Pune 2BHK</td>
                  <td>Apr 30 - May 02</td>
                  <td><span class="badge badge-success">Confirmed</span></td>
                  <td>INR 8,400</td>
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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      var btn = document.getElementById('ownerBookingSearchBtn');
      var input = document.getElementById('ownerBookingSearch');
      var body = document.getElementById('ownerBookingResults');

      function renderRows(items) {
        if (!body) return;
        if (!items || !items.length) {
          body.innerHTML = '<tr><td colspan="5">No results found.</td></tr>';
          return;
        }
        body.innerHTML = items.map(function (row) {
          return '<tr>' +
            '<td>' + row.first_name + ' ' + row.last_name + '</td>' +
            '<td>' + row.title + '</td>' +
            '<td>' + row.check_in + ' - ' + row.check_out + '</td>' +
            '<td><span class="badge badge-neutral">' + row.status + '</span></td>' +
            '<td>INR ' + row.total_amount + '</td>' +
          '</tr>';
        }).join('');
      }

      function runSearch() {
        var q = input ? input.value.trim() : '';
        fetch('../../backend/api/search_bookings.php?q=' + encodeURIComponent(q))
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (!data.success) {
              window.ghrAlert('Search failed', data.message || 'Please try again.', 'error');
              return;
            }
            renderRows(data.results);
          })
          .catch(function () {
            window.ghrAlert('Search error', 'Please try again.', 'error');
          });
      }

      if (btn) {
        btn.addEventListener('click', runSearch);
      }

      runSearch();
    })();
  </script>
</body>
</html>

