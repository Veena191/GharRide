<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide | Owner Plans</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="assets/css/gharride-core.css" />

  <style>
    :root {
      --ink: #1a1a2e;
      --ink-soft: #4a4a63;
      --cream: #f7f2ea;
      --sand: #efe6d9;
      --gold: #c9a84c;
      --gold-lt: #e8c96d;
      --terracotta: #c0622f;
      --sky: #3a7bd5;
      --white: #ffffff;
      --border: rgba(0,0,0,0.08);
      --shadow-sm: 0 8px 22px rgba(26,26,46,0.08);
      --shadow-md: 0 18px 40px rgba(26,26,46,0.12);
      --radius: 18px;
      --ff-head: 'Cormorant Garamond', Georgia, serif;
      --ff-body: 'DM Sans', sans-serif;
      --transition: 0.35s cubic-bezier(0.4,0,0.2,1);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--ff-body);
      background: radial-gradient(circle at 20% 20%, #ffffff, var(--cream) 55%, var(--sand));
      color: var(--ink);
      line-height: 1.6;
      min-height: 100vh;
    }
    a { text-decoration: none; color: inherit; }

    .pricing-wrap {
      position: relative;
      padding: 2.5rem 0 4rem;
      overflow: hidden;
    }
    .pricing-wrap::before,
    .pricing-wrap::after {
      content: '';
      position: absolute;
      width: 420px;
      height: 420px;
      border-radius: 50%;
      background: radial-gradient(circle at 40% 35%, rgba(201,168,76,0.28), transparent 70%);
      filter: blur(10px);
      z-index: 0;
    }
    .pricing-wrap::before { top: -160px; left: -140px; }
    .pricing-wrap::after {
      bottom: -180px;
      right: -120px;
      background: radial-gradient(circle at 45% 45%, rgba(58,123,213,0.22), transparent 70%);
    }

    .container { width: min(1100px, 92%); margin: 0 auto; position: relative; z-index: 1; }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1.5rem;
      margin-bottom: 2.5rem;
      flex-wrap: wrap;
    }
    .logo {
      font-family: var(--ff-head);
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: -0.5px;
    }
    .logo span { color: var(--gold); }

    .page-title {
      font-family: var(--ff-head);
      font-size: clamp(2.4rem, 4vw, 3.3rem);
      line-height: 1.05;
      margin-top: 0.5rem;
    }
    .page-sub {
      color: var(--ink-soft);
      max-width: 520px;
    }

    .nav-actions {
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .btn-outline,
    .btn-primary {
      padding: 0.55rem 1.3rem;
      border-radius: 999px;
      font-size: 0.85rem;
      font-weight: 600;
      border: 1.5px solid transparent;
      transition: all var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
    }
    .btn-outline {
      border-color: var(--ink);
      color: var(--ink);
      background: transparent;
    }
    .btn-outline:hover { background: var(--ink); color: var(--white); }
    .btn-primary {
      background: var(--gold);
      color: var(--white);
      box-shadow: var(--shadow-sm);
    }
    .btn-primary:hover { background: var(--terracotta); transform: translateY(-1px); }

    .plans {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }

    .plan-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 1.8rem;
      border: 1px solid var(--border);
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-direction: column;
      gap: 1.1rem;
      transition: transform var(--transition), box-shadow var(--transition);
      position: relative;
      overflow: hidden;
    }
    .plan-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); }
    .plan-tag {
      align-self: flex-start;
      padding: 0.25rem 0.8rem;
      border-radius: 999px;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      background: rgba(58,123,213,0.12);
      color: var(--sky);
    }
    .plan-card.popular {
      border-color: rgba(201,168,76,0.6);
      box-shadow: 0 20px 46px rgba(201,168,76,0.2);
    }
    .plan-card.popular .plan-tag {
      background: rgba(201,168,76,0.18);
      color: var(--gold);
    }
    .plan-name {
      font-family: var(--ff-head);
      font-size: 1.65rem;
    }
    .plan-price {
      font-size: 1.8rem;
      font-weight: 700;
    }
    .plan-price span {
      font-size: 0.9rem;
      color: var(--ink-soft);
      font-weight: 500;
    }

    .plan-list { list-style: none; display: grid; gap: 0.65rem; }
    .plan-list li {
      display: flex;
      gap: 0.6rem;
      color: var(--ink-soft);
      font-size: 0.9rem;
    }
    .plan-list i { color: var(--gold); margin-top: 0.25rem; }
    .plan-cta { margin-top: auto; }
    .plan-cta a { width: 100%; }

    .note {
      margin-top: 2rem;
      color: var(--ink-soft);
      font-size: 0.9rem;
    }

    @media (max-width: 860px) {
      .page-header { flex-direction: column; align-items: flex-start; }
    }
  </style>
