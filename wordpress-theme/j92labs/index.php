<?php
/**
 * Archives, search results and anything without its own template.
 */

get_header();
j92_page_hero( is_search() ? 'Search results' : ( is_archive() ? get_the_archive_title() : 'Blogs' ) );
get_template_part( 'template-parts/post-list' );
get_footer();
