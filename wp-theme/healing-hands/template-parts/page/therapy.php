<?php
/** Therapy: centred title over a wide photo, a switcher across all therapies, the article, reviews, posts. */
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
	<nav aria-label="All therapies" class="sticky top-[74px] z-30 mb-12">
		<div class="hh-wrap">
			<ul class="flex gap-2 overflow-x-auto rounded-full border border-border-subtle bg-white/90 p-1.5 backdrop-blur [scrollbar-width:none]">
				<?php foreach ( $all as $t ) : $cur = get_the_ID() === $t->ID; ?>
					<li class="shrink-0"><a class="hh-chip !border-transparent whitespace-nowrap <?php echo $cur ? '!bg-primary-container !text-white' : '!bg-transparent'; ?>" href="<?php echo esc_url( get_permalink( $t ) ); ?>"<?php echo $cur ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $t ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</nav>
	<?php get_template_part( 'template-parts/blocks/body', null, [ 'body' => $c['body'] ] ); ?>
	<?php get_template_part( 'template-parts/blocks/related' ); ?>
</main>