</head>
<body>
  <div class="pricing-wrap">
    <div class="container">
      <header class="page-header">
        <div>
          <a class="logo" href="../gharride_landing.php">Ghar<span>Ride</span></a>
          <h1 class="page-title">Site Owner Plans</h1>
          <p class="page-sub">Pick a plan and start managing your listings from the owner dashboard.</p>
        </div>
        <div class="nav-actions">
          <a class="btn-outline" href="../gharride_landing.php">Back to Home</a>
          <a class="btn-primary" href="login.php">Owner Login</a>
        </div>
      </header>

      <section class="plans">
        <article class="plan-card">
          <div class="plan-tag">Free Plan</div>
          <div class="plan-name">Starter</div>
          <div class="plan-price">₹0 <span>/month</span></div>
          <ul class="plan-list">
            <li><i class="fa fa-check"></i>1 active listing (home or vehicle)</li>
            <li><i class="fa fa-check"></i>8 photos per listing</li>
            <li><i class="fa fa-check"></i>Basic owner verification</li>
            <li><i class="fa fa-check"></i>Standard search placement</li>
            <li><i class="fa fa-check"></i>Email booking alerts</li>
          </ul>
          <div class="plan-cta">
            <a class="btn-outline" href="owner/index.php">Start Free</a>
          </div>
        </article>

        <article class="plan-card">
          <div class="plan-tag">₹499 Plan</div>
          <div class="plan-name">Growth</div>
          <div class="plan-price">₹499 <span>/month</span></div>
          <ul class="plan-list">
            <li><i class="fa fa-check"></i>Up to 5 active listings</li>
            <li><i class="fa fa-check"></i>25 photos + one video link</li>
            <li><i class="fa fa-check"></i>Instant booking on select dates</li>
            <li><i class="fa fa-check"></i>Local boost twice a week</li>
            <li><i class="fa fa-check"></i>12-hour support response</li>
          </ul>
          <div class="plan-cta">
            <a class="btn-outline" href="owner/payment.php?plan=Growth&amount=499">Pay &amp; Continue</a>
          </div>
        </article>

        <article class="plan-card popular">
          <div class="plan-tag">Most Popular</div>
          <div class="plan-name">Pro</div>
          <div class="plan-price">₹999 <span>/month</span></div>
          <ul class="plan-list">
            <li><i class="fa fa-check"></i>Up to 20 active listings</li>
            <li><i class="fa fa-check"></i>Verified badge + trust boost</li>
            <li><i class="fa fa-check"></i>Featured placement 7 days/month</li>
            <li><i class="fa fa-check"></i>Smart price tips + demand alerts</li>
            <li><i class="fa fa-check"></i>4-hour priority support</li>
          </ul>
          <div class="plan-cta">
            <a class="btn-primary" href="owner/payment.php?plan=Pro&amount=999">Pay &amp; Continue</a>
          </div>
        </article>

        <article class="plan-card">
          <div class="plan-tag">₹1499 Plan</div>
          <div class="plan-name">Scale</div>
          <div class="plan-price">₹1499 <span>/month</span></div>
          <ul class="plan-list">
            <li><i class="fa fa-check"></i>Unlimited active listings</li>
            <li><i class="fa fa-check"></i>Team access for 3 managers</li>
            <li><i class="fa fa-check"></i>Custom promo codes + coupons</li>
            <li><i class="fa fa-check"></i>Advanced analytics & payout insights</li>
            <li><i class="fa fa-check"></i>24/7 priority onboarding support</li>
          </ul>
          <div class="plan-cta">
            <a class="btn-outline" href="owner/payment.php?plan=Scale&amount=1499">Pay &amp; Continue</a>
          </div>
        </article>
      </section>

      <p class="note">Paid plans take you to payment first. Free plan opens the owner dashboard instantly.</p>
    </div>
  </div>
</body>
</html>

