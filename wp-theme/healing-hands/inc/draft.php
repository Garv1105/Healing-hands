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
		$fix = function ( $l ) use ( &$fix ) {
			$l['href'] = hh_fix_url( $l['href'] );
			if ( ! empty( $l['children'] ) ) {
				$l['children'] = array_map( $fix, $l['children'] );
			}
			return $l;
		};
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

/** Card image for a page or post (the draft's index "img"): its featured image, else the first image in its content. */
function hh_card_img( $p ) {
	$src = get_the_post_thumbnail_url( $p, 'medium_large' );
	if ( ! $src && preg_match( '/<img[^>]+src="([^"]+)"/', get_post_field( 'post_content', $p ), $m ) ) {
		$src = $m[1];
	}
	return $src ?: '';
}

/** srcset + sizes for a card's featured image (2 Dec 2026: cards used only the 768px copy, soft on large screens). */
function hh_card_srcset( $p, $sizes = '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw' ) {
	$id  = get_post_thumbnail_id( $p );
	$set = $id ? wp_get_attachment_image_srcset( $id, 'large' ) : '';
	return $set ? ' srcset="' . esc_attr( $set ) . '" sizes="' . esc_attr( $sizes ) . '"' : '';
}

/** The draft's Crumbs: Home › parent › this page. */
function hh_crumbs( $parent = null, $light = false, $center = false ) {
	$c   = $light ? 'text-white/75 hover:text-white' : 'hh-muted hover:text-[#0F52BA]';
	$sep = '<span aria-hidden="true">›</span>';
	$out = '<nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-[13.5px] font-medium ' . ( $center ? 'justify-center ' : '' ) . ( $light ? 'text-white/75' : 'hh-muted' ) . '">';
	$out .= '<a href="' . esc_url( home_url( '/' ) ) . '" class="' . $c . '">Home</a>';
	if ( $parent ) {
		$out .= $sep . '<a href="' . esc_url( home_url( $parent[1] ) ) . '" class="' . $c . '">' . esc_html( $parent[0] ) . '</a>';
	}
	return $out . $sep . '<span aria-current="page" class="' . ( $light ? 'text-white' : 'hh-ink' ) . '">' . esc_html( hh_h1() ) . '</span></nav>';
}

/** The draft's SectionHead: mono eyebrow + serif title, optional action on the right. */
function hh_section_head( $title, $eyebrow = '', $action = '' ) {
	return '<div class="mb-10 flex flex-wrap items-end justify-between gap-6"><div>'
		. ( $eyebrow ? '<p class="hh-eyebrow mb-3">' . esc_html( $eyebrow ) . '</p>' : '' )
		. '<h2 class="hh-title text-[clamp(2rem,3.6vw,3.2rem)]">' . esc_html( $title ) . '</h2></div>' . $action . '</div>';
}

/**
 * The draft's Toc: gives each H2 in $html an id and returns [ html, "On this page" nav (or '' under 3 headings) ].
 * main.js ([data-toc]) highlights the heading being read.
 */
function hh_toc( $html ) {
	$toc  = [];
	$html = preg_replace_callback( '#<h2>(.*?)</h2>#s', function ( $m ) use ( &$toc ) {
		$text = wp_strip_all_tags( $m[1] );
		$id   = sanitize_title( $text );
		if ( strlen( $text ) < 80 ) {
			$toc[] = [ $id, $text ];
		}
		return '<h2 id="' . esc_attr( $id ) . '">' . $m[1] . '</h2>';
	}, $html );
	if ( count( $toc ) < 3 ) {
		return [ $html, '' ];
	}
	$nav = '<nav aria-label="On this page" data-toc class="hh-card p-6"><p class="hh-eyebrow hh-toc-label mb-3">On this page</p><ol class="space-y-0.5">';
	foreach ( $toc as $i => [ $id, $t ] ) {
		$nav .= sprintf( '<li><a href="#%s" class="hh-toc-link flex gap-3 rounded-xl px-3 py-2 text-[14.5px] transition-colors"><span class="font-mono text-[11.5px] opacity-60 pt-0.5">%02d</span>%s</a></li>', esc_attr( $id ), $i + 1, esc_html( $t ) );
	}
	return [ $html, $nav . '</ol></nav>' ];
}

/**
 * The draft's VisitCard: the three branches on sapphire with their hours, Plan your visit + call.
 */
function hh_visit_card( $title = 'Visit a Healing Hands clinic' ) {
	$out = '<div class="hh-sapphire rounded-[1.75rem] p-6"><p class="font-serif text-[24px] leading-tight">' . esc_html( $title ) . '</p><ul class="mt-4 space-y-3 text-[14px]">';
	foreach ( hh_home_data()['clinics'] as $c ) {
		$out .= '<li class="flex items-start gap-3 border-t border-white/15 pt-3">' . hh_lucide( 'clock', 'mt-0.5 h-4 w-4 shrink-0 text-[#9CC4FF]' )
			. '<span><b class="font-semibold">' . esc_html( $c['shortName'] ) . '</b><br><span class="text-white/75">' . esc_html( $c['hours'] ) . '</span></span></li>';
	}
	return $out . '</ul>'
		. '<a href="' . esc_url( home_url( HH_BOOK_URL ) ) . '" class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-white text-[14px] font-semibold text-[#0B1B3A] transition-transform hover:-translate-y-0.5">Plan your visit ' . hh_lucide( 'arrow-right', 'h-4 w-4' ) . '</a>'
		. '<a href="tel:+91' . esc_attr( HH_PHONE ) . '" class="mt-2 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-white/30 text-[14px] font-semibold text-white hover:border-white">' . hh_lucide( 'phone', 'h-4 w-4' ) . ' 888 444 7808</a></div>';
}

/** srcset for the theme's resized WebP sets: assets/img/<name>-<w>.webp */
function hh_srcset( $name, $widths ) {
	$img = get_template_directory_uri() . '/assets/img/';
	return implode( ', ', array_map( fn( $w ) => "{$img}{$name}-{$w}.webp {$w}w", $widths ) );
}
