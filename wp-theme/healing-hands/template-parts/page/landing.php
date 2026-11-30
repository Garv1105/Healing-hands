<?php
/** Landing (the live site's ad pages): the draft's LandingPage (pages/templates-care.tsx): call / WhatsApp / book first on a sapphire hero, then the content, then reviews. */
$c = hh_split_content();
?>
<main id="main">
	<section class="hh-wrap pt-14 pb-16 lg:pt-20">
		<div class="hh-enter hh-sapphire relative overflow-hidden rounded-[2.5rem] px-6 py-14 sm:px-12 lg:px-16 lg:py-20">
			<div class="grid items-center gap-12 lg:grid-cols-12">
				<div class="lg:col-span-7">
					<h1 class="font-serif text-[clamp(2.4rem,5vw,4.4rem)] leading-[1.04] tracking-[-0.02em] !text-white"><?php echo esc_html( hh_h1() ); ?></h1>
					<?php if ( $c['lede'] ) : ?><p class="mt-6 max-w-[56ch] text-[18px] leading-relaxed text-white/80"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
					<div class="mt-9 flex flex-wrap gap-3">
						<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hh-btn bg-white text-[#0B1B3A] hover:bg-[#EAF1FF]"><?php echo hh_lucide( 'phone', 'h-4 w-4' ); ?> Call 888 444 7808</a>
						<a href="https://wa.me/<?php echo esc_attr( HH_WHATSAPP ); ?>" target="_blank" rel="noopener noreferrer" class="hh-btn border border-white/40 text-white hover:border-white"><?php echo hh_lucide( 'message-circle', 'h-4 w-4' ); ?> WhatsApp us</a>
						<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="hh-btn text-white/90 underline decoration-white/40 underline-offset-4 hover:text-white">Book online <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
					</div>
				</div>
				<?php if ( $c['hero'] ) : ?>
					<img src="<?php echo esc_url( $c['hero']['src'] ); ?>" alt="<?php echo esc_attr( $c['hero']['alt'] ); ?>" fetchpriority="high" decoding="async" class="aspect-[4/3] w-full rounded-[1.75rem] object-cover lg:col-span-5">
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="hh-wrap pb-24"><article class="hh-article mx-auto max-w-[820px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'posts' => false ] ); ?>
</main>
