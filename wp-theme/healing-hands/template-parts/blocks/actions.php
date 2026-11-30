<?php
/** The draft's Actions (pages/shared.tsx): Book + phone. $args: label, light (on a sapphire band), center, class (default mt-9). */
$label = ( $args['label'] ?? null ) ?: 'Book an appointment';
$light = ! empty( $args['light'] );
?>
<div class="<?php echo esc_attr( $args['class'] ?? 'mt-9' ); ?> flex flex-wrap gap-3 <?php echo empty( $args['center'] ) ? '' : 'justify-center'; ?>">
	<a href="<?php echo esc_url( home_url( HH_BOOK_URL ) ); ?>" class="group hh-btn <?php echo $light ? 'bg-white text-[#0B1B3A] hover:bg-[#EAF1FF]' : 'hh-btn-primary'; ?>">
		<?php echo esc_html( $label ); ?> <?php echo hh_lucide( 'arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-1' ); ?>
	</a>
	<a href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>" class="hh-btn <?php echo $light ? 'border border-white/40 text-white hover:border-white' : 'hh-btn-ghost'; ?>">
		<?php echo hh_lucide( 'phone', 'h-4 w-4' ); ?> 888 444 7808
	</a>
</div>
