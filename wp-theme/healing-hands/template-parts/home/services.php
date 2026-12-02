<?php
/**
 * "Physiotherapy services in Bangalore": the bento, markup copied from the draft's SpecializedServices.tsx
 * (visual match step 4). The active card (hovered/focused; Orthopaedic when idle) carries data-on, set by
 * assets/js/main.js ([data-bento]); every state class below keys off it (data-[on] / group-data-[on]/c).
 * Diagrams: the draft's ServiceDiagrams rendered to static SVG (inc/diagrams.json, scripts/export-home.mjs).
 */
$diagrams = json_decode( file_get_contents( get_template_directory() . '/inc/diagrams.json' ), true );
// Client order, 30 Nov 2026 (REDESIGN-DIARY.md). Text: first lines of each service page's copy. Diagram '' = icon only.
$services = [
	[ 'Orthopedic & Musculoskeletal Rehabilitation', 'Physiotherapy concerned with the treatment of injuries or disorders of the skeletal system and associated muscles, joints and ligaments.', '/services/orthopedic-physiotherapy-bangalore/', 'Skeletal & Joint', 'bone', 'KneeJointDiagram' ],
	[ 'Sports Physiotherapy & Injury Rehabilitation', 'Physiotherapy that focuses on the prevention, treatment, and rehabilitation of injuries related to sports and exercise.', '/services/sports-physiotherapy/', 'Athletic Progression', 'activity', 'GaitDiagram' ],
	[ 'Pre & Post-Operative Rehabilitation', "Rehabilitation planned around your surgeon's protocol, from the first days at home to getting back to work and sport.", '/services/pre-post-surgical-rehabilitation/', 'Before & After Surgery', 'heart-pulse', '' ],
	[ 'Geriatric Physiotherapy', 'Physiotherapy for older adults that eases pain, rebuilds strength and balance, and helps you stay independent for longer.', '/services/geriatric-physiotherapy/', 'Healthy Ageing', 'person-standing', '' ],
	[ 'Ergonomics & Posture Correction', 'Eases the neck, shoulder and back pain that builds up from how you sit, work and move, and changes the habits and setup behind it.', '/services/ergonomics-posture-correction/', 'Work & Posture', 'armchair', '' ],
	[ 'Strength & Conditioning', 'Exercise with a clear purpose, planned by a physiotherapist around your body, your injuries and your goals.', '/services/strength-and-conditioning/', 'Strength', 'dumbbell', '' ],
	// No service page yet: links to the injury-prevention guide (REDESIGN-DIARY.md, open item)
	[ 'Preventive Physiotherapy', 'Find weak links early and build the strength, mobility and balance that help keep injuries and falls away.', '/the-role-of-physiotherapy-in-injury-prevention-a-comprehensive-guide/', 'Prevention', 'shield', '' ],
	[ 'Neurological Rehabilitation', "Physiotherapy concerned with the treatment of patients with neurological conditions such as stroke, spinal cord injury, traumatic brain injury and Parkinson's disease.", '/services/neurological-physiotherapy/', 'Nerve & Cognitive', 'brain-circuit', 'NeuronDiagram' ],
];
$wave  = [ 0, 1, 0, 1, 2, 0, 1, 2 ];
$ease  = 'ease-[cubic-bezier(0.22,1,0.36,1)]';
$fade  = "transition-[opacity,transform,color,background-color] duration-700 {$ease} motion-reduce:transition-none";

$shell = 'group relative isolate flex flex-col overflow-hidden rounded-3xl p-6 sm:p-7 min-h-[220px] md:basis-0 md:min-w-0 grow data-[on]:grow-[2] '
	. "transition-[flex-grow,translate,border-color,box-shadow] duration-700 {$ease} hover:-translate-y-1 focus-visible:-translate-y-1 motion-reduce:transition-none "
	. 'bg-white/92 border border-[#0B1B3A]/8 shadow-sm hover:border-[#7FB2FF]/60 '
	. 'data-[on]:border-[#7FB2FF]/45 data-[on]:shadow-[0_26px_60px_-26px_rgba(15,82,186,0.6)] hh-spot';
