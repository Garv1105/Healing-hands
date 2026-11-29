<?php
/** Service: hero + photo, the "how we work" steps as a sapphire band, the article with a side card, reviews, posts, other services. */
$c   = hh_split_content( true );
$all = get_pages( [ 'parent' => get_post()->post_parent, 'sort_column' => 'menu_order,post_title' ] );
$n   = array_search( get_the_ID(), wp_list_pluck( $all, 'ID' ), true );
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [
		'eyebrow' => false !== $n ? sprintf( 'Service %02d / %02d', $n + 1, count( $all ) ) : 'Service',
		'parent'  => [ 'Services', '/services/' ],
		'lede'    => $c['lede'],
		'hero'    => $c['hero'],
	] ); ?>
	<?php if ( $c['steps'] ) : ?>
		<section class="hh-wrap pb-20">
			<div class="hh-band rounded-[2.25rem] px-6 py-12 sm:px-10 lg:px-14 lg:py-16">
				<p class="hh-eyebrow !text-[#9CC4FF]">How we work</p>
				<h2 class="mt-3 max-w-[22ch] font-serif text-[clamp(1.9rem,3.4vw,3rem)] leading-[1.08] text-white"><?php echo esc_html( $c['steps_heading'] ?: 'Our Approach' ); ?></h2>
				<div class="hh-band-steps mt-10"><?php echo $c['steps']; // rendered by scripts/wp-push.mjs ?></div>
			</div>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'siblings_title' => 'Other ways we can help' ] ); ?>
</main>
