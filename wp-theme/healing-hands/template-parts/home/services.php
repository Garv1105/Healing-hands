<?php
/**
 * Services: glassmorphic bento on the dark #0d1512 band.
 * Grid (lg): [0: 2×2][1] / [0][2] / [3][4][5]  ·  (md): [0: 2 wide] / [1][2] / [3][4] / [5: 2 wide]
 * Every card is one link; copy and URLs come verbatim from hh_services() (inc/data.php).
 */
$hh_services = hh_services();
$hh_last     = count( $hh_services ) - 1;
?>
<section id="services" class="scroll-mt-24 relative py-20 lg:py-28 bg-[#0d1512]">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="hh-reveal flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
			<h2 class="text-[#FBF9F5] font-serif tracking-tight text-4xl md:text-5xl">Services</h2>
			<a class="group inline-flex items-center gap-2 w-fit rounded-full border border-[#FBF9F5]/20 px-6 py-3 text-sm font-sans text-[#FBF9F5]/85 hover:text-[#FBF9F5] hover:border-[#FBF9F5]/40 transition-colors" href="<?php echo hh_url( '/services/' ); ?>">
				See all Services
				<svg class="w-4 h-4 transition-transform duration-300 ease-out group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
			</a>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
			<?php foreach ( $hh_services as $i => $s ) :
				$big  = 0 === $i;
				$span = $big ? 'md:col-span-2 lg:row-span-2' : ( $hh_last === $i ? 'md:col-span-2 lg:col-span-1' : '' );
				?>
				<a href="<?php echo hh_url( $s['url'] ); ?>"
					class="hh-reveal group cursor-pointer relative flex flex-col justify-between gap-8 min-h-[220px] bg-white/5 border border-[#FBF9F5]/10 backdrop-blur-md rounded-2xl p-6 md:p-8 hover:bg-white/[0.07] hover:border-[#FBF9F5]/20 transition-colors duration-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FBF9F5]/60 <?php echo $span; ?>"
					style="transition-delay:<?php echo ( $i % 3 ) * 90; ?>ms">
					<div>
						<h3 class="text-[#FBF9F5] font-serif tracking-tight <?php echo $big ? 'text-3xl md:text-5xl leading-[1.05]' : 'text-xl md:text-2xl'; ?>"><?php echo esc_html( $s['title'] ); ?></h3>
						<p class="mt-3 text-[#FBF9F5]/70 font-sans leading-relaxed text-sm md:text-base <?php echo $big ? 'max-w-xl' : ''; ?>"><?php echo esc_html( $s['text'] ); ?></p>
					</div>
					<svg class="self-end w-6 h-6 shrink-0 transition-transform duration-300 ease-out group-hover:translate-x-1 group-hover:-translate-y-1 group-hover:text-[#FBF9F5] text-[#FBF9F5]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
