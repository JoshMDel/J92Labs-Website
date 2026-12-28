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
          <?php j92_menu( 'footer' ); ?>
        </nav>
      </div>
    </div>
    <div class="footer-bottom">
      <span>Copyright &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> J92 Labs</span>
      <span>Providing creative ideas for your business</span>
      <span><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></span>
    </div>
  </div>
</footer>

<div class="cookie-banner" id="cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie notice">
  <div class="container cookie-banner-inner">
    <p>We use cookies to understand how visitors use this site and to improve it. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a> for details.</p>
    <div class="cookie-banner-actions">
      <button type="button" class="btn btn-outline btn-sm" id="cookie-decline">Decline</button>
      <button type="button" class="btn btn-primary btn-sm" id="cookie-accept">Accept</button>
    </div>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
