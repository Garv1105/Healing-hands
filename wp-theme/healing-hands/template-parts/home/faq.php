<?php
/** "Questions before you book": the draft's 10 homepage FAQs (inc/home.json from clinicData.ts FAQS), as native accordions. */
$faqs = hh_home_data()['faqs'] ?? [];
?>
<section id="faqs" class="hh-wrap pb-20" aria-labelledby="faqs-title">
	<div class="grid gap-10 lg:grid-cols-12">
		<div class="lg:col-span-4">
			<p class="hh-eyebrow">Before your visit</p>
			<h2 id="faqs-title" class="hh-h2 mt-3">Questions before you book</h2>
			<p class="mt-5 text-[15.5px] text-text-muted">More answers on our <a class="text-primary-container underline underline-offset-4" href="<?php echo hh_url( '/faq-page/' ); ?>">FAQ page</a>.</p>
		</div>
		<div class="hh-prose lg:col-span-8">
			<?php foreach ( $faqs as $f ) : ?>
				<details class="hh-faq"><summary><?php echo esc_html( $f['question'] ); ?></summary><div><p><?php echo hh_inline( $f['answer'] ); ?></p></div></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
