<?php
/**
 * Blog posts and testimonials (same dispatcher as page.php): the template designed for its type (template-parts/page/<type>.php, plan Tasks 4–6),
 * or the shared article layout until that template exists, so no page is ever left unstyled.
 */
get_header();
while ( have_posts() ) {
	the_post();
	$hh_t = 'template-parts/page/' . hh_page_type();
	get_template_part( locate_template( "$hh_t.php" ) ? $hh_t : 'template-parts/layout/article' );
}
get_footer();
