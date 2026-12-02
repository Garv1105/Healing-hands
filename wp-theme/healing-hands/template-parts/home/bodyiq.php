<?php
/**
 * BodyIQ "coming soon" teaser on the homepage (owner's request, 2 Dec 2026): one band only. "How BodyIQ works" leads
 * to the full page (/bodyiq/: journey, tests, results, FAQ and the waitlist form). Wording: hh_bodyiq() in inc/data.php.
 */
$q    = hh_bodyiq();
$live = HH_BODYIQ_LIVE;
$page = home_url( '/bodyiq/' );
?>
<section id="bodyiq" aria-labelledby="bodyiq-title" class="scroll-mt-28 py-20 sm:py-28">
	<div class="hh-wrap">
		<div class="hh-reveal rounded-[2rem] bg-[#0F2A5C] p-6 sm:p-10 lg:p-14 text-[#EEF2FA] shadow-[0_30px_80px_-40px_rgba(15,42,92,0.6)]">
			<div class="grid gap-10 lg:grid-cols-12 lg:gap-12 items-start">
				<div class="lg:col-span-7 space-y-6">
					<p class="inline-flex items-center gap-2.5 font-mono text-[11.5px] font-semibold uppercase tracking-[0.14em] text-[#F59A47]">
						<span class="h-2 w-2 rounded-full bg-[#F07F2C] shadow-[0_0_0_4px_rgba(240,127,44,0.22)]" aria-hidden="true"></span>
						<?php echo $live ? 'New at Healing Hands · BodyIQ' : 'Coming soon from Healing Hands · BodyIQ'; ?>
					</p>
					<h2 id="bodyiq-title" class="font-serif text-[clamp(1.9rem,3.4vw,2.9rem)] leading-[1.15] tracking-[-0.015em] text-[#FBF9F5] text-balance">
						<?php echo esc_html( $q['h2'][0] ); ?><em class="italic font-normal text-[#9FC0F5]"><?php echo esc_html( $q['h2'][1] ); ?></em>
					</h2>
					<p class="max-w-[60ch] text-[16px] sm:text-[17px] leading-[1.7] text-[#C6D2EA]"><?php echo esc_html( $q['lede'] ); ?></p>
					<ul class="grid gap-3 sm:grid-cols-2">
						<?php foreach ( $q['benefits'] as $b ) : ?>
							<li class="rounded-2xl border border-white/12 bg-white/[0.06] p-4">
								<p class="text-[15px] font-semibold text-[#FBF9F5]"><?php echo esc_html( $b[0] ); ?></p>
								<p class="mt-1 text-[14px] leading-[1.5] text-[#B7C4E0]"><?php echo esc_html( $b[1] ); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="flex flex-wrap gap-3 pt-1">
						<a href="<?php echo esc_url( $page ); ?>" class="group inline-flex items-center gap-2 rounded-full bg-[#FBF9F5] px-6 py-3.5 text-[14px] font-semibold text-[#0F2A5C] hover:bg-white">How BodyIQ works <?php echo hh_lucide( 'arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-1' ); ?></a>
						<?php if ( ! $live ) : ?>
							<a href="<?php echo esc_url( $page . '#waitlist' ); ?>" class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-white/40 px-6 py-3.5 text-[14px] font-semibold text-[#FBF9F5] hover:bg-white/10">Join the waitlist</a>
						<?php endif; ?>
					</div>
				</div>
				<?php get_template_part( 'template-parts/blocks/bodyiq-card', null, [ 'class' => 'lg:col-span-5' ] ); ?>
			</div>
		</div>
	</div>
</section>
