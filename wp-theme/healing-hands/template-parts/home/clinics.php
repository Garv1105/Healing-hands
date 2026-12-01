<?php
/**
 * "Three clinics in South Bangalore": markup copied from the draft's ClinicLocations.tsx (visual match step 4).
 * Desktop with room and motion allowed: assets/js/main.js marks [data-clinics] .is-live and the section pins while
 * each branch card rises over the last (CSS in src/main.css). Otherwise the cards simply stack.
 * The card itself is template-parts/blocks/clinic-card.php (shared with /bangalore/).
 */
$clinics = hh_home_data()['clinics'];
$n       = count( $clinics );
?>
<section id="clinics" data-clinics class="scroll-mt-28">
	<div data-clinics-track class="relative">
		<div data-clinics-stage class="py-20 sm:py-28">
			<div data-clinics-grid class="mx-auto max-w-[1320px] px-5 sm:px-8 lg:px-12">
				<div data-clinics-rail class="flex flex-col justify-between">
					<div class="hh-reveal max-w-2xl mb-10">
						<p class="text-[13px] font-semibold tracking-[0.03em] text-[#4F79B8] mb-2">Choose your clinic</p>
						<h2 class="font-serif text-[clamp(1.9rem,3.2vw,2.75rem)] leading-[1.18] tracking-[-0.015em] text-[#0E1A2B] text-balance">Three clinics in South Bangalore. Pick the one that’s <em class="italic font-normal text-[#0F52BA]">easiest</em> to reach.</h2>
					</div>
					<ol data-clinics-index class="space-y-1" aria-label="Branches">
						<?php foreach ( $clinics as $i => $c ) : ?>
							<li>
								<button type="button" data-clinic-go="<?php echo $i; ?>"<?php echo $i ? '' : ' aria-current="true"'; ?> class="group flex w-full items-center gap-4 rounded-2xl py-3 text-left cursor-pointer">
									<span class="font-mono text-[13px] tabular-nums transition-colors duration-500 text-[#93A0B8] group-aria-[current]:text-[#0F52BA]"><?php printf( '%02d', $i + 1 ); ?></span>
									<span class="relative h-px flex-none overflow-hidden bg-[#0E1A2B]/15 w-16">
										<span class="absolute inset-y-0 left-0 bg-[#0F52BA] transition-[width] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] w-0 group-aria-[current]:w-full"></span>
									</span>
									<span class="font-serif text-[clamp(1.4rem,2vw,1.9rem)] leading-tight transition-[color,transform] duration-500 text-[#93A0B8] group-hover:text-[#55627A] group-aria-[current]:text-[#0E1A2B] group-aria-[current]:translate-x-1"><?php echo esc_html( $c['shortName'] ); ?></span>
								</button>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>

				<div data-clinics-stack class="grid gap-6">
					<?php foreach ( $clinics as $i => $c ) : ?>
						<div data-clinic-layer class="hh-reveal relative origin-top will-change-transform" style="z-index:<?php echo $i + 1; ?>">
							<div data-clinic-lift class="h-full">
								<?php get_template_part( 'template-parts/blocks/clinic-card', null, [ 'c' => $c, 'i' => $i, 'n' => $n, 'book' => '#book' ] ); ?>
							</div>
							<div data-clinic-dim aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-[2rem] bg-[#0B1B3A] opacity-0"></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
