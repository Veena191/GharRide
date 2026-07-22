<?php
  $config = require __DIR__ . '/../../backend/config/config.php';
  $plan = isset($_GET['plan']) ? trim($_GET['plan']) : 'Owner Plan';
  $amountRaw = isset($_GET['amount']) ? $_GET['amount'] : '';
  $amount = preg_replace('/[^0-9]/', '', $amountRaw);
  $currency = $config['razorpay']['currency'] ?? 'INR';
  $keyId = $config['razorpay']['key_id'] ?? '';
  if ($amount === '') {
    $amountLabel = 'Custom';
    $amountPaise = 0;
  } else {
    $amountLabel = '₹' . $amount;
    $amountPaise = (int) $amount * 100;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide | Complete Payment</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />

  <style>
    :root {
      --ink: #1a1a2e;
      --ink-soft: #4a4a63;
      --cream: #f7f2ea;
      --gold: #c9a84c;
      --terracotta: #c0622f;
      --white: #ffffff;
      --border: rgba(0,0,0,0.08);
      --shadow-md: 0 18px 40px rgba(26,26,46,0.12);
      --radius: 18px;
      --ff-head: 'Cormorant Garamond', Georgia, serif;
      --ff-body: 'DM Sans', sans-serif;
      --transition: 0.35s cubic-bezier(0.4,0,0.2,1);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--ff-body);
      background: linear-gradient(140deg, #ffffff, var(--cream));
      color: var(--ink);
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 2rem 1rem;
    }
    a { text-decoration: none; color: inherit; }

    .card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 2rem;
      box-shadow: var(--shadow-md);
      border: 1px solid var(--border);
      width: min(520px, 100%);
    }
    .brand {
      font-family: var(--ff-head);
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    .brand span { color: var(--gold); }
    .title {
      font-family: var(--ff-head);
      font-size: 1.6rem;
      margin-bottom: 0.75rem;
    }
    .summary {
      color: var(--ink-soft);
      margin-bottom: 1.5rem;
    }

    .amount {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 1.2rem;
      border-radius: 14px;
      background: rgba(201,168,76,0.12);
      margin-bottom: 1.5rem;
    }
    .amount span { font-size: 0.9rem; color: var(--ink-soft); }
    .amount strong { font-size: 1.6rem; }

    .btn-primary {
      width: 100%;
      padding: 0.65rem 1.4rem;
      border-radius: 999px;
      border: none;
      background: var(--gold);
      color: var(--white);
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      transition: all var(--transition);
    }
    .btn-primary:hover { background: var(--terracotta); transform: translateY(-1px); }

    .mock-panel {
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1rem 1.1rem;
      margin-top: 1rem;
      background: rgba(201,168,76,0.08);
      display: none;
      flex-direction: column;
      gap: 0.75rem;
    }

    .mock-panel.is-visible {
      display: flex;
    }

    .mock-title {
      font-weight: 600;
    }

    .mock-status {
      font-size: 0.9rem;
      color: var(--ink-soft);
    }

    .mock-options {
      display: grid;
      gap: 0.6rem;
    }

    .mock-option {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      padding: 0.6rem 0.75rem;
      border-radius: 10px;
      background: var(--white);
      border: 1px solid var(--border);
      font-size: 0.92rem;
    }

    .mock-actions {
      display: flex;
      gap: 0.75rem;
    }

    .mock-actions .btn-primary,
    .mock-actions .btn-secondary {
      width: auto;
      flex: 1;
    }

    .btn-secondary {
      flex: 1;
      padding: 0.6rem 1rem;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: #fff;
      color: var(--ink);
      font-weight: 600;
      cursor: pointer;
    }

    .btn-link {
      display: inline-block;
      margin-top: 1rem;
      color: var(--ink-soft);
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="brand logo"><span class="logo-text">Ghar<span>Ride</span></span></div>
    <div class="title">Complete Payment</div>
    <p class="summary">You are upgrading to the <strong><?php echo htmlspecialchars($plan, ENT_QUOTES, 'UTF-8'); ?></strong> plan.</p>
    <div class="amount">
      <span>Total due</span>
      <strong><?php echo $amountLabel; ?></strong>
    </div>

    <button class="btn-primary" id="payNowBtn" type="button">Select Payment Method</button>
    <div class="mock-panel" id="mockPanel" aria-live="polite">
      <div class="mock-title">Choose a payment method</div>
      <div class="mock-options">
        <label class="mock-option"><input type="radio" name="mockPay" value="card" checked /> Credit / Debit Card</label>
        <label class="mock-option"><input type="radio" name="mockPay" value="upi" /> UPI</label>
        <label class="mock-option"><input type="radio" name="mockPay" value="netbanking" /> Net Banking</label>
      </div>
      <div class="mock-status" id="mockStatus"></div>
      <div class="mock-actions">
        <button class="btn-secondary" id="mockCancel" type="button">Cancel</button>
        <button class="btn-primary" id="mockConfirm" type="button">Confirm Payment</button>
      </div>
    </div>
    <a class="btn-link" href="../pricing.php">Back to Plans</a>
  </div>

  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      var payBtn = document.getElementById('payNowBtn');
      var keyId = <?php echo json_encode($keyId); ?>;
      var amount = <?php echo json_encode($amountPaise); ?>;
      var currency = <?php echo json_encode($currency); ?>;
      var plan = <?php echo json_encode($plan); ?>;

      if (!payBtn) {
        return;
      }

      var mockPanel = document.getElementById('mockPanel');
      var mockCancel = document.getElementById('mockCancel');
      var mockConfirm = document.getElementById('mockConfirm');
      var mockStatus = document.getElementById('mockStatus');
      var mockMode = !keyId || !amount;

      if (mockMode && mockPanel) {
        payBtn.textContent = 'Select Payment Method';
      }

      payBtn.addEventListener('click', function () {
        if (mockMode) {
          if (mockPanel) {
            mockPanel.classList.add('is-visible');
          }
          return;
        }
        payBtn.disabled = true;
        payBtn.textContent = 'Preparing payment...';

        fetch('/GharRide/backend/api/razorpay_order.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            amount: amount,
            currency: currency,
            receipt: 'plan_' + plan.toLowerCase().replace(/\s+/g, '_'),
            notes: { plan: plan }
          })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data || !data.success) {
            throw new Error((data && data.message) ? data.message : 'Unable to start payment.');
          }

          var options = {
            key: data.key_id,
            amount: data.amount,
            currency: data.currency,
            name: 'GharRide',
            description: plan + ' plan',
            order_id: data.order_id,
            handler: function (response) {
              fetch('/GharRide/backend/api/razorpay_verify.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(response)
              })
              .then(function (res) { return res.json(); })
              .then(function (verify) {
                if (!verify || !verify.success) {
                  throw new Error((verify && verify.message) ? verify.message : 'Payment verification failed.');
                }
                window.ghrAlert('Payment successful', 'Redirecting to your owner dashboard.', 'success');
                setTimeout(function () {
                  window.location.href = '/GharRide/frontend/owner/index.php';
                }, 900);
              })
              .catch(function (err) {
                window.ghrAlert('Verification error', err.message || 'Please contact support.', 'error');
                payBtn.disabled = false;
                payBtn.textContent = 'Pay & Open Dashboard';
              });
            },
            modal: {
              ondismiss: function () {
                payBtn.disabled = false;
                payBtn.textContent = 'Pay & Open Dashboard';
              }
            },
            theme: {
              color: '#c9a84c'
            }
          };

          var rzp = new Razorpay(options);
          rzp.open();
        })
        .catch(function (err) {
          window.ghrAlert('Payment error', err.message || 'Please try again.', 'error');
          payBtn.disabled = false;
          payBtn.textContent = 'Select Payment Method';
        });
      });

      if (mockMode && mockCancel && mockPanel) {
        mockCancel.addEventListener('click', function () {
          mockPanel.classList.remove('is-visible');
        });
      }

      if (mockMode && mockConfirm) {
        mockConfirm.addEventListener('click', function () {
          mockConfirm.disabled = true;
          mockConfirm.textContent = 'Processing...';
          if (mockStatus) {
            mockStatus.textContent = 'Payment successful. Redirecting to your owner dashboard...';
          }
          if (window.ghrAlert) {
            window.ghrAlert('Payment successful', 'Redirecting to your owner dashboard.', 'success');
          }
          setTimeout(function () {
            window.location.href = 'index.php';
          }, 1400);
        });
      }
    })();
  </script>
</body>
</html>

