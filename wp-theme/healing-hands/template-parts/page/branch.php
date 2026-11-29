<?php
/**
 * Branch (/bangalore/best-…/ and /contact-us/<branch>/): hero with the clinic's address card, the visit steps as a
 * sapphire band, the article, then that branch's own patient reviews. Addresses: hh_branches() (original contact pages).
 */
$c    = hh_split_content( true );
$path = hh_path();
$key  = str_contains( $path, 'jayanagar' ) ? 'jayanagar' : ( str_contains( $path, 'btm' ) ? 'btm' : 'jpnagar' );
$b    = hh_branches()[ $key ];
$addr = implode( ' ', $b['address'] );
ob_start(); ?>
<div class="overflow-hidden rounded-[2rem] border border-border-subtle bg-white/90 shadow-[0_40px_80px_-40px_rgba(11,27,58,0.45)]">
	<?php echo hh_img( $b['img'], $b['alt'], 'large', 'aspect-[4/3] w-full object-cover', [ 'loading' => 'eager', 'fetchpriority' => 'high' ] ); ?>
	<div class="p-6">
		<p class="hh-eyebrow">Healing Hands <?php echo esc_html( $b['name'] ); ?></p>
		<address class="mt-3 not-italic text-[15.5px] leading-relaxed text-text-ink"><?php echo esc_html( $addr ); ?></address>
		<p class="mt-3 text-[15px]"><a class="font-semibold text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>"><?php echo esc_html( HH_PHONE_DISPLAY ); ?></a> · <a class="text-text-muted hover:text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE_ALT ); ?>"><?php echo esc_html( HH_PHONE_ALT_DISPLAY ); ?></a></p>
		<a class="mt-4 inline-flex text-[14.5px] font-semibold text-primary-container hover:underline" href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Healing Hands Physiotherapy ' . $addr ) ); ?>" target="_blank" rel="noopener">Get directions ↗</a>
	</div>
</div>
<?php $card = ob_get_clean(); ?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [
		'eyebrow' => 'Clinic · ' . $b['name'],
		'parent'  => str_starts_with( $path, '/contact-us/' ) ? [ 'Contact us', '/contact-us/' ] : [ 'Our clinics', '/bangalore/' ],
		'lede'    => $c['lede'],
		'label'   => 'Book at ' . $b['name'],
		'aside'   => $card,
	] ); ?>
	<?php if ( $c['steps'] ) : ?>
		<section class="hh-wrap pb-20">
			<div class="hh-band rounded-[2.25rem] px-6 py-12 sm:px-10 lg:px-14 lg:py-16">
				<h2 class="max-w-[22ch] font-serif text-[clamp(1.9rem,3.4vw,3rem)] leading-[1.08] text-white"><?php echo esc_html( $c['steps_heading'] ?: 'Your first visit' ); ?></h2>
				<div class="hh-band-steps mt-10"><?php echo $c['steps']; // rendered by scripts/wp-push.mjs ?></div>
			</div>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related' ); ?>
</main>
