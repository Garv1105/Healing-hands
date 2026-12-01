<?php
/**
 * About: the draft's AboutPage (pages/templates-clinic.tsx): big title with the clinic's name above it, photo, then
 * each H2 of the page as a numbered chapter (sticky title left; text right, first paragraph large; a founder photo
 * sits beside the text), then cards to Our Team / Our Locations / Careers.
 */
$c        = hh_split_content();
// a short tagline before the first chapter is the lede too (hh_split_content only lifts paragraphs of 60+ characters)
if ( ! $c['lede'] && preg_match( '#^\s*<p>(.*?)</p>#s', $c['body'], $m ) ) {
	$c['lede'] = $m[1];
	$c['body'] = substr( $c['body'], strlen( $m[0] ) );
}
// a paragraph made only of links ("Book an Assessment  Find a Clinic") renders as a row of buttons
$c['body'] = preg_replace( '#<p>((?:\s*<a [^>]+>[^<]+</a>)+)\s*</p>#', '<p class="hh-cta-row">$1</p>', $c['body'] );
$chapters = [];
foreach ( preg_split( '#(?=<h2[\s>])#', $c['body'] ) as $chunk ) {
	if ( preg_match( '#^<h2[^>]*>(.*?)</h2>(.*)$#s', trim( $chunk ), $m ) ) {
		$chapters[] = [ wp_strip_all_tags( $m[1] ), $m[2] ];
	}
}
$desc = get_post_meta( get_the_ID(), '_yoast_wpseo_metadesc', true );
?>
<main id="main">
	<section class="hh-wrap grid items-end gap-12 pt-14 pb-20 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-7">
			<?php echo hh_crumbs(); ?>
			<p class="hh-eyebrow mb-5">Healing Hands Advanced Physiotherapy Clinic</p>
			<h1 class="hh-title text-[clamp(3.4rem,8vw,7.4rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] || $desc ) : ?><p class="hh-lede mt-6"><?php echo wp_kses_post( $c['lede'] ?: $desc ); ?></p><?php endif; ?>
			<?php get_template_part( 'template-parts/blocks/actions' ); ?>
		</div>
		<?php if ( $c['hero'] ) : ?>
			<div class="hh-enter lg:col-span-5" style="animation-delay:.12s"><img src="<?php echo esc_url( $c['hero']['src'] ); ?>" alt="<?php echo esc_attr( $c['hero']['alt'] ?: hh_h1() ); ?>" fetchpriority="high" decoding="async" class="aspect-[4/3] w-full rounded-[2rem] object-cover shadow-[0_40px_80px_-40px_rgba(11,27,58,0.55)]"></div>
		<?php endif; ?>
	</section>
	<section class="hh-wrap pb-24">
		<ol class="border-t hh-rule">
			<?php foreach ( $chapters as $i => [ $title, $html ] ) :
				// photos leave the text; a single founder/doctor photo sits beside it as a portrait
				preg_match_all( '#<figure[^>]*>\s*<img[^>]+src="([^"]+)"[^>]*alt="([^"]*)"[^>]*>.*?</figure>#s', $html, $pm, PREG_SET_ORDER );
				$text     = preg_replace( '#<figure[^>]*>\s*<img[^>]*>.*?</figure>#s', '', $html );
				$portrait = 1 === count( $pm ) && preg_match( '/founder|dr /i', $pm[0][2] );
				?>
				<li class="grid gap-8 border-b hh-rule py-14 lg:grid-cols-12 lg:py-20">
					<div class="lg:col-span-4">
						<div class="sticky top-28">
							<span class="font-mono text-[13px] font-bold text-[#0F52BA]"><?php printf( '%02d', $i + 1 ); ?></span>
							<h2 class="mt-3 hh-title text-[clamp(2.2rem,4vw,3.6rem)]"><?php echo esc_html( $title ); ?></h2>
						</div>
					</div>
					<div class="hh-reveal lg:col-span-8 <?php echo $portrait ? 'grid items-start gap-10 md:grid-cols-[1fr_minmax(0,280px)]' : ''; ?>">
						<div class="hh-article hh-chapter"><?php echo $text; // filtered content ?></div>
						<?php foreach ( $pm as $p ) : ?><img src="<?php echo esc_url( $p[1] ); ?>" alt="<?php echo esc_attr( $p[2] ); ?>" loading="lazy" decoding="async" class="w-full rounded-[1.75rem] object-cover <?php echo $portrait ? 'aspect-[4/5] object-top' : 'mt-6 bg-white p-4'; ?>"><?php endforeach; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<section class="hh-wrap pb-24">
		<ul class="grid gap-4 md:grid-cols-3">
			<?php foreach ( [ [ 'Our Team', '/our-team/', 'Meet Our Team' ], [ 'Our Locations', '/bangalore/', 'Physiotherapy Clinic in Bangalore' ], [ 'Careers', '/careers/', 'Job Openings' ] ] as $i => [ $eb, $url, $t ] ) : ?>
				<li class="hh-reveal" style="transition-delay:<?php echo $i * 60; ?>ms">
					<a href="<?php echo esc_url( home_url( $url ) ); ?>" class="hh-card hh-card-link group flex h-full items-end justify-between gap-6 p-7">
						<span><span class="hh-eyebrow"><?php echo esc_html( $eb ); ?></span><span class="mt-3 block font-serif text-[24px] leading-tight hh-ink"><?php echo esc_html( $t ); ?></span></span>
						<?php echo hh_lucide( 'arrow-up-right', 'h-5 w-5 shrink-0 text-[#0F52BA] transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
</main>
