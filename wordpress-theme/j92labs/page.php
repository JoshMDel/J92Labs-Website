<?php
/**
 * An ordinary page: heading section, then the content in a readable column.
 */

get_header();
while ( have_posts() ) :
	the_post();
	j92_page_hero( get_the_title() );
	?>
<section>
  <div class="container">
    <div class="legal-content"><?php the_content(); ?></div>
  </div>
</section>
	<?php
endwhile;
get_footer();
