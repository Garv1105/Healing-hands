<?php
/** Contact (/contact-us/): the draft's ContactPage (pages/templates-clinic.tsx): call / WhatsApp / email, the three branches as cards, then the page's remaining content. */
$c     = hh_split_content();
// the page's first photo (JP Nagar's) is lifted out of the text as a hero this template never shows: put it back
if ( $c['hero'] ) {
	$c['body'] = preg_replace( '#(<h2[^>]*>J\.?P\.? Nagar[^<]*</h2>)#i', '$1<figure><img src="' . esc_url( $c['hero']['src'] ) . '" alt="' . esc_attr( $c['hero']['alt'] ) . '" loading="lazy" decoding="async"></figure>', $c['body'], 1 );
}
$pages = [ 'jp-nagar' => '/contact-us/jp-nagar-branch/', 'jayanagar' => '/contact-us/jayanagar-branch/', 'btm-layout' => '/contact-us/btm-branch/' ];
defined( 'HH_CLINIC_DETAILS' ) || define( 'HH_CLINIC_DETAILS', false );
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-12 lg:pt-20">
		<div class="hh-enter max-w-[900px]">
			<?php echo hh_crumbs(); ?>
			<h1 class="hh-title text-[clamp(3.4rem,8vw,7rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mt-6"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
			<div class="mt-9 flex flex-wrap gap-3">
				<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hh-btn hh-btn-primary"><?php echo hh_lucide( 'phone', 'h-4 w-4' ); ?> + (91) 888 - 444 - 7808</a>
				<a href="https://wa.me/<?php echo esc_attr( HH_WHATSAPP ); ?>" target="_blank" rel="noopener noreferrer" class="hh-btn hh-btn-ghost"><?php echo hh_lucide( 'message-circle', 'h-4 w-4' ); ?> WhatsApp</a>
				<a href="mailto:Healinghandsblr@gmail.com" class="hh-btn hh-btn-ghost">Healinghandsblr@gmail.com</a>
			</div>
		</div>
	</header>
	<section class="hh-wrap pb-24">
		<ul class="grid gap-5 lg:grid-cols-3">
			<?php foreach ( hh_home_data()['clinics'] as $i => $cl ) : $url = home_url( $pages[ $cl['id'] ] ); $maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Healing Hands Advanced Physiotherapy Clinic ' . $cl['address'] ); ?>
				<li class="hh-reveal hh-card flex flex-col overflow-hidden" style="transition-delay:<?php echo $i * 80; ?>ms">
					<a href="<?php echo esc_url( $url ); ?>" class="block aspect-[4/3] overflow-hidden bg-[#DDE5F2]"><img src="<?php echo esc_url( home_url( preg_replace( '#^/u/#', '/wp-content/uploads/', $cl['image'] ) ) ); ?>" alt="<?php echo esc_attr( $cl['name'] ); ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]"></a>
					<div class="flex flex-1 flex-col p-7">
						<h2 class="font-serif text-[28px] leading-tight hh-ink"><a href="<?php echo esc_url( $url ); ?>" class="hover:text-[#0F52BA]"><?php echo esc_html( $cl['name'] ); ?></a></h2>
						<ul class="mt-5 flex-1 space-y-4 text-[15px]">
							<li class="flex gap-3"><?php echo hh_lucide( 'map-pin', 'mt-0.5 h-5 w-5 shrink-0 text-[#0F52BA]' ); ?><span class="hh-ink"><?php echo esc_html( $cl['address'] ); ?><a href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer" class="mt-1.5 flex w-fit items-center gap-1 text-[14px] font-semibold text-[#0F52BA]">Get directions <?php echo hh_lucide( 'arrow-up-right', 'h-3.5 w-3.5' ); ?></a></span></li>
							<li class="flex gap-3"><?php echo hh_lucide( 'clock', 'mt-0.5 h-5 w-5 shrink-0 text-[#0F52BA]' ); ?><span class="hh-ink"><?php echo esc_html( $cl['hours'] ); ?></span></li>
							<li class="flex gap-3"><?php echo hh_lucide( 'phone', 'mt-0.5 h-5 w-5 shrink-0 text-[#0F52BA]' ); ?><a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hh-ink font-semibold hover:underline underline-offset-4"><?php echo esc_html( $cl['phone'] ); ?></a></li>
						</ul>
						<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="group hh-btn hh-btn-primary mt-7 w-full">Book at <?php echo esc_html( $cl['shortName'] ); ?> <?php echo hh_lucide( 'arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-1' ); ?></a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php if ( trim( wp_strip_all_tags( $c['body'] ) ) ) : ?>
		<section class="hh-wrap pb-24"><article class="hh-article mx-auto max-w-[820px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php endif; ?>
</main>
