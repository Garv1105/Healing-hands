<?php
/**
 * Book appointment: intro and the site's existing CF7 form "Physiotherapy Near Me" (keeps its thank-you redirect,
 * styled by .hh-form), then the rest of the page (what happens next, cancellation and package policy, FAQ).
 */
$c    = hh_split_content( true );
$form = function_exists( 'wpcf7_get_contact_form_by_title' ) ? wpcf7_get_contact_form_by_title( 'Physiotherapy Near Me' ) : null;
?>
<main id="main">
	<section class="hh-wrap grid items-start gap-12 pt-12 pb-16 lg:grid-cols-12 lg:pt-16">
		<div class="lg:col-span-6">
			<nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-muted"><a class="hover:text-primary-container" href="<?php echo hh_url( '/' ); ?>">Home</a></nav>
			<h1 class="hh-title text-[clamp(2.5rem,5.2vw,4.4rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mt-6"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
			<p class="mt-6 text-[15.5px] text-text-muted">Prefer to talk? Call <a class="font-semibold text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>"><?php echo esc_html( HH_PHONE_DISPLAY ); ?></a> or <a class="font-semibold text-primary-container" href="https://wa.me/<?php echo esc_attr( HH_WHATSAPP ); ?>" target="_blank" rel="noopener">WhatsApp us</a>.</p>
		</div>
		<div class="lg:col-span-6">
			<div class="hh-form-stack rounded-[2rem] border border-border-subtle bg-white/95 p-6 sm:p-8 shadow-[0_40px_80px_-40px_rgba(11,27,58,0.45)]">
				<p class="font-serif text-[24px]">Get a Call Back</p>
				<?php if ( $form ) : ?>
					<?php echo do_shortcode( '[contact-form-7 id="' . $form->id() . '" html_class="hh-form"]' ); ?>
				<?php else : ?>
					<p class="mt-3 text-text-muted">Call or WhatsApp <a class="font-semibold text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>"><?php echo esc_html( HH_PHONE_DISPLAY ); ?></a> to book.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php if ( $c['steps'] ) : ?>
		<section class="hh-wrap pb-20">
			<div class="hh-band rounded-[2.25rem] px-6 py-12 sm:px-10 lg:px-14 lg:py-16">
				<h2 class="font-serif text-[clamp(1.9rem,3.4vw,3rem)] leading-[1.08] text-white"><?php echo esc_html( $c['steps_heading'] ?: 'What happens after you book' ); ?></h2>
				<div class="hh-band-steps mt-10"><?php echo $c['steps']; // rendered by scripts/wp-push.mjs ?></div>
			</div>
		</section>
	<?php endif; ?>
	<section class="hh-wrap pb-24"><article class="hh-prose mx-auto max-w-[820px]"><?php echo $c['body']; // filtered content ?></article></section>
</main>
