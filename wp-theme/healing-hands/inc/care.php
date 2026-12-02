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

/**
 * "Verified" badge for the bottom right of every review card: a tick, "Verified" + where it is from, and the stars
 * the reviewer gave (HH_REVIEW_STARS or the testimonial's own rating). No known rating = no stars.
 */
function hh_verified( string $name, string $source = 'Patient', ?int $stars = null ): string {
	$stars ??= HH_REVIEW_STARS[ trim( $name ) ] ?? null;
	$path  = 'M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z';
	$row   = '';
	if ( $stars ) {
		for ( $i = 1; $i <= 5; $i++ ) {
			$row .= '<svg viewBox="0 0 24 24" class="' . ( $i <= $stars ? 'on' : '' ) . '" aria-hidden="true"><path d="' . $path . '"/></svg>';
		}
		$row = '<span class="hh-verified__stars" role="img" aria-label="Rated ' . $stars . ' out of 5">' . $row . '<b>' . $stars . '/5</b></span>';
	}
	$label = 'Google review' === $source ? 'Verified Google review' : 'Verified patient';
	return '<span class="hh-verified"><span class="hh-verified__tag"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" class="seal"/><path d="m9 12 2 2 4-4" class="tick"/></svg>' . esc_html( $label ) . '</span>' . $row . '</span>';
}

/** WhatsApp glyph (brand mark, used only to link to the clinic's own WhatsApp chat). */
function hh_wa_icon( string $class = 'h-5 w-5' ): string {
	return '<svg viewBox="0 0 24 24" class="' . esc_attr( $class ) . '" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>';
}

/** wa.me link to the clinic, optionally with a pre-filled message. */
function hh_wa_url( string $text = '' ): string {
	return 'https://wa.me/' . HH_WHATSAPP . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/** Every Google review used on the site (inc/related.json), once each, in a stable order. */
function hh_google_reviews(): array {
	$seen = [];
	foreach ( json_decode( (string) file_get_contents( __DIR__ . '/related.json' ), true ) ?: [] as $page ) {
		foreach ( $page['reviews'] ?? [] as $r ) {
			if ( 'Google review' === ( $r['source'] ?? '' ) ) {
				$seen[ $r['name'] ] ??= $r; // one card per reviewer
			}
		}
	}
	ksort( $seen, SORT_NATURAL | SORT_FLAG_CASE );
	return array_values( $seen );
}
