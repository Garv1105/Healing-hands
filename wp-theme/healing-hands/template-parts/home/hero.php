<?php
/**
 * Homepage hero: markup copied from the draft's HeroSection.tsx (visual match step 4). The page's only H1.
 * The 3D spine mounts into [data-hero-3d] on desktop only (step 5); phones keep the photos.
 * Trust figures (rating, reviews, patients) show only once confirmed (HH_TRUST in inc/data.php); "Since 2017" is confirmed.
 */
$img   = get_template_directory_uri() . '/assets/img/';
$proof = array_merge(
	array_filter( HH_TRUST ),
	[
		'Since 2017'  => 'Physiotherapy in JP Nagar, Jayanagar and BTM Layout, plus home visits',
		'No referral' => 'Book directly. You don’t need a diagnosis to come in',
	]
);
?>
<section id="top" class="relative w-full min-h-screen overflow-x-clip pt-6 sm:pt-10 pb-16 sm:pb-24">
	<div data-hero-3d class="absolute inset-0 z-0 pointer-events-none" aria-hidden="true"></div>

	<div aria-hidden="true" data-parallax="-30" class="pointer-events-none select-none absolute -top-20 right-0 w-[640px] h-[640px] opacity-60">
		<div class="w-full h-full rounded-full bg-[radial-gradient(circle,rgba(227,236,250,0.75)_0%,rgba(251,249,245,0)_70%)]"></div>
		<svg viewBox="0 0 500 500" fill="none" class="absolute inset-0 w-full h-full text-[#4F79B8]/20">
			<path d="M80 420 C 130 240, 270 110, 460 70" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
			<path d="M130 450 C 195 290, 310 175, 480 140" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6" stroke-linecap="round"/>
		</svg>
	</div>

	<div class="relative z-10 max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
			<div class="lg:col-span-6 space-y-6 sm:space-y-7">
				<div class="flex flex-wrap items-center gap-2 text-[13px] font-medium tracking-[0.02em] text-[#55627A]">
					<span class="text-[#0F2A5C] font-semibold">Bengaluru</span>
					<span aria-hidden="true">·</span>
					<span>Physiotherapy in JP Nagar · Jayanagar · BTM Layout</span>
				</div>

				<div class="relative z-10 space-y-5 rounded-2xl p-6 md:p-8 bg-white/50 backdrop-blur-md border border-white/60 shadow-sm">
					<h1 class="font-serif text-[clamp(2.25rem,4.1vw,3.55rem)] leading-[1.15] tracking-[-0.02em] text-[#0E1A2B] text-balance">
						Physiotherapy in Bangalore that starts with what you want <em class="italic font-normal text-[#0F2A5C]">back</em>.
					</h1>
					<p class="text-[16px] sm:text-[18px] leading-[1.68] text-[#55627A] max-w-[54ch]">
						Sleeping through the night, the stairs at home, a full day at your desk, your next match. Our physiotherapists find what is causing the pain, explain it in plain words and give you a clear plan, at one of three clinics in South Bangalore or at home.
					</p>
				</div>

				<div data-spine-anchor class="flex flex-wrap items-center gap-3.5 pt-1">
					<a href="#book" class="group inline-flex items-center gap-2.5 rounded-full bg-[#0F52BA] text-[#FBF9F5] px-7 py-3.5 text-[14px] font-semibold whitespace-nowrap shrink-0 hover:bg-[#0C4499] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer shadow-[0_12px_28px_-8px_rgba(15,42,92,0.35)]">
						<span>Book an appointment</span>
						<?php echo hh_lucide( 'arrow-right', 'w-4 h-4 transition-transform duration-200 group-hover:translate-x-1' ); ?>
					</a>
					<a href="#symptoms" class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-[#4F79B8] text-[#0F2A5C] bg-transparent px-6 py-3.5 text-[14px] font-semibold whitespace-nowrap shrink-0 hover:bg-[#E3ECFA] active:scale-[0.99] transition-all duration-200 cursor-pointer">
						<?php echo hh_lucide( 'compass', 'w-4 h-4 text-[#2F6BD1]' ); ?>
						<span>Find care for my problem</span>
					</a>
				</div>

				<div class="pt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-[#55627A] tabular-nums">
					<span>No referral needed</span>
					<span aria-hidden="true">·</span>
					<span>You don’t need a diagnosis to book</span>
					<span aria-hidden="true">·</span>
					<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hover:text-[#0F2A5C]">Call or WhatsApp 888 444 7808</a>
				</div>
			</div>

			<div class="lg:col-span-6 relative pt-2 lg:pt-4 pb-6 lg:pb-8">
				<div data-parallax="44" class="hidden sm:block absolute -top-3 right-0 w-[74%] h-[68%] rounded-[2rem] overflow-hidden border border-[#E5E1D8] shadow-[0_16px_40px_-16px_rgba(15,42,92,0.12)]" aria-hidden="true">
					<?php echo hh_frame( [ 'src' => $img . 'hero-courtyard-1376.webp', 'srcset' => hh_srcset( 'hero-courtyard', [ 640, 1024, 1376 ] ), 'sizes' => '(min-width: 1024px) 36vw, 70vw', 'width' => 1376, 'height' => 768, 'alt' => '', 'class' => 'w-full h-full', 'img_class' => 'opacity-90' ] ); ?>
					<div class="absolute inset-0 bg-gradient-to-tr from-[#FBF9F5]/45 via-transparent to-[#0F52BA]/10"></div>
				</div>

				<div data-parallax="-18" class="relative sm:w-[88%] rounded-[2.5rem_1rem_2.5rem_1rem] overflow-hidden border border-[#E5E1D8] shadow-[0_24px_56px_-18px_rgba(15,42,92,0.18)] sm:mt-14">
					<?php echo hh_frame( [ 'src' => $img . 'hero-care-1200.webp', 'srcset' => hh_srcset( 'hero-care', [ 640, 1024, 1200 ] ), 'sizes' => '(min-width: 1024px) 44vw, (min-width: 640px) 80vw, 100vw', 'width' => 1200, 'height' => 896, 'alt' => "Physiotherapist giving hands-on treatment to a patient's neck and shoulder", 'class' => 'aspect-[4/3] w-full', 'priority' => true ] ); ?>
					<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0E1A2B]/30 via-transparent to-transparent"></div>
					<div class="absolute bottom-4 left-4 right-4 sm:right-auto sm:max-w-[360px] glass-image-overlay rounded-2xl px-4 py-3.5">
						<p class="text-[12px] font-semibold tracking-[0.02em] text-[#2F6BD1] tabular-nums">One-to-one care</p>
						<p class="font-serif text-[16px] leading-snug text-[#0E1A2B] mt-0.5">Hands-on care for relief, exercise for lasting change</p>
					</div>
				</div>
			</div>
		</div>

		<div class="hh-reveal mt-12 sm:mt-16 pt-8 border-t border-[#E5E1D8] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
			<?php foreach ( $proof as $value => $label ) : ?>
				<div class="space-y-1">
					<p class="font-serif text-[28px] sm:text-[32px] leading-tight text-[#0F2A5C] tabular-nums"><?php echo esc_html( $value ); ?></p>
					<p class="text-[14px] leading-[1.55] text-[#55627A]"><?php echo esc_html( $label ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>/* desktop 3D spine (src/3d/spine.js): reserve its height now, so the page doesn't jump when it loads */if(matchMedia('(min-width: 1024px) and (pointer: fine)').matches){var h=document.getElementById('top'),a=h.querySelector('[data-spine-anchor]');h.style.minHeight=Math.ceil(a.getBoundingClientRect().bottom-h.getBoundingClientRect().top+28+Math.min(innerHeight*.68,620)+40)+'px'}</script>
