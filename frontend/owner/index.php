<!DOCTYPE html>
<html lang="en">
<head>
  
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GharRide Owner Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/gharride-core.css" />
  <link rel="stylesheet" href="../assets/css/gharride-dashboard.css" />
  <style>
    .owner-modal {
      position: fixed;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: rgba(0, 0, 0, 0.5);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.35s ease;
      z-index: 2100;
    }

    .owner-modal.is-open {
      opacity: 1;
      pointer-events: auto;
    }

    .owner-modal-card {
      width: min(520px, 92vw);
      background: #fff;
      border-radius: 18px;
      padding: 22px;
      box-shadow: var(--shadow-lg);
      transform: translateY(18px) scale(0.98);
      transition: transform 0.35s ease;
    }

    .owner-modal.is-open .owner-modal-card {
      transform: translateY(0) scale(1);
    }

    .owner-modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .owner-modal-title {
      font-family: var(--ff-head);
      font-size: 1.5rem;
      margin: 0;
      color: var(--ink);
    }

    .owner-modal-close {
      border: 1px solid var(--border);
      background: #fff;
      border-radius: 10px;
      width: 36px;
      height: 36px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--ink-soft);
      transition: all var(--transition);
    }

    .owner-modal-close:hover {
      background: var(--ink);
      color: #fff;
    }

    .owner-modal-body {
      margin: 14px 0 18px;
      color: var(--ink-soft);
    }

    .owner-modal-note {
      margin-top: 10px;
      font-size: 0.9rem;
      color: var(--ink-soft);
    }

    .owner-panel {
      display: none;
    }

    .owner-panel.is-active {
      display: block;
    }

    .owner-form {
      display: grid;
      gap: 12px;
    }

    .owner-field {
      display: grid;
      gap: 6px;
      color: var(--ink);
      font-size: 0.9rem;
    }

    .owner-input,
    .owner-select {
      width: 100%;
      padding: 8px 12px;
      border-radius: 10px;
      border: 1px solid var(--border);
      font-size: 0.95rem;
      font-family: var(--ff-body);
    }

    .owner-share-link {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .owner-share-link input {
      flex: 1;
      min-width: 200px;
    }

    .owner-share-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .owner-share-btn {
      border: 1px solid var(--border);
      background: #fff;
      color: var(--ink);
      border-radius: 999px;
      padding: 6px 12px;
      font-size: 0.85rem;
      cursor: pointer;
    }

    .owner-modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }
  </style>
