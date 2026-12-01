<?php
/**
 * Blog post: the draft's PostPage (pages/templates-read.tsx): centred header (category chips, H1, byline with reading
 * time), wide photo, contents rail | 700px column (hub box, newer/older; no tag links: tags are noindex per the SEO audit) | "Need help with this?" card, then up to 2
 * on-topic patient reviews and related posts (inc/related.json).
 */
$cats    = get_the_category();
$content = apply_filters( 'the_content', get_the_content() );
[ $content, $toc ] = hh_toc( $content );
$minutes = max( 1, (int) round( str_word_count( wp_strip_all_tags( $content ) ) / 200 ) );
$newer   = get_adjacent_post( false, '', false );
$older   = get_adjacent_post( false, '', true );
// No contents box (fewer than 3 main headings): two columns instead of three, so there is no blank left column.
// Header and photo line up with the article's left edge; the sidebar holds the booking card and related posts.
$duo  = '' === $toc;
$side = $duo ? array_slice( array_filter( array_map( fn( $p ) => get_page_by_path( trim( $p, '/' ), OBJECT, 'post' ), hh_related()['posts'] ) ), 0, 3 ) : [];
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-10 lg:pt-20">
		<div class="hh-enter <?php echo $duo ? 'max-w-[900px]' : 'mx-auto max-w-[900px] text-center'; ?>">
			<?php echo hh_crumbs( $cats ? [ $cats[0]->name, wp_make_link_relative( get_category_link( $cats[0] ) ) ] : [ 'Blogs', '/blog/' ], false, ! $duo ); ?>
			<?php if ( $cats ) : ?>
				<ul class="mb-6 flex flex-wrap gap-2 <?php echo $duo ? '' : 'justify-center'; ?>"><?php foreach ( $cats as $t ) : ?><li><a href="<?php echo esc_url( get_category_link( $t ) ); ?>" class="hh-chip !min-h-8 text-[13px]"><?php echo esc_html( $t->name ); ?></a></li><?php endforeach; ?></ul>
			<?php endif; ?>
			<h1 class="hh-title text-[clamp(2.3rem,4.6vw,4.1rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<p class="mt-6 flex flex-wrap items-center <?php echo $duo ? '' : 'justify-center'; ?> gap-x-3 gap-y-1 text-[14.5px] hh-muted">
				<span>By <b class="font-semibold hh-ink">Healing Hands team</b></span>
				<?php if ( $reviewer = hh_reviewer() ) : ?><span aria-hidden="true">·</span><span>Reviewed by <a href="<?php echo esc_url( home_url( '/our-team/#' . $reviewer['id'] ) ); ?>" class="font-semibold hh-ink hover:underline underline-offset-4"><?php echo esc_html( $reviewer['name'] ); ?></a></span><?php endif; ?>
				<span aria-hidden="true">·</span><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
				<?php if ( get_the_modified_date( 'Y-m-d' ) > get_the_date( 'Y-m-d' ) ) : ?><span aria-hidden="true">·</span><span>Updated <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'j M Y' ) ); ?></time></span><?php endif; ?>
				<span aria-hidden="true">·</span><span><?php echo (int) $minutes; ?> min read</span>
			</p>
		</div>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="hh-enter hh-wrap pb-14" style="animation-delay:.12s">
			<?php the_post_thumbnail( 'large', [ 'class' => ( $duo ? '' : 'mx-auto max-w-[1100px] ' ) . 'max-h-[620px] w-full rounded-[2rem] object-cover shadow-[0_50px_100px_-50px_rgba(11,27,58,0.6)]', 'loading' => 'eager', 'fetchpriority' => 'high' ] ); ?>
		</div>
	<?php endif; ?>
	<section class="hh-wrap grid gap-10 pb-20 lg:grid-cols-12">
		<?php if ( ! $duo ) : ?><aside class="hidden lg:col-span-3 lg:block"><div class="sticky top-28"><?php echo $toc; ?></div></aside><?php endif; ?>
		<article class="w-full <?php echo $duo ? 'max-w-[760px] lg:col-span-8' : 'mx-auto max-w-[700px] lg:col-span-6'; ?>">
			<div class="hh-article"><?php echo $content; // filtered content ?></div>
			<?php echo hh_reviewer_box( hh_reviewer() ); ?>
			<?php if ( $hub = hh_hub() ) : // spoke → hub link (SEO audit, cluster plan) ?>
				<a href="<?php echo esc_url( home_url( $hub['url'] ) ); ?>" class="hh-card hh-card-link mt-12 flex items-center justify-between gap-4 p-5">
					<span><span class="block text-[13px] font-semibold hh-muted">Part of our guide to</span><span class="mt-1 block font-serif text-[20px] leading-snug hh-ink"><?php echo esc_html( $hub['label'] ); ?></span></span>
					<?php echo hh_lucide( 'arrow-right', 'h-5 w-5 shrink-0 text-[#0F52BA]' ); ?>
				</a>
			<?php endif; ?>
			<nav aria-label="More posts" class="mt-10 grid gap-4 sm:grid-cols-2">
				<?php if ( $newer ) : ?><a href="<?php echo esc_url( get_permalink( $newer ) ); ?>" class="hh-card hh-card-link p-5"><span class="flex items-center gap-1.5 text-[13px] font-semibold hh-muted"><?php echo hh_lucide( 'arrow-left', 'h-4 w-4' ); ?> Newer</span><span class="mt-2 block font-serif text-[18px] leading-snug hh-ink"><?php echo esc_html( get_the_title( $newer ) ); ?></span></a><?php endif; ?>
				<?php if ( $older ) : ?><a href="<?php echo esc_url( get_permalink( $older ) ); ?>" class="hh-card hh-card-link p-5 text-right sm:col-start-2"><span class="flex items-center justify-end gap-1.5 text-[13px] font-semibold hh-muted">Older <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></span><span class="mt-2 block font-serif text-[18px] leading-snug hh-ink"><?php echo esc_html( get_the_title( $older ) ); ?></span></a><?php endif; ?>
			</nav>
		</article>
		<aside class="<?php echo $duo ? 'lg:col-span-4' : 'lg:col-span-3'; ?>">
			<div class="sticky top-28<?php echo $duo ? ' space-y-5 lg:max-h-[calc(100svh-8rem)] lg:overflow-y-auto' : ''; ?>">
				<?php echo hh_visit_card( 'Need help with this?' ); ?>
				<?php if ( $side ) : ?>
					<nav aria-label="Related posts" class="hh-card p-6">
						<p class="font-serif text-[22px] leading-tight hh-ink">Related posts</p>
						<ul class="mt-3">
							<?php foreach ( $side as $r ) : ?>
								<li class="border-t hh-rule"><a href="<?php echo esc_url( get_permalink( $r ) ); ?>" class="block py-3 text-[14.5px] leading-snug hh-ink hover:text-[#0F52BA]"><?php echo esc_html( get_the_title( $r ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		</aside>
	</section>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'posts_title' => 'Related posts', 'posts_eyebrow' => 'Keep reading', 'posts' => ! $side ] ); ?>
</main>
