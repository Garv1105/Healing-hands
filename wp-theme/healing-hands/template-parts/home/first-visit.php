<?php
/**
 * "Your first visit": markup copied from the draft's ProcessRipple.tsx (visual match step 4).
 * The stage is pinned (CSS sticky inside a 300vh section) and assets/js/main.js scrubs it: photos cross-fade,
 * the acts change and their words light up. The draft's WebGL "liquid" melt is added on desktop in step 5.
 * Without JS or with reduced motion the acts are shown one under another, each on its photo.
 */
$acts = [
	[ 'Listen', 'We start with what you’ve had to stop doing.' ],
	[ 'Assess', 'Then we find what’s really causing it.' ],
	[ 'Plan', 'You leave with a clear plan and your first steps.' ],
];
$img = get_template_directory_uri() . '/assets/img/process/';
?>
<section id="recovery" aria-label="Your first visit" data-ripple data-wave-off class="relative">
	<div data-ripple-stage class="relative h-screen w-full overflow-hidden">
		<div data-visual aria-hidden="true" class="absolute inset-0 z-0 bg-[#0B1220] [mask-image:linear-gradient(to_bottom,transparent,#000_14%,#000_88%,transparent)] [-webkit-mask-image:linear-gradient(to_bottom,transparent,#000_14%,#000_88%,transparent)]">
			<?php foreach ( $acts as $i => $a ) : ?>
				<?php $f = $img . 'step' . ( $i + 1 ); // Unsplash License photos (free, no attribution), chosen 2 Dec 2026; see REDESIGN-DIARY.md ?>
				<picture><source media="(orientation: portrait)" srcset="<?php echo esc_url( $f . '-tall.webp' ); ?>" width="960" height="1600"><?php // phones: a tall crop around the subject (sharper and lighter than the wide photo stretched to full height) ?>
				<img data-ripple-img src="<?php echo esc_url( $f . '.webp' ); ?>" width="1920" height="1280" alt="" loading="lazy" decoding="async" style="object-position:<?php echo [ '58% 40%', '62% 50%', '45% 50%' ][ $i ]; ?>" class="absolute inset-0 h-full w-full object-cover scale-[1.04] transition-opacity duration-700 <?php echo $i ? 'opacity-0' : ''; ?></picture>">
			<?php endforeach; ?>
			<div class="absolute inset-0 bg-[radial-gradient(ellipse_70%_60%_at_50%_50%,rgba(7,11,20,0.5),rgba(7,11,20,0.28))]"></div>
		</div>

		<div class="absolute inset-0 z-10 flex flex-col pt-[5.5rem] pb-6">
			<header class="flex flex-col items-center gap-2.5 px-6 text-center pointer-events-none">
				<h2 class="font-serif text-2xl md:text-3xl tracking-tight text-[#FBF9F5] [text-shadow:0_2px_20px_rgba(0,0,0,0.35)]">Your first visit</h2>
				<div class="relative pb-2.5">
					<ol class="flex items-center gap-6 md:gap-10 font-sans text-[11px] md:text-xs tracking-[0.25em] uppercase" aria-label="Steps">
						<?php foreach ( $acts as $i => $a ) : ?>
							<li data-step class="hh-step text-[#FBF9F5]/45 transition-colors duration-500 <?php echo $i ? '' : 'is-active'; ?>"><?php echo esc_html( $a[0] ); ?></li>
						<?php endforeach; ?>
					</ol>
					<span aria-hidden="true" class="absolute bottom-0 inset-x-0 h-px bg-[#FBF9F5]/20"></span>
					<span data-step-fill aria-hidden="true" class="absolute bottom-0 inset-x-0 h-px origin-left scale-x-0 bg-[#7FB2FF]"></span>
				</div>
			</header>

			<div class="relative flex-1 mt-2">
				<?php foreach ( $acts as $i => $a ) : ?>
					<div data-act class="absolute inset-0 grid place-items-center px-6 sm:px-10 transition-[opacity,translate] duration-500 <?php echo $i ? 'opacity-0 translate-y-9' : ''; ?>">
						<div class="max-w-4xl text-center">
							<p data-split class="font-serif text-5xl md:text-7xl lg:text-8xl leading-[1.05] tracking-tight text-[#FBF9F5] [text-wrap:balance] [text-shadow:0_2px_30px_rgba(0,0,0,0.35)]"><?php echo esc_html( $a[1] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
