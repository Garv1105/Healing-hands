<?php
/**
 * One full clinic card (photo, name, address, hours, phone, book button): the homepage "Choose your clinic" cards and
 * the stacked cards on /bangalore/. $args: c (a clinics row from inc/home.json), i (0-based), n (count), book (button URL).
 * The lead clinician and access notes stay hidden until the clinic confirms them (HH_CLINIC_DETAILS).
 */
defined( 'HH_CLINIC_DETAILS' ) || define( 'HH_CLINIC_DETAILS', false );
[ 'c' => $c, 'i' => $i, 'n' => $n, 'book' => $book ] = $args;
$pages = [
	'jp-nagar'   => '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/',
	'jayanagar'  => '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/',
	'btm-layout' => '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/',
];
?>
<article class="grid h-full grid-cols-1 overflow-hidden rounded-[2rem] border border-[#E5E1D8] bg-white shadow-[0_30px_80px_-40px_rgba(11,27,58,0.45)] md:grid-cols-12">
									<div data-clinic-photo class="relative overflow-hidden md:col-span-7 min-h-[190px] sm:min-h-[340px] md:min-h-[460px]">
										<?php echo hh_frame( [ 'src' => home_url( preg_replace( '#^/u/#', '/wp-content/uploads/', $c['image'] ) ), 'alt' => $c['name'], 'class' => 'absolute inset-0 h-full w-full', 'width' => 1200, 'height' => 900 ] ); ?>
										<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B1B3A]/55 via-transparent to-transparent"></div>
										<div class="absolute left-6 top-6 rounded-full bg-white/90 px-3.5 py-1.5 font-mono text-[12px] font-semibold tabular-nums text-[#0B1B3A] backdrop-blur-sm"><?php printf( '%02d / %02d', $i + 1, $n ); ?></div>
										<p class="absolute bottom-6 left-6 right-6 font-serif text-[clamp(1.8rem,3vw,2.6rem)] leading-none text-white"><?php echo esc_html( $c['shortName'] ); ?></p>
									</div>

									<div class="flex flex-col justify-between gap-5 p-6 sm:p-8 md:col-span-5">
										<div class="space-y-4">
											<div>
												<p class="text-[12.5px] font-medium text-[#0F52BA]"><?php echo esc_html( $c['neighbourhood'] ); ?></p>
												<h3 class="mt-1 font-serif text-[26px] leading-tight text-[#0E1A2B]"><a href="<?php echo esc_url( home_url( $pages[ $c['id'] ] ?? '/bangalore/' ) ); ?>" class="hover:underline underline-offset-4"><?php echo esc_html( $c['name'] ); ?></a></h3>
												<?php if ( HH_CLINIC_DETAILS ) : ?><p class="mt-1 text-[13px] text-[#55627A]">Clinical Lead: <?php echo esc_html( $c['leadClinician'] ); ?></p><?php endif; ?>
											</div>
											<div class="space-y-3 border-t border-[#E5E1D8] pt-4 text-[14px]">
												<div class="flex items-start gap-3">
													<?php echo hh_lucide( 'map-pin', 'mt-1 h-4 w-4 shrink-0 text-[#0F52BA]' ); ?>
													<div>
														<p class="font-medium leading-snug text-[#0E1A2B]"><?php echo esc_html( $c['address'] ); ?></p>
														<?php if ( ! empty( $c['landmark'] ) ) : ?><p class="mt-0.5 text-[12.5px] text-[#55627A]"><?php echo esc_html( $c['landmark'] ); ?></p><?php endif; ?>
													</div>
												</div>
												<div class="flex items-start gap-3 tabular-nums">
														<?php echo hh_lucide( 'clock', 'mt-1 h-4 w-4 shrink-0 text-[#0F52BA]' ); ?>
														<p class="font-medium text-[#0E1A2B]"><?php echo esc_html( $c['hours'] ); ?></p>
													</div>
												<div class="flex items-center gap-3 tabular-nums">
													<?php echo hh_lucide( 'phone', 'h-4 w-4 shrink-0 text-[#0F52BA]' ); ?>
													<a href="tel:+<?php echo esc_attr( preg_replace( '/\D/', '', $c['phone'] ) ); ?>" class="font-semibold text-[#0B1B3A] hover:underline"><?php echo esc_html( $c['phone'] ); ?></a>
												</div>
											</div>
											<?php if ( HH_CLINIC_DETAILS ) : ?>
												<div class="space-y-2 border-t border-[#E5E1D8] pt-4">
													<p class="text-[12px] font-semibold tracking-[0.02em] text-[#0E1A2B]">Access</p>
													<p class="text-[13.5px] text-[#55627A]"><?php echo esc_html( $c['accessibility'] ); ?></p>
												</div>
											<?php endif; ?>
										</div>
										<a href="<?php echo esc_url( $book ); ?>" class="group inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-full bg-[#0F52BA] px-6 py-3.5 text-[14px] font-semibold text-white transition-[background-color,transform] duration-200 hover:-translate-y-0.5 hover:bg-[#0C4499] active:translate-y-0 cursor-pointer sm:w-auto sm:self-start">
											<span>Book at <?php echo esc_html( $c['shortName'] ); ?></span>
											<?php echo hh_lucide( 'arrow-right', 'h-4 w-4 transition-transform duration-200 group-hover:translate-x-1' ); ?>
										</a>
									</div>
								</article>
