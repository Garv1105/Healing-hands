<?php
/**
 * "Three clinics in South Bangalore": markup copied from the draft's ClinicLocations.tsx (visual match step 4).
 * Desktop with room and motion allowed: assets/js/main.js marks [data-clinics] .is-live and the section pins while
 * each branch card rises over the last (CSS in src/main.css). Otherwise the cards simply stack.
 * Opening hours, access and the lead clinician stay hidden until the clinic confirms them (docs/content/FACTS.md:
 * hours-*, access-*; owner: no unverified branch assignments). Flip HH_CLINIC_DETAILS once confirmed.
 */
defined( 'HH_CLINIC_DETAILS' ) || define( 'HH_CLINIC_DETAILS', false );
$clinics = hh_home_data()['clinics'];
$n       = count( $clinics );
$pages   = [
	'jp-nagar'   => '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/',
	'jayanagar'  => '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/',
	'btm-layout' => '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/',
];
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
								<article class="grid h-full grid-cols-1 overflow-hidden rounded-[2rem] border border-[#E5E1D8] bg-white shadow-[0_30px_80px_-40px_rgba(11,27,58,0.45)] md:grid-cols-12">
									<div data-clinic-photo class="relative overflow-hidden md:col-span-7 min-h-[280px] sm:min-h-[380px]">
										<?php echo hh_frame( [ 'src' => home_url( preg_replace( '#^/u/#', '/wp-content/uploads/', $c['image'] ) ), 'alt' => $c['name'], 'class' => 'absolute inset-0 h-full w-full', 'width' => 1200, 'height' => 900 ] ); ?>
										<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B1B3A]/55 via-transparent to-transparent"></div>
										<div class="absolute left-6 top-6 rounded-full bg-white/90 px-3.5 py-1.5 font-mono text-[12px] font-semibold tabular-nums text-[#0B1B3A] backdrop-blur-sm"><?php printf( '%02d / %02d', $i + 1, $n ); ?></div>
										<p class="absolute bottom-6 left-6 right-6 font-serif text-[clamp(1.8rem,3vw,2.6rem)] leading-none text-white"><?php echo esc_html( $c['shortName'] ); ?></p>
									</div>

									<div class="flex flex-col justify-between gap-5 p-6 sm:p-8 md:col-span-5">
										<div class="space-y-4">
											<div>
												<p class="text-[12.5px] font-medium text-[#0F52BA]"><?php echo esc_html( $c['neighbourhood'] ); ?></p>
												<h3 class="mt-1 font-serif text-[26px] leading-tight text-[#0E1A2B]"><a href="<?php echo esc_url( home_url( $pages[ $c['id'] ] ?? '/bangalore/' ) ); ?>" class="hover:underline underline-offset-4"><?php echo esc_html( $c['name'] ); ?></a></h3>
												<?php if ( HH_CLINIC_DETAILS ) : ?><p class="mt-1 text-[13px] text-[#55627A]">Clinical Lead: <?php echo esc_html( $c['leadClinician'] ); ?></p><?php endif; ?>
											</div>
											<div class="space-y-3 border-t border-[#E5E1D8] pt-4 text-[14px]">
												<div class="flex items-start gap-3">
													<?php echo hh_lucide( 'map-pin', 'mt-1 h-4 w-4 shrink-0 text-[#0F52BA]' ); ?>
													<div>
														<p class="font-medium leading-snug text-[#0E1A2B]"><?php echo esc_html( $c['address'] ); ?></p>
														<?php if ( ! empty( $c['landmark'] ) ) : ?><p class="mt-0.5 text-[12.5px] text-[#55627A]"><?php echo esc_html( $c['landmark'] ); ?></p><?php endif; ?>
													</div>
												</div>
												<?php if ( HH_CLINIC_DETAILS ) : ?>
													<div class="flex items-start gap-3 tabular-nums">
														<?php echo hh_lucide( 'clock', 'mt-1 h-4 w-4 shrink-0 text-[#0F52BA]' ); ?>
														<p class="font-medium text-[#0E1A2B]"><?php echo esc_html( $c['hours'] ); ?></p>
													</div>
												<?php endif; ?>
												<div class="flex items-center gap-3 tabular-nums">
													<?php echo hh_lucide( 'phone', 'h-4 w-4 shrink-0 text-[#0F52BA]' ); ?>
													<a href="tel:+<?php echo esc_attr( preg_replace( '/\D/', '', $c['phone'] ) ); ?>" class="font-semibold text-[#0B1B3A] hover:underline"><?php echo esc_html( $c['phone'] ); ?></a>
												</div>
											</div>
											<?php if ( HH_CLINIC_DETAILS ) : ?>
												<div class="space-y-2 border-t border-[#E5E1D8] pt-4">
													<p class="text-[12px] font-semibold tracking-[0.02em] text-[#0E1A2B]">Access</p>
													<p class="text-[13.5px] text-[#55627A]"><?php echo esc_html( $c['accessibility'] ); ?></p>
												</div>
											<?php endif; ?>
										</div>
										<a href="#book" class="group inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-full bg-[#0F52BA] px-6 py-3.5 text-[14px] font-semibold text-white transition-[background-color,transform] duration-200 hover:-translate-y-0.5 hover:bg-[#0C4499] active:translate-y-0 cursor-pointer sm:w-auto sm:self-start">
											<span>Book at <?php echo esc_html( $c['shortName'] ); ?></span>
											<?php echo hh_lucide( 'arrow-right', 'h-4 w-4 transition-transform duration-200 group-hover:translate-x-1' ); ?>
										</a>
									</div>
								</article>
							</div>
							<div data-clinic-dim aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-[2rem] bg-[#0B1B3A] opacity-0"></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
