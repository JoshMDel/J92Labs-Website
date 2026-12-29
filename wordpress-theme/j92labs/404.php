<?php
get_header();
j92_page_hero( 'Page not found' );
?>
<section>
  <div class="container">
    <p>That page doesn't exist or has moved. These may help:</p>
    <div class="cta-buttons left">
      <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a>
      <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact_us/' ) ); ?>">Contact Us</a>
    </div>
  </div>
</section>
<?php
get_footer();
