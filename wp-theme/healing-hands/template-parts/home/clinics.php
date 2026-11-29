<?php
/**
 * "Three clinics in South Bangalore" (draft ClinicLocations.tsx). Real branch photos and addresses; opening hours and
 * access are left out until the clinic confirms them (docs/content/FACTS.md).
 */
$clinics = hh_home_data()['clinics'] ?? [];
$pages   = [ 'jp-nagar' => 'jpnagar', 'jayanagar' => 'jayanagar', 'btm-layout' => 'btm' ];
$br      = hh_branches();
?>
<section id="clinics" class="hh-wrap pb-20" aria-labelledby="clinics-title">
	<h2 id="clinics-title" class="hh-h2 max-w-[22ch]">Three clinics in South Bangalore. Pick the one that’s <em class="italic text-primary-container">easiest</em> to reach.</h2>
	<ul class="mt-10 grid gap-6 md:grid-cols-3">
		<?php foreach ( $clinics as $c ) : $b = $br[ $pages[ $c['id'] ] ?? '' ] ?? null; if ( ! $b ) continue; ?>
			<li><a class="group flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-border-subtle bg-white/85" href="<?php echo hh_url( $b['page'] ); ?>">
				<img class="aspect-[4/3] w-full object-cover" src="<?php echo esc_url( home_url( preg_replace( '#^/u/#', '/wp-content/uploads/', $c['image'] ) ) ); ?>" alt="<?php echo esc_attr( $c['name'] ); ?>" loading="lazy" decoding="async">
				<div class="flex flex-1 flex-col p-6">
					<h3 class="font-serif text-[24px] group-hover:text-primary-container"><?php echo esc_html( $c['shortName'] ); ?></h3>
					<p class="mt-1 text-[13px] font-semibold text-primary-container"><?php echo esc_html( $c['neighbourhood'] ); ?></p>
					<p class="mt-3 flex-1 text-[15px] leading-relaxed text-text-muted"><?php echo esc_html( implode( ' ', $b['address'] ) ); ?></p>
					<span class="mt-5 text-[14.5px] font-semibold text-forest-rich">See the clinic →</span>
				</div>
			</a></li>
		<?php endforeach; ?>
	</ul>
</section>
