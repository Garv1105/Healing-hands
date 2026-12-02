<?php
/**
 * "Questions before you book": the tabbed FAQ box, markup copied from the draft's FaqSection.tsx (visual match step 4).
 * Every answer is in the HTML (one panel each); the generic [data-tabs] script in assets/js/main.js switches them.
 * Wording: inc/home.json (clinicData.ts FAQS).
 */
$faqs = hh_home_data()['faqs'];
foreach ( HH_FAQ_EXTRA as [ $at, $q, $a ] ) array_splice( $faqs, $at, 0, [ [ 'question' => $q, 'answer' => $a ] ] ); // inc/data.php, 2 Dec 2026
$n    = count( $faqs );
?>
<section id="faqs" class="scroll-mt-28 py-20 sm:py-24">
	<div class="max-w-[1240px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="hh-reveal mb-8 text-center">
			<p class="font-mono text-[11.5px] uppercase tracking-[0.16em] text-[#1E4E9C]">✦ Before your visit</p>
			<h2 class="mt-3 font-serif text-[clamp(1.9rem,3.2vw,2.6rem)] leading-tight tracking-[-0.015em] text-[#0B1B3A]">Questions before you book</h2>
		</div>

		<div class="hh-reveal" style="transition-delay:60ms">
			<div data-tabs class="rounded-3xl p-5 sm:p-8 border backdrop-blur-xl bg-white/70 border-[#0B1B3A]/10 shadow-[0_30px_80px_-40px_rgba(15,42,92,0.35)]">
				<div class="grid gap-5 md:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] md:gap-8">
					<div role="tablist" aria-label="Frequently asked questions" aria-orientation="vertical" class="-mx-5 px-5 md:mx-0 md:px-0 flex gap-2 overflow-x-auto md:flex-col md:gap-0.5 md:overflow-visible [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
						<?php foreach ( $faqs as $i => $f ) : ?>
							<button id="faq-tab-<?php echo $i; ?>" role="tab" type="button" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" aria-controls="faq-panel-<?php echo $i; ?>" tabindex="<?php echo $i ? '-1' : '0'; ?>" class="group relative flex shrink-0 items-baseline gap-3 text-left cursor-pointer transition-colors duration-300 whitespace-nowrap rounded-full border px-4 py-2 md:whitespace-normal md:rounded-xl md:border-0 md:py-2.5 md:pl-5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3D7BE0] border-[#0B1B3A]/10 text-[#263247] hover:bg-[#0B1B3A]/[0.05] hover:text-[#0B1B3A] aria-selected:bg-[#3D7BE0]/12 aria-selected:border-[#3D7BE0]/45 aria-selected:text-[#0F2F6B]">
								<span aria-hidden="true" class="absolute left-1.5 top-2.5 bottom-2.5 hidden w-[3px] rounded-full bg-[#3D7BE0] transition-opacity duration-300 md:block opacity-0 group-aria-selected:opacity-100"></span>
								<span class="hidden md:inline font-mono text-[11.5px] tabular-nums text-[#1E4E9C]"><?php printf( '%02d', $i + 1 ); ?></span>
								<span class="text-[14px] md:text-[15.5px] font-medium leading-snug"><?php echo esc_html( $f['question'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="rounded-2xl border border-[#0B1B3A]/8 bg-[#F4F1EA]/80 p-6 sm:p-8 md:p-10 flex flex-col">
						<?php foreach ( $faqs as $i => $f ) : ?>
							<div id="faq-panel-<?php echo $i; ?>" role="tabpanel" aria-labelledby="faq-tab-<?php echo $i; ?>"<?php echo $i ? ' hidden' : ''; ?> class="hh-panel min-h-[14rem]">
								<p class="font-mono text-[11px] uppercase tracking-[0.16em] text-[#1E4E9C] tabular-nums">Question <?php printf( '%02d / %02d', $i + 1, $n ); ?></p>
								<h3 class="mt-3 font-serif text-[clamp(1.5rem,2.4vw,2rem)] leading-tight tracking-[-0.01em] text-[#0B1B3A]"><?php echo esc_html( $f['question'] ); ?></h3>
								<p class="mt-5 text-[17px] sm:text-[18.5px] leading-[1.75] text-[#263247]"><?php echo hh_inline( $f['answer'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
