<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Customer - Booking</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
  <style>
    .payment-panel {
      display: none;
    }

    .payment-panel.is-visible {
      display: block;
      animation: slideFadeIn 0.35s ease;
    }

    .payment-note {
      background: rgba(201, 168, 76, 0.18);
      border: 1px solid rgba(201, 168, 76, 0.35);
      color: var(--ink);
    }

    @keyframes slideFadeIn {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="role-customer" data-page="customer-booking">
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
      <div class="sidebar-footer">Secure booking</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Book now</div>
        <div class="topbar-actions">
          <button class="btn btn-soft"><i class="fa fa-map"></i> Map view</button>
          <button class="btn btn-primary" id="confirmBookingBtn" data-modal="false" type="button">
            <i class="fa fa-check"></i> Confirm
          </button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Complete your booking</h1>
            <div class="page-subtitle">Review details, add extras, and confirm payment.</div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Steps</h3>
            <span class="badge badge-neutral" id="bookingStatus">In progress</span>
          </div>
          <div class="stepper">
            <div class="step">1. Select listing</div>
            <div class="step">2. Choose schedule</div>
            <div class="step">3. Review and pay</div>
          </div>
        </div>

        <div id="bookingNotice" class="note-card payment-note" style="display: none;"></div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Trip details</h3>
            </div>
            <form class="form-section">
              <div>
                <label>Listing</label>
                <input class="form-control" id="listingTitle" value="Calm 1BHK in Vijay Nagar" />
                <input type="hidden" id="listingId" value="1" />
              </div>
              <div>
                <label>Check-in</label>
                <input class="form-control" id="checkIn" value="Apr 27, 2026" />
              </div>
              <div>
                <label>Check-out</label>
                <input class="form-control" id="checkOut" value="Apr 29, 2026" />
              </div>
              <div>
                <label>Guests</label>
                <select class="form-control js-select2" id="guestCount">
                  <option>2 guests</option>
                  <option>3 guests</option>
                  <option>4 guests</option>
                </select>
              </div>
              <div>
                <label>Add-ons</label>
                <select class="form-control js-select2" id="addonSelect">
                  <option>Airport pickup</option>
                  <option>Bike rental</option>
                  <option>Extra linens</option>
                </select>
              </div>
              <div>
                <label>Special requests</label>
                <input class="form-control" placeholder="Any requests for the owner" />
              </div>
            </form>
          </div>

          <div>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Price summary</h3>
              </div>
              <div class="action-list">
                <div class="action-item">
                  <span>Base fare (2 nights)</span>
                  <span>INR 3,600</span>
                </div>
                <div class="action-item">
                  <span>Cleaning fee</span>
                  <span>INR 450</span>
                </div>
                <div class="action-item">
                  <span>Service fee</span>
                  <span>INR 260</span>
                </div>
                <div class="action-item">
                  <span>Total</span>
                  <strong>INR 4,310</strong>
                </div>
              </div>
                <button class="btn btn-primary" id="proceedPaymentBtn" data-modal="false" type="button" style="margin-top: 12px; width: 100%;">
                  Proceed to payment
                </button>
            </div>
              <div class="card payment-panel" id="paymentPanel" style="margin-top: 18px;">
                <div class="card-header">
                  <h3 class="card-title">Secure pre-payment</h3>
                  <span class="badge badge-warning">Advance required</span>
                </div>
                <p class="page-subtitle">An advance payment is required before we confirm your booking.</p>
                <div class="action-list">
                  <div class="action-item">
                    <span>Booking</span>
                    <span>#GR-5124</span>
                  </div>
                  <div class="action-item">
                    <span>Listing</span>
                    <span>Calm 1BHK in Vijay Nagar</span>
                  </div>
                  <div class="action-item">
                    <span>Total</span>
                    <strong>INR 4,310</strong>
                  </div>
                  <div class="action-item">
                    <span>Advance to pay now</span>
                    <strong>INR 1,300</strong>
                  </div>
                  <div class="action-item">
                    <span>Balance due at check-in</span>
                    <span>INR 3,010</span>
                  </div>
                </div>
                <form class="form-section" style="margin-top: 14px;">
                  <div>
                    <label>Payment method</label>
                    <select class="form-control js-select2" id="paymentMethod">
                      <option>UPI</option>
                      <option>Card</option>
                      <option>Netbanking</option>
                    </select>
                  </div>
                  <div>
                    <label>UPI / Reference ID</label>
                    <input class="form-control" id="paymentRef" placeholder="yourname@upi" />
                  </div>
                </form>
                <div class="note-card payment-note" style="margin-top: 12px;">
                  Pre-payment is mandatory to lock in your dates. Booking is confirmed after advance payment.
                </div>
                <button class="btn btn-primary" id="payAdvanceBtn" data-modal="false" type="button" style="margin-top: 12px; width: 100%;">
                  Pay advance &amp; confirm booking
                </button>
              </div>
            <div class="card" style="margin-top: 18px;">
              <div class="card-header">
                <h3 class="card-title">Owner notes</h3>
              </div>
              <p class="page-subtitle">Check-in after 2 PM. Please carry a valid ID.</p>
              <div class="note-card">Free cancellation up to 24 hours before check-in.</div>
            </div>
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
      var proceedBtn = document.getElementById('proceedPaymentBtn');
      var confirmBtn = document.getElementById('confirmBookingBtn');
      var payBtn = document.getElementById('payAdvanceBtn');
      var paymentPanel = document.getElementById('paymentPanel');
      var notice = document.getElementById('bookingNotice');
      var status = document.getElementById('bookingStatus');

      function showPayment(message) {
        if (paymentPanel) {
          paymentPanel.classList.add('is-visible');
          setTimeout(function () {
            paymentPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }, 100);
        }
        if (notice) {
          notice.style.display = 'block';
          notice.textContent = message || 'Pre-payment is required before your booking can be confirmed.';
        }
      }

      if (proceedBtn) {
        proceedBtn.addEventListener('click', function () {
          showPayment('Please complete the advance payment to confirm your booking.');
        });
      }

      if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
          showPayment('Advance payment is required before confirmation. Complete payment to proceed.');
        });
      }

      if (payBtn) {
        payBtn.addEventListener('click', function () {
          var payload = {
            listing_id: document.getElementById('listingId').value,
            check_in: document.getElementById('checkIn').value,
            check_out: document.getElementById('checkOut').value,
            guests: document.getElementById('guestCount').value,
            total_amount: 4310,
            payment_method: document.getElementById('paymentMethod').value,
            payment_ref: document.getElementById('paymentRef').value
          };

          fetch('../../backend/api/booking_create.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (!data.success) {
              window.ghrAlert('Booking failed', data.message || 'Please try again.', 'error');
              return;
            }
            if (notice) {
              notice.style.display = 'block';
              notice.textContent = 'Payment received. Your booking is confirmed and ready in Trips.';
            }
            if (status) {
              status.textContent = 'Confirmed';
              status.classList.remove('badge-neutral', 'badge-warning');
              status.classList.add('badge-success');
            }
            payBtn.disabled = true;
            payBtn.textContent = 'Advance paid';
            window.ghrAlert('Booking confirmed', 'Your booking has been created successfully.', 'success');
          })
          .catch(function () {
            window.ghrAlert('Booking error', 'Please try again.', 'error');
          });
        });
      }

      if (window.jQuery && jQuery.fn.select2) {
        jQuery('.js-select2').select2({ minimumResultsForSearch: Infinity });
      }
    })();
  </script>
</body>
</html>

