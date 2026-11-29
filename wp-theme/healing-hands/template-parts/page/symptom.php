<?php
/** Symptom: a body figure marking where it hurts, a numbered guide index, the article, reviews, posts, other symptoms. */
$c     = hh_split_content();
$slug  = get_post_field( 'post_name' );
// where each symptom sits on the figure (percent of the frame), as in design/ai-studio/src/pages/templates-care.tsx
$marks = [
	'back-pain'        => [ 'Lower back · lumbar spine', [ [ 50, 41 ] ] ],
	'knee-pain'        => [ 'Knee joint', [ [ 43, 70 ], [ 57, 70 ] ] ],
	'neck-pain'        => [ 'Neck · cervical spine', [ [ 50, 19 ] ] ],
	'muscle-stiffness' => [ 'Muscles · shoulders, back and legs', [ [ 38, 26 ], [ 62, 26 ], [ 55, 58 ], [ 45, 58 ] ] ],
];
$m = $marks[ $slug ] ?? null;
ob_start(); ?>
<figure class="relative mx-auto w-full max-w-[420px]">
	<div class="relative aspect-[3/4] overflow-hidden rounded-[2rem] border border-border-subtle bg-surface-cream">
		<img class="absolute inset-0 h-full w-full object-cover mix-blend-multiply" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/body-poster.webp' ); ?>" alt="" width="600" height="800" decoding="async">
		<?php foreach ( $m[1] ?? [] as $i => [ $x, $y ] ) : ?>
			<span aria-hidden="true" class="hh-ping absolute h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full bg-primary-container ring-[3px] ring-white" style="left:<?php echo (int) $x; ?>%;top:<?php echo (int) $y; ?>%;animation-delay:<?php echo $i * 0.3; ?>s"></span>
		<?php endforeach; ?>
	</div>
	<?php if ( $m ) : ?><figcaption class="absolute -bottom-5 left-1/2 w-max max-w-[90%] -translate-x-1/2 rounded-full bg-white/95 px-5 py-2.5 text-[13.5px] font-semibold text-forest-rich shadow"><?php echo esc_html( $m[0] ); ?></figcaption><?php endif; ?>
</figure>
<?php
$figure = ob_get_clean();
preg_match_all( '#<h2>(.*?)</h2>#s', $c['body'], $hs );
$sections = array_slice( array_map( 'wp_strip_all_tags', $hs[1] ), 0, 8 );
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [
		'eyebrow' => 'Condition guide',
		'parent'  => [ 'Symptoms', '/symptoms/' ],
		'lede'    => $c['lede'],
		'label'   => 'Get assessed for ' . strtolower( hh_h1() ),
		'aside'   => $figure,
	] ); ?>
	<?php if ( count( $sections ) > 2 ) : ?>
		<section class="hh-wrap pb-16" aria-label="In this guide">
			<p class="hh-eyebrow">In this guide</p>
			<ol class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $sections as $i => $s ) : ?>
					<li><a class="flex h-full flex-col gap-6 rounded-[1.5rem] border border-border-subtle bg-white/85 p-6 hover:border-primary-container" href="#<?php echo esc_attr( sanitize_title( $s ) ); ?>">
						<span class="text-[13px] font-bold text-primary-container"><?php printf( '%02d', $i + 1 ); ?></span>
						<span class="mt-auto font-serif text-[20px] leading-snug"><?php echo esc_html( rtrim( $s, ':' ) ); ?></span>
					</a></li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'posts_title' => 'More about ' . strtolower( hh_h1() ), 'siblings_title' => 'Other symptoms we treat' ] ); ?>
</main>
