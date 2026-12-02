<?php
/**
 * Services mega menu, option A (owner's choice, 2 Dec 2026): three equal columns with larger type. Column 1: title,
 * blurb, Prevention & Wellness, Home Care, "All services". Column 2: Pain & Musculoskeletal Care, Posture & Ergonomics.
 * Column 3: Rehabilitation, Sports & Performance. Groups are picked by label from inc/nav.json, so editing the menu
 * there still works; a group not named below falls into column 3. Other menus keep the two-column panel (header.php).
 * $args: g (nav group), extra (bottom links), path (current path).
 */
[ 'g' => $g, 'extra' => $extra, 'path' => $path ] = $args;
$by   = array_column( $g['links'], null, 'label' );
$cols = [
	[ 'Prevention & Wellness', 'Home Care' ],
	[ 'Pain & Musculoskeletal Care', 'Posture & Ergonomics' ],
	[ 'Rehabilitation', 'Sports & Performance' ],
];
$placed  = array_merge( ...$cols );
$cols[2] = array_merge( $cols[2], array_diff( array_keys( $by ), $placed ) );
$group   = function ( $l ) use ( $path ) {
	$here = $path === $l['href'];
	?>
	<li>
		<a href="<?php echo esc_url( $l['href'] ); ?>"<?php echo $here ? ' aria-current="page"' : ''; ?> class="flex min-h-11 flex-col justify-center rounded-2xl px-3 py-2 transition-colors <?php echo $here ? 'bg-[#0F52BA] text-white' : 'hover:bg-[#0F52BA]/8'; ?>">
			<span class="flex items-center gap-2 text-[17px] font-semibold <?php echo $here ? '' : 'hh-ink'; ?>"><span class="h-[7px] w-[7px] shrink-0 rounded-full bg-[#F07F2C]" aria-hidden="true"></span><?php echo esc_html( $l['label'] ); ?></span>
			<?php if ( ! empty( $l['note'] ) ) : ?><span class="pl-[15px] text-[14.5px] <?php echo $here ? 'text-white/80' : 'hh-muted'; ?>"><?php echo esc_html( $l['note'] ); ?></span><?php endif; ?>
		</a>
		<?php if ( ! empty( $l['children'] ) ) : ?>
			<ul class="mb-1 ml-[15px] border-l hh-rule pl-2">
				<?php foreach ( $l['children'] as $ch ) : ?>
					<li><a href="<?php echo esc_url( $ch['href'] ); ?>"<?php echo $path === $ch['href'] ? ' aria-current="page"' : ''; ?> class="hh-menu-sub flex min-h-[38px] items-center rounded-lg px-2.5 text-[15.5px] hover:bg-[#0F52BA]/8 hover:text-[#0F52BA]"><?php echo esc_html( $ch['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</li>
	<?php
};
?>
<div class="grid grid-cols-3 gap-8 p-7">
	<?php foreach ( $cols as $k => $labels ) : ?>
		<div class="flex min-w-0 flex-col gap-4">
			<?php if ( 0 === $k ) : ?>
				<div class="px-3">
					<p class="font-serif text-[30px] leading-tight hh-ink"><?php echo esc_html( $g['label'] ); ?></p>
					<p class="mt-2 text-[14.5px] hh-muted"><?php echo esc_html( $g['blurb'] ); ?></p>
				</div>
			<?php endif; ?>
			<ul class="space-y-3">
				<?php foreach ( $labels as $lb ) : if ( isset( $by[ $lb ] ) ) $group( $by[ $lb ] ); endforeach; ?>
			</ul>
			<?php if ( 0 === $k ) : ?>
				<ul class="mt-auto space-y-2 px-3 pt-2">
					<?php foreach ( $extra as $x ) : ?>
						<li><a href="<?php echo esc_url( $x['href'] ); ?>" class="group/x inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#0F52BA]"><?php echo esc_html( $x['label'] ); ?> <?php echo hh_lucide( 'arrow-up-right', 'h-4 w-4 transition-transform group-hover/x:-translate-y-0.5 group-hover/x:translate-x-0.5' ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
