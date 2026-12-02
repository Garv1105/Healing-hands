<?php
/**
 * Site header: markup copied from the draft's Navbar.tsx (visual match step 3). Differences, on purpose:
 * the original logo replaces the "Healing Hands" wordmark (CLAUDE.md), a light/dark switch (light by default),
 * Book Appointment goes to the booking page. Menus, scroll state and the drawer are driven by assets/js/main.js.
 */
$path = hh_current_path();
$nav  = hh_nav();
$blog = str_starts_with( $path, '/blog/' );
$link_cls = function ( $active ) {
	return 'relative inline-flex items-center gap-1 py-1 whitespace-nowrap transition-colors duration-200 ' . ( $active ? 'text-[#0F2A5C] font-semibold' : 'text-[#55627A] hover:text-[#0F2A5C]' ) . ' group';
};
$underline = function ( $active ) {
	return '<span aria-hidden="true" class="absolute inset-x-0 -bottom-0.5 h-[1.5px] bg-[#0F52BA] origin-left transition-transform duration-200 ease-[cubic-bezier(0.16,1,0.3,1)] ' . ( $active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' ) . '"></span>';
};
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js')</script>
<script>try{if(localStorage.getItem('hh-theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'text-[#0E1A2B] antialiased selection:bg-[#E3ECFA] selection:text-[#0F2A5C]' ); ?>>
<?php wp_body_open(); ?>
<div class="min-h-screen flex flex-col text-[#0E1A2B]">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:rounded-full focus:bg-[#0F52BA] focus:px-5 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-[#FBF9F5]">Skip to main content</a>

<header class="sticky top-0 z-50 w-full pointer-events-none" data-nav>
	<div class="w-full h-[2px] bg-transparent overflow-hidden">
		<div id="scroll-progress-bar" class="h-full bg-gradient-to-r from-[#0F52BA] via-[#4F79B8] to-[#2F6BD1] origin-left" style="transform:scaleX(0)"></div>
	</div>

	<div data-nav-bar class="relative mx-auto transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] pointer-events-auto max-w-[1320px] px-5 sm:px-8 lg:px-12 pt-3 sm:pt-4">
		<div data-nav-surface class="nav-surface flex items-center justify-between gap-3 sm:gap-6 lg:gap-4 xl:gap-6 transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] bg-[#FBF9F5]/80 backdrop-blur-md border border-white/70 shadow-[inset_0_1px_0_rgba(255,255,255,0.9)] rounded-full px-2 py-2.5">
			<?php // Logo (owner's request, 2 Dec 2026): the original hands mark (cut from the 1200px original, uploads/2021/01/logo-straight-min.png)
			// with the logo's own words set as real text in its two blues, so the name and tagline stay readable at header size. ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( HH_LOGO_ALT ); ?>, home" class="hh-logo flex shrink-0 items-center gap-1.5 pl-1.5 sm:gap-2 hover:opacity-85 transition-opacity">
				<img class="hh-logo-mark h-8 w-auto min-[380px]:h-9 sm:h-11 lg:h-10 xl:h-11" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-mark.webp' ); ?>" alt="" width="149" height="144" fetchpriority="high">
				<span class="inline-flex flex-col" aria-hidden="true">
					<span class="whitespace-nowrap text-[14px] font-bold uppercase leading-none tracking-[0.01em] text-[#0077B6] min-[380px]:text-[15px] sm:text-[17px] lg:text-[16px] xl:text-[18px] dark:text-[#6CC3F5]">Healing Hands</span>
					<span class="mt-[3px] w-0 min-w-full text-[9.5px] font-semibold min-[380px]:text-[10px] sm:text-[11px] leading-[1.15] text-[#1E2FA6] dark:text-[#B4C2F5]">Advanced Physiotherapy Clinic</span>
				</span>
			</a>

			<nav aria-label="Primary navigation" class="hidden lg:flex items-center gap-3 xl:gap-5 2xl:gap-7 text-[14px] font-medium">
				<?php foreach ( $nav['groups'] as $g ) : $active = hh_group_active( $g, $path ); $id = sanitize_title( $g['label'] ); ?>
					<button id="menu-btn-<?php echo $id; ?>" type="button" aria-expanded="false" aria-controls="menu-panel-<?php echo $id; ?>" data-menu="<?php echo $id; ?>"<?php echo $active ? ' aria-current="true"' : ''; ?> class="<?php echo $link_cls( $active ); ?> cursor-pointer">
						<?php echo esc_html( $g['label'] ); ?>
						<?php echo hh_lucide( 'chevron-down', 'h-3.5 w-3.5 transition-transform duration-200 [[aria-expanded=true]>&]:rotate-180' ); ?>
						<?php echo $underline( $active ); ?>
					</button>
				<?php endforeach; ?>
				<?php $biq = '/bodyiq/' === $path; ?>
				<a href="<?php echo esc_url( home_url( '/bodyiq/' ) ); ?>"<?php echo $biq ? ' aria-current="page"' : ''; ?> data-menu-off class="<?php echo $link_cls( $biq ); ?> gap-1.5">
					BodyIQ<?php if ( ! HH_BODYIQ_LIVE ) : ?><span class="hidden xl:inline"><span class="hh-soon-tag">Soon</span></span><?php endif; ?>
					<?php echo $underline( $biq ); ?>
				</a>
				<a href="<?php echo esc_url( $nav['blog']['href'] ); ?>"<?php echo $blog ? ' aria-current="page"' : ''; ?> data-menu-off class="<?php echo $link_cls( $blog ); ?>">
					<?php echo esc_html( $nav['blog']['label'] ); ?>
					<?php echo $underline( $blog ); ?>
				</a>
			</nav>

			<div class="flex items-center gap-2 sm:gap-3 shrink-0">
				<button type="button" data-theme-btn aria-pressed="false" aria-label="Switch to dark theme" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-[#0F2A5C] hover:bg-[#0F52BA]/10 transition-colors cursor-pointer">
					<span class="hh-moon"><?php echo hh_lucide( 'moon', 'w-[18px] h-[18px]', 1.7 ); ?></span>
					<span class="hh-sun"><?php echo hh_lucide( 'sun', 'w-[18px] h-[18px]', 1.7 ); ?></span>
				</button>
				<a href="<?php echo esc_url( hh_wa_url( 'Hi, I’d like to book a physiotherapy appointment.' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp" class="hh-wa inline-flex items-center justify-center gap-2 h-10 min-w-10 rounded-full px-2.5 2xl:px-4 text-[13px] font-semibold whitespace-nowrap transition-colors"><?php echo hh_wa_icon( 'h-[19px] w-[19px]' ); ?><span class="hidden 2xl:inline">WhatsApp</span></a>
				<a <?php echo hh_booking_attrs(); ?> class="hidden sm:inline-flex items-center justify-center rounded-full bg-[#0F52BA] text-[#FBF9F5] px-4 xl:px-5 py-2.5 text-[13px] font-semibold tracking-[0.01em] whitespace-nowrap shrink-0 hover:bg-[#0C4499] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer shadow-[0_6px_18px_-6px_rgba(15,42,92,0.35)]">
					<span class="xl:hidden">Book</span><span class="hidden xl:inline">Book Appointment</span>
				</a>
				<button type="button" data-drawer-btn aria-expanded="false" aria-controls="mobile-navigation-drawer" aria-label="Open navigation menu" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-[#E5E1D8] bg-[#FBF9F5]/90 text-[#0F2A5C] hover:bg-[#E3ECFA] transition-colors cursor-pointer">
					<?php echo hh_lucide( 'menu', 'w-5 h-5 [[aria-expanded=true]>&]:hidden' ); ?>
					<?php echo hh_lucide( 'x', 'w-5 h-5 hidden [[aria-expanded=true]>&]:block' ); ?>
				</button>
			</div>
		</div>

		<?php // desktop mega panels: all in the HTML (crawlable site-wide links), only the open one visible ?>
		<?php foreach ( $nav['groups'] as $g ) : $id = sanitize_title( $g['label'] ); $extra = $g['extra'] ?: [ [ 'href' => $g['href'], 'label' => 'All ' . strtolower( $g['label'] ) ] ]; ?>
			<div id="menu-panel-<?php echo $id; ?>" role="region" aria-label="<?php echo esc_attr( $g['label'] ); ?> menu" data-panel="<?php echo $id; ?>" class="hh-menu absolute inset-x-3 sm:inset-x-5 top-full mt-2 hidden overflow-hidden rounded-[1.75rem] lg:block transition-[opacity,translate,visibility] duration-200 ease-[cubic-bezier(0.16,1,0.3,1)] invisible opacity-0 -translate-y-1.5 pointer-events-none [&.is-open]:visible [&.is-open]:opacity-100 [&.is-open]:translate-y-0 [&.is-open]:pointer-events-auto">
				<?php if ( 'services' === $id ) : get_template_part( 'template-parts/blocks/menu-services', null, [ 'g' => $g, 'extra' => $extra, 'path' => $path ] ); else : ?>
				<div class="grid grid-cols-12 gap-8 p-7">
					<div class="col-span-4 flex flex-col">
						<p class="font-serif text-[30px] leading-tight hh-ink"><?php echo esc_html( $g['label'] ); ?></p>
						<p class="mt-2 text-[14.5px] hh-muted"><?php echo esc_html( $g['blurb'] ); ?></p>
						<ul class="mt-auto space-y-2 pt-6">
							<?php foreach ( $extra as $x ) : ?>
								<li>
									<a href="<?php echo esc_url( $x['href'] ); ?>" class="group/x inline-flex items-center gap-1.5 text-[14.5px] font-semibold text-[#0F52BA]">
										<?php echo esc_html( $x['label'] ); ?> <?php echo hh_lucide( 'arrow-up-right', 'h-4 w-4 transition-transform group-hover/x:-translate-y-0.5 group-hover/x:translate-x-0.5' ); ?>
									</a>
									<?php if ( ! empty( $x['note'] ) ) : ?><span class="block text-[13px] hh-muted"><?php echo esc_html( $x['note'] ); ?></span><?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<ul class="col-span-8 grid content-start gap-1 grid-cols-2">
						<?php foreach ( $g['links'] as $l ) : $here = $path === $l['href']; ?>
							<li>
								<a href="<?php echo esc_url( $l['href'] ); ?>"<?php echo $here ? ' aria-current="page"' : ''; ?> class="flex min-h-11 flex-col justify-center rounded-2xl px-4 py-2.5 transition-colors <?php echo $here ? 'bg-[#0F52BA] text-white' : 'hover:bg-[#0F52BA]/8'; ?>">
									<span class="text-[15px] font-semibold <?php echo $here ? '' : 'hh-ink'; ?>"><?php echo esc_html( $l['label'] ); ?></span>
									<?php if ( ! empty( $l['note'] ) ) : ?><span class="text-[13px] <?php echo $here ? 'text-white/80' : 'hh-muted'; ?>"><?php echo esc_html( $l['note'] ); ?></span><?php endif; ?>
								</a>
								<?php if ( ! empty( $l['children'] ) ) : ?>
									<ul class="mb-2 ml-4 border-l hh-rule pl-2">
										<?php foreach ( $l['children'] as $ch ) : ?>
											<li><a href="<?php echo esc_url( $ch['href'] ); ?>"<?php echo $path === $ch['href'] ? ' aria-current="page"' : ''; ?> class="flex min-h-8 items-center rounded-lg px-2 text-[13.5px] hh-muted hover:bg-[#0F52BA]/8 hover:text-[#0F52BA]"><?php echo esc_html( $ch['label'] ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<?php // phone / tablet drawer ?>
		<div id="mobile-navigation-drawer" hidden class="hh-menu lg:hidden mt-2 max-h-[calc(100svh-6rem)] overflow-y-auto rounded-2xl p-3 pointer-events-auto">
			<nav aria-label="Mobile navigation" class="flex flex-col gap-1">
				<?php foreach ( $nav['groups'] as $g ) : $active = hh_group_active( $g, $path ); ?>
					<details<?php echo $active ? ' open' : ''; ?> class="group/d rounded-xl [&_summary::-webkit-details-marker]:hidden">
						<summary class="flex min-h-12 cursor-pointer list-none items-center justify-between rounded-xl px-4 text-[15px] font-semibold hh-ink <?php echo $active ? 'bg-[#0F52BA]/8' : ''; ?>">
							<?php echo esc_html( $g['label'] ); ?>
							<?php echo hh_lucide( 'chevron-down', 'h-4 w-4 transition-transform group-open/d:rotate-180' ); ?>
						</summary>
						<ul class="grid gap-0.5 px-2 pb-2 pt-1 sm:grid-cols-2">
							<?php foreach ( array_merge( $g['links'], $g['extra'] ) as $l ) : $here = $path === $l['href']; ?>
								<li>
									<a href="<?php echo esc_url( $l['href'] ); ?>"<?php echo $here ? ' aria-current="page"' : ''; ?> class="flex min-h-11 items-center rounded-lg px-3 text-[14.5px] <?php echo $here ? 'bg-[#0F52BA] text-white' : ( empty( $l['children'] ) ? 'hh-muted' : 'font-semibold hh-ink' ) . ' hover:bg-[#0F52BA]/8'; ?>"><?php echo esc_html( $l['label'] ); ?></a>
									<?php foreach ( $l['children'] ?? [] as $ch ) : ?>
										<a href="<?php echo esc_url( $ch['href'] ); ?>" class="ml-3 flex min-h-11 items-center border-l hh-rule px-3 text-[14px] hh-muted hover:bg-[#0F52BA]/8"><?php echo esc_html( $ch['label'] ); ?></a>
									<?php endforeach; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</details>
				<?php endforeach; ?>
				<a href="<?php echo esc_url( home_url( '/bodyiq/' ) ); ?>" class="flex min-h-12 items-center gap-2 rounded-xl px-4 text-[15px] font-semibold hh-ink">BodyIQ<?php if ( ! HH_BODYIQ_LIVE ) : ?><span class="hh-soon-tag">Soon</span><?php endif; ?> <span class="text-[13px] font-normal hh-muted">Movement check-up</span></a>
				<a href="<?php echo esc_url( $nav['blog']['href'] ); ?>"<?php echo $blog ? ' aria-current="page"' : ''; ?> class="flex min-h-12 items-center rounded-xl px-4 text-[15px] font-semibold hh-ink"><?php echo esc_html( $nav['blog']['label'] ); ?></a>
				<div class="mt-1 grid grid-cols-2 gap-2 border-t hh-rule pt-3">
					<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border hh-rule text-[14px] font-semibold hh-ink"><?php echo hh_lucide( 'phone', 'h-4 w-4' ); ?> Call</a>
					<a <?php echo hh_booking_attrs(); ?> class="inline-flex items-center justify-center rounded-full bg-[#0F52BA] text-[#FBF9F5] min-h-12 px-5 text-[14px] font-semibold whitespace-nowrap hover:bg-[#0C4499] transition-colors">Book Appointment</a>
				</div>
			</nav>
		</div>
	</div>
</header>
