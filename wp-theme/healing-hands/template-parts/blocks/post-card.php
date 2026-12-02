<?php
/** The draft's PostCard (pages/shared.tsx). $args: post (WP_Post), big (bool, the featured card on the blog). */
$p    = $args['post'];
$big  = ! empty( $args['big'] );
$img  = hh_card_img( $p );
$cats = get_the_category( $p->ID );
$cat  = $cats ? $cats[0]->name : '';
$ex   = has_excerpt( $p ) ? get_the_excerpt( $p ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ), 26 );
?>
<a href="<?php echo esc_url( get_permalink( $p ) ); ?>" class="hh-card hh-card-link group flex h-full overflow-hidden <?php echo $big ? 'flex-col lg:flex-row' : 'flex-col'; ?>">
	<?php if ( $img ) : ?>
		<div class="overflow-hidden bg-[#DDE5F2] <?php echo $big ? 'aspect-[16/10] lg:aspect-auto lg:w-[58%]' : 'aspect-[16/10]'; ?>">
			<img src="<?php echo esc_url( $img ); ?>"<?php echo $big ? hh_card_srcset( $p, "(min-width: 1024px) 58vw, 100vw" ) : hh_card_srcset( $p ); ?> alt="" loading="lazy" decoding="async" class="h-full w-full object-cover">
		</div>
	<?php endif; ?>
	<div class="flex flex-1 flex-col gap-3 <?php echo $big ? 'p-7 lg:p-10 lg:justify-center' : 'p-6'; ?>">
		<span class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[12.5px] font-medium hh-muted">
			<?php if ( $cat ) : ?><span class="hh-eyebrow !text-[10.5px]"><?php echo esc_html( $cat ); ?></span><?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $p ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y', $p ) ); ?></time>
		</span>
		<span class="font-serif leading-snug hh-ink <?php echo $big ? 'text-[clamp(1.6rem,2.6vw,2.4rem)]' : 'text-[20px]'; ?>"><?php echo esc_html( get_the_title( $p ) ); ?></span>
		<?php if ( $ex ) : ?><span class="hh-muted <?php echo $big ? 'text-[16px] leading-relaxed' : 'line-clamp-3 text-[14.5px] leading-relaxed'; ?>"><?php echo esc_html( $ex ); ?></span><?php endif; ?>
		<span class="mt-auto inline-flex items-center gap-1 pt-2 text-[14px] font-semibold text-[#0F52BA]">Read Post <?php echo hh_lucide( 'arrow-up-right', 'h-4 w-4 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5' ); ?></span>
	</div>
</a>
