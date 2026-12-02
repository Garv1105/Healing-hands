<?php
/**
 * BodyIQ (/bodyiq/, 2 Dec 2026, owner's request): the full explanation behind the homepage teaser. Wording:
 * hh_bodyiq() + hh_bodyiq_page() in inc/data.php (from the clinic's BodyIQ assessor app). Diagrams are inline SVG/CSS
 * (no images, no JS). While HH_BODYIQ_LIVE is false the only action is the CF7 waitlist (#waitlist).
 */
$q    = hh_bodyiq();
$d    = hh_bodyiq_page();
$c    = hh_split_content();
$live = HH_BODYIQ_LIVE;
$form = ( ! $live && function_exists( 'wpcf7_get_contact_form_by_title' ) ) ? wpcf7_get_contact_form_by_title( HH_BODYIQ_FORM ) : null;
$desc = get_post_meta( get_the_ID(), '_yoast_wpseo_metadesc', true );
$tone = [
	'g' => 'bg-[#E3F4EA] text-[#1E6B3E] border-[#1E8A4C]',
	'y' => 'bg-[#FBEFD3] text-[#6E4A00] border-[#B98208]',
	'r' => 'bg-[#FBE6E1] text-[#9A2E1C] border-[#B83A26]',
	'x' => 'bg-[#EFEAF8] text-[#4E3880] border-[#6B4FA0]',
];
// six-area wheel: donut segments with a small gap
$arc = function ( $i, $n = 6, $r1 = 70, $r2 = 118, $cx = 130, $cy = 130 ) {
	$gap = 0.035;
	$a0  = -M_PI / 2 + 2 * M_PI * $i / $n + $gap;
	$a1  = -M_PI / 2 + 2 * M_PI * ( $i + 1 ) / $n - $gap;
	$p   = fn( $r, $a ) => round( $cx + $r * cos( $a ), 2 ) . ' ' . round( $cy + $r * sin( $a ), 2 );
	return "M {$p($r2,$a0)} A $r2 $r2 0 0 1 {$p($r2,$a1)} L {$p($r1,$a1)} A $r1 $r1 0 0 0 {$p($r1,$a0)} Z";
};
$mid = fn( $i, $r = 94 ) => [ round( 130 + $r * cos( -M_PI / 2 + 2 * M_PI * ( $i + .5 ) / 6 ), 1 ), round( 130 + $r * sin( -M_PI / 2 + 2 * M_PI * ( $i + .5 ) / 6 ), 1 ) ];
$n   = 0;
?>
<main id="main">
	<!-- Hero -->
	<section class="hh-wrap grid items-center gap-12 pt-14 pb-20 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-7">
			<?php echo hh_crumbs(); ?>
			<p class="hh-soon mb-5 inline-flex items-center gap-2.5 font-mono text-[11.5px] font-semibold uppercase tracking-[0.14em]">
				<span class="h-2 w-2 rounded-full bg-[#F07F2C] shadow-[0_0_0_4px_rgba(240,127,44,0.22)]" aria-hidden="true"></span>
				<?php echo $live ? 'New at Healing Hands' : 'Coming soon from Healing Hands'; ?>
			</p>
			<h1 class="hh-title text-[clamp(2.6rem,5.6vw,4.8rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<p class="hh-lede mt-6"><?php echo esc_html( $q['lede'] ); ?></p>
			<div class="mt-8 flex flex-wrap gap-3">
				<?php if ( $live ) : ?>
					<a <?php echo hh_booking_attrs(); ?> class="hh-btn hh-btn-primary">Book a BodyIQ visit <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
				<?php else : ?>
					<a href="#waitlist" class="hh-btn hh-btn-primary">Join the waitlist <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
				<?php endif; ?>
				<a href="#how" class="hh-btn hh-btn-ghost">How it works <?php echo hh_lucide( 'chevron-down', 'h-4 w-4' ); ?></a>
			</div>
		</div>
		<div class="hh-enter lg:col-span-5" style="animation-delay:.1s">
			<div class="rounded-[2rem] bg-[#0F2A5C] p-4 sm:p-6 shadow-[0_30px_80px_-40px_rgba(15,42,92,0.6)]">
				<?php get_template_part( 'template-parts/blocks/bodyiq-card' ); ?>
			</div>
		</div>
	</section>

	<!-- Why it matters + where pain starts -->
	<section class="hh-wrap pb-24" aria-labelledby="why-title">
		<div class="grid gap-10 lg:grid-cols-12">
			<div class="hh-reveal lg:col-span-5">
				<p class="hh-eyebrow mb-3">Why a movement check-up</p>
				<h2 id="why-title" class="hh-title text-[clamp(2rem,3.6vw,3.2rem)]">Most aches start years before they hurt</h2>
				<?php foreach ( $q['why'] as $p ) : ?><p class="mt-5 text-[16.5px] leading-[1.75] hh-muted"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
			</div>
			<div class="hh-reveal hh-card p-6 sm:p-8 lg:col-span-7" style="transition-delay:80ms">
				<p class="font-serif text-[24px] leading-tight hh-ink">Where it starts, and where you feel it</p>
				<p class="mt-2 text-[14.5px] hh-muted">A joint that doesn’t move well hands its work to its neighbours. BodyIQ looks for the start of the chain.</p>
				<ul class="mt-6 space-y-3">
					<?php foreach ( $d['chain'] as [ $from, $to, $why ] ) : ?>
						<li class="grid items-center gap-2 sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] sm:gap-3">
							<span class="rounded-xl bg-[#E3ECFA] px-3.5 py-2.5 text-[14.5px] font-semibold text-[#0F2A5C]"><span class="block font-mono text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#1D4C99]">Starts here</span><?php echo esc_html( $from ); ?></span>
							<span class="justify-self-center text-[#F07F2C]" aria-hidden="true"><svg viewBox="0 0 48 16" class="h-4 w-12 rotate-90 sm:rotate-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 8h42M36 2l8 6-8 6"/></svg></span>
							<span class="rounded-xl bg-[#FBEFD3] px-3.5 py-2.5 text-[14.5px] font-semibold text-[#6E4A00]"><span class="block font-mono text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#6E4A00]">You feel it here</span><?php echo esc_html( $to ); ?></span>
							<span class="text-[13.5px] hh-muted sm:col-span-3"><?php echo esc_html( $why ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<!-- What it checks: wheel + area cards -->
	<section class="hh-wrap pb-24" aria-labelledby="checks-title">
		<?php echo str_replace( '<h2 ', '<h2 id="checks-title" ', hh_section_head( 'Six areas, one clear picture', 'What BodyIQ checks' ) ); ?>
		<div class="grid gap-8 lg:grid-cols-12 lg:items-start">
			<figure class="hh-reveal hh-card flex flex-col items-center p-6 lg:col-span-4 lg:sticky lg:top-28">
				<svg viewBox="0 0 260 260" class="w-full max-w-[300px]" role="img" aria-label="The six BodyIQ areas: posture, mobility, movement, strength, fitness and balance">
					<?php foreach ( $d['areas'] as $i => $a ) : [ $x, $y ] = $mid( $i ); ?>
						<path d="<?php echo $arc( $i ); ?>" fill="<?php echo esc_attr( $a[2] ); ?>" opacity=".9"/>
						<text x="<?php echo $x; ?>" y="<?php echo $y + 5; ?>" text-anchor="middle" fill="#fff" font-size="15" font-weight="700" font-family="ui-sans-serif, system-ui, sans-serif"><?php echo $i + 1; ?></text>
					<?php endforeach; ?>
					<circle cx="130" cy="130" r="62" class="hh-wheel-core"/>
					<text x="130" y="126" text-anchor="middle" class="hh-wheel-t" font-size="22" font-family="Georgia, serif">BodyIQ</text>
					<text x="130" y="146" text-anchor="middle" class="hh-wheel-s" font-size="11" font-family="ui-sans-serif, system-ui, sans-serif">6 areas · both sides</text>
				</svg>
				<figcaption class="mt-5 grid w-full grid-cols-2 gap-x-4 gap-y-1.5 text-[13.5px] hh-ink">
					<?php foreach ( $d['areas'] as $i => $a ) : ?><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background:<?php echo esc_attr( $a[2] ); ?>"></span><?php echo esc_html( ( $i + 1 ) . ' ' . $a[0] ); ?></span><?php endforeach; ?>
				</figcaption>
			</figure>
			<div class="grid gap-4 sm:grid-cols-2 lg:col-span-8">
				<?php foreach ( $d['areas'] as $i => [ $name, $sub, $col, $tests, $why ] ) : ?>
					<article class="hh-reveal hh-card flex flex-col p-6" style="transition-delay:<?php echo ( $i % 2 ) * 60; ?>ms">
						<div class="flex items-center gap-3">
							<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-[14px] font-bold text-white" style="background:<?php echo esc_attr( $col ); ?>"><?php echo $i + 1; ?></span>
							<div><h3 class="font-serif text-[22px] leading-tight hh-ink"><?php echo esc_html( $name ); ?></h3><p class="text-[13.5px] hh-muted"><?php echo esc_html( $sub ); ?></p></div>
						</div>
						<ul class="mt-4 flex flex-wrap gap-1.5">
							<?php foreach ( $tests as $t ) : ?><li class="hh-biq-test rounded-full px-3 py-1 text-[12.5px] font-medium"><?php echo esc_html( $t ); ?></li><?php endforeach; ?>
						</ul>
						<p class="mt-4 text-[14.5px] leading-[1.6] hh-muted"><?php echo esc_html( $why ); ?></p>
					</article>
				<?php endforeach; ?>
				<?php foreach ( [ [ 'activity', $d['habits'] ], [ 'stethoscope', $d['safety'] ] ] as $j => [ $ic, [ $h, $t ] ] ) : ?>
					<article class="hh-reveal hh-card flex gap-4 p-6" style="transition-delay:<?php echo $j * 60; ?>ms">
						<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#E3ECFA] text-[#0F52BA]"><?php echo hh_lucide( $ic, 'h-[18px] w-[18px]' ); ?></span>
						<div><h3 class="font-serif text-[20px] leading-tight hh-ink"><?php echo esc_html( $h ); ?></h3><p class="mt-2 text-[14.5px] leading-[1.6] hh-muted"><?php echo esc_html( $t ); ?></p></div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- How it works: journey with arrows -->
	<section id="how" class="scroll-mt-28 bg-[#0F2A5C] py-20 sm:py-24 text-[#EEF2FA]" aria-labelledby="how-title">
		<div class="hh-wrap">
			<p class="font-mono text-[11.5px] font-semibold uppercase tracking-[0.14em] text-[#9FC0F5]">How BodyIQ works</p>
			<h2 id="how-title" class="mt-3 max-w-[22ch] font-serif text-[clamp(2rem,3.6vw,3.2rem)] leading-tight text-[#FBF9F5]">From your first visit to a body you track for years</h2>
			<ol class="mt-12 grid gap-4 lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1.35fr)_auto_minmax(0,1fr)] lg:items-stretch">
				<?php foreach ( $q['journey'] as $j => [ $phase, $steps ] ) : ?>
					<?php if ( $j ) : ?><li aria-hidden="true" class="grid place-items-center text-[#F59A47]"><svg viewBox="0 0 48 16" class="h-4 w-12 rotate-90 lg:rotate-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 8h42M36 2l8 6-8 6"/></svg></li><?php endif; ?>
					<li class="rounded-3xl border border-white/12 bg-white/[0.06] p-6">
						<p class="font-mono text-[11.5px] font-semibold uppercase tracking-[0.14em] text-[#F59A47]"><?php echo esc_html( $phase ); ?></p>
						<ol class="mt-5">
							<?php foreach ( $steps as $k => $s ) : $n++; $last = $k === count( $steps ) - 1; ?>
								<li class="relative grid grid-cols-[2rem_minmax(0,1fr)] gap-3 <?php echo $last ? '' : 'pb-5'; ?>">
									<span class="grid h-8 w-8 place-items-center rounded-full bg-[#FBF9F5] text-[13px] font-bold tabular-nums text-[#0F2A5C]"><?php echo $n; ?></span>
									<?php if ( ! $last ) : ?><span class="absolute left-[15px] top-9 bottom-1 w-0.5 bg-white/15" aria-hidden="true"></span><?php endif; ?>
									<div><p class="text-[15.5px] font-semibold text-[#FBF9F5]"><?php echo esc_html( $s[0] ); ?></p><p class="mt-0.5 text-[14px] leading-[1.55] text-[#B7C4E0]"><?php echo esc_html( $s[1] ); ?></p></div>
								</li>
							<?php endforeach; ?>
						</ol>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<!-- Your result: scale + pathways + take-away -->
	<section class="hh-wrap py-24" aria-labelledby="result-title">
		<?php echo str_replace( '<h2 ', '<h2 id="result-title" ', hh_section_head( 'One colour, one clear next step', 'Your result' ) ); ?>
		<div class="hh-reveal mb-8" aria-hidden="true">
			<div class="h-3 rounded-full bg-[linear-gradient(90deg,#1E8A4C_0%,#1E8A4C_24%,#E3A21A_26%,#E3A21A_49%,#B83A26_51%,#B83A26_74%,#6B4FA0_76%,#6B4FA0_100%)]"></div>
			<div class="mt-2 grid grid-cols-4 text-center text-[12.5px] font-semibold hh-muted"><span>Moving well</span><span>Compensating</span><span>Treat first</span><span>Doctor first</span></div>
		</div>
		<ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $q['paths'] as [ $t, $name, $text, $next ] ) : ?>
				<li class="hh-reveal flex flex-col gap-1.5 rounded-2xl border-t-4 p-5 <?php echo $tone[ $t ]; ?>">
					<p class="text-[17px] font-bold"><?php echo esc_html( $name ); ?></p>
					<p class="text-[14.5px] leading-[1.55] text-[#2B3750]"><?php echo esc_html( $text ); ?></p>
					<p class="mt-auto pt-2 text-[13px] font-bold"><?php echo esc_html( $next ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="mt-12 grid gap-6 lg:grid-cols-12">
			<div class="hh-reveal hh-card p-6 sm:p-8 lg:col-span-5">
				<h3 class="font-serif text-[24px] leading-tight hh-ink">What you take home</h3>
				<ul class="mt-5 space-y-3">
					<?php foreach ( $d['takeaway'] as $t ) : ?><li class="flex gap-3 text-[15px] hh-ink"><?php echo hh_lucide( 'check-circle-2', 'mt-0.5 h-5 w-5 shrink-0 text-[#1E8A4C]' ); ?><?php echo esc_html( $t ); ?></li><?php endforeach; ?>
				</ul>
			</div>
			<div class="hh-reveal hh-card p-6 sm:p-8 lg:col-span-7" style="transition-delay:80ms">
				<h3 class="font-serif text-[24px] leading-tight hh-ink">Every finding comes with a starter</h3>
				<p class="mt-2 text-[14.5px] hh-muted">Short, safe exercises to begin with at home, the same day. Examples:</p>
				<ul class="mt-5 divide-y hh-rule">
					<?php foreach ( $d['starters'] as [ $f, $s ] ) : ?>
						<li class="grid gap-1 py-3 sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1.2fr)] sm:items-center sm:gap-3">
							<span class="text-[14.5px] hh-muted"><?php echo esc_html( $f ); ?></span>
							<span class="hidden text-[#F07F2C] sm:block" aria-hidden="true">→</span>
							<span class="text-[14.5px] font-semibold hh-ink"><?php echo esc_html( $s ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<!-- Re-test loop -->
	<section class="hh-wrap pb-24" aria-labelledby="loop-title">
		<div class="hh-reveal hh-card grid items-center gap-10 p-6 sm:p-10 lg:grid-cols-12">
			<div class="lg:col-span-6">
				<p class="hh-eyebrow mb-3">Built to be repeated</p>
				<h2 id="loop-title" class="hh-title text-[clamp(2rem,3.4vw,3rem)]">Check, practise, re-test</h2>
				<p class="mt-5 text-[16.5px] leading-[1.75] hh-muted">Your first BodyIQ sets your baseline. Each re-test shows what has improved and what to work on next, so your record builds up over the years, the way it does with a yearly blood test.</p>
				<ol class="mt-6 grid grid-cols-5 gap-1.5" aria-label="Example: results improving over five check-ups">
					<?php foreach ( [ [ 'Visit 1', '#B83A26' ], [ '6 weeks', '#E3A21A' ], [ '3 months', '#E3A21A' ], [ '6 months', '#1E8A4C' ], [ '1 year', '#1E8A4C' ] ] as [ $when, $col ] ) : ?>
						<li class="text-center text-[12px] hh-muted"><span class="mb-1.5 block h-2 rounded-full" style="background:<?php echo $col; ?>"></span><?php echo esc_html( $when ); ?></li>
					<?php endforeach; ?>
				</ol>
				<p class="mt-2 text-[12.5px] hh-muted">Example only.</p>
			</div>
			<figure class="lg:col-span-6">
				<svg viewBox="0 0 320 320" class="mx-auto w-full max-w-[340px]" role="img" aria-label="The BodyIQ cycle: check, result, practise, re-test, and back to check">
					<defs><marker id="biq-arr" viewBox="0 0 10 10" refX="7" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0 L10 5 L0 10 z" fill="#F07F2C"/></marker></defs>
					<circle cx="160" cy="160" r="112" fill="none" class="hh-loop-ring" stroke-width="2" stroke-dasharray="4 7"/>
					<?php
					$nodes = [ [ 'Check', '#0F52BA' ], [ 'Result', '#E3A21A' ], [ 'Practise', '#1E8A4C' ], [ 'Re-test', '#4F79B8' ] ];
					foreach ( $nodes as $i => [ $label, $col ] ) :
						$a  = -M_PI / 2 + $i * M_PI / 2;
						$x  = round( 160 + 112 * cos( $a ), 1 );
						$y  = round( 160 + 112 * sin( $a ), 1 );
						$b0 = $a + 0.42; $b1 = $a + M_PI / 2 - 0.42;
						?>
						<path d="M <?php echo round( 160 + 112 * cos( $b0 ), 1 ) . ' ' . round( 160 + 112 * sin( $b0 ), 1 ); ?> A 112 112 0 0 1 <?php echo round( 160 + 112 * cos( $b1 ), 1 ) . ' ' . round( 160 + 112 * sin( $b1 ), 1 ); ?>" fill="none" stroke="#F07F2C" stroke-width="2.5" marker-end="url(#biq-arr)"/>
						<circle cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="38" fill="<?php echo $col; ?>"/>
						<text x="<?php echo $x; ?>" y="<?php echo $y + 5; ?>" text-anchor="middle" fill="#fff" font-size="14" font-weight="700" font-family="ui-sans-serif, system-ui, sans-serif"><?php echo esc_html( $label ); ?></text>
					<?php endforeach; ?>
					<text x="160" y="156" text-anchor="middle" class="hh-wheel-t" font-size="20" font-family="Georgia, serif">Your body,</text>
					<text x="160" y="180" text-anchor="middle" class="hh-wheel-t" font-size="20" font-family="Georgia, serif">tracked</text>
				</svg>
			</figure>
		</div>
	</section>

	<!-- Versions -->
	<section class="hh-wrap pb-24" aria-labelledby="versions-title">
		<?php echo str_replace( '<h2 ', '<h2 id="versions-title" ', hh_section_head( 'One check-up, shaped around you', 'Planned versions' ) ); ?>
		<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
			<?php foreach ( $d['versions'] as $i => [ $v, $t ] ) : ?>
				<li class="hh-reveal hh-card p-6" style="transition-delay:<?php echo $i * 50; ?>ms"><p class="font-serif text-[22px] hh-ink"><?php echo esc_html( $v ); ?></p><p class="mt-2 text-[14.5px] leading-[1.55] hh-muted"><?php echo esc_html( $t ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<!-- FAQ + waitlist -->
	<section class="hh-wrap grid gap-10 pb-24 lg:grid-cols-12" aria-labelledby="biq-faq-title">
		<div class="lg:col-span-7">
			<p class="hh-eyebrow mb-3">Questions</p>
			<h2 id="biq-faq-title" class="hh-title text-[clamp(2rem,3.6vw,3.2rem)]">BodyIQ, answered</h2>
			<div class="mt-8 space-y-3">
				<?php foreach ( $d['faq'] as $i => [ $fq, $fa ] ) : ?>
					<details class="hh-reveal hh-card group p-5 sm:p-6"<?php echo $i ? '' : ' open'; ?>>
						<summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-[16.5px] font-semibold hh-ink [&::-webkit-details-marker]:hidden"><?php echo esc_html( $fq ); ?><?php echo hh_lucide( 'plus', 'h-5 w-5 shrink-0 text-[#0F52BA] transition-transform group-open:rotate-45' ); ?></summary>
						<p class="mt-3 text-[15.5px] leading-[1.7] hh-muted"><?php echo esc_html( $fa ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ( ! $live ) : ?>
			<div id="waitlist" class="hh-reveal scroll-mt-28 lg:col-span-5 lg:sticky lg:top-28 self-start rounded-3xl border p-6 sm:p-8 backdrop-blur-xl border-[#0B1B3A]/10 bg-white/65 shadow-[0_30px_80px_-45px_rgba(15,42,92,0.35)] space-y-5">
				<div>
					<p class="hh-eyebrow mb-2">BodyIQ waitlist</p>
					<h2 class="font-serif text-[26px] leading-tight hh-ink">Be the first to know when BodyIQ opens</h2>
					<p class="mt-2 text-[15px] hh-muted">Leave your details and we’ll call or message you when bookings open. Nothing to pay, no commitment.</p>
				</div>
				<?php if ( $form ) : ?>
					<div class="hh-form-line"><?php echo do_shortcode( '[contact-form-7 id="' . $form->id() . '" html_class="hh-form"]' ); ?></div>
				<?php else : ?>
					<a href="<?php echo esc_url( hh_wa_url( 'Hi, please tell me when BodyIQ opens.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hh-wa inline-flex min-h-12 items-center gap-2.5 rounded-full px-6 text-[15px] font-semibold"><?php echo hh_wa_icon( 'h-5 w-5' ); ?> Tell me on WhatsApp</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</section>
	<?php if ( trim( wp_strip_all_tags( $c['body'] ) ) ) : ?>
		<section class="hh-wrap pb-24"><article class="hh-article mx-auto max-w-[860px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php endif; ?>
</main>
