/* ==========================================================================
   J92 Labs — cookie consent banner
   Shows once per browser (remembered in localStorage) until the visitor
   accepts or declines. Microsoft Clarity (the only analytics/cookie this
   site sets) only loads after "Accept" — not beforehand, and not at all if
   "Decline" is chosen or the banner is never answered. See /privacy-policy/.
   ========================================================================== */

(function () {
  "use strict";

  var STORAGE_KEY = "j92_cookie_consent"; // 'accepted' | 'declined'
  var CLARITY_PROJECT_ID = "y6zpvk39u5";

  function loadClarity() {
    if (window.__clarityLoaded) {
      return;
    }
    window.__clarityLoaded = true;
    (function (c, l, a, r, i, t, y) {
      c[a] =
        c[a] ||
        function () {
          (c[a].q = c[a].q || []).push(arguments);
        };
      t = l.createElement(r);
      t.async = 1;
      t.src = "https://www.clarity.ms/tag/" + i;
      y = l.getElementsByTagName(r)[0];
      y.parentNode.insertBefore(t, y);
    })(window, document, "clarity", "script", CLARITY_PROJECT_ID);
  }

  function getConsent() {
    try {
      return window.localStorage.getItem(STORAGE_KEY);
    } catch (e) {
      return null; // private browsing / storage disabled — treat as undecided
    }
  }

  function setConsent(value) {
    try {
      window.localStorage.setItem(STORAGE_KEY, value);
    } catch (e) {
      /* Can't persist the choice — banner will just reappear next visit,
         which is an acceptable degradation rather than a hard failure. */
    }
  }

  var consent = getConsent();

  if (consent === "accepted") {
    loadClarity();
  }

  if (consent === "accepted" || consent === "declined") {
    return; // already decided — nothing left to show
  }

  var banner = document.getElementById("cookie-banner");
  if (!banner) {
    return;
  }

  var acceptBtn = document.getElementById("cookie-accept");
  var declineBtn = document.getElementById("cookie-decline");

  function hideBanner() {
    banner.classList.remove("is-visible");
  }

  if (acceptBtn) {
    acceptBtn.addEventListener("click", function () {
      setConsent("accepted");
      loadClarity();
      hideBanner();
    });
  }

  if (declineBtn) {
    declineBtn.addEventListener("click", function () {
      setConsent("declined");
      hideBanner();
    });
  }

  // Small delay so the banner doesn't fight the hero's on-load entrance
  // animation for attention in the first instant the page paints.
  window.setTimeout(function () {
    banner.classList.add("is-visible");
  }, 600);
})();
