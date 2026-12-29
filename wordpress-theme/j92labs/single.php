<?php
get_header();
while ( have_posts() ) :
	the_post();
	j92_page_hero( get_the_title(), 'Blogs', array( 'Blogs', home_url( '/blogs/' ) ) );
	?>
<section>
  <div class="container">
    <article class="legal-content">
      <p class="effective-date">Published <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<?php
		the_post_thumbnail( 'large' );
		the_content();
		wp_link_pages();
		?>
      <p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact_us/' ) ); ?>">Get a Quote</a></p>
    </article>
  </div>
</section>
	<?php
endwhile;
get_footer();
