<?php
/** "The physiotherapists you’ll see": the roster from /our-team/ (draft TeamGrid.tsx, inc/home.json HH_TEAM), names and roles verbatim. */
$team = hh_home_data()['team'] ?? [];
$img  = get_template_directory_uri() . '/assets/img';
?>
<section id="team" class="hh-wrap pb-20" aria-labelledby="team-title">
	<h2 id="team-title" class="hh-h2 mb-10 text-center">The physiotherapists you’ll see</h2>
	<ul class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4 lg:gap-5">
		<?php foreach ( $team as $m ) : ?>
			<li class="overflow-hidden rounded-[1.5rem] border border-border-subtle bg-white/85">
				<img class="aspect-[4/5] w-full object-cover" src="<?php echo esc_url( $img . $m['image'] ); ?>" alt="<?php echo esc_attr( $m['alt'] ); ?>" loading="lazy" decoding="async">
				<div class="p-4">
					<p class="font-serif text-[18px] leading-snug"><?php echo esc_html( $m['name'] ); ?></p>
					<?php if ( $m['role'] ) : ?><p class="mt-1 text-[13px] leading-snug text-text-muted"><?php echo esc_html( $m['role'] ); ?></p><?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<p class="mt-8 text-center"><a class="hh-btn-ghost" href="<?php echo hh_url( '/our-team/' ); ?>">Meet the team →</a></p>
</section>
