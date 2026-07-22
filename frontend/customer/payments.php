<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Customer - Payments</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
</head>
<body class="role-customer" data-page="customer-payments">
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
      <div class="sidebar-footer">Billing center</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Payments</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-modal-title="Add payment method" data-modal-body="Add a new card or UPI ID for faster checkout." data-modal-cta="Add method"><i class="fa fa-plus"></i> Add method</button>
          <button class="btn btn-primary" data-modal-title="Statements" data-modal-body="Download your payment statements for tax or reimbursement." data-modal-cta="Download"><i class="fa fa-download"></i> Statements</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Payment methods</h1>
            <div class="page-subtitle">Securely manage cards, UPI, and wallets.</div>
          </div>
        </div>

        <div class="section-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Saved cards</h3>
              <span class="badge badge-success">Primary</span>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>HDFC Platinum - 1624</span>
                <span class="badge badge-success">Default</span>
              </div>
              <div class="action-item">
                <span>ICICI Ruby - 8821</span>
                <span class="badge badge-neutral">Backup</span>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">UPI and wallets</h3>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>priya@upi</span>
                <span class="badge badge-success">Verified</span>
              </div>
              <div class="action-item">
                <span>Paytm Wallet</span>
                <span class="badge badge-neutral">Linked</span>
              </div>
            </div>
            <button class="btn btn-soft" style="margin-top: 12px;" data-modal-title="Add wallet" data-modal-body="Link a new UPI ID or wallet to your account." data-modal-cta="Link wallet">Add new</button>
          </div>
        </div>

        <div class="card" style="margin-top: 24px;">
          <div class="card-header">
            <h3 class="card-title">Billing history</h3>
            <button class="btn btn-soft btn-xs">Download</button>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Booking</th>
                  <th>Method</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Apr 20</td>
                  <td>#GR-4741</td>
                  <td>UPI</td>
                  <td>INR 5,200</td>
                  <td><span class="badge badge-success">Paid</span></td>
                </tr>
                <tr>
                  <td>Mar 10</td>
                  <td>#GR-4698</td>
                  <td>Card</td>
                  <td>INR 1,300</td>
                  <td><span class="badge badge-success">Paid</span></td>
                </tr>
                <tr>
                  <td>Feb 02</td>
                  <td>#GR-4620</td>
                  <td>Wallet</td>
                  <td>INR 620</td>
                  <td><span class="badge badge-neutral">Settled</span></td>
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

