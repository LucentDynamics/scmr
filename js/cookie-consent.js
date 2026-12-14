(function () {
  var storageKey = "scmr_cookie_consent";
  var banner = document.getElementById("cookie-banner");
  var acceptButton = document.getElementById("cookie-accept");
  var declineButton = document.getElementById("cookie-decline");
  var preferencesButton = document.getElementById("cookie-preferences");

  if (!banner || !acceptButton || !declineButton || !preferencesButton) {
    return;
  }

  function readChoice() {
    try {
      return window.localStorage.getItem(storageKey);
    } catch (error) {
      return null;
    }
  }

  function storeChoice(value) {
    try {
      if (value) {
        window.localStorage.setItem(storageKey, value);
      } else {
        window.localStorage.removeItem(storageKey);
      }
    } catch (error) {
      /* Storage can be blocked. The banner still records the choice for this view. */
    }
  }

  function updateConsent(choice) {
    if (typeof window.gtag !== "function") {
      return;
    }
    window.gtag("consent", "update", {
      analytics_storage: choice === "accepted" ? "granted" : "denied",
      ad_storage: "denied",
      ad_user_data: "denied",
      ad_personalization: "denied"
    });
  }

  function showBanner() {
    banner.hidden = false;
  }

  function hideBanner() {
    banner.hidden = true;
  }

  var saved = readChoice();
  if (saved === "accepted") {
    updateConsent("accepted");
  } else if (saved === "declined") {
    updateConsent("declined");
  } else {
    showBanner();
  }

  acceptButton.addEventListener("click", function () {
    storeChoice("accepted");
    updateConsent("accepted");
    hideBanner();
  });

  declineButton.addEventListener("click", function () {
    storeChoice("declined");
    updateConsent("declined");
    hideBanner();
  });

  preferencesButton.addEventListener("click", function () {
    storeChoice("");
    updateConsent("declined");
    showBanner();
    acceptButton.focus();
  });
})();
