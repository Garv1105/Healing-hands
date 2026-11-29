<?php get_header(); ?>
<main id="main">
	<?php
	// Section order of the approved draft (design/ai-studio/src/App.tsx). Batch 1 of the port is new
	// (hero, first-visit, phases, faq, booking); the sections in between are the earlier theme's until batch 2.
	foreach ( [ 'hero', 'first-visit', 'phases', 'symptoms', 'therapies', 'services', 'clinics', 'team', 'testimonials', 'faq', 'booking' ] as $part ) {
		get_template_part( 'template-parts/home/' . $part );
	}
	?>
</main>
<?php get_footer();
