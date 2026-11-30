<?php
/**
 * Helpers for markup copied verbatim from the approved draft (design/ai-studio). Plan: 2026-11-30-wp-visual-match.md.
 * inc/icons.json and inc/nav.json are written by scripts/export-home.mjs.
 */

/** Lucide icon as inline SVG, same attributes as lucide-react (24 box, stroke currentColor). */
function hh_lucide( $name, $class = 'w-4 h-4', $stroke = 2 ) {
	static $icons = null;
	$icons ??= json_decode( file_get_contents( __DIR__ . '/icons.json' ), true );
	if ( empty( $icons[ $name ] ) ) {
		return '';
	}
	return sprintf( '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="%s" stroke-linecap="round" stroke-linejoin="round" class="%s" aria-hidden="true">%s</svg>', esc_attr( $stroke ), esc_attr( $class ), $icons[ $name ] );
}

/** Header menus from the draft (siteNav.ts), links passed through hh_fix_url(). */
function hh_nav() {
	static $nav = null;
	if ( null === $nav ) {
		$nav = json_decode( file_get_contents( __DIR__ . '/nav.json' ), true );
		$fix = function ( $l ) { $l['href'] = hh_fix_url( $l['href'] ); return $l; };
		foreach ( $nav['groups'] as &$g ) {
			$g['links'] = array_map( $fix, $g['links'] );
			$g['extra'] = array_map( $fix, $g['extra'] ?? [] );
		}
	}
	return $nav;
}

/** Current request path, e.g. /services/. */
function hh_current_path() {
	return trailingslashit( strtok( $_SERVER['REQUEST_URI'] ?? '/', '?' ) );
}

/** Same rule as the draft's groupActive(). */
function hh_group_active( $g, $path ) {
	if ( '/' === $path ) {
		return false;
	}
	if ( str_starts_with( $path, $g['href'] ) ) {
		return true;
	}
	foreach ( $g['links'] as $l ) {
		if ( '/' !== $l['href'] && str_starts_with( $path, $l['href'] ) ) {
			return true;
		}
	}
	return false;
}

/** The draft's SanctuaryImage: a warm-grey frame with a cover image. $a: src, srcset, sizes, width, height, alt, class, img_class, priority. */
function hh_frame( $a ) {
	$p = ! empty( $a['priority'] );
	return sprintf(
		'<div class="relative overflow-hidden bg-[#ECE8E0] %s"><img src="%s"%s%s width="%d" height="%d" alt="%s" loading="%s"%s decoding="async" class="w-full h-full object-cover %s"></div>',
		esc_attr( $a['class'] ?? '' ),
		esc_url( $a['src'] ),
		empty( $a['srcset'] ) ? '' : ' srcset="' . esc_attr( $a['srcset'] ) . '"',
		empty( $a['sizes'] ) ? '' : ' sizes="' . esc_attr( $a['sizes'] ) . '"',
		$a['width'] ?? 0,
		$a['height'] ?? 0,
		esc_attr( $a['alt'] ?? '' ),
		$p ? 'eager' : 'lazy',
		$p ? ' fetchpriority="high"' : '',
		esc_attr( $a['img_class'] ?? '' )
	);
}

/** srcset for the theme's resized WebP sets: assets/img/<name>-<w>.webp */
function hh_srcset( $name, $widths ) {
	$img = get_template_directory_uri() . '/assets/img/';
	return implode( ', ', array_map( fn( $w ) => "{$img}{$name}-{$w}.webp {$w}w", $widths ) );
}
