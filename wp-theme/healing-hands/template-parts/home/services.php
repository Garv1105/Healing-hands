<?php
/** "Physiotherapy services in Bangalore": five service rows (draft SpecializedServices.tsx, wording from the live site). */
$services = [
	[ 'Orthopaedic Rehabilitation', 'Skeletal & Joint', 'Physiotherapy concerned with the treatment of injuries or disorders of the skeletal system and associated muscles, joints and ligaments.', '/services/orthopedic-physiotherapy-bangalore/' ],
	[ 'Neurological Care', 'Nerve & Cognitive', "Physiotherapy concerned with the treatment of patients with neurological conditions such as stroke, spinal cord injury, traumatic brain injury and Parkinson's disease.", '/services/neurological-physiotherapy/' ],
	[ 'Sports & Injury Rehab', 'Athletic Progression', 'Physiotherapy that focuses on the prevention, treatment, and rehabilitation of injuries related to sports and exercise.', '/services/sports-physiotherapy/' ],
	[ 'Pediatric Care', 'Developmental', 'Pediatric Physiotherapy is a specialized branch of physical therapy that focuses on the unique needs of infants and children.', '/services/pediatric-physiotherapy/' ],
	[ 'Home Physiotherapy', 'Mobile Recovery', 'We specializes in providing home physiotherapy that helps you regain your strength, mobility & recover in the comfort & convenience of your own home.', '/services/physiotherapy-at-home-near-you-bangalore/' ],
];
?>
<section id="services" class="hh-wrap pb-20" aria-labelledby="ss-title">
	<h2 id="ss-title" class="hh-h2 mb-10">Physiotherapy services in Bangalore</h2>
	<ul class="flex flex-col gap-4">
		<?php foreach ( $services as $i => [ $title, $tag, $body, $href ] ) : ?>
			<li><a class="group grid gap-3 rounded-[1.75rem] border border-border-subtle bg-white/85 p-6 transition-colors hover:border-primary-container sm:grid-cols-12 sm:items-center sm:p-8" href="<?php echo hh_url( $href ); ?>">
				<span class="text-[13px] font-bold text-primary-container sm:col-span-1"><?php printf( '%02d', $i + 1 ); ?></span>
				<span class="sm:col-span-4"><span class="block font-serif text-[26px] leading-tight group-hover:text-primary-container"><?php echo esc_html( $title ); ?></span><span class="mt-1 block text-[12.5px] font-semibold uppercase tracking-[0.12em] text-text-muted"><?php echo esc_html( $tag ); ?></span></span>
				<span class="text-[15.5px] leading-relaxed text-text-muted sm:col-span-6"><?php echo esc_html( $body ); ?></span>
				<span aria-hidden="true" class="hidden text-right text-[22px] text-primary-container sm:col-span-1 sm:block">→</span>
			</a></li>
		<?php endforeach; ?>
	</ul>
	<p class="mt-8"><a class="hh-btn-ghost" href="<?php echo hh_url( '/services/' ); ?>">All services →</a></p>
</section>
