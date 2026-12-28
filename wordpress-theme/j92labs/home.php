<?php
/**
 * Blogs page: its heading section, then the posts.
 */

get_header();
$j92_blog = get_post( (int) get_option( 'page_for_posts' ) );
if ( $j92_blog && '' !== trim( $j92_blog->post_content ) ) {
	echo apply_filters( 'the_content', $j92_blog->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput
} else {
	j92_page_hero( 'Blogs' );
}
get_template_part( 'template-parts/post-list' );
get_footer();
