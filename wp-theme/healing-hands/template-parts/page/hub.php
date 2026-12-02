<?php
/** Hub (/services/, /therapies/, /symptoms/, /bangalore/): the draft's HubPage (pages/templates-read.tsx): title + intro + actions, a numbered bento of the section's pages, then the rest of the content. */
$c        = hh_split_content();
$key      = explode( '/', trim( hh_path(), '/' ) )[0];
$eyebrow  = [ 'services' => 'What we treat', 'therapies' => 'How we treat', 'symptoms' => 'Where it hurts', 'bangalore' => 'Our locations' ][ $key ] ?? 'Pages';
$children = get_pages( [ 'parent' => get_the_ID(), 'sort_column' => 'menu_order,post_title' ] );
$n        = count( $children );
// Services, Therapies, Symptoms: a grouped list instead of cards (owner's choice, option A, 2 Dec 2026; data: HH_HUBS in inc/data.php)
$groups = HH_HUBS[ $key ] ?? [];
if ( $groups ) {
	$by     = [];
	foreach ( $children as $ch ) $by[ $ch->post_name ] = $ch;
	$listed = [];
	foreach ( $groups as $g ) $listed = array_merge( $listed, array_keys( $g[3] ) );
	$rest   = array_diff( array_keys( $by ), $listed ); // a page not in HH_HUBS still shows, under "More"
	if ( $rest ) $groups[] = [ 'more', 'More', '', array_fill_keys( $rest, null ) ];
}
?>
<main id="main">
	<header class="hh-wrap grid gap-10 pt-14 pb-14 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-8">
			<?php echo hh_crumbs(); ?>
			<p class="hh-eyebrow mb-5"><?php echo esc_html( $eyebrow . ' · ' . $n ); ?></p>
			<h1 class="hh-title <?php echo $groups ? 'text-[clamp(2.6rem,5.5vw,4.5rem)]' : 'text-[clamp(3rem,7vw,6.4rem)]'; ?>"><?php echo esc_html( hh_h1() ); ?></h1>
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
	<?php elseif ( $groups ) : ?>
		<section class="hh-wrap pb-20" aria-label="<?php echo esc_attr( hh_h1() ); ?>">
			<nav aria-label="Jump to a group" class="flex flex-wrap gap-2 border-b hh-rule pb-8">
				<?php foreach ( $groups as $g ) : ?><a href="#<?php echo esc_attr( $g[0] ); ?>" class="hh-chip"><?php echo esc_html( $g[1] ); ?></a><?php endforeach; ?>
			</nav>
			<?php foreach ( $groups as $gi => [ $gid, $gtitle, $gline, $items ] ) : ?>
				<div id="<?php echo esc_attr( $gid ); ?>" class="grid scroll-mt-28 gap-x-12 gap-y-3 py-9 lg:grid-cols-3 <?php echo $gi ? 'border-t hh-rule' : ''; ?>">
					<div class="lg:pt-3">
						<h2 class="flex items-baseline gap-2.5 font-serif text-[23px] leading-snug hh-ink"><span class="h-2 w-2 shrink-0 -translate-y-1 rounded-full bg-[#F07F2C]" aria-hidden="true"></span><?php echo esc_html( $gtitle ); ?></h2>
						<?php if ( $gline ) : ?><p class="mt-1.5 pl-[18px] text-[15px] leading-relaxed hh-muted"><?php echo esc_html( $gline ); ?></p><?php endif; ?>
					</div>
					<ul class="lg:col-span-2">
						<?php foreach ( $items as $slug => $it ) : if ( empty( $by[ $slug ] ) ) continue; $pg = $by[ $slug ];
							$name = $it[0] ?? hh_h1( $pg );
							$line = $it[1] ?? get_post_meta( $pg->ID, '_yoast_wpseo_metadesc', true ); ?>
							<li class="border-b hh-rule last:border-b-0">
								<a href="<?php echo esc_url( get_permalink( $pg ) ); ?>" class="group -mx-3 grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-5 rounded-xl px-3 py-4 transition-colors duration-200 hover:bg-[#0F52BA]/8">
									<span class="text-[18px] font-semibold leading-snug hh-ink"><?php echo esc_html( $name ); ?></span>
									<?php echo hh_lucide( 'arrow-right', 'row-span-2 h-5 w-5 text-[#0F52BA] transition-transform duration-200 group-hover:translate-x-1' ); ?>
									<?php if ( $line ) : ?><span class="mt-0.5 text-[15.5px] leading-relaxed hh-muted"><?php echo esc_html( $line ); ?></span><?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			<div class="mt-6 flex flex-wrap items-center justify-between gap-x-8 gap-y-4 rounded-[1.75rem] bg-[#E3ECFA] px-6 py-6 sm:px-8 dark:bg-white/[0.06]">
				<p class="text-[16.5px] hh-ink"><span class="font-serif text-[21px]">Not sure which one fits?</span><br><span class="hh-muted">Book an assessment. Your physiotherapist will choose with you.</span></p>
				<div class="flex flex-wrap gap-3">
					<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="hh-btn hh-btn-primary">Book an appointment</a>
					<a href="<?php echo esc_url( hh_wa_url() ); ?>" class="hh-btn hh-btn-ghost" target="_blank" rel="noopener">WhatsApp us</a>
				</div>
			</div>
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
