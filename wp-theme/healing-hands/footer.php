<?php
/**
 * Footer + support hub: markup copied from the draft's SiteFooter.tsx and SupportHub.tsx (visual match step 3).
 * Hub buttons are links here: "Call & Booking" dials the clinic, "Options" goes to the booking page.
 */
$branches = [
	'jp-nagar'   => '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/',
	'jayanagar'  => '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/',
	'btm-layout' => '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/',
];
$glass = 'bg-white/50 backdrop-blur-lg border border-white/60 shadow-sm';
?>
<footer class="relative">
	<div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12">
		<div class="border-t border-[#E5E1D8] pt-12 pb-10 grid grid-cols-1 gap-10 md:grid-cols-12">
			<div class="md:col-span-4 space-y-3">
				<p class="font-serif text-[24px] tracking-[-0.015em] text-[#0E1A2B]">Healing Hands</p>
				<p class="text-[13.5px] leading-relaxed text-[#55627A] max-w-[36ch]">Healing Hands Advanced Physiotherapy Clinic, Bangalore.</p>
				<p class="text-[13.5px] text-[#55627A] tabular-nums">
					<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="text-[#0F2A5C] font-medium hover:underline underline-offset-4">+ (91) 888 - 444 - 7808</a>
					<span aria-hidden="true" class="mx-2">·</span>
					<a href="tel:+91<?php echo esc_attr( HH_PHONE_ALT ); ?>" aria-label="Alternate number <?php echo esc_attr( HH_PHONE_ALT_DISPLAY ); ?>" class="hover:underline underline-offset-4"><?php echo esc_html( HH_PHONE_ALT_DISPLAY ); ?></a>
					<span aria-hidden="true" class="mx-2">·</span>
					<a href="mailto:Healinghandsblr@gmail.com" class="hover:underline underline-offset-4">Healinghandsblr@gmail.com</a>
				</p>
			</div>

			<nav aria-label="Footer" class="md:col-span-2">
				<p class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#55627A] mb-3">Explore</p>
				<ul class="space-y-2 text-[14px]">
					<?php foreach ( [ 'services' => 'Services', 'symptoms' => 'Symptom Map', 'clinics' => 'Clinics', 'faqs' => 'FAQs', 'book' => 'Book an Appointment' ] as $id => $label ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/#' . $id ) ); ?>" class="text-[#0E1A2B] opacity-80 hover:opacity-100 transition-opacity"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<nav aria-label="Pages" class="md:col-span-3">
				<p class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#55627A] mb-3">Pages</p>
				<ul class="grid grid-cols-2 gap-x-4 gap-y-2 text-[14px]">
					<?php foreach ( [ '/about-us/' => 'About Us', '/our-team/' => 'Our Team', '/services/' => 'Services', '/therapies/' => 'Therapies', '/symptoms/' => 'Symptoms', '/blog/' => 'Blogs', '/faq-page/' => 'FAQ', '/careers/' => 'Careers', '/contact-us/' => 'Contact Us', '/privacy-policy/' => 'Privacy Policy' ] as $href => $label ) : ?>
						<li><a href="<?php echo esc_url( home_url( $href ) ); ?>" class="text-[#0E1A2B] opacity-80 hover:opacity-100 transition-opacity"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="md:col-span-3">
				<p class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#55627A] mb-3">Branches</p>
				<ul class="space-y-2 text-[14px]">
					<?php foreach ( hh_home_data()['clinics'] as $loc ) : ?>
						<li class="text-[#0E1A2B]">
							<a href="<?php echo esc_url( home_url( $branches[ $loc['id'] ] ?? '/bangalore/' ) ); ?>" class="hover:underline underline-offset-4"><?php echo esc_html( $loc['shortName'] ); ?></a>
							<span class="text-[#55627A]"> · <?php echo esc_html( $loc['neighbourhood'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="border-t border-[#E5E1D8] py-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between text-[12px] text-[#55627A]">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Healing Hands Advanced Physiotherapy Clinic</p>
			<p class="opacity-80">3D anatomy: BodyParts3D &copy; DBCLS, <a href="https://creativecommons.org/licenses/by-sa/2.1/jp/deed.en" class="underline underline-offset-2">CC BY-SA 2.1 JP</a></p>
		</div>
	</div>
</footer>

<?php // Support hub: starts as the round button; main.js opens it on the homepage until the first scroll. ?>
<button type="button" data-hub-open aria-label="Open Quick Booking &amp; Support Hub" class="<?php echo $glass; ?> fixed bottom-6 right-6 z-40 grid place-items-center w-14 h-14 rounded-full text-[#0F2A5C] hover:text-[#4F79B8] transition-colors cursor-pointer">
	<?php echo hh_lucide( 'message-circle', 'w-5 h-5' ); ?>
</button>
<aside id="support-hub" hidden aria-label="Quick Booking &amp; Support Hub" class="<?php echo $glass; ?> fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 w-[min(17rem,calc(100vw-2rem))] rounded-3xl p-5 text-[#0F2A5C]">
	<button type="button" data-hub-close aria-label="Minimise hub" class="absolute top-3 right-3 grid place-items-center w-8 h-8 rounded-full text-[#0F2A5C]/60 hover:text-[#0F2A5C] hover:bg-[#0F52BA]/5 transition-colors cursor-pointer">
		<?php echo hh_lucide( 'x', 'w-4 h-4' ); ?>
	</button>
	<p class="pr-8 font-serif text-lg leading-snug">Quick Booking &amp; Support Hub</p>
	<div class="mt-4 grid gap-2">
		<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F52BA] text-[#FBF9F5] border border-transparent px-4 py-2.5 text-sm font-semibold hover:bg-[#0C4499] transition-colors">
			<?php echo hh_lucide( 'phone' ); ?> Call 888 444 7808
		</a>
		<a href="<?php echo esc_url( hh_wa_url( 'Hi, I’d like to book a physiotherapy appointment.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hh-wa inline-flex items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold"><?php echo hh_wa_icon( 'h-4 w-4' ); ?> WhatsApp us</a>
		<a <?php echo hh_booking_attrs(); ?> class="inline-flex items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-medium text-[#0F2A5C]/75 hover:text-[#0F2A5C] hover:bg-[#0F52BA]/5 transition-colors">
			<?php echo hh_lucide( 'calendar-check' ); ?> Book online
		</a>
	</div>
</aside>
</div>
<?php wp_footer(); ?>
</body>
</html>
