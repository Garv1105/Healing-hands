<?php
/**
 * Page hero, from the draft's Service/Therapy heroes (pages/templates-care.tsx): breadcrumb, eyebrow, the page's one H1,
 * lede, actions, photo. $args: eyebrow, parent [label, url], lede, hero [src, alt], layout split|center, label (book
 * button), aside (HTML for the right column), after (HTML under the actions).
 */
$center = 'center' === ( $args['layout'] ?? 'split' );
$parent = $args['parent'] ?? null;
$hero   = $args['hero'] ?? null;
$aside  = $args['aside'] ?? '';
$alt    = $hero ? ( $hero['alt'] ?: hh_h1() ) : '';
?>
<?php if ( $center ) : ?>
	<section class="hh-wrap pt-14 pb-12 text-center lg:pt-20">
		<div class="hh-enter">
			<?php echo hh_crumbs( $parent, false, true ); ?>
			<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="hh-eyebrow mb-5"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
			<h1 class="hh-title mx-auto max-w-[16ch] text-[clamp(2.8rem,6.6vw,6rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( ! empty( $args['lede'] ) ) : ?><p class="hh-lede mx-auto mt-6"><?php echo wp_kses_post( $args['lede'] ); ?></p><?php endif; ?>
			<?php get_template_part( 'template-parts/blocks/actions', null, [ 'label' => $args['label'] ?? null, 'center' => true ] ); ?>
			<?php echo $args['after'] ?? ''; ?>
		</div>
	</section>
	<?php if ( $hero ) : ?>
		<div class="hh-enter hh-wrap pb-10" style="animation-delay:.15s">
			<img src="<?php echo esc_url( $hero['src'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>" fetchpriority="high" decoding="async" class="aspect-[16/9] w-full rounded-[2.25rem] object-cover shadow-[0_50px_100px_-50px_rgba(11,27,58,0.6)] lg:aspect-[21/9]">
		</div>
	<?php endif; ?>
<?php else : ?>
	<section class="hh-wrap grid items-center gap-12 overflow-x-clip pt-14 pb-20 lg:grid-cols-12 lg:pt-20">
		<div class="hh-enter lg:col-span-7">
			<?php echo hh_crumbs( $parent ); ?>
			<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="hh-eyebrow mb-5"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
			<h1 class="hh-title text-[clamp(2.6rem,5.4vw,4.8rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( ! empty( $args['lede'] ) ) : ?><p class="hh-lede mt-6"><?php echo wp_kses_post( $args['lede'] ); ?></p><?php endif; ?>
			<?php get_template_part( 'template-parts/blocks/actions', null, [ 'label' => $args['label'] ?? null ] ); ?>
			<?php echo $args['after'] ?? ''; ?>
		</div>
		<?php if ( $aside ) : ?>
			<div class="hh-enter lg:col-span-5" style="animation-delay:.12s"><?php echo $aside; // markup built by the template ?></div>
		<?php elseif ( $hero ) : ?>
			<div class="hh-enter relative lg:col-span-5" style="animation-delay:.12s">
				<div aria-hidden="true" class="absolute -inset-6 -z-10 rounded-[3rem] bg-[radial-gradient(closest-side,rgba(15,82,186,0.25),transparent)] blur-2xl"></div>
				<img src="<?php echo esc_url( $hero['src'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>" fetchpriority="high" decoding="async" class="aspect-[4/5] w-full rounded-[2rem] border border-white/60 object-cover shadow-[0_40px_80px_-40px_rgba(11,27,58,0.55)]">
			</div>
		<?php endif; ?>
	</section>
<?php endif; ?>
