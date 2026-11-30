<?php
/**
 * Service: the draft's ServicePage (pages/templates-care.tsx): hero + photo with "jump to" chips, the "How we work"
 * steps as a sapphire timeline, the article with its rail, reviews, posts, other services.
 */
$c   = hh_split_content( true );
$all = get_pages( [ 'parent' => get_post()->post_parent, 'sort_column' => 'menu_order,post_title' ] );
$n   = array_search( get_the_ID(), wp_list_pluck( $all, 'ID' ), true );
// "Jump to": the article's first four short section headings
preg_match_all( '#<h2>(.*?)</h2>#s', $c['body'], $m );
$jump = array_slice( array_filter( array_map( 'wp_strip_all_tags', $m[1] ), fn( $t ) => strlen( $t ) < 48 ), 0, 4 );
$after = '';
if ( count( $jump ) > 1 ) {
	$after = '<ul class="mt-8 flex flex-wrap gap-2" aria-label="Jump to">';
	foreach ( $jump as $t ) {
		$after .= '<li><a href="#' . esc_attr( sanitize_title( $t ) ) . '" class="hh-chip">' . esc_html( rtrim( $t, ':' ) ) . '</a></li>';
	}
	$after .= '</ul>';
}
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [
		'eyebrow' => false !== $n ? sprintf( 'Service %02d / %02d', $n + 1, count( $all ) ) : 'Service',
		'parent'  => [ 'Services', '/services/' ],
		'lede'    => $c['lede'],
		'hero'    => $c['hero'],
		'after'   => $after,
	] ); ?>
	<?php if ( $c['steps'] ) : ?>
		<section class="hh-wrap pb-24">
			<div class="hh-sapphire relative overflow-hidden rounded-[2.25rem] px-6 py-12 sm:px-10 lg:px-14 lg:py-16">
				<p class="hh-eyebrow !text-[#9CC4FF]">How we work</p>
				<h2 class="mt-3 max-w-[22ch] font-serif text-[clamp(1.9rem,3.4vw,3rem)] leading-[1.08] !text-white"><?php echo esc_html( rtrim( $c['steps_heading'] ?: 'Our Approach', ':' ) ); ?></h2>
				<div class="hh-band-steps"><?php echo $c['steps']; // rendered by scripts/wp-push.mjs ?></div>
			</div>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'siblings_title' => 'Other ways we can help', 'siblings_eyebrow' => 'Services' ] ); ?>
</main>
