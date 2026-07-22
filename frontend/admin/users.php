<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Admin - Users</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-admin" data-page="admin-users">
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
      <div class="sidebar-footer">User compliance dashboard</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Users</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-title="Filters" data-modal-body="Filter users by role, status, and city." data-modal-cta="Apply filters"><i class="fa fa-filter"></i> Filters</button>
          <button class="btn btn-primary" data-modal-title="Add user" data-modal-body="Create a new user profile and assign a role." data-modal-cta="Create user"><i class="fa fa-user-plus"></i> Add user</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>User management</h1>
            <div class="page-subtitle">Verify profiles, monitor activity, and resolve flags.</div>
          </div>
          <div class="pill-list">
            <span class="pill">All</span>
            <span class="pill">Verified</span>
            <span class="pill">Pending</span>
            <span class="pill">Suspended</span>
          </div>
        </div>

        <div class="card" style="margin-bottom: 18px;">
          <div class="card-header">
            <h3 class="card-title">Search users</h3>
          </div>
          <div class="form-section">
            <input class="form-control" id="adminUserSearch" placeholder="Search by name or email" />
            <button class="btn btn-primary" id="adminUserSearchBtn" type="button">Search</button>
          </div>
        </div>

        <div class="kpi-grid">
          <div class="kpi">
            <small>Verified users</small>
            <strong>42,980</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 84%"></div>
            </div>
          </div>
          <div class="kpi">
            <small>Pending KYC</small>
            <strong>1,120</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 22%"></div>
            </div>
          </div>
          <div class="kpi">
            <small>High risk</small>
            <strong>74</strong>
            <div class="progress-track">
              <div class="progress-fill" style="width: 8%"></div>
            </div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">User roster</h3>
              <span class="badge badge-neutral">Updated 5 mins ago</span>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Last active</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="adminUserResults">
                  <tr>
                    <td>Ritika Sharma</td>
                    <td>Customer</td>
                    <td>Indore</td>
                    <td><span class="badge badge-success">Verified</span></td>
                    <td>8 min ago</td>
                    <td>
                      <div class="table-actions">
                        <button class="btn btn-soft btn-xs">View</button>
                        <button class="btn btn-outline btn-xs">Flag</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>Rohit Mehta</td>
                    <td>Owner</td>
                    <td>Bhopal</td>
                    <td><span class="badge badge-warning">Pending</span></td>
                    <td>32 min ago</td>
                    <td>
                      <div class="table-actions">
                        <button class="btn btn-soft btn-xs">Review</button>
                        <button class="btn btn-outline btn-xs">Message</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>Samar P.</td>
                    <td>Customer</td>
                    <td>Pune</td>
                    <td><span class="badge badge-danger">Suspended</span></td>
                    <td>2 days ago</td>
                    <td>
                      <div class="table-actions">
                        <button class="btn btn-soft btn-xs">Inspect</button>
                        <button class="btn btn-outline btn-xs">Reinstate</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>Anisha K.</td>
                    <td>Owner</td>
                    <td>Delhi</td>
                    <td><span class="badge badge-success">Verified</span></td>
                    <td>1 hour ago</td>
                    <td>
                      <div class="table-actions">
                        <button class="btn btn-soft btn-xs">View</button>
                        <button class="btn btn-outline btn-xs">Audit</button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Segment highlights</h3>
              <button class="btn btn-soft btn-xs">Download</button>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>New owners this week</span>
                <span class="badge badge-success">+128</span>
              </div>
              <div class="action-item">
                <span>Repeat customers</span>
                <span class="badge badge-neutral">64%</span>
              </div>
              <div class="action-item">
                <span>High value renters</span>
                <span class="badge badge-warning">312</span>
              </div>
            </div>
            <div class="note-card" style="margin-top: 18px;">
              Priority follow-up: 38 users awaiting document review for more than 48 hours.
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script src="../assets/js/admin-auth.js"></script>
  <script>
    (function () {
      var btn = document.getElementById('adminUserSearchBtn');
      var input = document.getElementById('adminUserSearch');
      var body = document.getElementById('adminUserResults');

      function renderRows(items) {
        if (!body) return;
        if (!items || !items.length) {
          body.innerHTML = '<tr><td colspan="6">No users found.</td></tr>';
          return;
        }
        body.innerHTML = items.map(function (row) {
          return '<tr>' +
            '<td>' + row.first_name + ' ' + row.last_name + '</td>' +
            '<td>Customer</td>' +
            '<td>' + (row.city || '-') + '</td>' +
            '<td><span class="badge badge-success">Active</span></td>' +
            '<td>Just now</td>' +
            '<td><div class="table-actions"><button class="btn btn-soft btn-xs">View</button></div></td>' +
          '</tr>';
        }).join('');
      }

      if (btn) {
        btn.addEventListener('click', function () {
          var q = input ? input.value.trim() : '';
          fetch('../../backend/api/search_users.php?q=' + encodeURIComponent(q))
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
        });
      }
    })();
  </script>
</body>
</html>

