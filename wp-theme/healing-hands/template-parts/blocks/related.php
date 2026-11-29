<?php
/**
 * The blocks under a page's article, in the draft's order: the sapphire steps band is placed by the template; this
 * prints patient reviews (topic or branch matched), topic blog posts and the sibling rail.
 * $args: posts_title, siblings_title (null = no rail). Data: inc/related.json (scripts/export-related.mjs).
 */
$rel = hh_related();

if ( $rel['reviews'] ) : ?>
<section class="hh-wrap pb-20">
	<p class="hh-eyebrow">From our patients</p>
	<h2 class="hh-h2 mt-3 mb-8">In their own words</h2>
	<ul class="grid gap-5 <?php echo count( $rel['reviews'] ) > 2 ? 'lg:grid-cols-3' : 'md:grid-cols-2'; ?>">
		<?php foreach ( $rel['reviews'] as $r ) : ?>
			<li class="hh-review flex flex-col rounded-[1.5rem] border border-border-subtle bg-white/85 p-7">
				<span class="hh-eyebrow !text-[10.5px]"><?php echo esc_html( $r['about'] ); ?></span>
				<blockquote class="hh-quote-text mt-4 flex-1 text-[15.5px] leading-[1.8]">“<?php echo esc_html( $r['quote'] ); ?>”</blockquote>
				<p class="mt-5 border-t border-border-subtle pt-4 text-[14px] font-semibold">
					<?php if ( ! empty( $r['url'] ) ) : ?><a class="hover:text-primary-container" href="<?php echo hh_url( $r['url'] ); ?>"><?php echo esc_html( $r['name'] ); ?></a><?php else : echo esc_html( $r['name'] ); endif; ?>
					<span class="block text-[13px] font-normal text-text-muted"><?php echo esc_html( implode( ' · ', array_filter( [ hh_branch_name( $r['branch'] ?? null ), $r['source'] ] ) ) ); ?></span>
				</p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
<?php endif;

$posts = array_filter( array_map( fn( $p ) => get_page_by_path( trim( $p, '/' ), OBJECT, 'post' ), $rel['posts'] ) );
if ( $posts ) : ?>
<section class="hh-wrap pb-20">
	<p class="hh-eyebrow">From the blog</p>
	<h2 class="hh-h2 mt-3 mb-8"><?php echo esc_html( $args['posts_title'] ?? 'Read more on this' ); ?></h2>
	<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
		<?php foreach ( $posts as $p ) : ?>
			<a class="group rounded-[1.5rem] border border-border-subtle bg-white/85 overflow-hidden flex flex-col" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
				<?php echo get_the_post_thumbnail( $p, 'medium_large', [ 'class' => 'w-full aspect-[16/10] object-cover', 'loading' => 'lazy', 'alt' => '' ] ); ?>
				<span class="p-5 font-serif text-[19px] leading-snug group-hover:text-primary-container"><?php echo esc_html( get_the_title( $p ) ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif;

$sib = ! empty( $args['siblings_title'] ) ? hh_siblings() : [];
if ( $sib ) : ?>
<section class="hh-wrap pb-24">
	<h2 class="hh-h2 mb-6"><?php echo esc_html( $args['siblings_title'] ); ?></h2>
	<ul class="flex flex-wrap gap-2">
		<?php foreach ( $sib as $s ) : ?><li><a class="hh-chip" href="<?php echo esc_url( get_permalink( $s ) ); ?>"><?php echo esc_html( get_the_title( $s ) ); ?></a></li><?php endforeach; ?>
	</ul>
</section>
<?php endif;
