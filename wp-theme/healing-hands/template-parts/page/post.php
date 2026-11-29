<?php
/**
 * Blog post: breadcrumb, H1, byline (author, date, categories), featured image, the article, tags, a booking card,
 * then up to 2 patient reviews on the post's topic and related posts (inc/related.json).
 */
$cats = get_the_category();
$tags = get_the_tags() ?: [];
?>
<main id="main">
	<header class="hh-wrap pt-12 pb-10 lg:pt-16">
		<div class="mx-auto max-w-[820px]">
			<nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-muted">
				<a class="hover:text-primary-container" href="<?php echo hh_url( '/' ); ?>">Home</a><span aria-hidden="true"> / </span><a class="hover:text-primary-container" href="<?php echo hh_url( '/blog/' ); ?>">Blog</a>
				<?php if ( $cats ) : ?><span aria-hidden="true"> / </span><a class="hover:text-primary-container" href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a><?php endif; ?>
			</nav>
			<h1 class="hh-title text-[clamp(2.2rem,4.6vw,3.8rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<p class="mt-5 text-[14.5px] text-text-muted">
				By <?php the_author(); ?> · <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php if ( get_the_modified_date( 'Y-m-d' ) > get_the_date( 'Y-m-d' ) ) : ?> · Updated <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time><?php endif; ?>
			</p>
		</div>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="hh-wrap pb-12"><div class="mx-auto max-w-[1040px] overflow-hidden rounded-[2rem]"><?php the_post_thumbnail( 'large', [ 'class' => 'w-full h-auto', 'loading' => 'eager', 'fetchpriority' => 'high' ] ); ?></div></figure>
	<?php endif; ?>
	<section class="hh-wrap pb-16">
		<article class="hh-prose mx-auto max-w-[760px]"><?php the_content(); ?></article>
		<?php if ( $tags || $cats ) : ?>
			<ul class="mx-auto mt-10 flex max-w-[760px] flex-wrap gap-2" aria-label="Topics">
				<?php foreach ( array_merge( $cats, array_slice( $tags, 0, 6 ) ) as $t ) : ?><li><a class="hh-chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a></li><?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="hh-band mx-auto mt-12 max-w-[760px] rounded-[1.75rem] p-7">
			<p class="font-serif text-[24px] leading-snug">Need help with this?</p>
			<p class="mt-2 text-[15px] text-white/80">Book an assessment at one of our clinics in JP Nagar, Jayanagar or BTM Layout.</p>
			<?php get_template_part( 'template-parts/blocks/actions', null, [ 'dark' => true ] ); ?>
		</div>
	</section>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'posts_title' => 'Keep reading' ] ); ?>
</main>
