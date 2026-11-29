<?php
/** The four phases of every plan (draft CarePhases.tsx; the site's own wording from its landing pages). */
$phases = [
	[ 'Settle', 'Calm the pain and swelling with hands-on therapy, dry needling, taping or electrotherapy, while keeping you moving safely.', 'Move on when pain is under control' ],
	[ 'Rebuild', 'Restore range of movement and strength, and fix the weak link that caused the problem.', 'Move on when you move freely without pain' ],
	[ 'Load', 'Build up to the real demands of your day: stairs, long sitting, lifting, work and exercise.', 'Move on when daily tasks feel normal' ],
	[ 'Return', 'Back to your full routine, with a simple home plan so the problem doesn’t come back.', 'Goal: pain-free, confident, independent' ],
];
?>
<section id="phases" class="hh-wrap pb-20" aria-labelledby="phases-title">
	<div class="max-w-[760px]">
		<p class="hh-eyebrow">How your recovery is planned</p>
		<h2 id="phases-title" class="hh-h2 mt-3">Four phases. You move on only when you’re ready.</h2>
		<p class="mt-5 text-[16.5px] leading-relaxed text-text-muted">After your assessment, your plan follows the same four phases, so you always know where you are and what comes next. There is no fixed number of sessions: your physiotherapist reviews your progress and adjusts the plan as you go.</p>
	</div>
	<ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
		<?php foreach ( $phases as $i => [ $name, $goal, $next ] ) : ?>
			<li class="flex flex-col rounded-[1.75rem] border border-border-subtle bg-white/85 p-6">
				<span class="text-[12px] font-semibold uppercase tracking-[0.14em] text-primary-container">Phase <?php echo $i + 1; ?></span>
				<h3 class="mt-3 font-serif text-[28px]"><?php echo esc_html( $name ); ?></h3>
				<p class="mt-3 flex-1 text-[15px] leading-relaxed text-text-muted"><?php echo esc_html( $goal ); ?></p>
				<p class="mt-5 border-t border-border-subtle pt-4 text-[13.5px] font-semibold text-forest-rich"><?php echo esc_html( $next ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>
	<div class="mt-6 rounded-[1.75rem] bg-sage-tint p-6">
		<p class="font-semibold text-forest-rich">After surgery, the first phase is Protect instead of Settle.</p>
		<p class="mt-2 text-[15px] text-text-muted">We follow your surgeon’s precautions, control pain and swelling, and start safe early movement. You move on when your surgeon’s early milestones are met.</p>
	</div>
</section>
