<?php
/** Landing (the live site's ad pages): call / WhatsApp / book first on a sapphire hero, then the page content, then reviews. */
$c = hh_split_content();
?>
<main id="main">
	<section class="hh-wrap pt-12 pb-14 lg:pt-16">
		<div class="hh-band rounded-[2.5rem] px-6 py-14 sm:px-12 lg:px-16 lg:py-20 grid items-center gap-12 lg:grid-cols-12">
			<div class="lg:col-span-7">
				<h1 class="font-serif text-[clamp(2.4rem,5vw,4.4rem)] leading-[1.04] tracking-[-0.02em] text-white"><?php echo esc_html( hh_h1() ); ?></h1>
				<?php if ( $c['lede'] ) : ?><p class="mt-6 max-w-[56ch] text-[18px] leading-relaxed text-white/80"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
				<?php get_template_part( 'template-parts/blocks/actions', null, [ 'dark' => true ] ); ?>
			</div>
			<?php if ( $c['hero'] ) : ?>
				<img class="aspect-[4/3] w-full rounded-[1.75rem] object-cover lg:col-span-5" src="<?php echo esc_url( $c['hero']['src'] ); ?>" alt="<?php echo esc_attr( $c['hero']['alt'] ); ?>" fetchpriority="high" decoding="async">
			<?php endif; ?>
		</div>
	</section>
	<section class="hh-wrap pb-20"><article class="hh-prose mx-auto max-w-[820px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php get_template_part( 'template-parts/blocks/related' ); ?>
</main>
