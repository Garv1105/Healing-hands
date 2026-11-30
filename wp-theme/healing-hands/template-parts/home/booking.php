<?php
/**
 * "Plan your visit": the draft's BookingSection.tsx layout and styles (visual match step 4) around the site's real
 * form, CF7 "Physiotherapy Near Me" (name, email, phone; keeps its thank-you redirect). The draft's branch/date/time
 * pickers had no backend, and adding fields would change the live form, so they are left out; the right card lists
 * the three branches instead of the draft's live summary.
 */
$form    = function_exists( 'wpcf7_get_contact_form_by_title' ) ? wpcf7_get_contact_form_by_title( 'Physiotherapy Near Me' ) : null;
$clinics = hh_home_data()['clinics'];
$label   = 'mb-3 block font-mono text-[11px] uppercase tracking-[0.14em] text-[#55627A]';
?>
<section id="book" class="scroll-mt-28 py-20 sm:py-28">
	<div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="hh-reveal mb-10 max-w-2xl">
			<p class="font-mono text-[11.5px] uppercase tracking-[0.16em] text-[#1E4E9C]">✦ Book an appointment</p>
			<h2 class="mt-3 font-serif text-[clamp(1.9rem,3.2vw,2.75rem)] leading-tight tracking-[-0.015em] text-[#0B1B3A]">Plan your visit</h2>
		</div>

		<div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:gap-10">
			<div class="hh-reveal">
				<div id="booking" class="space-y-9 rounded-3xl border p-6 sm:p-9 backdrop-blur-xl border-[#0B1B3A]/10 bg-white/65 shadow-[0_30px_80px_-45px_rgba(15,42,92,0.35)]">
					<div>
						<p class="<?php echo $label; ?>">Patient information</p>
						<h3 class="font-serif text-[24px] text-[#0B1B3A]">Get a Call Back</h3>
					</div>
					<?php if ( $form ) : ?>
						<div class="hh-form-line"><?php echo do_shortcode( '[contact-form-7 id="' . $form->id() . '" html_class="hh-form"]' ); ?></div>
					<?php else : ?>
						<p class="text-[15px] text-[#3A4558]">Call or WhatsApp <a class="font-semibold text-[#0F2A5C]" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>">888 444 7808</a> to book.</p>
					<?php endif; ?>
				</div>
			</div>

			<div class="hh-reveal lg:sticky lg:top-28" style="transition-delay:80ms">
				<aside class="rounded-3xl border p-6 sm:p-8 transition-all duration-300 border-[#0B1B3A]/10 bg-white/80 shadow-[0_30px_80px_-45px_rgba(15,42,92,0.35)] backdrop-blur-xl">
					<h3 class="font-serif text-[24px] text-[#0B1B3A]">Your appointment</h3>
					<ul class="mt-3 divide-y divide-[#0B1B3A]/[0.07]">
						<?php foreach ( $clinics as $c ) : ?>
							<li class="flex items-start gap-3.5 py-3.5">
								<span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#0B1B3A]/[0.06] text-[#7A8499]" aria-hidden="true"><?php echo hh_lucide( 'map-pin', 'h-4 w-4' ); ?></span>
								<div class="min-w-0">
									<p class="text-[12px] font-medium text-[#55627A]"><?php echo esc_html( $c['shortName'] ); ?></p>
									<p class="mt-0.5 text-[15px] leading-snug font-medium text-[#0B1B3A]"><?php echo esc_html( $c['address'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
					<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full px-5 py-3.5 text-[14.5px] font-semibold transition-all duration-300 bg-[#0F52BA] text-white hover:bg-[#0C4499]">Book Appointment <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a>
					<p class="mt-3 text-center text-[12.5px] text-[#55627A]">Prefer to talk? Call <a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="font-medium text-[#0F2A5C] hover:underline">888 444 7808</a></p>
				</aside>
			</div>
		</div>
	</div>
</section>
