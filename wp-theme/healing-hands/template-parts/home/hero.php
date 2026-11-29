<?php
/**
 * Homepage hero (draft: design/ai-studio/src/components/HeroSection.tsx). The page's only H1. Photos are the
 * responsive WebP set; the LCP image is preloaded in functions.php. Trust figures (rating, reviews, patients) show
 * only once confirmed (HH_TRUST in inc/data.php); "Since 2017" is confirmed by the clinic (29 Nov 2026).
 */
$img   = get_template_directory_uri() . '/assets/img/';
$set   = fn( $n, $ws ) => implode( ', ', array_map( fn( $w ) => "{$img}{$n}-{$w}.webp {$w}w", $ws ) );
$proof = array_merge(
	array_filter( HH_TRUST ),
	[
		'Since 2017'  => 'Physiotherapy in JP Nagar, Jayanagar and BTM Layout, plus home visits',
		'No referral' => 'Book directly. You don’t need a diagnosis to come in',
	]
);
?>
<section id="top" class="relative overflow-x-clip pt-6 sm:pt-10 pb-16 sm:pb-20">
	<div class="hh-wrap">
		<div class="grid items-center gap-12 lg:grid-cols-12">
			<div class="lg:col-span-6">
				<p class="mb-6 flex flex-wrap items-center gap-2 text-[13px] font-semibold text-primary-container">
					<span>Bengaluru</span><span aria-hidden="true">·</span><span class="text-text-muted font-medium">Physiotherapy in JP Nagar · Jayanagar · BTM Layout</span>
				</p>
				<div class="rounded-[2rem] bg-canvas-ivory/70 backdrop-blur-sm">
					<h1 class="hh-title text-[clamp(2.6rem,5.6vw,5rem)]">Physiotherapy in Bangalore that starts with what you want <em class="italic text-primary-container">back</em>.</h1>
					<p class="hh-lede mt-6">Sleeping through the night, the stairs at home, a full day at your desk, your next match. Our physiotherapists find what is causing the pain, explain it in plain words and give you a clear plan, at one of three clinics in South Bangalore or at home.</p>
				</div>
				<div class="mt-8 flex flex-wrap gap-3">
					<a class="hh-btn" href="<?php echo hh_url( HH_BOOK_URL ); ?>">Book an appointment <span aria-hidden="true">→</span></a>
					<a class="hh-btn-ghost" href="#symptoms">Find care for my problem</a>
				</div>
				<p class="mt-6 flex flex-wrap gap-x-2 gap-y-1 text-[13.5px] text-text-muted">
					<span>No referral needed</span><span aria-hidden="true">·</span><span>You don’t need a diagnosis to book</span><span aria-hidden="true">·</span><a class="hover:text-primary-container" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>">Call or WhatsApp <?php echo esc_html( HH_PHONE_DISPLAY ); ?></a>
				</p>
			</div>
			<div class="relative lg:col-span-6">
				<div class="absolute -top-3 right-0 hidden h-[68%] w-[74%] overflow-hidden rounded-[2rem] border border-border-subtle sm:block" aria-hidden="true">
					<img class="h-full w-full object-cover opacity-90" src="<?php echo esc_url( $img . 'hero-courtyard-1376.webp' ); ?>" srcset="<?php echo esc_attr( $set( 'hero-courtyard', [ 640, 1024, 1376 ] ) ); ?>" sizes="(min-width: 1024px) 36vw, 70vw" width="1376" height="768" alt="" loading="lazy" decoding="async">
				</div>
				<div class="relative overflow-hidden rounded-[2.5rem_1rem_2.5rem_1rem] border border-border-subtle shadow-[0_24px_56px_-18px_rgba(15,42,92,0.18)] sm:mt-14 sm:w-[88%]">
					<img class="aspect-[4/3] w-full object-cover" src="<?php echo esc_url( $img . 'hero-care-1200.webp' ); ?>" srcset="<?php echo esc_attr( $set( 'hero-care', [ 640, 1024, 1200 ] ) ); ?>" sizes="(min-width: 1024px) 44vw, (min-width: 640px) 80vw, 100vw" width="1200" height="896" alt="Physiotherapist giving hands-on treatment to a patient's neck and shoulder" fetchpriority="high" decoding="async">
					<div class="absolute bottom-4 left-4 right-4 rounded-2xl bg-white/85 px-4 py-3.5 backdrop-blur sm:right-auto sm:max-w-[360px]">
						<p class="text-[12px] font-semibold tracking-[0.02em] text-secondary">One-to-one care</p>
						<p class="mt-1 text-[14px] text-text-ink">Hands-on care for relief, exercise for lasting change</p>
					</div>
				</div>
			</div>
		</div>
		<dl class="mt-12 grid grid-cols-1 gap-6 border-t border-border-subtle pt-8 sm:mt-16 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
			<?php foreach ( $proof as $value => $label ) : ?>
				<div><dt class="font-serif text-[28px] leading-tight text-forest-rich sm:text-[32px]"><?php echo esc_html( $value ); ?></dt><dd class="mt-1 text-[14px] leading-[1.55] text-text-muted"><?php echo esc_html( $label ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
