/* ==========================================================================
   J92 Labs — contact form (mailto hand-off)
   There's no server-side mail processing on this plain-PHP site (see
   README), so the form doesn't submit anywhere itself. Instead, on submit it
   builds a mailto: link from the fields the visitor filled in and hands off
   to their own email app, with the subject/body pre-filled — they still hit
   "send" themselves, from their own address, so it also can't be used to
   spoof the From address or get silently swallowed by a broken mail server.
   ========================================================================== */

(function () {
  "use strict";

  var form = document.getElementById("contact-form");
  if (!form) {
    return;
  }

  var RECIPIENT = "info@j92labs.co.za";
  var status = form.querySelector(".form-status");

  function setStatus(message) {
    if (!status) {
      return;
    }
    status.textContent = message;
    status.classList.add("is-visible");
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    // Native browser validation (required fields, email format) — shows the
    // usual inline bubble and stops here if anything's missing/invalid.
    if (typeof form.reportValidity === "function" && !form.reportValidity()) {
      return;
    }

    var name = (form.elements.name.value || "").trim();
    var email = (form.elements.email.value || "").trim();
    var phone = form.elements.phone ? (form.elements.phone.value || "").trim() : "";
    var message = (form.elements.message.value || "").trim();

    var subject = "New enquiry from " + name;
    var bodyLines = ["Name: " + name, "Email: " + email];
    if (phone) {
      bodyLines.push("Phone: " + phone);
    }
    bodyLines.push("", message);

    var mailtoUrl =
      "mailto:" +
      RECIPIENT +
      "?subject=" +
      encodeURIComponent(subject) +
      "&body=" +
      encodeURIComponent(bodyLines.join("\n"));

    setStatus("Opening your email app \u2014 hit send there to reach us.");
    window.location.href = mailtoUrl;
  });
})();
