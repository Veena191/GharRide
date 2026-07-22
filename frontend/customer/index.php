<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Customer - Explore</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
</head>
<body class="role-customer" data-page="customer-home">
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
      <div class="sidebar-footer">Welcome back, Priya</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Explore</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-map-marker"></i> Indore</button>
          <button class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
        </div>
      </header>

      <section class="page">
        <div class="hero-block">
          <div class="hero-title">Find homes and rides without brokers.</div>
          <div class="hero-subtitle">Search verified listings from trusted owners. Book instantly and travel stress-free.</div>
          <div class="search-panel">
            <input class="form-control" id="searchCity" placeholder="Where are you going?" />
            <select class="form-control js-select2" id="searchType">
              <option>Homes</option>
              <option>Cars</option>
              <option>Bikes</option>
            </select>
            <input class="form-control" id="searchCheckIn" placeholder="Check-in" />
            <input class="form-control" id="searchCheckOut" placeholder="Check-out" />
            <button class="btn btn-primary" id="searchBtn">Search</button>
          </div>
        </div>

        <div class="page-header" style="margin-top: 24px;">
          <div>
            <h1>Popular picks</h1>
            <div class="page-subtitle">Hand-picked stays and rides in your city.</div>
          </div>
          <div class="pill-list">
            <span class="pill">Featured</span>
            <span class="pill">Top rated</span>
            <span class="pill">Budget</span>
          </div>
        </div>

        <div class="listing-grid" id="listingResults">
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=800" alt="Stay" />
            <div class="listing-card-body">
              <strong>Calm 1BHK in Vijay Nagar</strong>
              <div class="listing-meta">
                <span>INR 1,800/night</span>
                <span class="badge badge-success">4.9</span>
              </div>
              <div class="listing-meta">
                <span>Entire home</span>
                <span>2 guests</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1493238792000-8113da705763?w=800" alt="Car" />
            <div class="listing-card-body">
              <strong>Swift Dzire with driver</strong>
              <div class="listing-meta">
                <span>INR 1,150/day</span>
                <span class="badge badge-success">4.8</span>
              </div>
              <div class="listing-meta">
                <span>Car rental</span>
                <span>Free fuel plan</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=800" alt="Apartment" />
            <div class="listing-card-body">
              <strong>City view 2BHK</strong>
              <div class="listing-meta">
                <span>INR 2,300/night</span>
                <span class="badge badge-success">4.7</span>
              </div>
              <div class="listing-meta">
                <span>Entire home</span>
                <span>4 guests</span>
              </div>
            </div>
          </div>
          <div class="listing-card">
            <img src="https://images.unsplash.com/photo-1471478331149-c72f17e33c73?w=800" alt="Bike" />
            <div class="listing-card-body">
              <strong>Royal Enfield Classic</strong>
              <div class="listing-meta">
                <span>INR 650/day</span>
                <span class="badge badge-success">4.8</span>
              </div>
              <div class="listing-meta">
                <span>Bike rental</span>
                <span>Helmet included</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card" style="margin-top: 24px;">
          <div class="card-header">
            <h3 class="card-title">How it works</h3>
            <span class="badge badge-neutral">3 steps</span>
          </div>
          <div class="stepper">
            <div class="step">1. Search verified listings</div>
            <div class="step">2. Book instantly and pay securely</div>
            <div class="step">3. Check in or ride with support</div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      if (window.jQuery && jQuery.fn.select2) {
        jQuery('.js-select2').select2({ minimumResultsForSearch: Infinity });
      }

      var searchBtn = document.getElementById('searchBtn');
      var cityInput = document.getElementById('searchCity');
      var typeSelect = document.getElementById('searchType');
      var results = document.getElementById('listingResults');

      function renderResults(items) {
        if (!results) return;
        if (!items || !items.length) {
          results.innerHTML = '<div class="note-card">No listings found. Try a different search.</div>';
          return;
        }
        results.innerHTML = items.map(function (item) {
          return (
            '<div class="listing-card">' +
            '  <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=800" alt="Listing" />' +
            '  <div class="listing-card-body">' +
            '    <strong>' + item.title + '</strong>' +
            '    <div class="listing-meta"><span>INR ' + item.price_amount + '/' + item.price_unit + '</span><span class="badge badge-success">4.8</span></div>' +
            '    <div class="listing-meta"><span>' + item.listing_type + '</span><span>' + item.city + '</span></div>' +
            '  </div>' +
            '</div>'
          );
        }).join('');
      }

      if (searchBtn) {
        searchBtn.addEventListener('click', function () {
          var city = cityInput ? cityInput.value.trim() : '';
          var type = typeSelect ? typeSelect.value.toLowerCase() : 'all';
          var typeParam = type === 'homes' ? 'home' : (type === 'cars' ? 'car' : (type === 'bikes' ? 'bike' : 'all'));

          var url = '../../backend/api/search_listings.php?q=' + encodeURIComponent(city) + '&type=' + encodeURIComponent(typeParam) + '&city=' + encodeURIComponent(city);
          fetch(url)
            .then(function (res) { return res.json(); })
            .then(function (data) {
              if (!data.success) {
                window.ghrAlert('Search failed', data.message || 'Try again later.', 'error');
                return;
              }
              renderResults(data.results);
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

