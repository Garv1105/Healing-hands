<?php
/**
 * "Three clinics in South Bangalore": three full clinic cards stacked with the same scroll effect as "Treatments we use"
 * (each card is sticky; assets/js/main.js [data-stack] scales back and frosts a card as the next one covers it).
 * The card itself is template-parts/blocks/clinic-card.php (shared with /bangalore/).
 */
$clinics = hh_home_data()['clinics'];
$n       = count( $clinics );
?>
<section id="clinics" data-stack aria-labelledby="cl-title" class="scroll-mt-28 py-20 sm:py-28">
	<div class="mx-auto max-w-[1320px] px-5 sm:px-8 lg:px-12">
		<div class="hh-reveal mb-12 max-w-2xl">
			<p class="mb-2 text-[13px] font-semibold tracking-[0.03em] text-[#4F79B8]">Choose your clinic</p>
			<h2 id="cl-title" class="font-serif text-[clamp(1.9rem,3.2vw,2.75rem)] leading-[1.18] tracking-[-0.015em] text-[#0E1A2B] text-balance">Three clinics in South Bangalore. Pick the one that’s <em class="italic font-normal text-[#0F52BA]">easiest</em> to reach.</h2>
		</div>
		<?php foreach ( $clinics as $i => $c ) : ?>
			<div data-stack-card class="sticky top-24 mb-12 origin-top will-change-transform">
				<div data-stack-shade aria-hidden="true" class="absolute inset-0 z-10 pointer-events-none rounded-[2rem] opacity-0 bg-[#FBF9F5]/45 backdrop-blur-[6px] will-change-[opacity]"></div>
				<?php get_template_part( 'template-parts/blocks/clinic-card', null, [ 'c' => $c, 'i' => $i, 'n' => $n, 'book' => '#book' ] ); ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
