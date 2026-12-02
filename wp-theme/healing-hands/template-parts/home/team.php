<?php
/**
 * Our Team + testimonials (#specialists): markup copied from the draft's TeamAndOutcomes, TeamGrid and Testimonials
 * (visual match step 4). Names, roles, photos, alt text and quotes verbatim from hhphysio.com (inc/home.json).
 * Every physiotherapist is shown the same (colour photo, solid card); there is no spotlight. The testimonial row slides (assets/js/main.js).
 */
$d    = hh_home_data();
$team = $d['team'];
$img  = get_template_directory_uri() . '/assets/img';
// "Dr Sreelakshmi Subash" → ["Dr Sreelakshmi", "Subash"]; short remainders stay on the first line (draft splitName)
$split_name = function ( $name ) {
	$p = preg_split( '/\s+/', trim( $name ) );
	if ( count( $p ) < 3 ) {
		return [ $name, '' ];
	}
	$rest = implode( ' ', array_slice( $p, 2 ) );
	return strlen( preg_replace( '/[.\s]/', '', $rest ) ) <= 2 ? [ $name, '' ] : [ $p[0] . ' ' . $p[1], $rest ];
};
// "Consultant Physiotherapist - JP Nagar Branch" → two lines (draft splitRole)
$split_role = function ( $role ) {
	if ( preg_match( '/^(.*?)(?:\s+-\s+|\s+(?=(?:JP Nagar|Jayanagar|BTM) Branch$)|\.\s+)(.*)$/', $role, $m ) ) {
		return [ $m[1] . ( str_contains( $role, '. ' ) && ! str_contains( $role, ' - ' ) ? '.' : '' ), $m[2] ];
	}
	return [ $role, '' ];
};
$meta = [
	'Sheub Adnan'   => [ 'Osteoarthritis', '“The pain was reduced to almost 60-70%.”' ],
	'Jyoti'         => [ 'Severe Back Pain', '“I am totally alright.”' ],
	'Latha'         => [ 'Muscular Dystrophy', '“We have chosen the best place for our son.”' ],
	'Vivek Kumar'   => [ 'Back Pain Treatment', '“My pain vanished completely just after a few sessions.”' ],
	'Mrs Ramya'     => [ 'Neck Pain Treatment', '“Very caring.”' ],
	'Kiran Agrawal' => [ 'Knee Pain', '“I started feeling better from first day onwards.”' ],
];
$testis = $d['testimonials'];
?>
<section id="specialists" class="scroll-mt-28">
	<div class="relative isolate px-4 py-16 sm:px-8 sm:py-24">
		<div aria-hidden="true" class="hh-team-orbs pointer-events-none absolute inset-0 -z-10 overflow-hidden"><span></span><span></span><span></span></div>
		<div class="mx-auto max-w-[1240px] rounded-[28px] border px-5 py-14 sm:px-8 sm:py-20 lg:px-12 hh-team-box">
			<h2 id="team-grid-title" class="mb-14 text-center font-serif text-[clamp(2.4rem,4.4vw,3.6rem)] font-normal tracking-[-0.01em] text-[#0B1B3A]">The physiotherapists you’ll see</h2>

			<ul data-team class="grid grid-cols-1 gap-4 min-[560px]:grid-cols-2 md:grid-cols-3 lg:gap-5">
				<?php foreach ( $team as $i => $m ) : [ $first, $last ] = $split_name( $m['name'] ); [ $r1, $r2 ] = $m['role'] ? $split_role( $m['role'] ) : [ '', '' ]; ?>
					<li class="hh-team-card group relative flex items-center gap-4 overflow-hidden rounded-2xl border p-4 transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-0.5 min-[560px]:flex-col min-[560px]:items-start lg:flex-row lg:items-center lg:gap-5 lg:p-5">
						<div class="relative z-[1] h-[92px] w-[86px] shrink-0 overflow-hidden rounded-md bg-[#DDE5F2] lg:h-[112px] lg:w-[104px]">
							<img src="<?php echo esc_url( $img . $m['image'] ); ?>" alt="<?php echo esc_attr( $m['alt'] ); ?>" loading="lazy" decoding="async" class="h-full w-full object-cover object-top">
						</div>
						<div class="relative min-w-0 break-words">
							<p class="hh-team-name font-serif text-[19px] leading-[1.1] tracking-[-0.01em] lg:text-[22px] xl:text-[24px]"><?php echo esc_html( $first ); ?><?php if ( $last ) : ?><br><?php echo esc_html( $last ); ?><?php endif; ?></p>
							<?php if ( $r1 ) : ?>
								<p class="hh-team-role mt-2 text-[13px] font-medium leading-snug"><?php echo esc_html( $r1 ); ?><?php if ( $r2 ) : ?><span class="block font-normal"><?php echo esc_html( $r2 ); ?></span><?php endif; ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

	<div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12 py-20 sm:py-24">
		<section data-testi aria-roledescription="carousel" aria-labelledby="testi-title" class="relative">
			<h3 id="testi-title" class="hh-testi-title font-serif text-[clamp(1.75rem,3vw,2.5rem)] mb-12">What patients say</h3>
			<div class="relative md:px-16 overflow-x-clip [--step:112%] md:[--step:62%]">
				<div class="grid py-6">
					<?php foreach ( $testis as $i => $t ) : $mt = $meta[ $t['name'] ] ?? [ '', '' ]; ?>
						<article data-testi-card aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' of ' . count( $testis ) . ': ' . $t['name'] ); ?>" class="[grid-area:1/1] justify-self-center self-center w-full max-w-[540px] flex flex-col rounded-3xl p-7 sm:p-9 border transition-[transform,opacity,box-shadow,background-color,border-color] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform bg-[#FBF9F5]/85 border-white/60 max-md:opacity-0! pointer-events-none data-[on]:max-md:opacity-100! data-[on]:pointer-events-auto data-[on]:backdrop-blur data-[on]:border-[#2F6BD1]/45 data-[on]:shadow-[0_30px_70px_-25px_rgba(12,33,80,0.45),0_0_0_1px_rgba(47,107,209,0.25)] data-[near]:cursor-pointer data-[near]:pointer-events-auto max-md:pointer-events-none" style="opacity:0">
							<span class="self-start rounded-full px-4 py-1.5 text-[13px] font-semibold bg-[#2F6BD1]/15 text-[#14408A]"><?php echo esc_html( $mt[0] ); ?></span>
							<h4 class="mt-6 font-sans font-bold text-[clamp(1.5rem,2.4vw,2rem)] leading-tight tracking-tight text-[#0C2150]"><?php echo esc_html( $mt[1] ); ?></h4>
							<?php echo hh_lucide( 'quote', 'mt-6 w-7 h-7 text-[#2F6BD1]/60' ); ?>
							<div data-testi-wrap class="hh-quote-fade mt-3 overflow-hidden transition-[height] duration-[650ms] ease-[cubic-bezier(0.22,1,0.36,1)]">
								<blockquote id="testi-quote-<?php echo $i; ?>" class="hh-quote text-[15px] sm:text-[16px] leading-[1.75] text-[#2F3A4E]"><?php echo esc_html( $t['quote'] ); ?></blockquote>
							</div>
							<button type="button" data-testi-more hidden aria-expanded="false" aria-controls="testi-quote-<?php echo $i; ?>" class="mt-3 self-start text-sm font-semibold text-[#14408A] underline underline-offset-4 decoration-current/40 hover:decoration-current cursor-pointer">Read full review</button>
							<footer class="mt-auto pt-6">
								<div class="flex flex-wrap items-end justify-between gap-3 pt-5 border-t border-[#0C2150]/10"><span class="font-semibold text-[#0C2150]"><?php echo esc_html( $t['name'] ); ?></span><?php echo hh_verified( $t['name'] ); ?></div>
							</footer>
						</article>
					<?php endforeach; ?>
				</div>
				<button type="button" data-testi-step="-1" aria-label="Previous testimonial" class="absolute left-0 top-1/2 -translate-y-1/2 z-30 hidden md:grid place-items-center w-12 h-12 rounded-full border border-[#0C2150]/15 bg-[#FBF9F5]/70 text-[#0C2150] hover:bg-[#0C2150]/5 transition-colors cursor-pointer"><?php echo hh_lucide( 'chevron-left', 'w-5 h-5' ); ?></button>
				<button type="button" data-testi-step="1" aria-label="Next testimonial" class="absolute right-0 top-1/2 -translate-y-1/2 z-30 hidden md:grid place-items-center w-12 h-12 rounded-full border border-[#0C2150]/15 bg-[#FBF9F5]/70 text-[#0C2150] hover:bg-[#0C2150]/5 transition-colors cursor-pointer"><?php echo hh_lucide( 'chevron-right', 'w-5 h-5' ); ?></button>
			</div>
			<div class="mt-8 flex justify-center gap-2">
				<?php foreach ( $testis as $i => $t ) : ?>
					<button type="button" data-testi-dot="<?php echo $i; ?>" aria-label="Show testimonial from <?php echo esc_attr( $t['name'] ); ?>" class="h-2 rounded-full transition-all duration-500 cursor-pointer w-2 bg-[#0C2150]/25 aria-[current=true]:w-8 aria-[current=true]:bg-[#2F6BD1]"></button>
				<?php endforeach; ?>
			</div>
		</section>
	</div>
</section>
