<?php
/** Symptom: the draft's SymptomPage (pages/templates-care.tsx): body figure marking where it hurts, a numbered guide index, the article, reviews, posts, other symptoms. */
$c     = hh_split_content();
$slug  = get_post_field( 'post_name' );
// where each symptom sits on the figure (percent of the frame), as in the draft's MARKS
$marks = [
	'back-pain'        => [ 'Lower back · lumbar spine', [] ], // no dot: the figure faces front, so a lower-back dot sat on the belly (owner, 2 Dec)
	'knee-pain'        => [ 'Knee joint', [ [ 43, 70 ], [ 57, 70 ] ] ],
	'neck-pain'        => [ 'Neck · cervical spine', [ [ 50, 19 ] ] ],
	'muscle-stiffness' => [ 'Muscles · shoulders, back and legs', [ [ 38, 26 ], [ 62, 26 ], [ 55, 58 ], [ 45, 58 ] ] ],
];
$m = $marks[ $slug ] ?? null;
ob_start(); ?>
<figure class="relative mx-auto w-full max-w-[420px]">
	<div class="relative aspect-[3/4] overflow-hidden rounded-[2rem] border border-[#0F2A5C]/8 bg-[#F5F1E9] shadow-[0_40px_80px_-40px_rgba(11,27,58,0.55)]">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/body-poster.webp' ); ?>" alt="" width="600" height="800" decoding="async" class="absolute inset-0 h-full w-full object-cover mix-blend-multiply">
		<?php foreach ( $m[1] ?? [] as $i => [ $x, $y ] ) : ?>
			<span aria-hidden="true" class="hh-ping absolute h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full" style="left:<?php echo (int) $x; ?>%;top:<?php echo (int) $y; ?>%;animation-delay:<?php echo $i * 0.3; ?>s">
				<span class="absolute inset-0 rounded-full bg-[#0F52BA] ring-[3px] ring-white"></span>
			</span>
		<?php endforeach; ?>
	</div>
	<?php if ( $m ) : ?><figcaption class="glass-floating-panel absolute -bottom-5 left-1/2 w-max max-w-[90%] -translate-x-1/2 rounded-full px-5 py-2.5 text-[13.5px] font-semibold text-[#0F2A5C]"><?php echo esc_html( $m[0] ); ?></figcaption><?php endif; ?>
</figure>
<?php
$figure = ob_get_clean();
preg_match_all( '#<h2>(.*?)</h2>#s', $c['body'], $hs );
$sections = array_slice( array_map( 'wp_strip_all_tags', $hs[1] ), 0, 8 );
$title    = hh_h1();
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [
		'eyebrow' => 'Condition guide',
		'parent'  => [ 'Symptoms', '/symptoms/' ],
		'lede'    => $c['lede'],
		'label'   => 'Get assessed for ' . strtolower( $title ),
		'aside'   => $figure,
		'after'   => '<a href="' . esc_url( home_url( '/#symptoms' ) ) . '" class="mt-6 inline-flex items-center gap-1.5 text-[14.5px] font-semibold text-[#0F52BA]">Explore the 3D symptom map ' . hh_lucide( 'arrow-up-right', 'h-4 w-4' ) . '</a>',
	] ); ?>
	<?php if ( count( $sections ) > 2 ) : ?>
		<section class="hh-wrap pb-20" aria-label="In this guide">
			<?php echo hh_section_head( $title . ', step by step', 'In this guide' ); ?>
			<ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $sections as $i => $s ) : ?>
					<li class="hh-reveal" style="transition-delay:<?php echo ( $i % 4 ) * 50; ?>ms">
						<a href="#<?php echo esc_attr( sanitize_title( $s ) ); ?>" class="hh-card hh-card-link group flex h-full flex-col gap-6 p-6">
							<span class="font-mono text-[13px] font-bold text-[#0F52BA]"><?php printf( '%02d', $i + 1 ); ?></span>
							<span class="mt-auto font-serif text-[20px] leading-snug hh-ink"><?php echo esc_html( rtrim( $s, ':' ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'posts_title' => 'More about ' . strtolower( $title ), 'siblings_title' => 'Other symptoms we treat', 'siblings_eyebrow' => 'Symptoms' ] ); ?>
</main>
