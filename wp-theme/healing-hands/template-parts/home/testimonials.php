<?php
/** "What patients say": the homepage testimonials, word for word (inc/home.json HH_TESTIMONIALS), in Merienda. A scroll-snap row, no JS. */
$items = hh_home_data()['testimonials'] ?? [];
?>
<section id="testimonials" class="pb-20" aria-labelledby="testi-title">
	<h2 id="testi-title" class="hh-wrap hh-h2 mb-8">What patients say</h2>
	<ul class="hh-wrap flex snap-x snap-mandatory gap-5 overflow-x-auto pb-4 [scrollbar-width:thin]">
		<?php foreach ( $items as $t ) : ?>
			<li class="w-[85%] shrink-0 snap-start rounded-[1.75rem] bg-sage-tint p-7 sm:w-[46%] lg:w-[31%]">
				<blockquote class="hh-quote-text text-[16px] leading-[1.85]">“<?php echo esc_html( $t['quote'] ); ?>”</blockquote>
				<p class="mt-5 text-[14px] font-semibold text-forest-rich"><?php echo esc_html( $t['name'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
