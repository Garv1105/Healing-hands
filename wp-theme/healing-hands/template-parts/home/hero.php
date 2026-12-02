<?php
/**
 * Homepage hero: markup copied from the draft's HeroSection.tsx (visual match step 4). The page's only H1.
 * The 3D spine mounts into [data-hero-3d] on desktop only (step 5); phones keep the photos.
 * Trust row: HH_TRUST (inc/data.php: Google rating, reviews, patients) plus "Since 2017".
 */
$deck  = hh_hero_photos();
$proof = array_merge(
	array_filter( HH_TRUST ),
	[
		'Since 2017' => 'Physiotherapy in JP Nagar, Jayanagar and BTM Layout, plus home visits',
	]
);
?>
<section id="top" class="relative w-full min-h-screen overflow-x-clip pt-6 sm:pt-10 pb-16 sm:pb-24">
	<div data-hero-3d class="absolute inset-0 z-0 pointer-events-none" aria-hidden="true"></div>

	<div aria-hidden="true" data-parallax="-30" class="pointer-events-none select-none absolute -top-20 right-0 w-[640px] h-[640px] opacity-60">
		<div class="w-full h-full rounded-full bg-[radial-gradient(circle,rgba(227,236,250,0.75)_0%,rgba(251,249,245,0)_70%)]"></div>
		<svg viewBox="0 0 500 500" fill="none" class="absolute inset-0 w-full h-full text-[#4F79B8]/20">
			<path d="M80 420 C 130 240, 270 110, 460 70" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
			<path d="M130 450 C 195 290, 310 175, 480 140" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6" stroke-linecap="round"/>
		</svg>
	</div>

	<div class="relative z-10 max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
			<div class="lg:col-span-7 space-y-6 sm:space-y-7">
				<div class="flex flex-wrap items-center gap-2 text-[13px] font-medium tracking-[0.02em] text-[#55627A]">
					<span class="text-[#0F2A5C] font-semibold">Bengaluru</span>
					<span aria-hidden="true">·</span>
					<span>Physiotherapy in JP Nagar · Jayanagar · BTM Layout</span>
				</div>

				<div class="relative z-10 space-y-5 rounded-2xl p-6 md:p-8 bg-white/50 backdrop-blur-md border border-white/60 shadow-sm">
					<h1 class="font-serif text-[clamp(2.25rem,4.1vw,3.55rem)] leading-[1.15] tracking-[-0.02em] text-[#0E1A2B] text-balance">
						<?php echo esc_html( HH_HERO_H1[0] ); ?><em class="hh-ember-underline italic font-normal text-[#0F2A5C]"><?php echo esc_html( HH_HERO_H1[1] ); ?></em><?php echo esc_html( HH_HERO_H1[2] ); ?>
					</h1>
					<div data-intents class="space-y-4">
						<div role="group" aria-label="Where are you today?" class="flex flex-wrap gap-1.5">
							<?php foreach ( HH_HERO_INTENTS as $i => $in ) : ?>
								<button type="button" data-intent="<?php echo $i; ?>" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>" class="rounded-full border border-[#0F2A5C]/15 px-4 py-2 text-[13.5px] font-semibold cursor-pointer transition-colors duration-200 hover:border-[#0F52BA]"><?php echo esc_html( $in[0] ); ?></button>
							<?php endforeach; ?>
						</div>
						<?php foreach ( HH_HERO_INTENTS as $i => $in ) : ?>
							<p data-intent-panel="<?php echo $i; ?>"<?php echo $i ? ' hidden' : ''; ?> aria-live="polite" class="text-[16px] sm:text-[18px] leading-[1.68] text-[#55627A] max-w-[54ch] min-h-[3.4em]"><?php echo esc_html( $in[1] ); ?></p>
						<?php endforeach; ?>
					</div>
				</div>

				<div data-spine-anchor class="flex flex-wrap items-center gap-3.5 pt-1">
					<a href="#book" class="group inline-flex items-center gap-2.5 rounded-full bg-[#0F52BA] text-[#FBF9F5] px-7 py-3.5 text-[14px] font-semibold whitespace-nowrap shrink-0 hover:bg-[#0C4499] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer shadow-[0_12px_28px_-8px_rgba(15,42,92,0.35)]">
						<span>Book an appointment</span>
						<?php echo hh_lucide( 'arrow-right', 'w-4 h-4 transition-transform duration-200 group-hover:translate-x-1' ); ?>
					</a>
					<?php foreach ( HH_HERO_INTENTS as $i => $in ) : ?>
						<a href="<?php echo esc_attr( $in[3] ); ?>" data-intent-panel="<?php echo $i; ?>"<?php echo $i ? ' hidden' : ''; ?> class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-[#4F79B8] text-[#0F2A5C] bg-transparent px-6 py-3.5 text-[14px] font-semibold whitespace-nowrap shrink-0 hover:bg-[#E3ECFA] active:scale-[0.99] transition-all duration-200 cursor-pointer">
							<?php echo hh_lucide( $in[4], 'w-4 h-4 text-[#2F6BD1]' ); ?>
							<span><?php echo esc_html( $in[2] ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="pt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-[#55627A] tabular-nums">
					<span>No referral needed</span>
					<span aria-hidden="true">·</span>
					<span>You don’t need a diagnosis to book</span>
					<span aria-hidden="true">·</span>
					<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hover:text-[#0F2A5C]">Call or WhatsApp 888 444 7808</a>
				</div>
			</div>

			<div class="lg:col-span-5 relative pt-2 lg:pt-4 pb-6 lg:pb-8">
				<div data-deck class="hh-deck" role="group" aria-label="Photos of our clinics">
					<?php foreach ( $deck as $i => [ $file, $branch, $alt ] ) : $p = hh_deck_src( $file ); ?>
						<figure data-deck-card data-pos="<?php echo $i < 3 ? $i : ( count( $deck ) - 1 === $i ? 'out' : 3 ); ?>">
							<?php if ( $i < 3 ) : ?>
								<img src="<?php echo esc_url( $p['src'] ); ?>"<?php echo $p['srcset'] ? ' srcset="' . esc_attr( $p['srcset'] ) . '"' : ''; ?> sizes="(min-width: 1024px) 38vw, 100vw" alt="<?php echo esc_attr( $alt ); ?>" width="1600" height="1200" <?php echo $i ? 'loading="lazy"' : 'fetchpriority="high"'; ?> decoding="async">
							<?php else : ?>
								<img data-src="<?php echo esc_url( $p['src'] ); ?>" data-srcset="<?php echo esc_attr( $p['srcset'] ); ?>" sizes="(min-width: 1024px) 38vw, 100vw" alt="<?php echo esc_attr( $alt ); ?>" width="1600" height="1200" decoding="async">
							<?php endif; ?>
							<figcaption class="absolute bottom-4 left-4 glass-image-overlay rounded-full px-4 py-2 text-[13px] font-semibold text-[#0E1A2B]"><?php echo esc_html( $branch ); ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
				<p class="mt-8 font-serif text-[18px] leading-snug text-[#0E1A2B]">Hands-on care for relief, exercise for lasting change</p>
			</div>
		</div>

		<div class="hh-reveal mt-12 sm:mt-16 pt-8 border-t border-[#E5E1D8] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
			<?php foreach ( $proof as $value => $label ) : ?>
				<div class="space-y-1">
					<p class="font-serif text-[28px] sm:text-[32px] leading-tight text-[#0F2A5C] tabular-nums"><?php
						// 4.9★ / 1,000+ / 12,000+: the number counts up from 0 when the row comes into view (main.js [data-count]); the year stays still
						if ( preg_match( '/^([\d,.]+)(.*)$/u', $value, $m ) ) {
							printf( '<span data-count="%s" style="display:inline-block;min-width:%dch">%s</span><span class="hh-ember">%s</span>', esc_attr( str_replace( ',', '', $m[1] ) ), strlen( $m[1] ), esc_html( $m[1] ), esc_html( $m[2] ) );
						} else {
							echo esc_html( $value );
						}
					?></p>
					<p class="text-[14px] leading-[1.55] text-[#55627A]"><?php echo esc_html( $label ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>/* desktop 3D spine (src/3d/spine.js): reserve its height now, so the page doesn't jump when it loads */if(matchMedia('(min-width: 1024px) and (pointer: fine)').matches){var h=document.getElementById('top'),a=h.querySelector('[data-spine-anchor]');h.style.minHeight=Math.ceil(a.getBoundingClientRect().bottom-h.getBoundingClientRect().top+28+Math.min(innerHeight*.68,620)+40)+'px'}</script>
