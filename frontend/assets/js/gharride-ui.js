(function () {
  "use strict";

  function onReady(fn) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", fn);
      return;
    }
    fn();
  }

  function setActiveNav() {
    var pageKey = document.body.getAttribute("data-page");
    if (!pageKey) {
      return;
    }
    var link = document.querySelector(".sidebar-nav a[data-page='" + pageKey + "']");
    if (link) {
      link.classList.add("active");
    }
  }

  function bindSidebarToggle() {
    var toggle = document.querySelector(".sidebar-toggle");
    var overlay = document.querySelector(".overlay");

    if (toggle) {
      toggle.addEventListener("click", function () {
        document.body.classList.toggle("sidebar-open");
      });
    }

    if (overlay) {
      overlay.addEventListener("click", function () {
        document.body.classList.remove("sidebar-open");
      });
    }
  }

  function ensureModal() {
    var existing = document.getElementById("ghr-modal");
    if (existing) {
      return existing;
    }

    var modal = document.createElement("div");
    modal.className = "ghr-modal";
    modal.id = "ghr-modal";
    modal.setAttribute("aria-hidden", "true");
    modal.innerHTML =
      '<div class="ghr-modal-card" role="dialog" aria-modal="true">' +
      '  <div class="ghr-modal-header">' +
      '    <h3 class="ghr-modal-title" id="ghr-modal-title">Action</h3>' +
      '    <button class="ghr-modal-close" type="button" aria-label="Close">' +
      '      <i class="fa fa-times"></i>' +
      '    </button>' +
      '  </div>' +
      '  <div class="ghr-modal-body" id="ghr-modal-body"></div>' +
      '  <div class="ghr-modal-actions">' +
      '    <button class="btn btn-primary ghr-modal-cta" type="button">Got it</button>' +
      '  </div>' +
      '</div>';

    document.body.appendChild(modal);
    return modal;
  }

  function openModal(title, body, ctaText) {
    var modal = ensureModal();
    var titleEl = modal.querySelector("#ghr-modal-title");
    var bodyEl = modal.querySelector("#ghr-modal-body");
    var ctaEl = modal.querySelector(".ghr-modal-cta");

    if (titleEl) {
      titleEl.textContent = title || "Action";
    }
    if (bodyEl) {
      bodyEl.textContent = body || "This action is ready in the full experience.";
    }
    if (ctaEl) {
      ctaEl.textContent = ctaText || "Got it";
    }

    modal.classList.add("is-open");
    document.body.classList.add("modal-open");
    modal.setAttribute("aria-hidden", "false");
  }

  // SweetAlert fallback helper
  window.ghrAlert = function (title, message, icon) {
    if (window.Swal && typeof window.Swal.fire === "function") {
      window.Swal.fire({
        title: title || "Notice",
        text: message || "",
        icon: icon || "info",
        confirmButtonText: "OK"
      });
      return;
    }
    openModal(title || "Notice", message || "", "OK");
  };

  function closeModal() {
    var modal = document.getElementById("ghr-modal");
    if (!modal) {
      return;
    }
    modal.classList.remove("is-open");
    document.body.classList.remove("modal-open");
    modal.setAttribute("aria-hidden", "true");
  }

  function fallbackMessage(label) {
    var text = (label || "").toLowerCase();
    if (text.indexOf("export") > -1 || text.indexOf("download") > -1) {
      return "Your export is being prepared in the preview mode.";
    }
    if (text.indexOf("save") > -1 || text.indexOf("update") > -1) {
      return "Your changes are saved for this preview session.";
    }
    if (text.indexOf("add") > -1 || text.indexOf("new") > -1 || text.indexOf("create") > -1) {
      return "This will open a new entry flow in the full experience.";
    }
    if (text.indexOf("filter") > -1 || text.indexOf("search") > -1 || text.indexOf("segment") > -1) {
      return "Filters are applied to your current view in the full experience.";
    }
    if (text.indexOf("assign") > -1 || text.indexOf("approve") > -1 || text.indexOf("review") > -1) {
      return "This action is queued for review in the full workflow.";
    }
    if (text.indexOf("payment") > -1 || text.indexOf("payout") > -1 || text.indexOf("billing") > -1) {
      return "Payment actions will continue in the secure checkout flow.";
    }
    if (text.indexOf("promo") > -1 || text.indexOf("campaign") > -1) {
      return "Campaign settings will open in the full promo manager.";
    }
    if (text.indexOf("support") > -1 || text.indexOf("ticket") > -1) {
      return "Support tools open in the service desk view.";
    }
    return "This action is ready in the full experience.";
  }

  function shouldSkipButton(button) {
    if (!button) {
      return true;
    }
    if (button.hasAttribute("onclick") || button.getAttribute("data-modal") === "false") {
      return true;
    }
    if (button.classList.contains("sidebar-toggle") ||
        button.classList.contains("toggle-btn") ||
        button.classList.contains("tab-pill") ||
        button.classList.contains("card-fav") ||
        button.classList.contains("ghr-modal-close")) {
      return true;
    }
    if (button.closest("#ghr-modal")) {
      return true;
    }
    return false;
  }

  function bindModalEvents() {
    document.addEventListener("click", function (event) {
      var closeBtn = event.target.closest(".ghr-modal-close, .ghr-modal-cta");
      if (closeBtn && closeBtn.closest("#ghr-modal")) {
        event.preventDefault();
        closeModal();
        return;
      }

      var modalBackdrop = event.target.classList.contains("ghr-modal");
      if (modalBackdrop) {
        closeModal();
        return;
      }

      var button = event.target.closest("button");
      if (!button || shouldSkipButton(button)) {
        return;
      }

      if (button.type && button.type.toLowerCase() === "submit") {
        return;
      }

      if (button.closest("form") && !button.getAttribute("type")) {
        event.preventDefault();
      } else {
        event.preventDefault();
      }

      var title = button.getAttribute("data-modal-title") || button.textContent.trim() || "Action";

      // Special-case: Security button should show a concise security settings summary
      if (title.toLowerCase().indexOf("security") > -1) {
        var secBody = button.getAttribute("data-modal-body") || "Manage two-factor, password policy and session controls for your account.";
        openModal("Security settings", secBody, button.getAttribute("data-modal-cta") || "Manage");
        return;
      }

      // Special-case: Save button shows a temporary toast confirmation instead of the generic modal
      if (title.toLowerCase().indexOf("save") > -1 || title.toLowerCase().indexOf("update") > -1) {
        // show quick green toast
        var toast = document.querySelector('.ghr-toast');
        if (!toast) {
          toast = document.createElement('div');
          toast.className = 'ghr-toast';
          toast.textContent = button.getAttribute('data-modal-body') || 'Settings saved';
          document.body.appendChild(toast);
        }
        toast.classList.add('is-visible');
        setTimeout(function () { toast.classList.remove('is-visible'); }, 2200);
        return;
      }

      var body = button.getAttribute("data-modal-body") || fallbackMessage(title);
      var cta = button.getAttribute("data-modal-cta") || "Got it";
      openModal(title, body, cta);
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        closeModal();
      }
    });
  }

  function setCookie(name, value, days) {
    var expires = "";
    if (days) {
      var date = new Date();
      date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
      expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (value || "") + expires + "; path=/";
  }

  function getCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
      var c = ca[i];
      while (c.charAt(0) === ' ') {
        c = c.substring(1, c.length);
      }
      if (c.indexOf(nameEQ) === 0) {
        return c.substring(nameEQ.length, c.length);
      }
    }
    return null;
  }

  function ensureCookieConsent() {
    if (getCookie('ghr_cookie_consent') === 'accepted') {
      return;
    }
    if (document.getElementById('ghr-cookie-banner')) {
      return;
    }

    var banner = document.createElement('div');
    banner.id = 'ghr-cookie-banner';
    banner.className = 'ghr-cookie-banner';
    banner.innerHTML =
      '<div class="ghr-cookie-text">We use cookies to personalize your experience. By clicking Accept, you agree to our cookie policy.</div>' +
      '<button class="btn btn-primary ghr-cookie-accept" type="button">Accept all cookies</button>';
    document.body.appendChild(banner);

    var acceptBtn = banner.querySelector('.ghr-cookie-accept');
    if (acceptBtn) {
      acceptBtn.addEventListener('click', function () {
        setCookie('ghr_cookie_consent', 'accepted', 180);
        banner.remove();
      });
    }
  }

  onReady(function () {
    setActiveNav();
    bindSidebarToggle();
    bindModalEvents();
    ensureCookieConsent();
    // Replace or augment logo elements with image for consistent branding
    function getLogoBasePath() {
      var path = window.location.pathname || '';
      var marker = '/GharRide/';
      var idx = path.toLowerCase().indexOf(marker.toLowerCase());
      if (idx !== -1) {
        return path.slice(0, idx + marker.length);
      }
      return '/GharRide/';
    }

    function replaceTextLogos() {
      try {
        var basePath = getLogoBasePath();
        var logoSrc = basePath + 'frontend/assets/images/gharride_logo.png';
        var selectors = ['.logo', '.nav-logo', '.footer-logo', '.auth-brand'];
        var els = document.querySelectorAll(selectors.join(','));
        els.forEach(function (el) {
          if (!el) return;
          var existingImg = el.querySelector ? el.querySelector('img') : null;
          if (existingImg) {
            var currentSrc = existingImg.getAttribute('src') || '';
            if (!currentSrc || currentSrc.indexOf('gharride_logo') !== -1) {
              existingImg.src = logoSrc;
            }
            return;
          }

          var img = document.createElement('img');
          img.src = logoSrc;
          img.alt = el.getAttribute('aria-label') || 'GharRide';
          img.style.width = '40px';
          img.style.height = '40px';
          img.style.objectFit = 'contain';
          img.style.flexShrink = '0';

          // Keep any existing text while adding the logo image
          el.insertBefore(img, el.firstChild);
        });
      } catch (e) {
        // noop
      }
    }
    replaceTextLogos();
    // Adjust layout when browser zoom or viewport scale changes so content remains visible
    function adjustForZoom() {
      try {
        var scale = 1;
        if (window.visualViewport && window.visualViewport.scale) {
          scale = window.visualViewport.scale;
        } else if (window.devicePixelRatio) {
          scale = window.devicePixelRatio;
        } else {
          scale = 1;
        }

        // Only compensate when zoom is meaningfully different from 1
        if (Math.abs(scale - 1) > 0.02) {
          var factor = 1 / scale;
          // clamp factor to avoid extreme scaling
          factor = Math.max(0.6, Math.min(1.6, factor));
          // Use CSS zoom where supported (Chrome/Edge) for best layout results
          document.body.style.zoom = factor;
        } else {
          document.body.style.zoom = '';
        }
      } catch (e) {
        // ignore
      }
    }

    adjustForZoom();
    if (window.visualViewport) {
      window.visualViewport.addEventListener('resize', adjustForZoom);
      window.visualViewport.addEventListener('scroll', adjustForZoom);
    } else {
      window.addEventListener('resize', adjustForZoom);
    }
  });
})();
