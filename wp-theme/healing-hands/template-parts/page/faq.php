<?php
/**
 * FAQ page: every H3 question becomes an accordion item, grouped under its category H2, with a search box that
 * filters them (assets/js/main.js, plain JS). Works without JS: all items are there and can be opened.
 */
$c    = hh_split_content();
$body = preg_replace_callback(
	'#<h3>(.*?\?)</h3>(.*?)(?=<h[23][\s>]|$)#s',
	fn( $m ) => '<details class="hh-faq"><summary>' . $m[1] . '</summary><div>' . $m[2] . '</div></details>',
	$c['body']
);
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [ 'lede' => $c['lede'], 'layout' => 'center' ] ); ?>
	<section class="hh-wrap pb-24">
		<div class="mx-auto max-w-[820px]">
			<label class="mb-8 block">
				<span class="sr-only">Search the questions</span>
				<input type="search" data-faq-search class="w-full rounded-full border border-border-subtle bg-white px-6 py-4 text-[16px] focus:border-primary-container focus:outline-none" placeholder="Search the questions, e.g. referral, cost, home visit" autocomplete="off">
			</label>
			<p data-faq-empty hidden class="mb-6 text-text-muted">No question matches that. Call or WhatsApp us on <a class="text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>"><?php echo esc_html( HH_PHONE_DISPLAY ); ?></a>.</p>
			<article class="hh-prose" data-faq-list><?php echo $body; // filtered content ?></article>
		</div>
	</section>
</main>
