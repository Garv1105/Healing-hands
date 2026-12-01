<?php
/**
 * Testimonial (wpm-testimonial): the draft's TestimonialPage (pages/templates-read.tsx): large quote in Merienda with left/right arrows through every testimonial (main.js [data-slide]);
 * the patient's photo, name, treatment and star rating; then "More from our patients". Words verbatim from the post.
 */
$html  = apply_filters( 'the_content', get_the_content() );
$star  = '<svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z"/></svg>';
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
$more  = get_posts( [ 'post_type' => get_post_type(), 'numberposts' => 8, 'exclude' => [ get_the_ID() ] ] );
$arrow = 'grid h-12 w-12 shrink-0 place-items-center rounded-full border border-[#0F2A5C]/20 bg-white text-[#0F2A5C] shadow-sm transition-colors hover:bg-[#0F52BA] hover:text-white cursor-pointer';
?>
<main id="main">
	<section class="hh-wrap pt-14 pb-20 text-center lg:pt-20">
		<div class="hh-enter mx-auto max-w-[980px]">
			<?php echo hh_crumbs( null, false, true ); ?>
			<?php echo hh_lucide( 'quote', 'mx-auto h-12 w-12 text-[#0F52BA]' ); ?>
			<div id="hh-quotes" class="mt-8 flex snap-x snap-mandatory overflow-x-auto [scrollbar-width:none]" tabindex="0" aria-label="Patient testimonials">
				<?php foreach ( $slides as $k => $x ) : $tag = $k ? 'p' : 'h1'; // one H1: this page's own patient ?>
					<div class="w-full shrink-0 snap-center px-1">
						<blockquote class="hh-quote text-[clamp(1.25rem,2.4vw,2rem)] leading-[1.55] hh-ink"><?php echo esc_html( $x['quote'] ); ?></blockquote>
						<div class="mt-10 flex flex-col items-center gap-4">
							<?php echo get_the_post_thumbnail( $x['post'], 'thumbnail', [ 'class' => 'h-20 w-20 rounded-full object-cover ring-4 ring-white', 'alt' => '', 'loading' => $k ? 'lazy' : 'eager' ] ); ?>
							<<?php echo $tag; ?> class="font-serif text-[26px] hh-ink"><?php echo esc_html( $k ? get_the_title( $x['post'] ) : hh_h1() ); ?></<?php echo $tag; ?>>
							<?php if ( $x['treat'] ) : ?><p class="hh-eyebrow"><?php echo esc_html( $x['treat'] ); ?></p><?php endif; ?>
							<?php if ( $x['stars'] ) : ?><p class="flex gap-1 text-[#E0A526]" aria-label="Rated <?php echo (int) $x['stars']; ?> out of 5 stars"><?php echo str_repeat( $star, $x['stars'] ); ?></p><?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?>
				<div class="mt-8 flex items-center justify-center gap-4">
					<button type="button" data-slide="#hh-quotes" data-dir="-1" aria-label="Previous testimonial" class="<?php echo $arrow; ?>"><?php echo hh_lucide( 'chevron-left', 'h-5 w-5' ); ?></button>
					<p class="min-w-[4.5rem] text-[14px] font-semibold tabular-nums hh-muted" aria-live="polite" data-slide-count>1 / <?php echo count( $slides ); ?></p>
					<button type="button" data-slide="#hh-quotes" data-dir="1" aria-label="Next testimonial" class="<?php echo $arrow; ?>"><?php echo hh_lucide( 'chevron-right', 'h-5 w-5' ); ?></button>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php if ( $more ) : ?>
		<section class="hh-wrap pb-24">
			<?php echo hh_section_head( 'More from our patients', 'Testimonials' ); ?>
			<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $more as $t ) : $tq = preg_match( '#<p>(.*?)</p>#s', $t->post_content, $mm ) ? wp_strip_all_tags( $mm[1] ) : get_the_title( $t ); ?>
					<li><a href="<?php echo esc_url( get_permalink( $t ) ); ?>" class="hh-card hh-card-link flex h-full flex-col gap-4 p-6">
						<span class="line-clamp-4 font-serif text-[18px] leading-snug hh-ink">“<?php echo esc_html( $tq ); ?>”</span>
						<span class="mt-auto flex items-center gap-3 text-[14px] font-semibold hh-ink"><?php echo get_the_post_thumbnail( $t, 'thumbnail', [ 'class' => 'h-9 w-9 rounded-full object-cover', 'alt' => '' ] ); ?><?php echo esc_html( get_the_title( $t ) ); ?></span>
					</a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</main>
