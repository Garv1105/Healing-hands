<?php
/**
 * Page hero: breadcrumb, eyebrow, the page's one H1, lede, actions, photo.
 * $args: eyebrow, parent [label, url], lede, hero [src, alt], layout split|center, label (book button), aside (HTML for the right column).
 */
$center = 'center' === ( $args['layout'] ?? 'split' );
$parent = $args['parent'] ?? null;
$hero   = $args['hero'] ?? null;
$aside  = $args['aside'] ?? '';
$alt    = $hero ? ( $hero['alt'] ?: hh_h1() ) : '';
?>
<section class="hh-wrap pt-12 pb-16 lg:pt-16 <?php echo $center ? 'text-center' : 'grid items-center gap-12 lg:grid-cols-12'; ?>">
	<div class="<?php echo $center ? '' : 'lg:col-span-7'; ?>">
		<nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-muted">
			<a class="hover:text-primary-container" href="<?php echo hh_url( '/' ); ?>">Home</a>
			<?php if ( $parent ) : ?><span aria-hidden="true"> / </span><a class="hover:text-primary-container" href="<?php echo hh_url( $parent[1] ); ?>"><?php echo esc_html( $parent[0] ); ?></a><?php endif; ?>
		</nav>
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="hh-eyebrow mb-5"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
		<h1 class="hh-title <?php echo $center ? 'mx-auto max-w-[16ch] text-[clamp(2.6rem,6vw,5.4rem)]' : 'text-[clamp(2.5rem,5.2vw,4.6rem)]'; ?>"><?php echo esc_html( hh_h1() ); ?></h1>
		<?php if ( ! empty( $args['lede'] ) ) : ?><p class="hh-lede mt-6 <?php echo $center ? 'mx-auto' : ''; ?>"><?php echo wp_kses_post( $args['lede'] ); ?></p><?php endif; ?>
		<?php get_template_part( 'template-parts/blocks/actions', null, [ 'label' => $args['label'] ?? null, 'center' => $center ] ); ?>
	</div>
	<?php if ( $aside ) : ?>
		<div class="lg:col-span-5"><?php echo $aside; // markup built by the template ?></div>
	<?php elseif ( $hero && ! $center ) : ?>
		<div class="lg:col-span-5"><img class="aspect-[4/5] w-full rounded-[2rem] object-cover shadow-[0_40px_80px_-40px_rgba(11,27,58,0.55)]" src="<?php echo esc_url( $hero['src'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>" fetchpriority="high" decoding="async"></div>
	<?php endif; ?>
</section>
<?php if ( $hero && $center ) : ?>
	<div class="hh-wrap pb-12"><img class="aspect-[16/9] lg:aspect-[21/9] w-full rounded-[2.25rem] object-cover" src="<?php echo esc_url( $hero['src'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>" fetchpriority="high" decoding="async"></div>
<?php endif; ?>
