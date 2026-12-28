<?php
/**
 * Template Name: J92 sections (full width)
 *
 * Prints the page's own sections with nothing around them.
 */

get_header();
while ( have_posts() ) {
	the_post();
	the_content();
	// The Blogs page is drawn by home.php once live. This keeps its draft preview the same.
	if ( 'blogs' === get_post_meta( get_the_ID(), '_j92_key', true ) ) {
		get_template_part( 'template-parts/post-list', null, array( 'empty' => true ) );
	}
}
get_footer();
