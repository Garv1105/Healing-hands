<?php
/**
 * "Treatments we use": four sticky cards (the clinic's own categories, 30 Nov 2026), markup copied from the draft's TherapyStack.tsx (visual match step 4).
 * Each card is sticky; assets/js/main.js ([data-stack]) pushes a covered card back (scale + shade), as the draft's GSAP did.
 * Wording from the live therapy pages.
 */
$img = get_template_directory_uri() . '/assets/img/therapies/';
$up  = '/wp-content/uploads/2021/07/';
// Client update 30 Nov 2026: four cards with the clinic's own categories and technique lists (REDESIGN-DIARY.md).
// [ title, eyebrow, icon, body, [ technique => therapy page or '' ], card link, image, alt ]
$therapies = [
	[ 'Manual Therapy', 'Hands-on treatment', 'hand', 'Skilled hands-on treatment by your physiotherapist to ease pain and stiffness and help your joints, muscles and soft tissues move more freely.', [ 'Joint Mobilization' => '', 'Soft Tissue Mobilization' => '', 'Myofascial Release' => '', 'Other Manual Therapy Techniques' => '' ], '/therapies/manual-therapy/', $img . 'manual-therapy.webp', 'Manual Therapy - Healing Hands Advanced Physiotherapy Clinic' ],
	[ 'Therapeutic Exercise & Rehabilitation', 'Exercise for lasting change', 'dumbbell', 'A step-by-step exercise plan built around your goals, to rebuild strength, movement and confidence for daily life, work and sport.', [ 'Corrective Exercises' => '', 'Strengthening and Conditioning' => '/services/strength-and-conditioning/', 'Mobility and Flexibility Training' => '', 'Functional Rehabilitation' => '' ], '/therapies/therapeutic-exercise/', $up . 'Therapeutic-Exercise-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'Therapeutic Exercise - Healing Hands Advanced Physiotherapy Clinic' ],
	[ 'Advanced Manual & Soft Tissue Therapies', 'Targeted soft tissue care', 'sparkles', 'Focused techniques your physiotherapist may add to your plan to release tight muscles and trigger points and support the way you move.', [ 'Dry Needling' => '/therapies/dry-needling-therapy/', 'Cupping Therapy' => '/therapies/cupping-therapy/', 'Kinesio Taping' => '/therapies/kinesiology-taping/', 'IASTM (Instrument-Assisted Soft Tissue Mobilization)' => '', 'Other Advanced Therapeutic Techniques' => '' ], '/therapies/dry-needling-therapy/', $img . 'dry-needling.webp', 'Dry Needling - Healing Hands Advanced Physiotherapy Clinic' ],
	[ 'Electrotherapy & Advanced Modalities', 'Equipment-based care', 'zap', 'Equipment-based treatments used alongside hands-on care and exercise to help manage pain and support tissue healing.', [ 'Cold Laser Therapy' => '/therapies/cold-laser-therapy/', 'Red Light Therapy' => '', 'IFT (Interferential Therapy)' => '', 'TENS' => '', 'Therapeutic Ultrasound' => '/therapies/therapeutic-ultrasound/', 'PEMF (Pulsed Electromagnetic Field Therapy)' => '/therapies/pemf-therapy/', 'Other Advanced Electrotherapy Modalities' => '' ], '/therapies/electrotherapy-modalities/', $up . 'Electrotherapy-Modalities-1.webp', 'Electrotherapy Modalities - Healing Hands Advanced Physiotherapy Clinic' ],
];
?>
<section id="therapies" data-stack aria-labelledby="th-title" class="scroll-mt-28 py-20 sm:py-28">
	<div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="max-w-3xl mb-14">
			<h2 id="th-title" class="font-serif text-[clamp(2.25rem,4.5vw,3.75rem)] leading-tight text-[#0F2A5C]">Treatments we use</h2>
			<p class="mt-5 text-[17px] leading-relaxed text-[#4F5B70]">Hands-on therapy for relief, exercise for lasting change, and advanced techniques when they help. Your physiotherapist chooses what suits your problem and explains why.</p>
		</div>

		<?php foreach ( $therapies as [ $title, $sub, $icon, $body, $tags, $href, $src, $alt ] ) : ?>
			<article data-stack-card class="sticky top-24 min-h-[70vh] flex flex-col md:flex-row rounded-3xl overflow-hidden shadow-2xl transition-shadow duration-300 mb-12 will-change-transform origin-top bg-[#FAF8F3] border border-[#E3DED3]">
				<div data-stack-shade aria-hidden="true" class="absolute inset-0 z-10 pointer-events-none opacity-0 bg-[#FBF9F5]/45 backdrop-blur-[6px] will-change-[opacity]"></div>
				<div class="md:w-1/2 flex flex-col justify-center gap-5 p-8 sm:p-12">
					<p class="inline-flex items-center gap-2.5 text-[13px] font-semibold tracking-[0.14em] uppercase text-[#5E7F6C]"><span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#E3ECFA] text-[#0F52BA]"><?php echo hh_lucide( $icon, 'w-[18px] h-[18px]' ); ?></span><?php echo esc_html( $sub ); ?></p>
					<h3 class="font-serif text-[clamp(2.25rem,4vw,3.5rem)] leading-[1.05] text-[#0F2A5C]"><?php echo esc_html( $title ); ?></h3>
					<p class="text-[17px] leading-relaxed text-[#4F5B70] max-w-[52ch]"><?php echo esc_html( $body ); ?></p>
					<ul class="flex flex-wrap gap-2" aria-label="<?php echo esc_attr( $title ); ?> includes">
						<?php foreach ( $tags as $t => $t_href ) : ?>
							<li class="rounded-full border border-[#0F2A5C]/15 text-[13px] text-[#4F5B70]"><?php echo $t_href ? '<a href="' . esc_url( home_url( $t_href ) ) . '" class="block px-3 py-1 hover:text-[#0F52BA] underline-offset-4 hover:underline">' . esc_html( $t ) . '</a>' : '<span class="block px-3 py-1">' . esc_html( $t ) . '</span>'; ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="flex flex-wrap items-center gap-3 pt-2">
						<a href="#book" class="rounded-full bg-[#0F2A5C] text-[#FBF9F5] px-6 py-3 text-sm font-semibold hover:bg-[#244A37] transition-colors cursor-pointer">Book Session</a>
						<a href="<?php echo esc_url( home_url( $href ) ); ?>" class="inline-flex items-center gap-1.5 rounded-full px-4 py-3 text-sm font-medium text-[#0F2A5C] hover:underline underline-offset-4">Learn more <?php echo hh_lucide( 'arrow-up-right', 'w-4 h-4' ); ?></a>
					</div>
				</div>
				<div class="md:w-1/2 min-h-[260px] relative overflow-hidden bg-[#E3ECFA]">
					<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover">
					<div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#FAF8F3]/40 via-transparent to-transparent"></div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
