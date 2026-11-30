<?php
/**
 * The SEO audit's per-URL decisions (inc/seo.json, from scripts/export-seo.mjs; source:
 * hhphysio.com-audit/findings/url-verdicts.json). No URL is deleted and no slug changes:
 *  - noindex: 307 low-value URLs (tag, thin category and author archives, thank-you pages, thin testimonials,
 *    /treatment/, ad landing pages) answer as before but say "noindex, follow" and leave the Yoast sitemap.
 *    Every tag and author archive (and their /page/N/) is covered by rule, so new ones stay out too.
 *  - redirects: the broken old /blog/<category>/<post>/ URLs and /therapies/what-is-dry-needling/ get one-hop 301s.
 *    Only when WordPress would answer 404, so a real page or an existing redirect is never shadowed.
 */

function hh_seo() {
	static $d = null;
	return $d ??= json_decode( (string) file_get_contents( __DIR__ . '/seo.json' ), true ) ?: [ 'noindex' => [], 'redirects' => [] ];
}

/** Is this site path (e.g. /tag/knee/ or /category/x/page/2/) one the audit wants kept out of the index? */
function hh_is_noindex_path( string $path ): bool {
	$path = trailingslashit( strtok( $path, '?' ) );
	if ( preg_match( '#^/(tag|author)/#', $path ) ) {
		return true;
	}
	static $set = null;
	$set ??= array_flip( hh_seo()['noindex'] );
	$base = preg_replace( '#page/\d+/$#', '', $path ); // paged archives follow their first page
	return isset( $set[ $path ] ) || isset( $set[ $base ] );
}

// Robots meta (Yoast prints it; wp_robots covers the case where Yoast is off).
add_filter( 'wpseo_robots', function ( $robots ) {
	return hh_is_noindex_path( hh_current_path() ) ? 'noindex, follow' : $robots;
} );
add_filter( 'wp_robots', function ( $robots ) {
	if ( hh_is_noindex_path( hh_current_path() ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['index'] );
	}
	return $robots;
} );

// Sitemap: no tag or author sitemaps, no testimonial sitemap, and no single noindexed URL.
add_filter( 'wpseo_sitemap_exclude_taxonomy', fn( $exclude, $tax ) => 'post_tag' === $tax ? true : $exclude, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', fn() => [] );
add_filter( 'wpseo_sitemap_exclude_post_type', fn( $exclude, $type ) => 'wpm-testimonial' === $type ? true : $exclude, 10, 2 );
add_filter( 'wpseo_sitemap_entry', function ( $url ) {
	$loc = is_array( $url ) && ! empty( $url['loc'] ) ? wp_parse_url( $url['loc'], PHP_URL_PATH ) : '';
	return $loc && hh_is_noindex_path( $loc ) ? false : $url;
} );

// One-hop 301s for the audit's broken old URLs (only where WordPress has nothing to show).
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = hh_current_path();
	$map  = hh_seo()['redirects'];
	$to   = $map[ $path ] ?? null;
	// any other old /blog/<category>/…/<post>/ URL → /<post>/ when that post exists
	if ( ! $to && preg_match( '#^/blog/(?!page/)(?:[^/]+/)+([^/]+)/$#', $path, $m ) && get_page_by_path( $m[1], OBJECT, 'post' ) ) {
		$to = '/' . $m[1] . '/';
	}
	if ( $to && $to !== $path ) {
		wp_safe_redirect( home_url( $to ), 301, 'Healing Hands theme' );
		exit;
	}
} );
