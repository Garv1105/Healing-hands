<?php
/** Contact (/contact-us/): intro, the three clinics as cards (address, phone, directions, page), then the content. */
$c = hh_split_content();
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [ 'lede' => $c['lede'], 'layout' => 'center' ] ); ?>
	<section class="hh-wrap pb-20">
		<ul class="grid gap-6 md:grid-cols-3">
			<?php foreach ( hh_branches() as $b ) : $addr = implode( ' ', $b['address'] ); ?>
				<li class="flex flex-col overflow-hidden rounded-[1.75rem] border border-border-subtle bg-white/90">
					<?php echo hh_img( $b['img'], $b['alt'], 'medium_large', 'aspect-[4/3] w-full object-cover' ); ?>
					<div class="flex flex-1 flex-col p-6">
						<h2 class="font-serif text-[24px]"><?php echo esc_html( $b['name'] ); ?></h2>
						<address class="mt-3 flex-1 not-italic text-[15px] leading-relaxed text-text-muted"><?php echo esc_html( $addr ); ?></address>
						<p class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-[14.5px] font-semibold">
							<a class="text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>">Call <?php echo esc_html( HH_PHONE_DISPLAY ); ?></a>
							<a class="text-primary-container" href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Healing Hands Physiotherapy ' . $addr ) ); ?>" target="_blank" rel="noopener">Directions ↗</a>
							<a class="text-text-ink hover:text-primary-container" href="<?php echo hh_url( $b['page'] ); ?>">About this clinic →</a>
						</p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<section class="hh-wrap pb-24"><article class="hh-prose mx-auto max-w-[820px]"><?php echo $c['body']; // filtered content ?></article></section>
</main>