?>
<section id="services" aria-labelledby="ss-title" class="relative overflow-hidden scroll-mt-28 py-20 sm:py-28">
	<div class="relative z-10 max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<h2 id="ss-title" class="font-serif text-[clamp(2.25rem,4.5vw,3.75rem)] leading-tight text-[#0F2A5C] mb-12">Physiotherapy services in Bangalore</h2>

		<div data-bento class="flex flex-col gap-4">
			<?php foreach ( [ [ 0, 1 ], [ 2, 3, 4 ], [ 5, 6, 7 ] ] as $r => $row ) : ?>
				<div class="flex flex-col gap-4 md:flex-row <?php echo $r ? 'md:h-[285px]' : 'md:h-[310px]'; ?>">
					<?php foreach ( $row as $i ) : [ $title, $body, $href, $tag, $icon, $diagram ] = $services[ $i ]; $ortho = 0 === $i; ?>
						<a href="<?php echo esc_url( home_url( $href ) ); ?>"<?php echo $ortho ? ' data-on' : ''; ?> data-bento-card class="hh-reveal <?php echo $shell; ?>" style="transition-delay:<?php echo $wave[ $i ] * 120; ?>ms">
							<span aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(140deg,#1D57BE_0%,#1849A3_50%,#123A84_100%)] <?php echo $fade; ?> opacity-0 group-data-[on]:opacity-100"></span>
							<span aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_82%_22%,rgba(127,178,255,0.28),transparent_55%)] <?php echo $fade; ?> opacity-0 group-data-[on]:opacity-100"></span>
							<?php if ( $ortho ) : ?>
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/knee-joint.webp' ); ?>" alt="" aria-hidden="true" width="800" height="800" loading="lazy" decoding="async" class="pointer-events-none absolute -z-10 right-0 top-0 h-32 w-32 sm:right-2 sm:top-1/2 sm:-translate-y-1/2 sm:h-72 sm:w-72 lg:h-80 lg:w-80 object-contain [mask-image:linear-gradient(to_bottom,transparent_0%,#000_24%,#000_76%,transparent_100%)] <?php echo $fade; ?> opacity-0 group-data-[on]:opacity-100">
							<?php endif; ?>
							<?php
							$dg_cls = "pointer-events-none absolute -z-10 right-3 top-3 w-20 h-20 sm:w-[104px] sm:h-[104px] origin-top-right {$fade} md:hidden xl:block opacity-80 text-[#1E4E9C] "
								. ( $ortho ? "group-data-[on]:opacity-0" : "group-data-[on]:md:block group-data-[on]:scale-[1.5] group-data-[on]:text-[#7FB2FF] group-data-[on]:opacity-90" );
							echo $diagram ? str_replace( '__CLS__', esc_attr( $dg_cls ), $diagrams[ $diagram ] ) : '';
							?>

							<span class="relative inline-flex items-center gap-1.5 self-start rounded-full px-3.5 py-1.5 font-mono text-[11.5px] font-semibold uppercase tracking-[0.12em] <?php echo $fade; ?> bg-[#E3ECFA] text-[#0B1B3A] ring-1 ring-[#0F2A5C]/15 group-data-[on]:bg-white/15 group-data-[on]:text-white group-data-[on]:ring-white/30">
								<span aria-hidden="true">✦</span>
								<?php echo hh_lucide( $icon, 'w-4 h-4' ); ?>
								<?php echo esc_html( $tag ); ?>
							</span>

							<div class="relative mt-auto pt-6">
								<h3 class="overflow-hidden pb-[0.08em] font-serif text-[clamp(1.5rem,1.9vw,2rem)] leading-[1.1] tracking-[-0.01em] md:w-[13.5rem] <?php echo $fade; ?> text-[#0B1B3A] group-data-[on]:text-white">
									<span class="block"><?php echo esc_html( $title ); ?></span>
								</h3>
								<p class="mt-2.5 text-[15.5px] leading-relaxed md:line-clamp-2 md:w-[25rem] md:max-w-none <?php echo $fade; ?> text-[#2F3A4E] md:opacity-0 md:duration-200 group-data-[on]:text-white/85 group-data-[on]:md:opacity-100 group-data-[on]:md:delay-200 group-data-[on]:md:duration-700"><?php echo esc_html( $body ); ?></p>
							</div>

							<div class="relative mt-4 flex items-center justify-end gap-3 font-mono text-[16px] font-semibold tracking-[0.06em] <?php echo $fade; ?> text-[#7A8499] group-data-[on]:text-white/75">
								<span class="tabular-nums"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<span aria-hidden="true" class="h-px bg-current opacity-35 transition-[width] duration-500 w-8 group-hover:w-12 group-data-[on]:w-12"></span>
								<?php echo hh_lucide( 'arrow-up-right', 'w-5 h-5 transition-transform duration-500 group-hover:translate-x-0.5 group-hover:-translate-y-0.5' ); ?>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
