<?php
/** Therapy: the draft's TherapyPage (pages/templates-care.tsx): centred title over a wide photo, a sticky switcher across all therapies, the article with its rail, reviews, posts. */
$c   = hh_split_content();
$all = get_pages( [ 'parent' => get_post()->post_parent, 'sort_column' => 'menu_order,post_title' ] );
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [
		'eyebrow' => 'Therapy',
		'parent'  => [ 'Therapies', '/therapies/' ],
		'lede'    => $c['lede'],
		'hero'    => $c['hero'],
		'layout'  => 'center',
	] ); ?>
	<nav aria-label="All therapies" class="sticky top-[74px] z-30 mb-14">
		<div class="hh-wrap">
			<ul class="hh-subnav glass-floating-panel flex gap-2 overflow-x-auto rounded-full p-1.5 [scrollbar-width:none]">
				<?php foreach ( $all as $t ) : $cur = get_the_ID() === $t->ID; ?>
					<li class="shrink-0"><a href="<?php echo esc_url( get_permalink( $t ) ); ?>"<?php echo $cur ? ' aria-current="page"' : ''; ?> class="hh-chip !min-h-10 whitespace-nowrap !border-transparent !bg-transparent aria-[current=page]:!bg-[#0F52BA] aria-[current=page]:!text-white"><?php echo esc_html( get_the_title( $t ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</nav>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related' ); ?>
</main>