</head>
<body class="role-owner" data-page="owner-dashboard">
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
      <div class="sidebar-footer">Your portfolio performance</div>
    </aside>

    <main class="content">
      <header class="topbar">
        <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
        <div class="topbar-title">Owner Dashboard</div>
        <div class="topbar-actions">
          <button class="btn btn-soft" data-owner-action="new-listing" data-modal="false"><i class="fa fa-plus"></i> New listing</button>
          <button class="btn btn-outline" data-owner-action="share-profile" data-modal="false">Share profile</button>
        </div>
      </header>

      <section class="page">
        <div class="page-header">
          <div>
            <h1>Portfolio overview</h1>
            <div class="page-subtitle">Track bookings, earnings, and listing health.</div>
          </div>
          <div class="pill-list">
            <span class="pill">This month</span>
            <span class="pill">Quarter</span>
            <span class="pill">Year</span>
          </div>
        </div>

        <div class="stat-grid">
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-home"></i></div>
            <div>
              <div class="stat-value">18</div>
              <div class="stat-label">Active listings</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-calendar-check-o"></i></div>
            <div>
              <div class="stat-value">42</div>
              <div class="stat-label">Bookings this week</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-inr"></i></div>
            <div>
              <div class="stat-value">INR 3.8L</div>
              <div class="stat-label">Earnings</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-star"></i></div>
            <div>
              <div class="stat-value">4.7</div>
              <div class="stat-label">Average rating</div>
            </div>
          </div>
        </div>

        <div class="split-grid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Upcoming bookings</h3>
              <span class="badge badge-success">Next 48 hrs</span>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Guest</th>
                    <th>Listing</th>
                    <th>Check-in</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Aarav G.</td>
                    <td>Indore Studio</td>
                    <td>Apr 26, 11:00 AM</td>
                    <td><span class="badge badge-success">Confirmed</span></td>
                  </tr>
                  <tr>
                    <td>Maya T.</td>
                    <td>Pune 2BHK</td>
                    <td>Apr 26, 03:00 PM</td>
                    <td><span class="badge badge-warning">Pending</span></td>
                  </tr>
                  <tr>
                    <td>Yash P.</td>
                    <td>Swift Dzire</td>
                    <td>Apr 27, 09:00 AM</td>
                    <td><span class="badge badge-success">Confirmed</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Action center</h3>
              <button class="btn btn-soft btn-xs">View all</button>
            </div>
            <div class="action-list">
              <div class="action-item">
                <span>Update listing photos</span>
                <span class="badge badge-warning">2 pending</span>
              </div>
              <div class="action-item">
                <span>Driver documents expiring</span>
                <span class="badge badge-danger">1 urgent</span>
              </div>
              <div class="action-item">
                <span>Promo code running low</span>
                <span class="badge badge-neutral">7 left</span>
              </div>
            </div>
            <div class="note-card" style="margin-top: 16px;">Tip: Higher response speed increases your listing rank.</div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <div class="owner-modal" id="ownerModal" aria-hidden="true">
    <div class="owner-modal-card" role="dialog" aria-modal="true">
      <div class="owner-modal-header">
        <h3 class="owner-modal-title" id="ownerModalTitle">Action</h3>
        <button class="owner-modal-close" type="button" aria-label="Close">
          <i class="fa fa-times"></i>
        </button>
      </div>
      <div class="owner-modal-body">
        <div class="owner-panel" data-panel="new-listing">
          <div class="owner-form">
            <label class="owner-field">Listing type
              <select class="owner-select" id="ownerListingType">
                <option value="Home">Home</option>
                <option value="Vehicle">Vehicle</option>
              </select>
            </label>
            <label class="owner-field">Listing title
              <input class="owner-input" id="ownerListingTitle" placeholder="e.g., Indore Studio" />
            </label>
            <label class="owner-field">City
              <input class="owner-input" id="ownerListingCity" placeholder="e.g., Indore" />
            </label>
            <label class="owner-field">Price per day (INR)
              <input class="owner-input" id="ownerListingPrice" type="number" min="0" placeholder="1500" />
            </label>
          </div>
        </div>
        <div class="owner-panel" data-panel="share-profile">
          <div class="owner-form">
            <div class="owner-field">Share link</div>
            <div class="owner-share-link">
              <input class="owner-input" id="ownerShareUrl" readonly />
              <button class="owner-share-btn" type="button" data-share="copy">Copy</button>
            </div>
            <div class="owner-field">Share on</div>
            <div class="owner-share-row">
              <button class="owner-share-btn" type="button" data-share="whatsapp">WhatsApp</button>
              <button class="owner-share-btn" type="button" data-share="facebook">Facebook</button>
              <button class="owner-share-btn" type="button" data-share="twitter">Twitter</button>
              <button class="owner-share-btn" type="button" data-share="email">Email</button>
              <button class="owner-share-btn" type="button" data-share="native">Device share</button>
            </div>
          </div>
        </div>
        <div class="owner-modal-note" id="ownerModalNote"></div>
      </div>
      <div class="owner-modal-actions">
        <button class="btn btn-outline owner-modal-cancel" type="button">Cancel</button>
        <button class="btn btn-primary owner-modal-cta" type="button">Continue</button>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="../assets/js/gharride-ui.js"></script>
  <script>
    (function () {
      var modal = document.getElementById('ownerModal');
      if (!modal) {
        return;
      }

      var titleEl = document.getElementById('ownerModalTitle');
      var noteEl = document.getElementById('ownerModalNote');
      var ctaBtn = modal.querySelector('.owner-modal-cta');
      var cancelBtn = modal.querySelector('.owner-modal-cancel');
      var closeBtn = modal.querySelector('.owner-modal-close');
      var panels = modal.querySelectorAll('.owner-panel');
      var shareUrlInput = document.getElementById('ownerShareUrl');

      function getBasePath() {
        var path = window.location.pathname || '';
        var marker = '/GharRide/';
        var idx = path.toLowerCase().indexOf(marker.toLowerCase());
        if (idx !== -1) {
          return window.location.origin + path.slice(0, idx + marker.length - 1);
        }
        return window.location.origin + '/GharRide';
      }

      function setActivePanel(name) {
        panels.forEach(function (panel) {
          panel.classList.toggle('is-active', panel.getAttribute('data-panel') === name);
        });
        modal.setAttribute('data-active-panel', name);
      }

      function openModal(panel) {
        if (noteEl) {
          noteEl.textContent = '';
        }
        if (panel === 'new-listing') {
          if (titleEl) {
            titleEl.textContent = 'New listing';
          }
          if (ctaBtn) {
            ctaBtn.textContent = 'Create listing';
          }
          setActivePanel('new-listing');
        } else {
          if (titleEl) {
            titleEl.textContent = 'Share profile';
          }
          if (ctaBtn) {
            ctaBtn.textContent = 'Copy link';
          }
          setActivePanel('share-profile');
          if (shareUrlInput) {
            shareUrlInput.value = getBasePath() + '/frontend/owner/index.php';
          }
        }
        modal.classList.add('is-open');
        document.body.classList.add('modal-open');
        modal.setAttribute('aria-hidden', 'false');
      }

      function closeModal() {
        modal.classList.remove('is-open');
        document.body.classList.remove('modal-open');
        modal.setAttribute('aria-hidden', 'true');
      }

      function copyText(text, inputEl) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text || '');
          return;
        }
        if (inputEl) {
          inputEl.focus();
          inputEl.select();
          try {
            document.execCommand('copy');
          } catch (e) {
            // ignore
          }
        }
      }

      function handleShareAction(action, url) {
        var encoded = encodeURIComponent(url);
        if (action === 'native' && navigator.share) {
          navigator.share({
            title: 'GharRide Owner Profile',
            text: 'Check out my GharRide owner profile',
            url: url
          });
          return;
        }
        if (action === 'whatsapp') {
          window.open('https://wa.me/?text=' + encoded, '_blank');
          return;
        }
        if (action === 'facebook') {
          window.open('https://www.facebook.com/sharer/sharer.php?u=' + encoded, '_blank');
          return;
        }
        if (action === 'twitter') {
          window.open('https://twitter.com/intent/tweet?url=' + encoded, '_blank');
          return;
        }
        if (action === 'email') {
          window.location.href = 'mailto:?subject=GharRide%20Profile&body=' + encoded;
        }
      }

      document.querySelectorAll('[data-owner-action]').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
          event.preventDefault();
          var action = btn.getAttribute('data-owner-action');
          openModal(action === 'new-listing' ? 'new-listing' : 'share-profile');
        });
      });

      modal.addEventListener('click', function (event) {
        var shareBtn = event.target.closest('.owner-share-btn');
        if (shareBtn) {
          event.preventDefault();
          var action = shareBtn.getAttribute('data-share') || 'copy';
          var shareUrl = shareUrlInput ? shareUrlInput.value : '';
          if (action === 'copy') {
            copyText(shareUrl, shareUrlInput);
            if (noteEl) {
              noteEl.textContent = 'Link copied. Ready to share.';
            }
          } else {
            handleShareAction(action, shareUrl);
          }
          return;
        }

        if (event.target === modal) {
          closeModal();
        }
      });

      if (closeBtn) {
        closeBtn.addEventListener('click', function () {
          closeModal();
        });
      }

      if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
          closeModal();
        });
      }

      if (ctaBtn) {
        ctaBtn.addEventListener('click', function () {
          var active = modal.getAttribute('data-active-panel');
          if (active === 'new-listing') {
            var titleInput = document.getElementById('ownerListingTitle');
            var cityInput = document.getElementById('ownerListingCity');
            if (!titleInput || !titleInput.value.trim() || !cityInput || !cityInput.value.trim()) {
              if (noteEl) {
                noteEl.textContent = 'Add a listing title and city to continue.';
              }
              return;
            }
            if (noteEl) {
              noteEl.textContent = 'Listing created as a draft. You can complete it from Fleet.';
            }
            setTimeout(closeModal, 900);
            return;
          }

          if (active === 'share-profile') {
            var shareUrl = shareUrlInput ? shareUrlInput.value : '';
            copyText(shareUrl, shareUrlInput);
            if (noteEl) {
              noteEl.textContent = 'Link copied. Ready to share.';
            }
          }
        });
      }

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
          closeModal();
        }
      });
    })();
  </script>
</body>
</html>

