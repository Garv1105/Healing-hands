<?php
/** Our team, About us and Careers share this layout: centred hero, then the content (roster figures, chapters, jobs). */
$c = hh_split_content();
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [ 'lede' => $c['lede'], 'layout' => 'center', 'hero' => $c['hero'] ] ); ?>
	<section class="hh-wrap pb-24"><article class="hh-article hh-article--<?php echo esc_attr( hh_page_type() ); ?> mx-auto max-w-[980px]"><?php echo $c['body']; // filtered content ?></article></section>
</main>
