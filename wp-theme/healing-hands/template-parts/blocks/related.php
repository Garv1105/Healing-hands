<?php
/**
 * The blocks under a page's article, from the draft (pages/shared.tsx): PatientReviews ("In their own words", topic or
 * branch matched), PostGrid of PostCards ("Read more on this") and the SiblingRail (image cards).
 * $args: posts_title, posts_eyebrow, siblings_title, siblings_eyebrow (no title = no rail).
 * Data: inc/related.json (scripts/export-related.mjs).
 */
$rel = hh_related();

if ( $rel['reviews'] ) :
	$nr = count( $rel['reviews'] ); ?>
<section class="hh-wrap pb-24">
	<?php echo hh_section_head( 'In their own words', 'From our patients' ); ?>
	<ul class="grid gap-5 <?php echo $nr > 2 ? 'lg:grid-cols-3' : ( 2 === $nr ? 'md:grid-cols-2' : 'max-w-[760px]' ); ?>">
		<?php foreach ( $rel['reviews'] as $i => $r ) : ?>
			<li class="hh-reveal hh-card flex flex-col p-7" style="transition-delay:<?php echo $i * 60; ?>ms">
				<span class="hh-eyebrow !text-[10.5px]"><?php echo esc_html( $r['about'] ); ?></span>
				<blockquote class="hh-quote mt-4 flex-1 text-[15.5px] leading-[1.8] hh-ink">“<?php echo esc_html( $r['quote'] ); ?>”</blockquote>
				<div class="mt-5 flex flex-wrap items-end justify-between gap-3 border-t hh-rule pt-4">
				<p class="text-[14px] font-semibold hh-ink">
					<?php if ( ! empty( $r['url'] ) ) : ?><a href="<?php echo esc_url( home_url( hh_fix_url( $r['url'] ) ) ); ?>" class="hover:text-[#0F52BA] hover:underline underline-offset-4"><?php echo esc_html( $r['name'] ); ?></a><?php else : echo esc_html( $r['name'] ); endif; ?>
					<span class="block text-[13px] font-normal hh-muted"><?php echo esc_html( implode( ' · ', array_filter( [ hh_branch_name( $r['branch'] ?? null ), $r['source'] ?? '' ] ) ) ); ?></span>
				</p>
				<?php echo hh_verified( $r['name'], $r['source'] ?? 'Patient' ); ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
<?php endif;

$posts = false === ( $args['posts'] ?? true ) ? [] : array_slice( array_filter( array_map( fn( $p ) => get_page_by_path( trim( $p, '/' ), OBJECT, 'post' ), $rel['posts'] ) ), 0, 3 );
if ( $posts ) : ?>
<section class="hh-wrap pb-24">
	<?php echo hh_section_head( $args['posts_title'] ?? 'Read more on this', $args['posts_eyebrow'] ?? 'From the blog', '<a href="' . esc_url( home_url( '/blog/' ) ) . '" class="hh-btn hh-btn-ghost !min-h-11 text-[14px]">All posts ' . hh_lucide( 'arrow-right', 'h-4 w-4' ) . '</a>' ); ?>
	<ul class="grid gap-5 md:grid-cols-3">
		<?php foreach ( array_values( $posts ) as $i => $p ) : ?>
			<li class="hh-reveal" style="transition-delay:<?php echo $i * 60; ?>ms"><?php get_template_part( 'template-parts/blocks/post-card', null, [ 'post' => $p ] ); ?></li>
		<?php endforeach; ?>
	</ul>
</section>
<?php endif;

$sib = ! empty( $args['siblings_title'] ) ? hh_siblings() : [];
if ( $sib ) : ?>
<section class="hh-wrap pb-24">
	<?php echo hh_section_head( $args['siblings_title'], $args['siblings_eyebrow'] ?? '' ); ?>
	<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
		<?php foreach ( $sib as $i => $s ) : $img = hh_card_img( $s ); ?>
			<li class="hh-reveal" style="transition-delay:<?php echo ( $i % 4 ) * 50; ?>ms">
				<a href="<?php echo esc_url( get_permalink( $s ) ); ?>" class="hh-card hh-card-link group flex h-full flex-col overflow-hidden">
					<?php if ( $img ) : ?><div class="aspect-[16/10] overflow-hidden bg-[#DDE5F2]"><img src="<?php echo esc_url( $img ); ?>"<?php echo hh_card_srcset( $s ); ?> alt="" loading="lazy" decoding="async" class="h-full w-full object-cover"></div><?php endif; ?>
					<div class="flex flex-1 items-start justify-between gap-3 p-5">
						<span class="font-serif text-[19px] leading-snug hh-ink"><?php echo esc_html( hh_h1( $s ) ); ?></span>
						<?php echo hh_lucide( 'arrow-up-right', 'mt-1 h-4 w-4 shrink-0 text-[#0F52BA] transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5' ); ?>
					</div>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
<?php endif;
