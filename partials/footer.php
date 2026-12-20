</main>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h3>Contact Us</h3>
        <p class="footer-big">Let's talk</p>
        <a class="whatsapp" href="https://wa.me/27847466010" target="_blank" rel="noopener">
          <span>💬</span> WhatsApp
        </a>
      </div>
      <div>
        <h3>Get In Touch</h3>
        <p>t: <a href="tel:+27847466010">+27 84 746 6010</a></p>
        <p>e: <a href="mailto:info@j92labs.co.za">info@j92labs.co.za</a></p>
        <p>Oudtshoorn, Eden Karoo, South Africa</p>
      </div>
      <div>
        <h3>Explore</h3>
        <nav aria-label="Footer">
          <ul>
            <li><a href="/about-us/">About Us</a></li>
            <li><a href="/services/">Services</a></li>
            <li><a href="/blogs/">Blogs</a></li>
            <li><a href="/contact_us/">Contact Us</a></li>
          </ul>
        </nav>
      </div>
    </div>
    <div class="footer-bottom">
      <span>Copyright &copy; <?php echo date('Y'); ?> J92 Labs</span>
      <span>Providing creative ideas for your business</span>
      <span><a href="/privacy-policy/">Privacy Policy</a></span>
    </div>
  </div>
</footer>

<div class="cookie-banner" id="cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie notice">
  <div class="container cookie-banner-inner">
    <p>We use cookies to understand how visitors use this site and to improve it. See our <a href="/privacy-policy/">Privacy Policy</a> for details.</p>
    <div class="cookie-banner-actions">
      <button type="button" class="btn btn-outline btn-sm" id="cookie-decline">Decline</button>
      <button type="button" class="btn btn-primary btn-sm" id="cookie-accept">Accept</button>
    </div>
  </div>
</div>

<script src="/assets/js/main.js"></script>
<script src="/assets/js/cookie-consent.js"></script>
<!-- GSAP + ScrollTrigger: power the scroll parallax, scroll-reveal, and
     pointer interaction in animations.js. If either fails to load, every
     script below checks for their presence first and skips straight to the
     already-visible, fully functional page — nothing here is required for
     basic site functionality. -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="/assets/js/animations.js"></script>
<?php if (!empty($include_hero_blob)): ?>
<!-- Homepage-only hero visual: noise-displaced point-cloud sphere. Loaded
     only here (not site-wide) since it's the one page that uses it. -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="/assets/js/hero-blob.js"></script>
<?php endif; ?>
<?php if (!empty($include_contact_form)): ?>
<!-- Contact-page-only: mailto hand-off for the enquiry form. -->
<script src="/assets/js/contact-form.js"></script>
<?php endif; ?>
</body>
</html>
