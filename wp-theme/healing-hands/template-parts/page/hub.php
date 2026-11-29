<?php
/** Hub (/services/, /therapies/, /symptoms/, /bangalore/): intro, a card per child page, then the rest of the content. */
$c        = hh_split_content();
$children = get_pages( [ 'parent' => get_the_ID(), 'sort_column' => 'menu_order,post_title' ] );
?>
<main id="main">
	<?php get_template_part( 'template-parts/blocks/hero', null, [ 'lede' => $c['lede'], 'layout' => 'center' ] ); ?>
	<?php if ( $children ) : ?>
		<section class="hh-wrap pb-20">
			<ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $children as $i => $ch ) : $desc = get_post_meta( $ch->ID, '_yoast_wpseo_metadesc', true ); ?>
					<li><a class="group flex h-full flex-col rounded-[1.5rem] border border-border-subtle bg-white/85 p-6 hover:border-primary-container" href="<?php echo esc_url( get_permalink( $ch ) ); ?>">
						<span class="text-[13px] font-bold text-primary-container"><?php printf( '%02d', $i + 1 ); ?></span>
						<span class="mt-4 font-serif text-[22px] leading-snug group-hover:text-primary-container"><?php echo esc_html( get_the_title( $ch ) ); ?></span>
						<?php if ( $desc ) : ?><span class="mt-3 text-[14.5px] leading-relaxed text-text-muted"><?php echo esc_html( wp_trim_words( $desc, 22 ) ); ?></span><?php endif; ?>
					</a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
	<?php if ( trim( wp_strip_all_tags( $c['body'] ) ) ) : ?>
		<section class="hh-wrap pb-24"><article class="hh-prose mx-auto max-w-[820px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php endif; ?>
</main>
