<?php
/**
 * Our Team: the draft's TeamPage (pages/templates-clinic.tsx): title with a head count, intro, branch filter chips
 * (main.js [data-team-filter]), portrait cards (greyscale → colour on hover), then the sections after the portraits.
 * People come from the page content (figure.hh-person, written by scripts/wp-push.mjs from the live roster).
 */
$c      = hh_split_content();
$people = [];
preg_match_all( '#<figure class="hh-person">\s*<img[^>]*src="([^"]+)"[^>]*alt="([^"]*)"[^>]*>\s*<figcaption><strong>(.*?)</strong>(.*?)</figcaption>\s*</figure>#s', $c['body'], $m, PREG_SET_ORDER );
$first = $m ? strpos( $c['body'], $m[0][0] ) : false;
foreach ( $m as $x ) {
	preg_match_all( '#<span>(.*?)</span>#s', $x[4], $ls );
	$lines    = $ls[1];
	$t        = wp_strip_all_tags( implode( ' ', $lines ) );
	// a person can work at several branches (Dr Iba: all three), so the filter groups are a list
	$group    = array_keys( array_filter( [ 'JP Nagar' => '/JP Nagar/i', 'Jayanagar' => '/Jayanagar/i', 'BTM Layout' => '/BTM/i' ], fn( $re ) => preg_match( $re, $t ) ) )
		?: [ preg_match( '/Home Care/i', $t ) ? 'Home care' : 'Leadership & specialists' ];
	$people[] = [ 'img' => $x[1], 'alt' => $x[2], 'name' => $x[3], 'lines' => $lines, 'group' => $group ];
}
$intro  = false === $first ? '' : substr( $c['body'], 0, $first );
$after  = preg_replace( '#<figure class="hh-person">.*?</figure>#s', '', false === $first ? $c['body'] : substr( $c['body'], $first ) );
$groups = array_values( array_unique( array_merge( [ 'All' ], ...array_column( $people, 'group' ) ) ) );
?>
<main id="main">
	<header class="hh-wrap grid gap-10 pt-14 pb-12 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-8">
			<?php echo hh_crumbs(); ?>
			<p class="hh-eyebrow mb-5"><?php echo count( $people ); ?> people · 3 branches</p>
			<h1 class="hh-title text-[clamp(3rem,7vw,6.4rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<div class="hh-article mt-4">
				<?php if ( $c['lede'] ) : ?><p><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
				<?php echo $intro; // filtered content ?>
			</div>
		</div>
		<div class="hh-enter flex items-end lg:col-span-4 lg:justify-end" style="animation-delay:.1s"><?php get_template_part( 'template-parts/blocks/actions', null, [ 'class' => '' ] ); ?></div>
	</header>
	<?php if ( $people ) : ?>
		<section class="hh-wrap pb-24" data-team-filter>
			<div role="group" aria-label="Filter by branch" class="mb-8 flex flex-wrap gap-2">
				<?php foreach ( $groups as $g ) : ?><button type="button" data-group="<?php echo esc_attr( $g ); ?>" aria-pressed="<?php echo 'All' === $g ? 'true' : 'false'; ?>" class="hh-chip cursor-pointer"><?php echo esc_html( $g ); ?></button><?php endforeach; ?>
			</div>
			<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
				<?php foreach ( $people as $k => $p ) : ?>
					<li id="<?php echo esc_attr( sanitize_title( preg_replace( '/\s+-\s.*$/', '', wp_strip_all_tags( $p['name'] ) ) ) ); ?>" data-group="<?php echo esc_attr( implode( '|', $p['group'] ) ); ?>" class="hh-reveal hh-card group overflow-hidden" style="transition-delay:<?php echo ( $k % 4 ) * 50; ?>ms">
						<div class="aspect-[4/5] overflow-hidden bg-[#DDE5F2]">
							<img src="<?php echo esc_url( $p['img'] ); ?>" alt="<?php echo esc_attr( $p['alt'] ); ?>" loading="lazy" decoding="async" class="h-full w-full object-cover object-top grayscale transition-[filter,transform] duration-700 group-hover:scale-[1.03] group-hover:grayscale-0">
						</div>
						<div class="p-5">
							<p class="font-serif text-[22px] leading-tight hh-ink"><?php echo wp_kses_post( $p['name'] ); ?></p>
							<?php foreach ( $p['lines'] as $l ) : ?><p class="mt-1.5 text-[14px] leading-snug hh-muted"><?php echo wp_kses_post( $l ); ?></p><?php endforeach; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
	<?php if ( trim( wp_strip_all_tags( $after ) ) ) : ?>
		<section class="hh-wrap pb-24"><article class="hh-article mx-auto max-w-[900px]"><?php echo $after; // filtered content ?></article></section>
	<?php endif; ?>
</main>
