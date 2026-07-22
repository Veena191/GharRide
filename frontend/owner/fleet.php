<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner - Fleet</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-owner" data-page="owner-fleet">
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
      <div class="sidebar-footer">Fleet and listings</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Fleet</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-title="Bulk update" data-modal-body="Upload a CSV to update pricing, availability, and listing status in bulk." data-modal-cta="Upload file"><i class="fa fa-upload"></i> Bulk update</button>
          <button class="btn btn-primary" data-modal-title="Add listing" data-modal-body="Add a new home or vehicle listing with details, photos, and rates." data-modal-cta="Create listing"><i class="fa fa-plus"></i> Add listing</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Listings</h1>
            <div class="page-subtitle">Manage homes and vehicles from one place.</div>
          </div>
          <div class="pill-list">
            <span class="pill">All</span>
            <span class="pill">Active</span>
            <span class="pill">Paused</span>
            <span class="pill">Needs update</span>
          </div>
        </div>

        <div class="card" style="margin-bottom: 18px;">
          <div class="card-header">
            <h3 class="card-title">Search listings</h3>
          </div>
          <div class="form-section">
            <input class="form-control" id="ownerListingSearch" placeholder="Search by listing name" />
            <button class="btn btn-primary" id="ownerListingSearchBtn" type="button">Search</button>
          </div>
        </div>

        <div class="listing-grid" id="ownerListingResults">
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=800" alt="Home" />
            <div class="listing-card-body">
              <strong>Indore Studio</strong>
              <div class="listing-meta">
                <span>Homes</span>
                <span class="badge badge-success">Active</span>
              </div>
              <div class="listing-meta">
                <span>INR 1,200/night</span>
                <span>92% occupancy</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?w=800" alt="Vehicle" />
            <div class="listing-card-body">
              <strong>Innova Crysta</strong>
              <div class="listing-meta">
                <span>Cars</span>
                <span class="badge badge-warning">Review</span>
              </div>
              <div class="listing-meta">
                <span>INR 2,800/day</span>
                <span>78% utilization</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=800" alt="Apartment" />
            <div class="listing-card-body">
              <strong>Pune 2BHK</strong>
              <div class="listing-meta">
                <span>Homes</span>
                <span class="badge badge-success">Active</span>
              </div>
              <div class="listing-meta">
                <span>INR 2,100/night</span>
                <span>88% occupancy</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1471478331149-c72f17e33c73?w=800" alt="Bike" />
            <div class="listing-card-body">
              <strong>Royal Enfield</strong>
              <div class="listing-meta">
                <span>Bikes</span>
                <span class="badge badge-success">Active</span>
              </div>
              <div class="listing-meta">
                <span>INR 650/day</span>
                <span>83% utilization</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card" style="margin-top: 24px;">
          <div class="card-header">
            <h3 class="card-title">Listing health</h3>
            <span class="badge badge-warning">3 items need attention</span>
          </div>
          <div class="action-list">
            <div class="action-item">
              <span>Upload updated photos for Indore Studio</span>
              <button class="btn btn-soft btn-xs">Fix</button>
            </div>
            <div class="action-item">
              <span>Add price for weekend nights</span>
              <button class="btn btn-soft btn-xs">Update</button>
            </div>
            <div class="action-item">
              <span>Insurance renewal for Innova Crysta</span>
              <button class="btn btn-soft btn-xs">Renew</button>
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
  <script>
    (function () {
      var btn = document.getElementById('ownerListingSearchBtn');
      var input = document.getElementById('ownerListingSearch');
      var grid = document.getElementById('ownerListingResults');

      function renderCards(items) {
        if (!grid) return;
        if (!items || !items.length) {
          grid.innerHTML = '<div class="note-card">No listings found.</div>';
          return;
        }
        grid.innerHTML = items.map(function (item) {
          return '<div class="listing-card">' +
            '<img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=800" alt="Listing" />' +
            '<div class="listing-card-body">' +
            '<strong>' + item.title + '</strong>' +
            '<div class="listing-meta"><span>' + item.listing_type + '</span><span class="badge badge-success">' + item.status + '</span></div>' +
            '<div class="listing-meta"><span>INR ' + item.price_amount + '/' + item.price_unit + '</span><span>' + item.city + '</span></div>' +
            '</div></div>';
        }).join('');
      }

      function runSearch() {
        var q = input ? input.value.trim() : '';
        fetch('../../backend/api/search_listings_owner.php?q=' + encodeURIComponent(q))
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (!data.success) {
              window.ghrAlert('Search failed', data.message || 'Please try again.', 'error');
              return;
            }
            renderCards(data.results);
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

