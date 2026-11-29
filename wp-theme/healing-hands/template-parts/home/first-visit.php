<?php
/** "Your first visit": Listen / Assess / Plan (draft ProcessRipple.tsx; its WebGL ripple is not ported in v1). */
$acts = [
	'Listen' => 'We start with what you’ve had to stop doing.',
	'Assess' => 'Then we find what’s really causing it.',
	'Plan'   => 'You leave with a clear plan and your first steps.',
];
?>
<section id="process" class="hh-wrap pb-20" aria-labelledby="process-title">
	<div class="rounded-[2.5rem] bg-[#0B1B3A] px-6 py-14 text-[#FBF9F5] sm:px-12 lg:px-16 lg:py-20">
		<h2 id="process-title" class="font-serif text-[clamp(2rem,4vw,3.4rem)] leading-[1.05]">Your first visit</h2>
		<ol class="mt-12 grid gap-10 lg:grid-cols-3">
			<?php $i = 0; foreach ( $acts as $label => $text ) : ?>
				<li class="border-t border-white/20 pt-6">
					<span class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#7FB2FF]"><?php printf( '%02d · %s', ++$i, esc_html( $label ) ); ?></span>
					<p class="mt-4 font-serif text-[clamp(1.5rem,2.4vw,2.1rem)] leading-[1.2]"><?php echo esc_html( $text ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
