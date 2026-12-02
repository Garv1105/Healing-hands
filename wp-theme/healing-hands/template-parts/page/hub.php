<?php
/** Hub (/services/, /therapies/, /symptoms/, /bangalore/): the draft's HubPage (pages/templates-read.tsx): title + intro + actions, a numbered bento of the section's pages, then the rest of the content. */
$c        = hh_split_content();
$key      = explode( '/', trim( hh_path(), '/' ) )[0];
$eyebrow  = [ 'services' => 'What we treat', 'therapies' => 'How we treat', 'symptoms' => 'Where it hurts', 'bangalore' => 'Our locations' ][ $key ] ?? 'Pages';
$children = get_pages( [ 'parent' => get_the_ID(), 'sort_column' => 'menu_order,post_title' ] );
$n        = count( $children );
?>
<main id="main">
	<header class="hh-wrap grid gap-10 pt-14 pb-14 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-8">
			<?php echo hh_crumbs(); ?>
			<p class="hh-eyebrow mb-5"><?php echo esc_html( $eyebrow . ' · ' . $n ); ?></p>
			<h1 class="hh-title text-[clamp(3rem,7vw,6.4rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mt-5"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
		</div>
		<div class="hh-enter flex items-end lg:col-span-4 lg:justify-end" style="animation-delay:.1s">
			<?php if ( 'symptoms' === $key ) : ?>
				<a href="<?php echo esc_url( home_url( '/#symptoms' ) ); ?>" class="hh-btn hh-btn-primary">Open the 3D symptom map <?php echo hh_lucide( 'arrow-up-right', 'h-4 w-4' ); ?></a>
			<?php else : ?>
				<?php get_template_part( 'template-parts/blocks/actions', null, [ 'class' => '' ] ); ?>
			<?php endif; ?>
		</div>
	</header>
	<?php if ( 'bangalore' === $key ) : $clinics = hh_home_data()['clinics']; // All Clinics: one full card per branch, stacked ?>
		<section class="hh-wrap space-y-8 pb-24" aria-label="Our clinics">
			<?php foreach ( $clinics as $i => $cl ) : ?>
				<div class="hh-reveal">
					<?php get_template_part( 'template-parts/blocks/clinic-card', null, [ 'c' => $cl, 'i' => $i, 'n' => count( $clinics ), 'book' => home_url( HH_BOOK_URL ) ] ); ?>
				</div>
			<?php endforeach; ?>
		</section>
	<?php elseif ( $children ) : ?>
		<section class="hh-wrap pb-24">
			<?php
			// Services (11 pages): a bento that fills 4 columns with no gaps: 1 large (2×2), 2 wide (2×1, picture beside
			// the text) and 8 standard cards. Same pattern on 2 columns. Other hubs keep the simple grid.
			$bento = 'services' === $key && 11 === $n;
			$wide  = $bento ? [ 5, 10 ] : [];
			?>
			<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 <?php echo $bento ? 'lg:auto-rows-[minmax(250px,auto)]' : 'auto-rows-[minmax(0,1fr)]'; ?>">
				<?php foreach ( $children as $i => $ch ) : $big = 0 === $i && $n > 4; $wd = in_array( $i, $wide, true ); $img = hh_card_img( $ch ); $desc = get_post_meta( $ch->ID, '_yoast_wpseo_metadesc', true ); ?>
					<li class="hh-reveal <?php echo $big ? 'sm:col-span-2 lg:row-span-2' : ( $wd ? 'sm:col-span-2' : '' ); ?>" style="transition-delay:<?php echo ( $i % 4 ) * 50; ?>ms">
						<a href="<?php echo esc_url( get_permalink( $ch ) ); ?>" class="hh-card hh-card-link group relative flex h-full min-h-[260px] flex-col overflow-hidden <?php echo $wd ? 'md:flex-row' : ''; ?>">
							<?php if ( $img ) : ?><div class="overflow-hidden bg-[#DDE5F2] <?php echo $big ? 'flex-1 min-h-[240px]' : ( $wd ? 'aspect-[16/10] md:aspect-auto md:w-[46%] md:shrink-0' : 'aspect-[16/10]' ); ?>"><img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.04]"></div><?php endif; ?>
							<div class="flex flex-col gap-2 p-6 <?php echo $wd ? 'md:justify-center md:p-8' : ''; ?>">
								<span class="font-mono text-[12px] font-bold text-[#0F52BA]"><?php printf( '%02d', $i + 1 ); ?></span>
								<span class="font-serif leading-snug hh-ink <?php echo $big ? 'text-[30px]' : ( $wd ? 'text-[26px]' : 'text-[21px]' ); ?>"><?php echo esc_html( hh_h1( $ch ) ); ?></span>
								<?php if ( $desc ) : ?><span class="hh-muted text-[14.5px] leading-relaxed <?php echo $big ? '' : 'line-clamp-3'; ?>"><?php echo esc_html( $desc ); ?></span><?php endif; ?>
								<span class="mt-2 inline-flex items-center gap-1 text-[14px] font-semibold text-[#0F52BA]">Know More <?php echo hh_lucide( 'arrow-up-right', 'h-4 w-4 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5' ); ?></span>
							</div>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
	<?php if ( trim( wp_strip_all_tags( $c['body'] ) ) ) : ?>
		<section class="hh-wrap pb-24"><article class="hh-article mx-auto max-w-[900px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php endif; ?>
</main>
