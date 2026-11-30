<?php /* The draft's BotanicalDivider (Reveal.tsx): a wavy line that draws itself in view (.hh-draw in main.css/main.js). */ ?>
<div class="hh-draw w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12 py-2 overflow-hidden pointer-events-none select-none" aria-hidden="true">
	<svg viewBox="0 0 1200 56" fill="none" class="w-full h-10 sm:h-12 text-[#4F79B8]/35 <?php echo empty( $args['flip'] ) ? '' : 'scale-x-[-1]'; ?>" preserveAspectRatio="none">
		<path class="hh-draw-line" d="M0 32 C 220 8, 410 50, 620 26 C 830 2, 990 44, 1200 20" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
		<path class="hh-draw-leaf" d="M588 28 C 600 14, 616 12, 628 19 C 616 27, 601 29, 588 28 Z" stroke="#0F52BA" stroke-opacity="0.32" stroke-width="1.1" fill="#E3ECFA" fill-opacity="0.5"/>
	</svg>
</div>
