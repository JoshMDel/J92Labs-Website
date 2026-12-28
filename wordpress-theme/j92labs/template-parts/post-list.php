<?php
$j92_has_posts = empty( $args['empty'] ) && have_posts();
?>
<section>
  <div class="container">
<?php if ( $j92_has_posts ) : ?>
    <div class="content-grid">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
      <article class="card post-card">
        <p class="post-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="rule"></div>
		<?php the_excerpt(); ?>
        <a class="read-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Read ' . get_the_title() ); ?>">Read article</a>
      </article>
	<?php endwhile; ?>
    </div>
	<?php the_posts_pagination(); ?>
<?php elseif ( is_search() ) : ?>
    <p>Nothing matched your search.</p>
<?php else : ?>
    <div class="card" style="max-width: 620px;">
      <h3>New articles coming soon</h3>
      <div class="rule"></div>
      <p>We're working on our first set of posts covering local SEO, website performance, and practical growth tips for small businesses. Check back soon &mdash; or <a class="text-link" href="<?php echo esc_url( home_url( '/contact_us/' ) ); ?>">get in touch</a> if you have a question you'd like us to cover.</p>
    </div>
<?php endif; ?>
  </div>
</section>
