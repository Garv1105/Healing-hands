<?php get_header(); ?>
<main id="main">
	<?php
	// Section order of the approved draft (design/ai-studio/src/App.tsx), all ported from it (plan Task 7).
	foreach ( [ 'hero', 'first-visit', 'phases', 'symptoms', 'therapies', 'services', 'clinics', 'team', 'testimonials', 'faq', 'booking' ] as $part ) {
		get_template_part( 'template-parts/home/' . $part );
	}
	?>
</main>
<?php get_footer();
