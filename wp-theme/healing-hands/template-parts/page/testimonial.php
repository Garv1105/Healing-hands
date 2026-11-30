<?php
/** Testimonial: the patient's words (verbatim, Merienda), name, rating line, then a link back to booking. */
?>
<main id="main" class="hh-wrap pt-12 pb-24 lg:pt-16">
	<div class="mx-auto max-w-[820px]">
		<nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-muted"><a class="hover:text-primary-container" href="<?php echo hh_url( '/' ); ?>">Home</a><span aria-hidden="true"> / </span>Patient stories</nav>
		<p class="hh-eyebrow mb-4">Patient story</p>
		<h1 class="hh-title text-[clamp(2.2rem,4.6vw,3.6rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
		<div class="mt-10 flex flex-col gap-8 sm:flex-row sm:items-start">
			<?php if ( has_post_thumbnail() ) : ?><div class="w-32 shrink-0 overflow-hidden rounded-full"><?php the_post_thumbnail( 'thumbnail', [ 'class' => 'w-full h-auto', 'alt' => '' ] ); ?></div><?php endif; ?>
			<div class="hh-article hh-testimonial flex-1 rounded-[2rem] bg-sage-tint p-8"><?php the_content(); ?></div>
		</div>
		<?php get_template_part( 'template-parts/blocks/actions' ); ?>
	</div>
</main>
