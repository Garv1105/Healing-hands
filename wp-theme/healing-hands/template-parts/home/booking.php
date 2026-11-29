<?php
/**
 * "Plan your visit": the site's existing CF7 form "Physiotherapy Near Me" (Get a Call Back, keeps its thank-you
 * redirect) next to the three clinics (draft BookingSection.tsx layout; its own form is not ported).
 */
$form = function_exists( 'wpcf7_get_contact_form_by_title' ) ? wpcf7_get_contact_form_by_title( 'Physiotherapy Near Me' ) : null;
?>
<section id="booking" class="hh-wrap pb-24" aria-labelledby="booking-title">
	<p class="hh-eyebrow">Book an appointment</p>
	<h2 id="booking-title" class="hh-h2 mt-3">Plan your visit</h2>
	<div class="mt-10 grid gap-8 lg:grid-cols-12">
		<div class="hh-form-stack rounded-[2rem] border border-border-subtle bg-white/95 p-6 sm:p-8 lg:col-span-7">
			<p class="font-serif text-[24px]">Get a Call Back</p>
			<?php if ( $form ) : echo do_shortcode( '[contact-form-7 id="' . $form->id() . '" html_class="hh-form"]' ); else : ?>
				<p class="mt-3 text-text-muted">Call or WhatsApp <a class="font-semibold text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>"><?php echo esc_html( HH_PHONE_DISPLAY ); ?></a> to book.</p>
			<?php endif; ?>
		</div>
		<ul class="grid gap-4 lg:col-span-5">
			<?php foreach ( hh_branches() as $b ) : ?>
				<li class="rounded-[1.5rem] border border-border-subtle bg-white/85 p-5">
					<a class="font-serif text-[20px] hover:text-primary-container" href="<?php echo hh_url( $b['page'] ); ?>"><?php echo esc_html( $b['name'] ); ?></a>
					<p class="mt-1 text-[14px] text-text-muted"><?php echo esc_html( implode( ' ', $b['address'] ) ); ?></p>
				</li>
			<?php endforeach; ?>
			<li class="rounded-[1.5rem] bg-sage-tint p-5 text-[14.5px]">Prefer to talk? Call <a class="font-semibold text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>"><?php echo esc_html( HH_PHONE_DISPLAY ); ?></a> or <a class="font-semibold text-primary-container" href="https://wa.me/<?php echo esc_attr( HH_WHATSAPP ); ?>" target="_blank" rel="noopener">WhatsApp us</a>.</li>
		</ul>
	</div>
</section>
