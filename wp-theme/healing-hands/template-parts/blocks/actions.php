<?php
/** Call / WhatsApp / Book buttons. $args: label (book button text), center (bool), dark (bool, on a sapphire band). */
$label = $args['label'] ?? null ?: 'Book an appointment';
$dark  = ! empty( $args['dark'] );
$ghost = 'hh-btn-ghost' . ( $dark ? ' !text-white !border-white/40' : '' );
?>
<div class="mt-8 flex flex-wrap gap-3 <?php echo empty( $args['center'] ) ? '' : 'justify-center'; ?>">
	<a class="hh-btn<?php echo $dark ? ' !bg-white !text-[#0B1B3A]' : ''; ?>" href="<?php echo hh_url( HH_BOOK_URL ); ?>"><?php echo esc_html( $label ); ?> <span aria-hidden="true">→</span></a>
	<a class="<?php echo esc_attr( $ghost ); ?>" href="tel:+91<?php echo esc_attr( HH_PHONE ); ?>">Call <?php echo esc_html( HH_PHONE_DISPLAY ); ?></a>
	<a class="<?php echo esc_attr( $ghost ); ?>" href="https://wa.me/<?php echo esc_attr( HH_WHATSAPP ); ?>" target="_blank" rel="noopener">WhatsApp us</a>
</div>
