<?php
/**
 * "Treatments we use": the sticky card stack, markup copied from the draft's TherapyStack.tsx (visual match step 4).
 * Each card is sticky; assets/js/main.js ([data-stack]) pushes a covered card back (scale + shade), as the draft's GSAP did.
 * Wording from the live therapy pages.
 */
$img       = get_template_directory_uri() . '/assets/img/therapies/';
$therapies = [
	[ 'Manual Therapy', 'What is Manual Therapy?', 'Manual therapy is skilled "hands-on” treatment provided by a physical therapist.', [ 'Deep tissue release', 'Trigger Point release', 'Myofascial release', 'Joint Mobilization' ], '/therapies/manual-therapy/', 'manual-therapy.webp', 'Manual Therapy - Healing Hands Advanced Physiotherapy Clinic' ],
	[ 'Dry Needling', 'What is Dry Needling?', 'Dry needling technique is used by Physiotherapists with an aim to reduce the pain, reestablishing muscle function and deactivating trigger points which is also known as "knots".', [ 'Trigger points', 'Muscle stiffness', 'Muscular dysfunction' ], '/therapies/dry-needling-therapy/', 'dry-needling.webp', 'Dry Needling - Healing Hands Advanced Physiotherapy Clinic' ],
	// "releasing the toxins" and "most effective" dropped, as on the rewritten cupping page (audit, 29 Nov)
	[ 'Cupping & Advanced Modalities', 'What is Cupping Therapy?', 'Cupping therapy is one of the oldest methods for improving blood flow.', [ 'Electrotherapy Modalities', 'Therapeutic Ultrasound', 'Cold Laser Therapy', 'PEMF Therapy' ], '/therapies/cupping-therapy/', 'cupping-therapy.webp', 'Cupping Therapy - Healing Hands Advanced Physiotherapy Clinic' ],
];
?>
<section id="therapies" data-stack aria-labelledby="th-title" class="scroll-mt-28 py-20 sm:py-28">
	<div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="max-w-3xl mb-14">
			<h2 id="th-title" class="font-serif text-[clamp(2.25rem,4.5vw,3.75rem)] leading-tight text-[#0F2A5C]">Treatments we use</h2>
			<p class="mt-5 text-[17px] leading-relaxed text-[#4F5B70]">Hands-on therapy for relief, exercise for lasting change. Your physiotherapist chooses what suits your problem and explains why. Open a therapy to read more.</p>
		</div>

		<?php foreach ( $therapies as [ $title, $sub, $body, $tags, $href, $file, $alt ] ) : ?>
			<article data-stack-card class="sticky top-24 min-h-[70vh] flex flex-col md:flex-row rounded-3xl overflow-hidden shadow-2xl transition-shadow duration-300 mb-12 will-change-transform origin-top bg-[#FAF8F3] border border-[#E3DED3]">
				<div data-stack-shade aria-hidden="true" class="absolute inset-0 z-10 pointer-events-none opacity-0 bg-[#FBF9F5]/45 backdrop-blur-[6px] will-change-[opacity]"></div>
				<div class="md:w-1/2 flex flex-col justify-center gap-5 p-8 sm:p-12">
					<p class="text-[13px] font-semibold tracking-[0.14em] uppercase text-[#5E7F6C]"><?php echo esc_html( $sub ); ?></p>
					<h3 class="font-serif text-[clamp(2.25rem,4vw,3.5rem)] leading-[1.05] text-[#0F2A5C]"><?php echo esc_html( $title ); ?></h3>
					<p class="text-[17px] leading-relaxed text-[#4F5B70] max-w-[52ch]"><?php echo esc_html( $body ); ?></p>
					<ul class="flex flex-wrap gap-2" aria-label="<?php echo esc_attr( $title ); ?> includes">
						<?php foreach ( $tags as $t ) : ?>
							<li class="rounded-full border border-[#0F2A5C]/15 px-3 py-1 text-[13px] text-[#4F5B70]"><?php echo esc_html( $t ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="flex flex-wrap items-center gap-3 pt-2">
						<a href="#book" class="rounded-full bg-[#0F2A5C] text-[#FBF9F5] px-6 py-3 text-sm font-semibold hover:bg-[#244A37] transition-colors cursor-pointer">Book Session</a>
						<a href="<?php echo esc_url( home_url( $href ) ); ?>" class="inline-flex items-center gap-1.5 rounded-full px-4 py-3 text-sm font-medium text-[#0F2A5C] hover:underline underline-offset-4">Learn more <?php echo hh_lucide( 'arrow-up-right', 'w-4 h-4' ); ?></a>
					</div>
				</div>
				<div class="md:w-1/2 min-h-[260px] relative overflow-hidden bg-[#E3ECFA]">
					<img src="<?php echo esc_url( $img . $file ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover">
					<div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#FAF8F3]/40 via-transparent to-transparent"></div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
