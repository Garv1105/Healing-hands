<?php
/** The four phases of every plan: markup copied from the draft's CarePhases.tsx (visual match step 4). */
$phases = [
	[ 'Settle', 'Calm the pain and swelling with hands-on therapy, dry needling, taping or electrotherapy, while keeping you moving safely.', 'Move on when pain is under control' ],
	[ 'Rebuild', 'Restore range of movement and strength, and fix the weak link that caused the problem.', 'Move on when you move freely without pain' ],
	[ 'Load', 'Build up to the real demands of your day: stairs, long sitting, lifting, work and exercise.', 'Move on when daily tasks feel normal' ],
	[ 'Return', 'Back to your full routine, with a simple home plan so the problem doesn’t come back.', 'Goal: pain-free, confident, independent' ],
];
?>
<section id="phases" aria-labelledby="phases-title" class="scroll-mt-28 py-20 sm:py-28">
	<div class="hh-wrap">
		<div class="hh-reveal mb-12 max-w-2xl">
			<p class="hh-eyebrow mb-3">How your recovery is planned</p>
			<h2 id="phases-title" class="hh-title text-[clamp(2rem,3.6vw,3.2rem)]">Four phases. You move on only when you’re ready.</h2>
			<p class="hh-lede mt-4">After your assessment, your plan follows the same four phases, so you always know where you are and what comes next. There is no fixed number of sessions: your physiotherapist reviews your progress and adjusts the plan as you go.</p>
			<p class="mt-3 max-w-[62ch] text-[15.5px] leading-relaxed hh-ink"><strong>Not injured?</strong> Your plan can start at Rebuild: we find and strengthen the weak links before they turn into pain.</p>
		</div>
		<ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $phases as $i => $p ) : ?>
				<li>
					<div class="hh-reveal hh-card flex h-full flex-col p-7" style="transition-delay:<?php echo $i * 60; ?>ms">
						<span class="hh-ember inline-flex items-center gap-2 font-mono text-[12px] font-bold"><span class="h-2 w-2 rounded-full bg-[#F07F2C]" aria-hidden="true"></span>Phase <?php echo $i + 1; ?></span>
						<h3 class="mt-3 font-serif text-[30px] leading-tight hh-ink"><?php echo esc_html( $p[0] ); ?></h3>
						<p class="mt-3 flex-1 text-[15.5px] leading-relaxed hh-muted"><?php echo esc_html( $p[1] ); ?></p>
						<p class="mt-5 border-t hh-rule pt-4 text-[13.5px] font-semibold text-[#0F2A5C]"><?php echo esc_html( $p[2] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<div class="hh-reveal hh-sapphire mt-6 rounded-[1.75rem] p-7 sm:p-8">
			<p class="font-serif text-[22px] leading-snug">After surgery, the first phase is Protect instead of Settle.</p>
			<p class="mt-2 max-w-[70ch] text-[15.5px] leading-relaxed text-white/80">We follow your surgeon’s precautions, control pain and swelling, and start safe early movement. You move on when your surgeon’s early milestones are met.</p>
		</div>
	</div>
</section>
