<?php
/**
 * Careers: the draft's CareersPage (pages/templates-read.tsx): title with the number of openings, intro, one card per
 * job (H3): its text, "Key: value" list items as a fact table, other items as a list; then "Send Your CV" on sapphire.
 */
$c     = hh_split_content();
$parts = preg_split( '#(?=<h[23][\s>])#', $c['body'] );
$intro = '';
$jobs  = [];
foreach ( $parts as $chunk ) {
	if ( preg_match( '#^<h[23][^>]*>(.*?)</h[23]>(.*)$#s', trim( $chunk ), $m ) ) {
		if ( preg_match( '/Send Your CV/i', $m[1] ) ) {
			break;
		}
		$jobs[] = [ wp_strip_all_tags( $m[1] ), $m[2] ];
	} elseif ( ! $jobs ) {
		$intro .= $chunk;
	}
}
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-14 lg:pt-20">
		<div class="hh-enter max-w-[900px]">
			<?php echo hh_crumbs(); ?>
			<p class="hh-eyebrow mb-5">Careers · <?php echo count( $jobs ); ?> openings</p>
			<h1 class="hh-title text-[clamp(3rem,7vw,6rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<div class="hh-article mt-4"><?php if ( $c['lede'] ) : ?><p><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?><?php echo $intro; // filtered content ?></div>
		</div>
	</header>
	<section class="hh-wrap pb-16">
		<ul class="grid gap-5 lg:grid-cols-2">
			<?php foreach ( $jobs as $i => [ $title, $html ] ) :
				preg_match_all( '#<li>(.*?)</li>#s', $html, $li );
				$facts = $other = [];
				foreach ( $li[1] as $x ) {
					$t = wp_strip_all_tags( $x );
					if ( preg_match( '/^\s*salary\b/i', $t ) ) {
						continue; // owner's request (2 Dec 2026): no salary figures on the site
					}
					if ( preg_match( '/^([^:]{2,40}):\s(.+)$/s', $t, $kv ) ) {
						$facts[] = [ $kv[1], $kv[2] ];
					} else {
						$other[] = $t;
					}
				}
				preg_match_all( '#<p>(.*?)</p>#s', $html, $ps );
				?>
				<li class="hh-reveal hh-card flex flex-col p-7 lg:p-9" style="transition-delay:<?php echo $i * 80; ?>ms">
					<?php echo hh_lucide( 'briefcase', 'h-6 w-6 text-[#0F52BA]' ); ?>
					<h2 class="mt-4 font-serif text-[30px] leading-tight hh-ink"><?php echo esc_html( $title ); ?></h2>
					<?php foreach ( $ps[1] as $p ) : ?><p class="mt-3 text-[15.5px] leading-relaxed hh-muted"><?php echo wp_kses_post( $p ); ?></p><?php endforeach; ?>
					<?php if ( $facts ) : ?>
						<dl class="mt-6 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2.5 border-t hh-rule pt-6 text-[15px]">
							<?php foreach ( $facts as [ $k, $v ] ) : ?><dt class="font-semibold hh-ink"><?php echo esc_html( $k ); ?></dt><dd class="hh-muted"><?php echo esc_html( $v ); ?></dd><?php endforeach; ?>
						</dl>
					<?php endif; ?>
					<?php if ( $other ) : ?><ul class="mt-5 space-y-1.5 text-[14.5px] hh-muted"><?php foreach ( $other as $o ) : ?><li>· <?php echo esc_html( $o ); ?></li><?php endforeach; ?></ul><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="hh-sapphire mt-8 flex flex-col items-start justify-between gap-6 rounded-[2rem] p-8 sm:flex-row sm:items-center lg:p-10">
			<p class="font-serif text-[clamp(1.6rem,2.8vw,2.4rem)] leading-tight">Send Your CV</p>
			<a href="mailto:Healinghandsblr@gmail.com?subject=CV" class="hh-btn bg-white text-[#0B1B3A] hover:bg-[#EAF1FF]"><?php echo hh_lucide( 'mail', 'h-4 w-4' ); ?> Healinghandsblr@gmail.com</a>
		</div>
	</section>
</main>
