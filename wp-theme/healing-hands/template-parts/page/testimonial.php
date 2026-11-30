<?php
/**
 * Testimonial (wpm-testimonial): the draft's TestimonialPage (pages/templates-read.tsx): one quote, large, in Merienda;
 * the patient's photo, name, treatment and star rating; then "More from our patients". Words verbatim from the post.
 */
$html  = apply_filters( 'the_content', get_the_content() );
$quote = preg_match( '#<p>(.*?)</p>#s', $html, $m ) ? wp_strip_all_tags( $m[1] ) : '';
$treat = preg_match( '#testimonial-company">(.*?)</div>#s', $html, $m ) ? wp_strip_all_tags( $m[1] ) : '';
$stars = preg_match( '#Rated (\d) out of 5#', $html, $m ) ? (int) $m[1] : 0;
$star  = '<svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z"/></svg>';
$more  = get_posts( [ 'post_type' => get_post_type(), 'numberposts' => 8, 'exclude' => [ get_the_ID() ] ] );
?>
<main id="main">
	<section class="hh-wrap pt-14 pb-20 text-center lg:pt-20">
		<div class="hh-enter mx-auto max-w-[980px]">
			<?php echo hh_crumbs( null, false, true ); ?>
			<?php echo hh_lucide( 'quote', 'mx-auto h-12 w-12 text-[#0F52BA]' ); ?>
			<blockquote class="hh-quote mt-8 text-[clamp(1.4rem,2.8vw,2.3rem)] leading-[1.5] hh-ink"><?php echo esc_html( $quote ); ?></blockquote>
			<div class="mt-12 flex flex-col items-center gap-4">
				<?php if ( has_post_thumbnail() ) : ?><?php the_post_thumbnail( 'thumbnail', [ 'class' => 'h-20 w-20 rounded-full object-cover ring-4 ring-white', 'alt' => '' ] ); ?><?php endif; ?>
				<h1 class="font-serif text-[26px] hh-ink"><?php echo esc_html( hh_h1() ); ?></h1>
				<?php if ( $treat ) : ?><p class="hh-eyebrow"><?php echo esc_html( $treat ); ?></p><?php endif; ?>
				<?php if ( $stars ) : ?><p class="flex gap-1 text-[#E0A526]" aria-label="Rated <?php echo $stars; ?> out of 5 stars"><?php echo str_repeat( $star, $stars ); ?></p><?php endif; ?>
			</div>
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
