<?php
/**
 * Run with: wp eval-file scripts/wp/push.php <plan.json> <backup-dir> [push|restore|dry]
 * (scripts/wp-push.mjs calls it; one WP-CLI call for the whole site.) Plan Task 3.
 * push:    for each item, back up the page first (only if no backup exists yet, so the first backup stays the true
 *          original), then write post_content, _hh_h1, Yoast title/description. Items without "force" are only written
 *          when the page still depends on WPBakery ([vc_), SiteOrigin (panels_data) or the removed booking plugin.
 * restore: put every backed-up page back exactly as it was.
 * dry:     report what push would do, write nothing.
 */
[ $plan_file, $dir, $mode ] = array_pad( $args, 3, 'push' );
$mode = $mode ?: 'push';
if ( ! is_dir( $dir ) ) mkdir( $dir, 0777, true );
kses_remove_filters(); // the HTML is ours (rendered from the repo), keep data-* and <details>
$keys = [ '_hh_h1', '_yoast_wpseo_title', '_yoast_wpseo_metadesc', 'panels_data' ];
$report = [ 'mode' => $mode, 'updated' => [], 'skipped' => 0, 'missing' => [], 'restored' => 0 ];

if ( 'restore' === $mode ) {
	foreach ( glob( "$dir/*.json" ) as $f ) {
		$b = json_decode( file_get_contents( $f ), true );
		wp_update_post( wp_slash( [ 'ID' => $b['ID'], 'post_content' => $b['post_content'] ] ) );
		foreach ( $keys as $k ) {
			if ( null === $b['meta'][ $k ] ) delete_post_meta( $b['ID'], $k );
			else update_post_meta( $b['ID'], $k, wp_slash( $b['meta'][ $k ] ) );
		}
		$report['restored']++;
	}
	echo wp_json_encode( $report ), "\n";
	return;
}

foreach ( json_decode( file_get_contents( $plan_file ), true ) as $it ) {
	$id = '/' === $it['path'] ? (int) get_option( 'page_on_front' ) : url_to_postid( home_url( $it['path'] ) );
	if ( ! empty( $it['retire'] ) ) { // owner-retired page: unpublish (kept as a draft, restorable); the theme 301s the URL
		$id = $id ?: ( get_page_by_path( trim( $it['path'], '/' ) )->ID ?? 0 );
		if ( $id && 'dry' !== $mode && 'draft' !== get_post_status( $id ) ) wp_update_post( [ 'ID' => $id, 'post_status' => 'draft' ] );
		$report['retired'][] = $it['path'];
		continue;
	}
	if ( ! $id && ! empty( $it['create'] ) && 'dry' !== $mode ) { // new page (no live original): create it under its parent
		$parent = get_page_by_path( trim( $it['create']['parent'], '/' ) );
		$id     = wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $it['create']['title'], 'post_name' => basename( $it['path'] ), 'post_parent' => $parent->ID ?? 0 ] );
		$report['created'][] = $it['path'];
	}
	if ( ! $id ) { $report['missing'][] = $it['path']; continue; }
	$post = get_post( $id );
	$builder = preg_match( '/\[(vc_|CP_APP_HOUR_BOOKING)/', $post->post_content ) || get_post_meta( $id, 'panels_data', true );
	if ( empty( $it['force'] ) && ! $builder ) { $report['skipped']++; continue; }
	$report['updated'][] = $it['path'];
	if ( 'dry' === $mode ) continue;
	$bf = "$dir/$id.json";
	if ( ! file_exists( $bf ) ) {
		$meta = [];
		foreach ( $keys as $k ) $meta[ $k ] = metadata_exists( 'post', $id, $k ) ? get_post_meta( $id, $k, true ) : null;
		file_put_contents( $bf, wp_json_encode( [ 'ID' => $id, 'path' => $it['path'], 'post_content' => $post->post_content, 'meta' => $meta ], JSON_PRETTY_PRINT ) );
	}
	if ( null !== $it['html'] ) { // null = theme-built page (the homepage): only its Yoast fields change
		wp_update_post( wp_slash( [ 'ID' => $id, 'post_content' => $it['html'] ] ) );
		delete_post_meta( $id, 'panels_data' ); // SiteOrigin would render its old layout instead of post_content
	}
	if ( ! empty( $it['h1'] ) ) update_post_meta( $id, '_hh_h1', wp_slash( $it['h1'] ) );
	if ( ! empty( $it['yoastTitle'] ) ) update_post_meta( $id, '_yoast_wpseo_title', wp_slash( $it['yoastTitle'] ) );
	if ( ! empty( $it['yoastDesc'] ) ) update_post_meta( $id, '_yoast_wpseo_metadesc', wp_slash( $it['yoastDesc'] ) );
}
$report['updatedCount'] = count( $report['updated'] );
echo wp_json_encode( $report ), "\n";
