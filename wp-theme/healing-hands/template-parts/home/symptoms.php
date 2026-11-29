<?php
/**
 * "Find care for your problem": body figure + the draft's 10 symptom-map regions (inc/home.json from clinicData.ts
 * SYMPTOM_REGIONS), each an accordion with what we treat there and what we check first. v1 is 2D (the draft's 3D
 * map is an open decision). Service links map the draft's ids to the real service pages.
 */
$regions = hh_home_data()['regions'] ?? [];
$service = [
	'manual-therapy'      => '/therapies/manual-therapy/',
	'ortho-spine'         => '/services/orthopedic-physiotherapy-bangalore/',
	'sports-biomechanics' => '/services/sports-physiotherapy/',
	'clinical-pilates'    => '/services/strength-and-conditioning/',
	'post-surgical'       => '/services/pre-post-surgical-rehabilitation/',
];
?>
<section id="symptoms" class="hh-wrap py-20" aria-labelledby="symptoms-title">
	<div class="max-w-[760px]">
		<p class="hh-eyebrow">Find care for your problem</p>
		<h2 id="symptoms-title" class="hh-h2 mt-3">Where does it hurt, and what has it <em class="italic text-primary-container">stopped</em> you doing?</h2>
		<p class="mt-5 text-[16.5px] leading-relaxed text-text-muted">Choose an area to see the problems we treat there and what we check at your first visit. You don’t need a diagnosis to book.</p>
	</div>
	<div class="mt-10 grid items-start gap-10 lg:grid-cols-12">
		<figure class="mx-auto w-full max-w-[380px] overflow-hidden rounded-[2rem] border border-border-subtle bg-surface-cream lg:col-span-4 lg:sticky lg:top-28">
			<img class="w-full mix-blend-multiply" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/body-poster.webp' ); ?>" alt="" width="600" height="800" loading="lazy" decoding="async">
		</figure>
		<div class="hh-prose grid gap-3 lg:col-span-8">
			<?php foreach ( $regions as $i => $r ) : ?>
				<details class="hh-faq !mt-0" <?php echo 0 === $i ? 'open' : ''; ?>>
					<summary><span><?php echo esc_html( $r['label'] ); ?><span class="block text-[13px] font-normal text-text-muted"><?php echo esc_html( $r['anatomicalSubtitle'] ); ?></span></span></summary>
					<div>
						<p><?php echo esc_html( $r['summary'] ); ?></p>
						<ul><?php foreach ( $r['commonPresentations'] as $p ) : ?><li><?php echo esc_html( $p ); ?></li><?php endforeach; ?></ul>
						<p><strong>At your first visit:</strong> <?php echo esc_html( $r['assessmentFocus'] ); ?></p>
						<p class="text-[14.5px]">Often treated with: <a href="<?php echo hh_url( $service[ $r['recommendedServiceId'] ] ?? '/services/' ); ?>"><?php echo esc_html( $r['recommendedServiceName'] ); ?></a></p>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
