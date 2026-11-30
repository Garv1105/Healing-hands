<?php
/**
 * Plain pages (privacy, thank-you, treatment, virtual appointment…): the draft's DocPage (pages/templates-read.tsx):
 * breadcrumb, title, lede, the content in an 820px column, then Book/Call. Thank-you pages get "Back to home" and
 * three blog posts instead.
 */
$c      = hh_split_content();
$thanks = str_starts_with( hh_path(), '/thank-you' );
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-10 lg:pt-20">
		<div class="hh-enter mx-auto max-w-[820px]">
			<?php echo hh_crumbs(); ?>
			<h1 class="hh-title text-[clamp(2.6rem,6vw,5rem)]"><?php echo esc_html( hh_h1() ); ?></h1>
			<?php if ( $c['lede'] ) : ?><p class="hh-lede mt-6"><?php echo wp_kses_post( $c['lede'] ); ?></p><?php endif; ?>
			<?php if ( $thanks ) : ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hh-btn hh-btn-primary mt-9">Back to home <?php echo hh_lucide( 'arrow-right', 'h-4 w-4' ); ?></a><?php endif; ?>
		</div>
	</header>
	<section class="hh-wrap pb-24">
		<div class="mx-auto max-w-[820px]">
			<?php if ( $c['hero'] ) : ?><figure class="mb-10"><img src="<?php echo esc_url( $c['hero']['src'] ); ?>" alt="<?php echo esc_attr( $c['hero']['alt'] ); ?>" decoding="async" class="w-full rounded-[1.75rem] object-cover"></figure><?php endif; ?>
			<article class="hh-article"><?php echo $c['body']; // filtered content ?></article>
			<?php if ( ! $thanks ) : ?><?php get_template_part( 'template-parts/blocks/actions', null, [ 'class' => 'mt-12' ] ); ?><?php endif; ?>
		</div>
	</section>
	<?php if ( $thanks ) :
		$recent = get_posts( [ 'numberposts' => 3 ] ); ?>
		<section class="hh-wrap pb-24">
			<?php echo hh_section_head( 'From the blog', 'While you wait', '<a href="' . esc_url( home_url( '/blog/' ) ) . '" class="hh-btn hh-btn-ghost !min-h-11 text-[14px]">All posts ' . hh_lucide( 'arrow-right', 'h-4 w-4' ) . '</a>' ); ?>
			<ul class="grid gap-5 md:grid-cols-3"><?php foreach ( $recent as $p ) : ?><li><?php get_template_part( 'template-parts/blocks/post-card', null, [ 'post' => $p ] ); ?></li><?php endforeach; ?></ul>
		</section>
	<?php endif; ?>
</main>
