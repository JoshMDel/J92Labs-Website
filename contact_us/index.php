<?php
$page_title = 'Contact Us';
$meta_description = 'Get in touch with J92 Labs for website development and SEO services in Oudtshoorn and the Eden Karoo region.';
$include_contact_form = true;
require $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php';
?>

<section class="page-hero">
  <?php $scene_variant = 'compact'; require $_SERVER['DOCUMENT_ROOT'] . '/partials/hero-scene.php'; ?>
  <div class="container">
    <p class="breadcrumbs"><a href="/">Home</a> / Contact Us</p>
    <div class="eyebrow" data-reveal><span class="line"></span>Get In Touch</div>
    <h1 data-reveal>Contact Us</h1>
    <p class="lead" data-reveal>J92 Labs builds fast, reliable websites for businesses in Oudtshoorn and provides SEO services that help improve visibility, traffic, and leads. We work with small businesses across the Eden Karoo region to create practical, high-performing websites designed for long-term growth.</p>
  </div>
</section>

<section>
  <div class="container">
    <div class="contact-grid" data-reveal-group>
      <form class="contact-form-card" data-reveal id="contact-form" novalidate>
        <h2>Send Us a Message</h2>
        <div class="form-row">
          <label for="cf-name">Full Name</label>
          <input type="text" id="cf-name" name="name" placeholder="Your name" required>
        </div>
        <div class="form-row">
          <label for="cf-email">Email Address</label>
          <input type="email" id="cf-email" name="email" placeholder="you@example.com" required>
        </div>
        <div class="form-row">
          <label for="cf-phone">Phone Number <span>(optional)</span></label>
          <input type="tel" id="cf-phone" name="phone" placeholder="+27 00 000 0000">
        </div>
        <div class="form-row">
          <label for="cf-message">Message</label>
          <textarea id="cf-message" name="message" placeholder="Tell us a bit about your business and what you need." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Send Message</button>
        <p class="form-note">Sending opens your email app with this message ready to go to info@j92labs.co.za.</p>
        <p class="form-status" role="status" aria-live="polite"></p>
      </form>

      <div class="contact-info-card" data-reveal>
        <div class="item">
          <span>Phone</span>
          <a href="tel:+27847466010">+27 84 746 6010</a>
        </div>
        <div class="item">
          <span>Email</span>
          <a href="mailto:info@j92labs.co.za">info@j92labs.co.za</a>
        </div>
        <div class="item">
          <span>Based In</span>
          <p>Oudtshoorn, Eden Karoo, South Africa</p>
        </div>
        <div class="item">
          <span>Chat</span>
          <a class="whatsapp-link" href="https://wa.me/27847466010" target="_blank" rel="noopener">💬 WhatsApp Us</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
