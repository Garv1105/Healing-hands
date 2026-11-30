<?php
/**
 * Helpers for the designed page templates (plan Tasks 4–6): related reviews/posts (inc/related.json, made by
 * scripts/export-related.mjs from the draft's rules) and splitting the pushed content into hero image, lede, the
 * "how we work" steps and the rest.
 */

/** Current request path, e.g. "/services/sports-physiotherapy/". */
function hh_path(): string {
	return wp_parse_url( get_permalink(), PHP_URL_PATH ) ?: '/';
}

/** ['reviews' => [...], 'posts' => [paths]] for a page; empty when it has none. */
function hh_related( ?string $path = null ): array {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( (string) file_get_contents( __DIR__ . '/related.json' ), true ) ?: [];
	}
	return $data[ $path ?? hh_path() ] ?? [ 'reviews' => [], 'posts' => [] ];
}

/** The post's topic hub ['url', 'label'] or null (inc/hubs.json, made by scripts/export-hubs.mjs from the SEO audit's cluster plan). */
function hh_hub( ?string $path = null ): ?array {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( (string) file_get_contents( __DIR__ . '/hubs.json' ), true ) ?: [];
	}
	return $data[ $path ?? hh_path() ] ?? null;
}

/**
 * The page content (after the_content filters), split for the templates:
 * hero = first <figure class="hh-hero-img"> (src, alt), lede = first paragraph before any heading,
 * steps = first <ol class="hh-steps"> with the <h2> right above it (service pages lift these into the sapphire band).
 */
function hh_split_content( bool $lift_steps = false ): array {
	$html = apply_filters( 'the_content', get_the_content() );
	$out  = [ 'hero' => null, 'lede' => '', 'steps' => '', 'steps_heading' => '', 'body' => '' ];
	if ( preg_match( '#^\s*<figure class="hh-hero-img"><img src="([^"]+)" alt="([^"]*)"[^>]*></figure>#', $html, $m ) ) {
		$out['hero'] = [ 'src' => $m[1], 'alt' => html_entity_decode( $m[2] ) ];
		$html        = substr( $html, strlen( $m[0] ) );
	}
	$first_h = preg_match( '#<h[2-6][\s>]#', $html, $hm, PREG_OFFSET_CAPTURE ) ? $hm[0][1] : strlen( $html );
	if ( preg_match( '#<p>(.{60,}?)</p>#s', substr( $html, 0, $first_h ), $m, PREG_OFFSET_CAPTURE ) ) {
		$out['lede'] = $m[1][0];
		$html        = substr_replace( $html, '', $m[0][1], strlen( $m[0][0] ) );
	}
	if ( $lift_steps && preg_match( '#(?:<h2[^>]*>((?:(?!</h2>).)*)</h2>\s*)?(<ol class="hh-steps">.*?</ol>)#s', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		$out['steps_heading'] = wp_strip_all_tags( $m[1][0] ?? '' );
		$out['steps']         = $m[2][0];
		$html                 = substr_replace( $html, '', $m[0][1], strlen( $m[0][0] ) );
	}
	$out['body'] = $html;
	return $out;
}

/** Sibling pages (same parent), for the "other services / therapies / symptoms" rails. */
function hh_siblings(): array {
	$p = get_post();
	return $p && $p->post_parent ? get_pages( [ 'parent' => $p->post_parent, 'sort_column' => 'menu_order,post_title', 'exclude' => [ $p->ID ] ] ) : [];
}

/** Clinic name for a review's branch id. */
function hh_branch_name( ?string $id ): string {
	return [ 'jp-nagar' => 'JP Nagar', 'jayanagar' => 'Jayanagar', 'btm-layout' => 'BTM Layout' ][ $id ?? '' ] ?? '';
}

/** Homepage content exported from the draft (inc/home.json, made by scripts/export-home.mjs). */
function hh_home_data(): array {
	static $d = null;
	return $d ??= json_decode( (string) file_get_contents( __DIR__ . '/home.json' ), true ) ?: [];
}

/** Inline markdown from the draft's data ([text](url), **bold**, [[FACT:key|neutral wording]] as plain text) → safe HTML. */
function hh_inline( string $text ): string {
	$html = esc_html( $text );
	$html = preg_replace( '/\[\[FACT:[^|\]]+\|([^\]]*)\]\]/', '$1', $html );
	$html = preg_replace_callback( '/\[([^\]]+)\]\(([^)]+)\)/', fn( $m ) => '<a href="' . esc_url( hh_fix_url( html_entity_decode( $m[2] ) ) ) . '">' . $m[1] . '</a>', $html );
	return preg_replace( '/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $html );
}
