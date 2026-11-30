<?php
/**
 * Branch (/bangalore/best-…/ and /contact-us/<branch>/): the draft's BranchPage (pages/templates-clinic.tsx): the
 * clinic's facts card (address, directions, phone; hours hidden until confirmed), a photo mosaic, the map on click,
 * the article (its photos moved to the mosaic), the branch's own reviews, then "Inside the clinic" for extra photos.
 */
$c    = hh_split_content();
$path = hh_path();
$id   = str_contains( $path, 'jayanagar' ) ? 'jayanagar' : ( str_contains( $path, 'btm' ) ? 'btm-layout' : 'jp-nagar' );
$cl   = array_values( array_filter( hh_home_data()['clinics'], fn( $x ) => $x['id'] === $id ) )[0];
$b    = hh_branches()[ [ 'jp-nagar' => 'jpnagar', 'jayanagar' => 'jayanagar', 'btm-layout' => 'btm' ][ $id ] ];
$is_contact = str_starts_with( $path, '/contact-us/' );
defined( 'HH_CLINIC_DETAILS' ) || define( 'HH_CLINIC_DETAILS', false );

// the article's photos go to the mosaic (as in the draft); the rest of the article stays
$pics = $c['hero'] ? [ $c['hero'] ] : [];
$body = preg_replace_callback( '#<figure[^>]*>\s*<img[^>]+src="([^"]+)"[^>]*alt="([^"]*)"[^>]*>.*?</figure>#s', function ( $m ) use ( &$pics ) {
	$pics[] = [ 'src' => $m[1], 'alt' => html_entity_decode( $m[2] ) ];
	return '';
}, $c['body'] );
$hero = $pics[0] ?? [ 'src' => home_url( $b['img'] ), 'alt' => $cl['name'] ];
$maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Healing Hands Advanced Physiotherapy Clinic ' . $cl['address'] );
?>
<main id="main">
	<section class="hh-wrap grid gap-12 pt-14 pb-16 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-6">
			<?php echo hh_crumbs( $is_contact ? [ 'Contact Us', '/contact-us/' ] : [ 'Our Locations', '/bangalore/' ] ); ?>
			<p class="hh-eyebrow mb-5"><?php echo esc_html( $cl['neighbourhood'] ); ?></p>
			<h1 class="hh-title text-[clamp(2.5rem,5vw,4.6rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mt-5"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
			<div class="hh-card mt-9 p-7">
				<ul class="space-y-4 text-[15px]">
					<li class="flex gap-3"><?php echo hh_lucide( 'map-pin', 'mt-0.5 h-5 w-5 shrink-0 text-[#0F52BA]' ); ?><address class="not-italic hh-ink"><?php echo esc_html( $cl['address'] ); ?><a href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer" class="mt-1.5 flex w-fit items-center gap-1 text-[14px] font-semibold text-[#0F52BA]">Get directions <?php echo hh_lucide( 'arrow-up-right', 'h-3.5 w-3.5' ); ?></a></address></li>
					<?php if ( HH_CLINIC_DETAILS ) : ?><li class="flex gap-3"><?php echo hh_lucide( 'clock', 'mt-0.5 h-5 w-5 shrink-0 text-[#0F52BA]' ); ?><span class="hh-ink"><?php echo esc_html( $cl['hours'] ); ?></span></li><?php endif; ?>
					<li class="flex gap-3"><?php echo hh_lucide( 'phone', 'mt-0.5 h-5 w-5 shrink-0 text-[#0F52BA]' ); ?><span><a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hh-ink font-semibold hover:underline underline-offset-4"><?php echo esc_html( $cl['phone'] ); ?></a><span class="hh-muted"> · </span><a href="tel:+91<?php echo esc_attr( HH_PHONE_ALT ); ?>" class="hh-muted hover:underline underline-offset-4"><?php echo esc_html( HH_PHONE_ALT_DISPLAY ); ?></a></span></li>
				</ul>
				<div class="mt-7 flex flex-wrap gap-3 border-t hh-rule pt-6">
					<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="group hh-btn hh-btn-primary">Book at <?php echo esc_html( $cl['shortName'] ); ?> <?php echo hh_lucide( 'arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-1' ); ?></a>
					<a href="https://wa.me/<?php echo esc_attr( HH_WHATSAPP ); ?>" target="_blank" rel="noopener noreferrer" class="hh-btn hh-btn-ghost"><?php echo hh_lucide( 'message-circle', 'h-4 w-4' ); ?> WhatsApp</a>
				</div>
			</div>
		</div>
		<div class="hh-enter grid grid-cols-2 grid-rows-[1fr_auto] gap-3 lg:col-span-6" style="animation-delay:.12s">
			<img src="<?php echo esc_url( $hero['src'] ); ?>" alt="<?php echo esc_attr( $hero['alt'] ?: $cl['name'] ); ?>" fetchpriority="high" decoding="async" class="col-span-2 aspect-[4/3] w-full rounded-[2rem] object-cover shadow-[0_40px_80px_-40px_rgba(11,27,58,0.55)]">
			<?php foreach ( array_slice( $pics, 1, 2 ) as $p ) : ?>
				<img src="<?php echo esc_url( $p['src'] ); ?>" alt="<?php echo esc_attr( $p['alt'] ); ?>" loading="lazy" decoding="async" class="aspect-[4/3] w-full rounded-[1.5rem] object-cover">
			<?php endforeach; ?>
		</div>
	</section>

	<section class="hh-wrap pb-20">
		<div class="relative aspect-[16/9] overflow-hidden rounded-[2rem] border hh-rule bg-[#E3ECFA] lg:aspect-[21/9]">
			<button type="button" data-map="<?php echo esc_attr( 'https://maps.google.com/maps?q=' . rawurlencode( 'Healing Hands Advanced Physiotherapy Clinic, ' . $cl['address'] ) . '&z=16&output=embed' ); ?>" class="group grid h-full w-full place-items-center cursor-pointer">
				<span aria-hidden="true" class="absolute inset-0 opacity-50 [background-image:linear-gradient(rgba(15,82,186,.12)_1px,transparent_1px),linear-gradient(90deg,rgba(15,82,186,.12)_1px,transparent_1px)] [background-size:44px_44px]"></span>
				<span class="hh-btn hh-btn-primary relative"><?php echo hh_lucide( 'map', 'h-4 w-4' ); ?> Show map</span>
			</button>
		</div>
	</section>

	<?php if ( trim( wp_strip_all_tags( $body ) ) ) : ?>
		<section class="hh-wrap pb-20"><article class="hh-article mx-auto max-w-[900px]"><?php echo $body; // filtered content ?></article></section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/blocks/related', null, [ 'posts' => false ] ); ?>
	<?php if ( count( $pics ) > 3 ) : ?>
		<section class="hh-wrap pb-24">
			<?php echo hh_section_head( $cl['shortName'] . ' branch', 'Inside the clinic' ); ?>
			<ul class="columns-1 gap-4 sm:columns-2 lg:columns-3">
				<?php foreach ( array_slice( $pics, 3 ) as $p ) : ?><li class="mb-4 break-inside-avoid"><img src="<?php echo esc_url( $p['src'] ); ?>" alt="<?php echo esc_attr( $p['alt'] ); ?>" loading="lazy" decoding="async" class="w-full rounded-[1.5rem]"></li><?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</main>
