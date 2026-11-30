<?php
/** Shared article layout: one H1, the page's own content (cleaned by inc/page-type.php). */
$is_post = 'post' === get_post_type();
?>
<main id="main" class="max-w-[820px] mx-auto px-5 sm:px-8 pt-12 pb-24">
	<article <?php post_class( 'hh-article' ); ?>>
		<header class="mb-10">
			<h1 class="font-serif text-[clamp(2.1rem,4.5vw,3.4rem)] leading-[1.08] tracking-[-0.02em] text-text-ink"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $is_post ) : ?>
				<p class="mt-4 text-[14px] text-text-muted">By <?php the_author(); ?> · <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			<?php endif; ?>
		</header>
		<?php if ( $is_post && has_post_thumbnail() ) : ?>
			<figure class="mb-10 overflow-hidden rounded-[1.75rem]"><?php the_post_thumbnail( 'large', [ 'class' => 'w-full h-auto', 'loading' => 'eager', 'fetchpriority' => 'high' ] ); ?></figure>
		<?php endif; ?>
		<div class="hh-article"><?php the_content(); ?></div>
	</article>
</main>
