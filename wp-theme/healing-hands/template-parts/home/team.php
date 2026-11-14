<?php
/**
 * Our Team: "cinematic scroll" track (layout after design/Reference Images/Our team.png).
 *
 * Desktop + motion allowed: assets/js/team.js adds .hh-cine, pins this section and scrubs the track
 * sideways with the vertical scroll; the card nearest the centre gets .is-active (full size, colour, mint glow),
 * every other card sits muted (scale-90 opacity-30 grayscale). See .hh-cine rules in src/main.css.
 * Phones / reduced motion / no JS: no pin; a native swipe list with every card in full colour.
 * Names, roles, photos and alt texts come verbatim from hh_doctors() (inc/data.php).
 */
$hh_doctors = hh_doctors();
?>
<section id="specialists" data-team-cine class="scroll-mt-24 relative bg-[#0d1512] overflow-hidden md:min-h-screen md:flex md:flex-col md:justify-center py-20 lg:py-24">
	<div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_60%_55%_at_50%_55%,rgba(0,208,132,0.10),transparent_70%)]"></div>

	<div class="hh-reveal relative max-w-7xl mx-auto px-6 lg:px-12 w-full mb-10 lg:mb-12 text-center">
		<h2 class="text-[#FBF9F5] font-serif tracking-tight text-4xl md:text-6xl">Our Team</h2>
	</div>

	<div class="relative" data-team-viewport>
		<ul data-team-track
			class="hh-team-track flex items-center gap-6 overflow-x-auto snap-x snap-mandatory px-6 pb-6 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:gap-8"
			aria-label="Our physiotherapists">
			<?php foreach ( $hh_doctors as $i => [ $name, $role, $img, $alt ] ) : ?>
				<li data-doc class="hh-doc snap-center shrink-0 w-[78vw] max-w-[300px] md:w-[300px] lg:w-[320px] rounded-3xl overflow-hidden bg-[#13201a] border border-[#FBF9F5]/10 relative">
					<div class="aspect-[4/5] overflow-hidden bg-[#1b2a22]">
						<?php echo hh_img( $img, $alt ? $alt : $name, 'medium_large', 'w-full h-full object-cover object-top', [ 'sizes' => '(min-width: 1024px) 320px, 300px', 'loading' => 'lazy' ] ); ?>
					</div>
					<div class="absolute inset-x-0 bottom-0 pt-24 px-5 pb-5 text-center bg-gradient-to-t from-[#0d1512] via-[#0d1512]/85 to-transparent">
						<h3 class="text-[#FBF9F5] font-serif tracking-tight text-[22px] leading-tight"><?php echo esc_html( $name ); ?></h3>
						<?php if ( $role ) : ?>
							<p class="mt-1 text-[#FBF9F5]/70 font-sans text-xs leading-snug"><?php echo esc_html( $role ); ?></p>
						<?php endif; ?>
						<a href="<?php echo hh_url( '/book-appointment/' ); ?>" class="hh-doc-cta mt-4 inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-sans font-semibold bg-white/10 text-[#FBF9F5] border border-[#FBF9F5]/15 hover:bg-white/20 transition-colors">Book Now</a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<!-- scroll progress (desktop cinematic mode) -->
	<div aria-hidden="true" class="hidden md:block relative mx-auto mt-10 w-48 h-[2px] rounded-full bg-[#FBF9F5]/15 overflow-hidden">
		<span data-team-progress class="absolute inset-y-0 left-0 w-full origin-left scale-x-0 bg-[#00d084]"></span>
	</div>
</section>
