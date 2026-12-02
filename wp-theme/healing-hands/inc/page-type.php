<?php
/**
 * Page types and content clean-up. Same rules as typeOf() in design/ai-studio/scripts/build-site.mjs, so the theme
 * picks the template the draft designed for each URL (plan Task 2).
 */

const HH_LANDING = [
	'knee-pain-physiotherapy-bangalore', 'back-neck-pain-physiotherapy-bangalore', 'physiotherapist-near-me-bangalore',
	'post-surgery-physiotherapy-bangalore', 'sports-injury-physiotherapy-bangalore', 'home-physiotherapy', 'knee-pain-physiotherapy',
	'physiotherapist-near-me', 'physiotherapy-clinic-near-me', 'physiotherapy-near-me', 'advanced-physiotherapy-for-neck-back-pain',
	'advanced-physiotherapy-pain-relief-wellness',
];

/** Type for a site path (e.g. "/services/sports-physiotherapy/"); $is_post = it is a blog post. */
function hh_type_of_path( string $path, bool $is_post = false ): string {
	$s = array_values( array_filter( explode( '/', $path ) ) );
	$a = $s[0] ?? '';
	$b = $s[1] ?? '';
	if ( '' === $a ) return 'home';
	if ( in_array( $a, [ 'blog', 'category', 'tag', 'author' ], true ) ) return 'archive';
	$sections = [ 'services' => 'service', 'therapies' => 'therapy', 'symptoms' => 'symptom', 'bangalore' => 'branch' ];
	if ( isset( $sections[ $a ] ) ) return $b ? $sections[ $a ] : 'hub';
	if ( 'contact-us' === $a ) return $b ? 'branch' : 'contact';
	$fixed = [ 'testimonial' => 'testimonial', 'about-us' => 'about', 'our-team' => 'team', 'book-appointment' => 'book', 'faq-page' => 'faq', 'careers' => 'careers', 'bodyiq' => 'bodyiq' ];
	if ( isset( $fixed[ $a ] ) ) return $fixed[ $a ];
	if ( in_array( $a, HH_LANDING, true ) ) return 'landing';
	return $is_post ? 'post' : 'page';
}

/** Type of the current request (or of $p). */
function hh_page_type( ?WP_Post $p = null ): string {
	if ( ! $p ) {
		if ( is_front_page() ) return 'home';
		if ( is_archive() || is_home() || is_search() ) return 'archive';
		if ( is_404() ) return 'page';
		$p = get_queried_object() instanceof WP_Post ? get_queried_object() : null;
		if ( ! $p ) return 'page';
	}
	$path = wp_parse_url( get_permalink( $p ), PHP_URL_PATH ) ?: '/';
	return hh_type_of_path( $path, 'post' === $p->post_type );
}

/** The page's H1: the rewritten heading (post meta _hh_h1, set by scripts/wp-push.mjs) or the WP title. */
function hh_h1( ?WP_Post $p = null ): string {
	$p = $p ?: get_post();
	$h = $p ? get_post_meta( $p->ID, '_hh_h1', true ) : '';
	return $h ? $h : get_the_title( $p );
}

/** Old URLs that redirect on live → their final URL, so no internal link costs a redirect hop. */
function hh_fix_url( string $url ): string {
	$url = preg_replace( '#/physiotherapy-clinic-in-bangalore/physiotherapy-clinic-in-([a-z-]+)-bangalore/?#', '/bangalore/best-physiotherapy-clinic-in-$1-bangalore/', $url );
	$url = preg_replace( '#/bangalore/physiotherapy-clinic-in-([a-z-]+)-bangalore/?#', '/bangalore/best-physiotherapy-clinic-in-$1-bangalore/', $url );
	$url = preg_replace( '~/services/physiotherapy-at-home/?(?=$|[?#])~', '/services/physiotherapy-at-home-near-you-bangalore/', $url );
	$url = preg_replace( '#/services/musculoskeletal-orthop(a)?edic-physiotherapy/?#', '/services/orthopedic-physiotherapy-bangalore/', $url );
	// same rule as the live Redirection regex: /blog/<category>/…/<post>/ → /<post>/ (not /blog/ or /blog/page/N/)
	return preg_replace( '#/blog/(?!page/)(?:[^/"\'\s]+/)+([^/"\'\s]+)/?(?=["\'\s]|$)#', '/$1/', $url );
}

// One H1 per page: the template prints it, so headings inside the content are demoted. Links skip redirect hops.
add_filter( 'the_content', function ( $html ) {
	$html = preg_replace( '#<h1(\s[^>]*)?>(.*?)</h1>#is', '<h2$1>$2</h2>', $html );
	return preg_replace_callback( '#href=(["\'])([^"\']+)\1#', fn( $m ) => 'href=' . $m[1] . hh_fix_url( $m[2] ) . $m[1], $html );
}, 20 );
