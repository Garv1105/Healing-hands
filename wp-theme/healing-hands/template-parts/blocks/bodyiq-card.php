<?php
/** BodyIQ example result card (homepage teaser + /bodyiq/). Marked as an example; wording hh_bodyiq()['example']. $args: class. */
$q    = hh_bodyiq();
$tone = [ 'g' => 'bg-[#E3F4EA] text-[#1E6B3E]', 'y' => 'bg-[#FBEFD3] text-[#6E4A00]', 'r' => 'bg-[#FBE6E1] text-[#9A2E1C]' ];
$mark = [ 'g' => '✓', 'y' => '!', 'r' => '!!' ];
?>
<figure class="<?php echo esc_attr( $args['class'] ?? '' ); ?> rounded-3xl bg-[#FBF9F5] p-5 sm:p-6 text-[#13233F] space-y-4" aria-label="Example BodyIQ result">
					<span class="inline-block rounded-full bg-[#FBEFD3] px-2.5 py-0.5 font-mono text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#6E4A00]">Example only, not a real patient</span>
					<div class="flex items-center gap-3.5 rounded-2xl bg-[#FBEFD3] p-3.5">
						<span class="h-11 w-11 shrink-0 rounded-full bg-[#E3A21A]" aria-hidden="true"></span>
						<div>
							<p class="font-serif text-[18px] leading-snug"><?php echo esc_html( $q['example']['result'][0] ); ?></p>
							<p class="text-[13px] text-[#3D4A63]"><?php echo esc_html( $q['example']['result'][1] ); ?></p>
						</div>
					</div>
					<ul class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
						<?php foreach ( $q['example']['areas'] as $area => $t ) : ?>
							<li class="flex justify-between gap-1 rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold <?php echo $tone[ $t ]; ?>"><?php echo esc_html( $area ); ?> <span aria-label="<?php echo [ 'g' => 'good', 'y' => 'needs work', 'r' => 'needs attention' ][ $t ]; ?>"><?php echo $mark[ $t ]; ?></span></li>
						<?php endforeach; ?>
					</ul>
					<figcaption class="text-[12.5px] font-semibold text-[#3D4A63]">Top findings</figcaption>
					<ol class="list-decimal space-y-1 pl-5 text-[13.5px] leading-[1.5] text-[#34405A]">
						<?php foreach ( $q['example']['findings'] as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?>
					</ol>
				</figure>
