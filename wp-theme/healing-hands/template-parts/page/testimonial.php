<?php
/**
 * Testimonial (wpm-testimonial): the draft's TestimonialPage (pages/templates-read.tsx): large quote in Merienda with left/right arrows through every testimonial (main.js [data-slide]);
 * the patient's photo, name, treatment and star rating; then "More from our patients". Words verbatim from the post.
 */
$html  = apply_filters( 'the_content', get_the_content() );
$read  = fn( $h ) => [
	'quote' => preg_match( '#<p[^>]*>(.*?)</p>#s', $h, $m ) ? wp_strip_all_tags( $m[1] ) : '',
	'treat' => preg_match( '#testimonial-company">(.*?)</div>#s', $h, $m ) ? wp_strip_all_tags( $m[1] ) : '',
	'stars' => preg_match( '#Rated (\d) out of 5#', $h, $m ) ? (int) $m[1] : 0,
];
// this page's quote first, then every other testimonial
$slides = [ [ 'post' => get_post() ] + $read( $html ) ];
foreach ( get_posts( [ 'post_type' => get_post_type(), 'numberposts' => -1, 'exclude' => [ get_the_ID() ] ] ) as $t ) {
	$x = $read( wpautop( $t->post_content ) );
	if ( $x['quote'] ) {
		$slides[] = [ 'post' => $t ] + $x;
	}
}
// then the verified 5★ Google reviews already on the site (inc/related.json), each once; never invented or edited
foreach ( hh_google_reviews() as $g ) {
	$slides[] = [ 'post' => null, 'quote' => $g['quote'], 'treat' => $g['about'] ?? '', 'stars' => HH_REVIEW_STARS[ $g['name'] ] ?? 0, 'name' => $g['name'], 'branch' => hh_branch_name( $g['branch'] ?? null ) ];
}
$more  = get_posts( [ 'post_type' => get_post_type(), 'numberposts' => 8, 'exclude' => [ get_the_ID() ] ] );
$arrow = 'grid h-10 w-10 sm:h-12 sm:w-12 shrink-0 place-items-center rounded-full border border-[#0F2A5C]/20 bg-white text-[#0F2A5C] shadow-sm transition-colors hover:bg-[#0F52BA] hover:text-white cursor-pointer';
?>
<main id="main">
	<section class="hh-wrap pt-14 pb-20 text-center lg:pt-20">
		<div class="hh-enter mx-auto max-w-[980px]">
			<?php echo hh_crumbs( null, false, true ); ?>
			<?php echo hh_lucide( 'quote', 'mx-auto h-12 w-12 text-[#0F52BA]' ); ?>
			<div class="relative mt-8 flex items-center gap-2 sm:gap-5">
			<?php if ( count( $slides ) > 1 ) : ?><button type="button" data-slide="#hh-quotes" data-dir="-1" aria-label="Previous review" class="md:!hidden <?php echo $arrow; ?>"><?php echo hh_lucide( 'chevron-left', 'h-5 w-5' ); ?></button><?php endif; ?>
			<div id="hh-quotes" class="min-w-0 flex-1 flex snap-x snap-mandatory overflow-x-auto [scrollbar-width:none]" tabindex="0" aria-label="Patient reviews">
				<?php foreach ( $slides as $k => $x ) : $tag = $k ? 'p' : 'h1'; // one H1: this page's own patient ?>
					<div class="w-full shrink-0 snap-center px-1">
						<blockquote class="hh-quote text-[clamp(1.25rem,2.4vw,2rem)] leading-[1.55] hh-ink"><?php echo esc_html( $x['quote'] ); ?></blockquote>
						<div class="mt-10 flex flex-col items-center gap-4">
							<?php if ( $x['post'] ) : echo get_the_post_thumbnail( $x['post'], 'thumbnail', [ 'class' => 'h-20 w-20 rounded-full object-cover ring-4 ring-white', 'alt' => '', 'loading' => $k ? 'lazy' : 'eager' ] );
							else : ?><span class="grid h-20 w-20 place-items-center rounded-full bg-[#E3ECFA] font-serif text-[28px] text-[#0F52BA] ring-4 ring-white" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $x['name'], 0, 1 ) ) ); ?></span><?php endif; ?>
							<<?php echo $tag; ?> class="font-serif text-[26px] hh-ink"><?php echo esc_html( $x['post'] ? ( $k ? get_the_title( $x['post'] ) : hh_h1() ) : $x['name'] ); ?></<?php echo $tag; ?>>
							<?php if ( $x['treat'] || ! empty( $x['branch'] ) ) : ?><p class="hh-eyebrow"><?php echo esc_html( implode( ' · ', array_filter( [ $x['treat'], $x['branch'] ?? '' ] ) ) ); ?></p><?php endif; ?>
							<div class="hh-verified-center"><?php echo hh_verified( $x['post'] ? get_the_title( $x['post'] ) : $x['name'], $x['post'] ? 'Patient' : 'Google review', $x['stars'] ?: null ); ?></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?><button type="button" data-slide="#hh-quotes" data-dir="1" aria-label="Next review" class="md:!hidden <?php echo $arrow; ?>"><?php echo hh_lucide( 'chevron-right', 'h-5 w-5' ); ?></button><?php endif; ?>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?><p class="mt-6 text-[14px] font-semibold tabular-nums hh-muted" aria-live="polite" data-slide-count>1 / <?php echo count( $slides ); ?></p><?php endif; ?>
		</div>
		<?php if ( count( $slides ) > 1 ) : // from 768px: fixed at the screen's left/right edges (src/main.css .hh-qarrow) ?>
			<button type="button" data-slide="#hh-quotes" data-dir="-1" aria-label="Previous review" class="hh-qarrow !hidden md:!grid <?php echo $arrow; ?>"><?php echo hh_lucide( 'chevron-left', 'h-6 w-6' ); ?></button>
			<button type="button" data-slide="#hh-quotes" data-dir="1" aria-label="Next review" class="hh-qarrow !hidden md:!grid <?php echo $arrow; ?>"><?php echo hh_lucide( 'chevron-right', 'h-6 w-6' ); ?></button>
		<?php endif; ?>
	</section>
	<?php if ( $more ) : ?>
		<section class="hh-wrap pb-24">
			<?php echo hh_section_head( 'More from our patients', 'Testimonials' ); ?>
			<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $more as $t ) : $tq = $read( wpautop( $t->post_content ) )['quote']; // same reader as the slides (the content has no <p> until wpautop) ?>
					<li><a href="<?php echo esc_url( get_permalink( $t ) ); ?>" class="hh-card hh-card-link flex h-full flex-col gap-4 p-6">
						<?php if ( $tq ) : ?><span class="line-clamp-2 font-serif text-[18px] leading-snug hh-ink">“<?php echo esc_html( $tq ); ?>”</span><span class="-mt-2 text-[13.5px] font-semibold text-[#0F52BA]">Read full review →</span><?php endif; ?>
						<span class="mt-auto flex items-center gap-3 text-[14px] font-semibold hh-ink"><?php echo get_the_post_thumbnail( $t, 'thumbnail', [ 'class' => 'h-9 w-9 rounded-full object-cover', 'alt' => '' ] ); ?><?php echo esc_html( get_the_title( $t ) ); ?></span>
						<span class="self-end"><?php echo hh_verified( get_the_title( $t ), 'Patient', (int) get_post_meta( $t->ID, 'star_rating', true ) ?: null ); ?></span>
					</a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</main>
