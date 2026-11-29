<?php
/** Blog index, categories, tags, authors and search results: one H1, a list of posts, pagination (keeps /blog/page/N/). */
get_header();
$title = is_search() ? sprintf( 'Search results for “%s”', get_search_query() ) : ( is_home() ? 'Blog' : wp_strip_all_tags( get_the_archive_title() ) );
?>
<main id="main" class="max-w-[1100px] mx-auto px-5 sm:px-8 pt-12 pb-24">
	<h1 class="font-serif text-[clamp(2.1rem,4.5vw,3.4rem)] leading-[1.08] tracking-[-0.02em] text-text-ink mb-10"><?php echo esc_html( $title ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="rounded-[1.5rem] border border-border-subtle bg-white/80 overflow-hidden flex flex-col">
					<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full aspect-[16/10] object-cover' ] ); ?></a><?php endif; ?>
					<div class="p-5 flex flex-col gap-2 flex-1">
						<time class="text-[12.5px] text-text-muted" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<h2 class="font-serif text-[20px] leading-snug text-text-ink"><a class="hover:text-primary-container" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="text-[14.5px] leading-relaxed text-text-muted"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="mt-12 hh-pagination"><?php the_posts_pagination( [ 'mid_size' => 1 ] ); ?></div>
	<?php else : ?>
		<p class="text-text-muted">Nothing here yet. Try the <a class="underline" href="<?php echo hh_url( '/blog/' ); ?>">blog</a>.</p>
	<?php endif; ?>
</main>
<?php get_footer();
