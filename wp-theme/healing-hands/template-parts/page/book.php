<?php
/**
 * Book appointment: the draft's BookPage (pages/templates-clinic.tsx): centred title, intro, branch buttons, then the
 * article. The draft's booking flow has no backend, so the site's existing CF7 form "Physiotherapy Near Me" (keeps its
 * thank-you redirect) sits under the intro, in the homepage booking card's style (.hh-form-line).
 */
$c    = hh_split_content();
$form = function_exists( 'wpcf7_get_contact_form_by_title' ) ? wpcf7_get_contact_form_by_title( 'Physiotherapy Near Me' ) : null;
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-4 text-center lg:pt-20">
		<div class="hh-enter mx-auto max-w-[860px]">
			<?php echo hh_crumbs( null, false, true ); ?>
			<h1 class="hh-title text-[clamp(3rem,7vw,6rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mx-auto mt-6"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
			<div role="group" aria-label="Our Branches" class="mt-9 flex flex-wrap justify-center gap-3">
				<?php foreach ( hh_home_data()['clinics'] as $cl ) : ?><a href="#appointment-booking" class="hh-btn hh-btn-ghost"><?php echo esc_html( $cl['name'] ); ?></a><?php endforeach; ?>
			</div>
		</div>
	</header>
	<section class="hh-wrap pt-12 pb-4">
		<div id="appointment-booking" class="mx-auto max-w-[860px] scroll-mt-28 space-y-9 rounded-3xl border p-6 sm:p-9 backdrop-blur-xl border-[#0B1B3A]/10 bg-white/65 shadow-[0_30px_80px_-45px_rgba(15,42,92,0.35)]">
			<div>
				<p class="mb-3 block font-mono text-[11px] uppercase tracking-[0.14em] text-[#55627A]">Patient information</p>
				<h2 class="font-serif text-[24px] text-[#0B1B3A]">Get a Call Back</h2>
			</div>
			<?php if ( $form ) : ?>
				<div class="hh-form-line"><?php echo do_shortcode( '[contact-form-7 id="' . $form->id() . '" html_class="hh-form"]' ); ?></div>
			<?php else : ?>
				<p class="text-[15px] text-[#3A4558]">Call or WhatsApp <a class="font-semibold text-[#0F2A5C]" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>">888 444 7808</a> to book.</p>
			<?php endif; ?>
			<div class="border-t border-[#0B1B3A]/10 pt-7 text-center">
				<p class="text-[14px] hh-muted">Prefer to book by chat or phone?</p>
				<div class="mt-4 flex flex-wrap justify-center gap-3">
					<a href="<?php echo esc_url( hh_wa_url( 'Hi, I’d like to book a physiotherapy appointment.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hh-wa inline-flex min-h-12 items-center gap-2.5 rounded-full px-6 text-[15px] font-semibold"><?php echo hh_wa_icon( 'h-5 w-5' ); ?> Book on WhatsApp</a>
					<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hh-btn hh-btn-ghost"><?php echo hh_lucide( 'phone', 'h-4 w-4' ); ?> Call 888 444 7808</a>
				</div>
			</div>
		</div>
	</section>
	<?php if ( trim( wp_strip_all_tags( $c['body'] ) ) ) : ?>
		<section class="hh-wrap pt-12 pb-24"><article class="hh-article mx-auto max-w-[860px]"><?php echo $c['body']; // filtered content ?></article></section>
	<?php endif; ?>
</main>
