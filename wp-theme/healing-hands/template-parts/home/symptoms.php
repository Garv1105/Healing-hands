<?php
/**
 * Symptom explorer: markup copied from the draft's SymptomExplorer.tsx (visual match step 4).
 * Every region panel and condition card is in the HTML (crawlable); assets/js/main.js ([data-sx]) switches them.
 * The figure is the still poster; the 3D map mounts into [data-map-3d] on desktop only (step 5).
 */
$d       = hh_home_data();
$regions = $d['regions'];
$conds   = $d['conditions'];
$start   = 'back-pain';
$active  = array_values( array_filter( $conds, fn( $c ) => $c['id'] === $start ) )[0] ?? $conds[0];
$mst     = $d['stiffness'];
// "Often treated with" names → their pages: crawlable links from the map to the money pages (SEO audit: geo.md fix 4, cluster.md CA-1)
$svc_url = [
	'Neurological Physiotherapy'         => '/services/neurological-physiotherapy/',
	'Orthopaedic Physiotherapy'          => '/services/orthopedic-physiotherapy-bangalore/',
	'Manual Therapy'                     => '/therapies/manual-therapy/',
	'Posture Correction'                 => '/services/ergonomics-posture-correction/',
	'Ergonomics & Posture Correction'    => '/services/ergonomics-posture-correction/',
	'Therapeutic Exercise'               => '/therapies/therapeutic-exercise/',
	'Dry Needling'                       => '/therapies/dry-needling-therapy/',
	'Pain Management'                    => '/services/pain-management/',
	'Strength & Conditioning'            => '/services/strength-and-conditioning/',
	'Pre & Post Surgical Rehabilitation' => '/services/pre-post-surgical-rehabilitation/',
	'Sports Physiotherapy'               => '/services/sports-physiotherapy/',
	'Kinesiology Taping'                 => '/therapies/kinesiology-taping/',
];
?>
<section id="symptoms" data-sx class="scroll-mt-28 py-18 sm:py-24 border-y border-white/5">
	<div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="hh-reveal max-w-2xl mb-12 sm:mb-14">
			<p class="text-[13px] font-semibold tracking-[0.03em] text-[#2F6BD1] mb-2">Find care for your problem</p>
			<h2 class="font-serif text-[clamp(1.85rem,3vw,2.6rem)] leading-[1.2] tracking-[-0.015em] text-[#0E1A2B] text-balance">
				Where does it hurt, and what has it <em class="italic font-normal text-[#0F2A5C]">stopped</em> you doing?
			</h2>
			<p class="mt-3.5 text-[15px] sm:text-[16px] leading-[1.65] text-[#55627A]">Choose an area on the body map, or use the buttons, to see the problems we treat there and what we check at your first visit. You don’t need a diagnosis to book.</p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
			<div class="hh-reveal lg:col-span-5 flex flex-col justify-between rounded-[2rem] bg-[#FBF9F5] border border-[#E5E1D8] p-6 sm:p-8 shadow-[0_8px_32px_-8px_rgba(15,42,92,0.05)]">
				<div class="flex items-center justify-between gap-4 pb-4 border-b border-[#E5E1D8]">
					<span class="text-[13px] font-semibold text-[#0E1A2B]">Anatomical Region Selector</span>
					<span class="text-[12px] text-[#55627A] tabular-nums"><?php echo count( $regions ); ?> regions · <?php echo count( $conds ); ?> conditions</span>
				</div>

				<div class="relative my-4 h-[420px] sm:h-[500px] overflow-hidden rounded-[1.5rem] border border-[#E5E1D8] bg-[radial-gradient(circle_at_50%_42%,#FFFFFF_0%,#F3EEE5_75%)]">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/body-poster.webp' ); ?>" alt="" aria-hidden="true" width="1800" height="900" loading="lazy" decoding="async" class="pointer-events-none absolute inset-0 h-full w-full object-cover transition-opacity duration-700">
					<div data-map-3d data-start="<?php echo esc_attr( $start ); ?>" data-conditions="<?php echo esc_attr( wp_json_encode( array_map( fn( $c ) => array_intersect_key( $c, array_flip( [ 'id', 'label', 'at', 'side' ] ) ), $conds ) ) ); ?>" class="absolute inset-0 opacity-0 transition-opacity duration-700"></div>
				</div>

				<div role="tablist" aria-label="Body regions" class="grid grid-cols-2 sm:grid-cols-3 gap-2 pt-3 border-t border-[#E5E1D8]">
					<?php foreach ( $regions as $r ) : $on = $r['id'] === $active['region']; ?>
						<button type="button" role="tab" aria-selected="<?php echo $on ? 'true' : 'false'; ?>" data-pick="<?php echo esc_attr( $r['primaryCondition'] ); ?>" data-region-btn="<?php echo esc_attr( $r['id'] ); ?>" class="px-3 py-2 rounded-full text-[12px] font-semibold whitespace-nowrap truncate transition-all duration-200 cursor-pointer bg-[#F5F1E9] text-[#0E1A2B] hover:bg-[#E3ECFA] aria-selected:bg-[#0F52BA] aria-selected:text-[#FBF9F5] aria-selected:shadow-sm"><?php echo esc_html( $r['shortLabel'] ); ?></button>
					<?php endforeach; ?>
				</div>

				<p class="mt-4 text-[12px] leading-[1.55] text-[#55627A]">
					<strong class="font-semibold text-[#0E1A2B]"><?php echo esc_html( $mst['label'] ); ?>:</strong>
					<?php echo esc_html( $mst['text'] ); ?>
					<a href="<?php echo esc_url( hh_fix_url( $mst['url'] ) ); ?>" class="font-semibold text-[#2F6BD1] hover:underline">Read our muscle stiffness guide</a>
				</p>
			</div>

			<div class="hh-reveal lg:col-span-7 flex" style="transition-delay:80ms">
				<?php foreach ( $regions as $r ) : $rc = array_filter( $conds, fn( $c ) => $c['region'] === $r['id'] ); ?>
					<div data-region-panel="<?php echo esc_attr( $r['id'] ); ?>"<?php echo $r['id'] === $active['region'] ? '' : ' hidden'; ?> class="hh-panel w-full rounded-[2rem] bg-[#FFFFFF] border border-[#E5E1D8] p-6 sm:p-10 shadow-[0_8px_32px_-8px_rgba(15,42,92,0.05)] flex flex-col justify-between">
						<div class="space-y-6">
							<div class="space-y-2 border-b border-[#E5E1D8] pb-5">
								<?php if ( ! empty( $r['anatomicalSubtitle'] ) ) : ?><p class="text-[12px] font-medium text-[#2F6BD1]"><?php echo esc_html( $r['anatomicalSubtitle'] ); ?></p><?php endif; ?>
								<h3 class="font-serif text-[26px] sm:text-[32px] leading-tight text-[#0E1A2B]"><?php echo esc_html( $r['label'] ); ?></h3>
								<?php if ( ! empty( $r['summary'] ) ) : ?><p class="text-[15px] sm:text-[16px] leading-[1.68] text-[#55627A] pt-1"><?php echo esc_html( $r['summary'] ); ?></p><?php endif; ?>
							</div>

							<div class="space-y-3">
								<h4 class="text-[13px] font-semibold tracking-[0.02em] text-[#0E1A2B]">Conditions on the map</h4>
								<div class="flex flex-wrap gap-2" role="group" aria-label="Conditions treated: <?php echo esc_attr( $r['label'] ); ?>">
									<?php foreach ( $rc as $c ) : ?>
										<button type="button" aria-pressed="<?php echo $c['id'] === $active['id'] ? 'true' : 'false'; ?>" data-pick="<?php echo esc_attr( $c['id'] ); ?>" class="px-3.5 py-1.5 rounded-full text-[13px] font-medium border transition-colors duration-200 cursor-pointer bg-white border-[#E5E1D8] text-[#0E1A2B] hover:border-[#C8673F] aria-pressed:bg-[#C8673F] aria-pressed:border-[#C8673F] aria-pressed:text-white"><?php echo esc_html( $c['label'] ); ?></button>
									<?php endforeach; ?>
								</div>
								<?php foreach ( $rc as $c ) : if ( empty( $c['original'] ) ) { continue; } ?>
									<div data-cond-card="<?php echo esc_attr( $c['id'] ); ?>"<?php echo $c['id'] === $active['id'] ? '' : ' hidden'; ?> class="rounded-2xl bg-[#FBF9F5] border border-[#E5E1D8] p-5">
										<p class="text-[14px] font-semibold text-[#0E1A2B]"><?php echo esc_html( $c['label'] ); ?></p>
										<p class="mt-1.5 text-[14px] leading-[1.6] text-[#55627A]"><?php echo esc_html( $c['original']['text'] ); ?></p>
										<a href="<?php echo esc_url( hh_fix_url( $c['original']['url'] ) ); ?>" class="mt-3 inline-flex items-center gap-1 text-[13px] font-semibold text-[#2F6BD1] hover:underline">Read our <?php echo esc_html( strtolower( $c['label'] ) ); ?> guide <?php echo hh_lucide( 'arrow-up-right', 'w-3.5 h-3.5' ); ?></a>
									</div>
								<?php endforeach; ?>
							</div>

							<?php if ( ! empty( $r['commonPresentations'] ) ) : ?>
								<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
									<div class="space-y-3">
										<h4 class="text-[13px] font-semibold tracking-[0.02em] text-[#0E1A2B]">Problems we often see here</h4>
										<ul class="space-y-2.5">
											<?php foreach ( $r['commonPresentations'] as $item ) : ?>
												<li class="flex items-start gap-2.5 text-[14px] leading-[1.55] text-[#55627A]"><?php echo hh_lucide( 'check-circle-2', 'w-4 h-4 text-[#4F79B8] shrink-0 mt-0.5' ); ?><span><?php echo esc_html( $item ); ?></span></li>
											<?php endforeach; ?>
										</ul>
									</div>
									<div class="space-y-4 rounded-2xl bg-[#FBF9F5] border border-[#E5E1D8] p-5">
										<div>
											<p class="text-[12px] font-semibold text-[#55627A]">What we check first</p>
											<p class="text-[14px] leading-[1.55] text-[#0E1A2B] mt-1"><?php echo esc_html( $r['assessmentFocus'] ); ?></p>
										</div>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="mt-8 pt-6 border-t border-[#E5E1D8] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
							<div class="text-[13px] text-[#55627A]">
								<span>Often treated with: </span>
								<?php echo implode( ' · ', array_map( fn( $n ) => isset( $svc_url[ $n ] ) ? '<a href="' . esc_url( home_url( $svc_url[ $n ] ) ) . '" class="font-semibold text-[#0E1A2B] underline decoration-[#4F79B8]/40 underline-offset-2 hover:text-[#0F52BA]">' . esc_html( $n ) . '</a>' : '<strong class="font-semibold text-[#0E1A2B]">' . esc_html( $n ) . '</strong>', explode( ' · ', $r['recommendedServiceName'] ) ) ); ?>
							</div>
							<a href="#book" class="group inline-flex items-center justify-center gap-2 rounded-full bg-[#0F52BA] text-[#FBF9F5] px-6 py-3 text-[13px] font-semibold whitespace-nowrap shrink-0 hover:bg-[#0C4499] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer">
								<span>Book <?php echo esc_html( $r['shortLabel'] ); ?> Assessment</span>
								<?php echo hh_lucide( 'arrow-right', 'w-4 h-4 transition-transform duration-200 group-hover:translate-x-1' ); ?>
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
