<?php get_header(); ?>
<main id="main">
	<?php
	// Section order of the approved draft (design/ai-studio/src/App.tsx), all ported from it (plan Task 7).
	foreach ( [ "hero", "divider", "first-visit", "phases", "symptoms", "therapies", "divider:flip", "services", "clinics", "team", "testimonials", "faq", "booking" ] as $part ) {
		[ $name, $flip ] = array_pad( explode( ":", $part ), 2, "" );
		get_template_part( "template-parts/home/" . $name, null, [ "flip" => (bool) $flip ] );
	}
	?>
</main>
<?php get_footer();
