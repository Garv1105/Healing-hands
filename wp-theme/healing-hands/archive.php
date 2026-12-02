<?php
/**
 * Blog index, categories, tags, authors and search results: the draft's ArchivePage (pages/templates-read.tsx):
 * eyebrow, big title, post count, category chips (top 9), a featured lead post on page 1, a grid of PostCards and
 * the WordPress pagination as chips (keeps /blog/page/N/). One H1.
 */
get_header();
global $wp_query;
$paged = max( 1, (int) get_query_var( 'paged' ) );
if ( is_search() ) {
	$title = sprintf( 'Search results for “%s”', get_search_query() );
	$kind  = 'Search';
} elseif ( is_home() ) {
	$title = 'Blogs';
	$kind  = 'The Healing Hands blog';
} else {
	$title = wp_strip_all_tags( get_the_archive_title() );
	$kind  = is_category() ? 'Category' : ( is_tag() ? 'Tag' : ( is_author() ? 'Author' : 'Blogs' ) );
}
$total = (int) $wp_query->found_posts;
$cats  = get_categories( [ 'orderby' => 'count', 'order' => 'DESC', 'number' => 9, 'hide_empty' => true ] );
$here  = is_category() ? get_queried_object_id() : 0;
$posts = $wp_query->posts;
$lead  = ( 1 === $paged && ! is_search() && $posts ) ? array_shift( $posts ) : null;
$links = paginate_links( [ 'type' => 'array', 'mid_size' => 1, 'prev_text' => '‹', 'next_text' => '›' ] ) ?: [];
?>
<main id="main">
	<header class="hh-wrap pt-14 pb-12 lg:pt-20">
		<div class="hh-enter">
			<?php
			$crumb_parent = ( is_home() && 1 === $paged ) ? null : [ 'Blogs', '/blog/' ];
			$sep          = '<span aria-hidden="true">›</span>';
			echo '<nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-[13.5px] font-medium hh-muted"><a href="' . esc_url( home_url( '/' ) ) . '" class="hh-muted hover:text-[#0F52BA]">Home</a>'
				. ( $crumb_parent ? $sep . '<a href="' . esc_url( home_url( '/blog/' ) ) . '" class="hh-muted hover:text-[#0F52BA]">Blogs</a>' : '' )
				. $sep . '<span aria-current="page" class="hh-ink">' . esc_html( $title ) . '</span></nav>';
			?>
			<p class="hh-eyebrow mb-5"><?php echo esc_html( $kind . ( $paged > 1 ? ' · Page ' . $paged : '' ) ); ?></p>
			<h1 class="hh-title text-[clamp(3rem,7vw,6.4rem)]"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $total && ! is_author() ) : ?><p class="hh-lede mt-4"><?php echo esc_html( $total . ( 1 === $total ? ' post' : ' posts' ) ); ?></p><?php endif; ?>
		</div>
		<nav aria-label="Categories" class="mt-10">
			<ul class="flex flex-wrap gap-2">
				<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?> class="hh-chip">All</a></li>
				<?php foreach ( $cats as $c ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $c ) ); ?>"<?php echo $here === $c->term_id ? ' aria-current="page"' : ''; ?> class="hh-chip"><?php echo esc_html( $c->name ); ?> <span class="opacity-60"><?php echo (int) $c->count; ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<?php
		// Blog search (2 Dec): instant results from a small index of every post (title, summary, categories), so it also
		// works on the static preview. Without JS the form falls back to WordPress search (?s=…&post_type=post).
		$index = array_map( fn( $p ) => [
			't' => hh_h1( $p ),
			'u' => wp_make_link_relative( get_permalink( $p ) ),
			'd' => get_post_meta( $p->ID, '_yoast_wpseo_metadesc', true ) ?: wp_trim_words( wp_strip_all_tags( $p->post_content ), 28 ),
			'c' => implode( ', ', wp_list_pluck( get_the_category( $p->ID ), 'name' ) ),
		], get_posts( [ 'post_type' => 'post', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC' ] ) );
		?>
		<form role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" data-post-search class="mt-8 max-w-[640px]">
			<label for="hh-post-q" class="sr-only">Search the blog</label>
			<div class="hh-search flex items-center gap-3 rounded-full border px-5 transition-shadow">
				<?php echo hh_lucide( 'search', 'h-5 w-5 shrink-0 text-[#0F52BA]' ); ?>
				<input id="hh-post-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search posts: back pain, posture, sciatica…" autocomplete="off" class="min-h-14 w-full bg-transparent text-[16px] outline-none hh-ink placeholder:text-[#55627A]">
				<input type="hidden" name="post_type" value="post">
			</div>
			<p data-post-search-status aria-live="polite" class="mt-3 min-h-5 text-[14px] hh-muted"></p>
		</form>
		<script type="application/json" id="hh-post-index"><?php echo wp_json_encode( $index, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
	</header>
	<section class="hh-wrap pb-16" data-post-results hidden aria-label="Search results"><ul class="grid gap-5 md:grid-cols-2 lg:grid-cols-3"></ul></section>
	<section class="hh-wrap pb-16" data-archive-list>
		<?php if ( $lead || $posts ) : ?>
			<?php if ( $lead ) : ?><div class="hh-reveal mb-6"><?php get_template_part( 'template-parts/blocks/post-card', null, [ 'post' => $lead, 'big' => true ] ); ?></div><?php endif; ?>
			<ul class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $posts as $i => $p ) : ?><li class="hh-reveal" style="transition-delay:<?php echo ( $i % 3 ) * 50; ?>ms"><?php get_template_part( 'template-parts/blocks/post-card', null, [ 'post' => $p ] ); ?></li><?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="hh-lede">Nothing here yet. Try the <a class="font-semibold text-[#0F52BA] underline underline-offset-4" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">blog</a>.</p>
		<?php endif; ?>
		<?php if ( $links ) : ?>
			<nav aria-label="Pages" class="mt-14 flex flex-wrap items-center justify-center gap-2">
				<?php foreach ( $links as $l ) :
					if ( str_contains( $l, 'dots' ) ) {
						echo '<span class="px-2 hh-muted">…</span>';
					} elseif ( str_contains( $l, 'current' ) ) {
						echo '<span aria-current="page" class="hh-chip min-w-11 justify-center">' . wp_strip_all_tags( $l ) . '</span>';
					} else {
						echo preg_replace( '#class="[^"]*"#', 'class="hh-chip min-w-11 justify-center"', $l );
					}
				endforeach; ?>
			</nav>
		<?php endif; ?>
	</section>
</main>
<?php get_footer();
