<?php
/**
 * BodyIQ teaser (2 Dec 2026, owner-approved; diary 2 Dec). Placed after the symptom map so "not in pain?" visitors
 * meet it next. Wording: hh_bodyiq() in inc/data.php. While HH_BODYIQ_LIVE is false it says "coming soon", shows no
 * price, date or booking, and its only action is the CF7 waitlist form (HH_BODYIQ_FORM; WhatsApp if the form is missing).
 * Pastel cards use their own dark text (not #0E1A2B/#55627A, which the dark theme re-colours).
 */
$q    = hh_bodyiq();
$live = HH_BODYIQ_LIVE;
$form = ( ! $live && function_exists( 'wpcf7_get_contact_form_by_title' ) ) ? wpcf7_get_contact_form_by_title( HH_BODYIQ_FORM ) : null;
$wa   = 'https://wa.me/' . HH_WHATSAPP . '?text=' . rawurlencode( 'Hi, please tell me when BodyIQ opens.' );
$tone = [
	'g' => 'bg-[#E3F4EA] text-[#1E6B3E] border-[#1E8A4C]',
	'y' => 'bg-[#FBEFD3] text-[#6E4A00] border-[#B98208]',
	'r' => 'bg-[#FBE6E1] text-[#9A2E1C] border-[#B83A26]',
	'x' => 'bg-[#EFEAF8] text-[#4E3880] border-[#6B4FA0]',
];
$mark = [ 'g' => '✓', 'y' => '!', 'r' => '!!' ];
$n    = 0;
?>
<section id="bodyiq" aria-labelledby="bodyiq-title" class="scroll-mt-28 py-20 sm:py-28">
	<div class="hh-wrap space-y-14 sm:space-y-20">

		<div class="hh-reveal rounded-[2rem] bg-[#0F2A5C] p-6 sm:p-10 lg:p-14 text-[#EEF2FA] shadow-[0_30px_80px_-40px_rgba(15,42,92,0.6)]">
			<div class="grid gap-10 lg:grid-cols-12 lg:gap-12 items-start">
				<div class="lg:col-span-7 space-y-6">
					<p class="inline-flex items-center gap-2.5 font-mono text-[11.5px] font-semibold uppercase tracking-[0.14em] text-[#F0C063]">
						<span class="h-2 w-2 rounded-full bg-[#F0C063] shadow-[0_0_0_4px_rgba(240,192,99,0.2)]" aria-hidden="true"></span>
						<?php echo $live ? 'New at Healing Hands · BodyIQ' : 'Coming soon from Healing Hands · BodyIQ'; ?>
					</p>
					<h2 id="bodyiq-title" class="font-serif text-[clamp(1.9rem,3.4vw,2.9rem)] leading-[1.15] tracking-[-0.015em] text-[#FBF9F5] text-balance">
						<?php echo esc_html( $q['h2'][0] ); ?><em class="italic font-normal text-[#9FC0F5]"><?php echo esc_html( $q['h2'][1] ); ?></em>
					</h2>
					<p class="max-w-[60ch] text-[16px] sm:text-[17px] leading-[1.7] text-[#C6D2EA]"><?php echo esc_html( $q['lede'] ); ?></p>
					<ul class="grid gap-3 sm:grid-cols-2">
						<?php foreach ( $q['benefits'] as $b ) : ?>
							<li class="rounded-2xl border border-white/12 bg-white/[0.06] p-4">
								<p class="text-[15px] font-semibold text-[#FBF9F5]"><?php echo esc_html( $b[0] ); ?></p>
								<p class="mt-1 text-[14px] leading-[1.5] text-[#B7C4E0]"><?php echo esc_html( $b[1] ); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="flex flex-wrap gap-3 pt-1">
						<?php if ( $live ) : ?>
							<a <?php echo hh_booking_attrs(); ?> class="inline-flex items-center gap-2 rounded-full bg-[#FBF9F5] px-6 py-3.5 text-[14px] font-semibold text-[#0F2A5C] hover:bg-white">Book a BodyIQ visit <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
						<?php else : ?>
							<a href="#bodyiq-waitlist" class="inline-flex items-center gap-2 rounded-full bg-[#FBF9F5] px-6 py-3.5 text-[14px] font-semibold text-[#0F2A5C] hover:bg-white">Tell me when BodyIQ opens <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
						<?php endif; ?>
						<a href="#bodyiq-how" class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-white/40 px-6 py-3.5 text-[14px] font-semibold text-[#FBF9F5] hover:bg-white/10">How it works <?php echo hh_lucide( 'chevron-down', 'h-4 w-4' ); ?></a>
					</div>
				</div>

				<figure class="lg:col-span-5 rounded-3xl bg-[#FBF9F5] p-5 sm:p-6 text-[#13233F] space-y-4" aria-label="Example BodyIQ result">
					<span class="inline-block rounded-full bg-[#FBEFD3] px-2.5 py-0.5 font-mono text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#6E4A00]">Example only, not a real patient</span>
					<div class="flex items-center gap-3.5 rounded-2xl bg-[#FBEFD3] p-3.5">
						<span class="h-11 w-11 shrink-0 rounded-full bg-[#E3A21A]" aria-hidden="true"></span>
						<div>
							<p class="font-serif text-[18px] leading-snug"><?php echo esc_html( $q['example']['result'][0] ); ?></p>
							<p class="text-[13px] text-[#3D4A63]"><?php echo esc_html( $q['example']['result'][1] ); ?></p>
						</div>
					</div>
					<ul class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
						<?php foreach ( $q['example']['areas'] as $area => $t ) : ?>
							<li class="flex justify-between gap-1 rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold <?php echo explode( ' border', $tone[ $t ] )[0]; ?>"><?php echo esc_html( $area ); ?> <span aria-label="<?php echo [ 'g' => 'good', 'y' => 'needs work', 'r' => 'needs attention' ][ $t ]; ?>"><?php echo $mark[ $t ]; ?></span></li>
						<?php endforeach; ?>
					</ul>
					<figcaption class="text-[12.5px] font-semibold text-[#3D4A63]">Top findings</figcaption>
					<ol class="list-decimal space-y-1 pl-5 text-[13.5px] leading-[1.5] text-[#34405A]">
						<?php foreach ( $q['example']['findings'] as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?>
					</ol>
				</figure>
			</div>
		</div>

		<div class="hh-reveal grid gap-6 lg:grid-cols-12">
			<h3 class="lg:col-span-4 font-serif text-[clamp(1.6rem,2.6vw,2.2rem)] leading-tight hh-ink">Why it matters for life</h3>
			<div class="lg:col-span-8 grid gap-5 sm:grid-cols-2">
				<?php foreach ( $q['why'] as $p ) : ?><p class="text-[16px] leading-[1.7] hh-muted"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
			</div>
		</div>

		<div id="bodyiq-how" class="scroll-mt-28 space-y-6">
			<div class="hh-reveal max-w-2xl">
				<p class="hh-eyebrow mb-3">How BodyIQ works</p>
				<h3 class="font-serif text-[clamp(1.6rem,2.6vw,2.2rem)] leading-tight hh-ink">From your first visit to a body you track for years</h3>
			</div>
			<div class="grid gap-4 lg:grid-cols-3">
				<?php foreach ( $q['journey'] as $j => [ $phase, $steps ] ) : ?>
					<div class="hh-reveal hh-card p-6" style="transition-delay:<?php echo $j * 60; ?>ms">
						<p class="font-mono text-[11.5px] font-semibold uppercase tracking-[0.14em] text-[#2F6BD1]"><?php echo esc_html( $phase ); ?></p>
						<ol class="mt-5 space-y-0">
							<?php foreach ( $steps as $k => $s ) : $n++; ?>
								<li class="relative grid grid-cols-[2rem_minmax(0,1fr)] gap-3 <?php echo $k < count( $steps ) - 1 ? 'pb-5' : ''; ?>">
									<span class="grid h-8 w-8 place-items-center rounded-full bg-[#E3ECFA] text-[13px] font-bold tabular-nums text-[#0F52BA]"><?php echo $n; ?></span>
									<?php if ( $k < count( $steps ) - 1 ) : ?><span class="absolute left-[15px] top-9 bottom-1 w-0.5 bg-[#0F2A5C]/10" aria-hidden="true"></span><?php endif; ?>
									<div>
										<p class="text-[15.5px] font-semibold hh-ink"><?php echo esc_html( $s[0] ); ?></p>
										<p class="mt-0.5 text-[14px] leading-[1.55] hh-muted"><?php echo esc_html( $s[1] ); ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endforeach; ?>
			</div>

			<p class="hh-reveal text-center text-[14px] font-semibold hh-muted">Step 9: your result decides one of four pathways</p>
			<ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $q['paths'] as [ $t, $name, $text, $next ] ) : ?>
					<li class="hh-reveal flex flex-col gap-1.5 rounded-2xl border-t-4 p-5 <?php echo $tone[ $t ]; ?>">
						<p class="text-[16px] font-bold"><?php echo esc_html( $name ); ?></p>
						<p class="text-[14px] leading-[1.5] text-[#2B3750]"><?php echo esc_html( $text ); ?></p>
						<p class="mt-auto pt-2 text-[13px] font-bold"><?php echo esc_html( $next ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="grid gap-6 lg:grid-cols-2 items-start">
			<div class="hh-reveal hh-card p-6 sm:p-8 space-y-4">
				<div class="flex items-center gap-3">
					<span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#E3ECFA] text-[#0F52BA]"><?php echo hh_lucide( 'activity', 'h-5 w-5' ); ?></span>
					<p class="text-[15.5px] hh-ink"><strong>Step 10 loops back to step 3.</strong> Each re-test adds a point to your own record, so your body’s story builds up over the years.</p>
				</div>
				<ol class="grid grid-cols-5 gap-1.5" aria-label="Example: results improving over five check-ups">
					<?php foreach ( [ [ 'Visit 1', '#B83A26' ], [ '6 weeks', '#E3A21A' ], [ '3 months', '#E3A21A' ], [ '6 months', '#1E8A4C' ], [ '1 year', '#1E8A4C' ] ] as [ $when, $c ] ) : ?>
						<li class="text-center text-[12px] hh-muted"><span class="mb-1.5 block h-2 rounded-full" style="background:<?php echo $c; ?>"></span><?php echo esc_html( $when ); ?></li>
					<?php endforeach; ?>
				</ol>
				<p class="text-[12.5px] hh-muted">Example only.</p>
			</div>

			<?php if ( ! $live ) : ?>
				<div id="bodyiq-waitlist" class="hh-reveal scroll-mt-28 rounded-3xl border p-6 sm:p-8 backdrop-blur-xl border-[#0B1B3A]/10 bg-white/65 shadow-[0_30px_80px_-45px_rgba(15,42,92,0.35)] space-y-5">
					<div>
						<p class="hh-eyebrow mb-2">BodyIQ waitlist</p>
						<h3 class="font-serif text-[24px] hh-ink">Be the first to know when BodyIQ opens</h3>
						<p class="mt-2 text-[15px] hh-muted">Leave your details and we’ll call or message you when bookings open. Nothing to pay, no commitment.</p>
					</div>
					<?php if ( $form ) : ?>
						<div class="hh-form-line"><?php echo do_shortcode( '[contact-form-7 id="' . $form->id() . '" html_class="hh-form"]' ); ?></div>
					<?php else : ?>
						<a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#0F52BA] px-6 py-3.5 text-[14px] font-semibold text-white hover:bg-[#0C4499]"><?php echo hh_lucide( 'message-circle', 'h-4 w-4' ); ?> Tell me on WhatsApp</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
