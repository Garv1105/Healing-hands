<?php get_header(); ?>
<main id="main">
	<header class="hh-wrap pt-20 pb-28 text-center lg:pt-28">
		<div class="hh-enter mx-auto max-w-[820px]">
			<p class="hh-eyebrow mb-5">Page not found</p>
			<h1 class="hh-title text-[clamp(2.6rem,6vw,5rem)]">We couldn’t find that page</h1>
			<p class="hh-lede mx-auto mt-6">It may have moved. Try our services, the blog, or book an appointment.</p>
			<div class="mt-9 flex flex-wrap justify-center gap-3">
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hh-btn hh-btn-ghost">Services</a>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="hh-btn hh-btn-ghost">Blog</a>
				<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="hh-btn hh-btn-primary">Book an appointment <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
			</div>
		</div>
	</header>
</main>
<?php get_footer();
