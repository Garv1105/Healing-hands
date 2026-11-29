<?php
/** The article with a sticky side card (contents of the page's H2s + a visit card). $args: body (HTML). */
$body = $args['body'] ?? '';
// give each H2 an id for the contents list
$toc  = [];
$body = preg_replace_callback( '#<h2>(.*?)</h2>#s', function ( $m ) use ( &$toc ) {
	$id    = sanitize_title( wp_strip_all_tags( $m[1] ) );
	$toc[] = [ $id, wp_strip_all_tags( $m[1] ) ];
	return '<h2 id="' . esc_attr( $id ) . '">' . $m[1] . '</h2>';
}, $body );
?>
<section class="hh-wrap grid gap-12 pb-20 lg:grid-cols-12">
	<article class="hh-prose max-w-[760px] lg:col-span-8"><?php echo $body; // the page content, already filtered ?></article>
	<aside class="lg:col-span-4">
		<div class="sticky top-28 space-y-5">
			<?php if ( count( $toc ) > 2 ) : ?>
				<nav aria-label="On this page" class="rounded-[1.5rem] border border-border-subtle bg-white/85 p-6">
					<p class="hh-eyebrow mb-3">On this page</p>
					<ul class="space-y-2 text-[14.5px]">
						<?php foreach ( $toc as [ $id, $t ] ) : ?><li><a class="text-text-muted hover:text-primary-container" href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $t ); ?></a></li><?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
			<div class="hh-band rounded-[1.5rem] p-6 text-white">
				<p class="font-serif text-[22px] leading-snug">Not sure where to start?</p>
				<p class="mt-2 text-[14.5px] text-white/80">Book an assessment at JP Nagar, Jayanagar or BTM Layout. We call you back to confirm the time.</p>
				<?php get_template_part( 'template-parts/blocks/actions', null, [ 'dark' => true ] ); ?>
			</div>
		</div>
	</aside>
</section>
