<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="ambient-bg" aria-hidden="true">
  <canvas></canvas>
  <div class="ambient-glow ambient-glow--blue"></div>
  <div class="ambient-glow ambient-glow--purple"></div>
  <div class="ambient-grid"></div>
</div>
<header class="site-header">
  <div class="container">
    <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="J92 Labs home">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="J92 Labs logo" width="499" height="424">
    </a>
    <nav class="main-nav" aria-label="Primary">
      <?php j92_menu( 'primary' ); ?>
    </nav>
    <div class="header-actions">
      <a class="btn btn-primary" href="mailto:info@j92labs.co.za">Get In Touch</a>
      <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
<main id="main">
