<?php
/** "Treatments we use": three therapy cards (draft TherapyStack.tsx, wording from the live therapy pages). */
$img       = get_template_directory_uri() . '/assets/img/therapies/';
$therapies = [
	[ 'Manual Therapy', 'What is Manual Therapy?', 'Manual therapy is skilled "hands-on” treatment provided by a physical therapist.', [ 'Deep tissue release', 'Trigger Point release', 'Myofascial release', 'Joint Mobilization' ], '/therapies/manual-therapy/', 'manual-therapy.webp', 'Manual Therapy - Healing Hands Advanced Physiotherapy Clinic' ],
	[ 'Dry Needling', 'What is Dry Needling?', 'Dry needling technique is used by Physiotherapists with an aim to reduce the pain, reestablishing muscle function and deactivating trigger points which is also known as "knots".', [ 'Trigger points', 'Muscle stiffness', 'Muscular dysfunction' ], '/therapies/dry-needling-therapy/', 'dry-needling.webp', 'Dry Needling - Healing Hands Advanced Physiotherapy Clinic' ],
	// "releasing the toxins" and "most effective" dropped, as on the rewritten cupping page (audit, 29 Nov)
	[ 'Cupping & Advanced Modalities', 'What is Cupping Therapy?', 'Cupping therapy is one of the oldest methods for improving blood flow.', [ 'Electrotherapy Modalities', 'Therapeutic Ultrasound', 'Cold Laser Therapy', 'PEMF Therapy' ], '/therapies/cupping-therapy/', 'cupping-therapy.webp', 'Cupping Therapy - Healing Hands Advanced Physiotherapy Clinic' ],
];
?>
<section id="therapies" class="hh-wrap pb-20" aria-labelledby="th-title">
	<div class="max-w-3xl">
		<h2 id="th-title" class="hh-h2">Treatments we use</h2>
		<p class="mt-5 text-[17px] leading-relaxed text-text-muted">Hands-on therapy for relief, exercise for lasting change. Your physiotherapist chooses what suits your problem and explains why. Open a therapy to read more.</p>
	</div>
	<ul class="mt-10 grid gap-6 lg:grid-cols-3">
		<?php foreach ( $therapies as [ $title, $sub, $body, $tags, $href, $file, $alt ] ) : ?>
			<li><a class="group flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-border-subtle bg-white/85" href="<?php echo hh_url( $href ); ?>">
				<img class="aspect-[4/3] w-full object-cover" src="<?php echo esc_url( $img . $file ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async">
				<div class="flex flex-1 flex-col p-6">
					<h3 class="font-serif text-[24px] group-hover:text-primary-container"><?php echo esc_html( $title ); ?></h3>
					<p class="mt-1 text-[13px] font-semibold text-primary-container"><?php echo esc_html( $sub ); ?></p>
					<p class="mt-3 flex-1 text-[15px] leading-relaxed text-text-muted"><?php echo esc_html( $body ); ?></p>
					<ul class="mt-5 flex flex-wrap gap-2"><?php foreach ( $tags as $t ) : ?><li class="rounded-full bg-sage-tint px-3 py-1 text-[12.5px] text-forest-rich"><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
				</div>
			</a></li>
		<?php endforeach; ?>
	</ul>
	<p class="mt-8"><a class="hh-btn-ghost" href="<?php echo hh_url( '/therapies/' ); ?>">All therapies →</a></p>
</section>
