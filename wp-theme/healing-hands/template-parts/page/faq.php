<?php
/**
 * FAQ page: the draft's FaqPage (pages/templates-read.tsx): centred title with a question count, a search pill, then
 * every question (H2/H3 ending in "?") as a card accordion with its answer. Like the draft, the category headings are
 * not shown. Search: assets/js/main.js ([data-faq-search]). Works without JS: all items are there and can be opened.
 */
$c  = hh_split_content();
$qa = [];
foreach ( preg_split( '#(?=<h[23][\s>])#', $c['body'] ) as $chunk ) {
	if ( preg_match( '#^<h[23][^>]*>(.*?\?)\s*</h[23]>(.*)$#s', trim( $chunk ), $m ) ) {
		$qa[] = [ $m[1], $m[2] ];
	} elseif ( $qa && ! preg_match( '#^<h[23]#', trim( $chunk ) ) ) {
		$qa[ count( $qa ) - 1 ][1] .= $chunk;
	}
}
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-10 text-center lg:pt-20">
		<div class="hh-enter">
			<?php echo hh_crumbs( null, false, true ); ?>
			<p class="hh-eyebrow mb-5"><?php echo count( $qa ); ?> questions</p>
			<h1 class="hh-title text-[clamp(3rem,7vw,6rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mx-auto mt-6"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
			<label class="glass-floating-panel mx-auto mt-10 flex max-w-[560px] items-center gap-3 rounded-full px-5">
				<?php echo hh_lucide( 'search', 'h-5 w-5 text-[#55627A]' ); ?>
				<span class="sr-only">Search the questions</span>
				<input type="search" data-faq-search placeholder="Search the questions" autocomplete="off" class="min-h-14 w-full border-0 bg-transparent text-[16px] text-[#0E1A2B] outline-none placeholder:text-[#55627A]">
			</label>
		</div>
	</header>
	<section class="hh-wrap pb-24">
		<ul class="mx-auto max-w-[860px] space-y-3" data-faq-list>
			<?php foreach ( $qa as [ $q, $a ] ) : ?>
				<li>
					<details class="hh-faq hh-card group p-0 [&_summary::-webkit-details-marker]:hidden">
						<summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-6 px-6 py-5 font-serif text-[20px] leading-snug hh-ink">
							<?php echo wp_kses_post( $q ); ?><?php echo hh_lucide( 'plus', 'h-5 w-5 shrink-0 text-[#0F52BA] transition-transform duration-300 group-open:rotate-45' ); ?>
						</summary>
						<div class="hh-article px-6 pb-6 -mt-2"><?php echo $a; // filtered content ?></div>
					</details>
				</li>
			<?php endforeach; ?>
			<li data-faq-empty hidden class="py-10 text-center hh-muted">No question matches that. Call us on <a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="font-semibold text-[#0F52BA]">888 444 7808</a> and ask directly.</li>
		</ul>
	</section>
</main>
