<?php
/**
 * Structured data (plan Task 9; JSON-LD from hhphysio.com-audit/findings/schema.md).
 * - Yoast's Organization gets the phone numbers, email and founding year (2017, confirmed by the clinic 29 Nov 2026).
 * - One MedicalClinic per branch, linked to that Organization: all three on the homepage and /bangalore/,
 *   one on each branch page. Coordinates from Google Maps and hours from the clinic's live pages (1 Dec 2026).
 *   No aggregateRating: Google ignores self-published ratings for local businesses.
 * The old Kivihealth block that called every page "JP Nagar" was hard-coded in the Physio-qt theme, so it is gone.
 */

const HH_CLINICS_SCHEMA = [
	'btm'       => [ 'Healing Hands Advanced Physiotherapy Clinic, BTM Layout', '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/', 'No. 22, 7th Cross, 1st B Main Rd, near Canara Bank Colony, BTM 2nd Stage', '560076', [ 12.9135886, 77.6031917 ] ],
	'jayanagar' => [ 'Healing Hands Advanced Physiotherapy Clinic, Jayanagar', '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/', '#54, 7th B Main Rd, Opp. Ganesha Temple, near Cauvery Emporium, Jayanagar 4th Block', '560011', [ 12.9293187, 77.5822431 ] ],
	'jpnagar'   => [ 'Healing Hands Advanced Physiotherapy Clinic, JP Nagar', '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/', '64/2, Sarakki Main Rd, Sarakki Nagar 1st Phase, JP Nagar', '560078', [ 12.9141945, 77.5789806 ] ],
];

/**
 * Each clinic's exact Google Maps listing (read from Google Maps 1 Dec 2026): coordinates and place ID, keyed by the
 * clinic ids in inc/home.json. Links use the place ID, so Google opens that one clinic's page, never a search list.
 */
const HH_MAP_PLACES = [
	'jp-nagar'   => [ 12.9141945, 77.5789806, 'ChIJlbX7YHEVrjsRym48pfKydpM', 'Healing Hands Advanced Physiotherapy Clinic, JP Nagar' ],
	'jayanagar'  => [ 12.9293187, 77.5822431, 'ChIJWarJbUYVrjsRWsMcaAbIIt8', 'Healing Hands Advanced Physiotherapy Clinic, Jayanagar' ],
	'btm-layout' => [ 12.9135886, 77.6031917, 'ChIJKWHnJ-4VrjsRbXN0ToNCFL8', 'Healing Hands Advanced Physiotherapy Clinic, BTM Layout' ],
];

/** "Get directions" / "open in Google Maps" link: the clinic's own Google Maps page. */
function hh_map_link( string $id ): string {
	[ , , $place, $name ] = HH_MAP_PLACES[ $id ];
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $name ) . '&query_place_id=' . rawurlencode( $place );
}

/** The embedded map: one labelled pin at the clinic's exact coordinates. */
function hh_map_embed( string $id ): string {
	[ $lat, $lng, , $name ] = HH_MAP_PLACES[ $id ];
	return 'https://maps.google.com/maps?q=' . rawurlencode( "$lat,$lng($name)" ) . '&z=17&output=embed';
}

/** One MedicalClinic node. */
function hh_clinic_node( string $key ): array {
	[ $name, $path, $street, $zip, $geo ] = HH_CLINICS_SCHEMA[ $key ];
	$url  = home_url( $path );
	$node = [
		'@type'              => 'MedicalClinic',
		'@id'                => $url . '#clinic',
		'name'               => $name,
		'url'                => $url,
		'parentOrganization' => [ '@id' => home_url( '/#organization' ) ],
		'telephone'          => [ '+91-888-444-7808', '+91-890-415-9259' ],
		'medicalSpecialty'   => 'PhysicalTherapy',
		'foundingDate'       => '2017',
		'openingHoursSpecification' => array_map(
			fn( $t ) => [ '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ], 'opens' => $t[0], 'closes' => $t[1] ],
			'btm' === $key ? [ [ '08:00', '21:00' ] ] : [ [ '08:00', '13:00' ], [ '17:00', '21:00' ] ]
		),
		'address'            => [ '@type' => 'PostalAddress', 'streetAddress' => $street, 'addressLocality' => 'Bengaluru', 'addressRegion' => 'Karnataka', 'postalCode' => $zip, 'addressCountry' => 'IN' ],
	];
	$ids = [ 'btm' => 'btm-layout', 'jayanagar' => 'jayanagar', 'jpnagar' => 'jp-nagar' ];
	$node['hasMap'] = hh_map_link( $ids[ $key ] );
	if ( $geo ) {
		$node['geo'] = [ '@type' => 'GeoCoordinates', 'latitude' => $geo[0], 'longitude' => $geo[1] ];
	}
	return $node;
}

// Yoast's Organization: add contact details and the founding year.
add_filter( 'wpseo_schema_organization', function ( $data ) {
	$data['telephone']    = '+91-888-444-7808';
	$data['email']        = 'Healinghandsblr@gmail.com';
	$data['foundingDate'] = '2017';
	$data['contactPoint'] = [ '@type' => 'ContactPoint', 'telephone' => '+91-888-444-7808', 'contactType' => 'customer service', 'areaServed' => 'IN', 'availableLanguage' => [ 'en' ] ];
	return $data;
} );

add_action( 'wp_head', function () {
	$type = hh_page_type();
	$path = is_singular() ? ( wp_parse_url( get_permalink(), PHP_URL_PATH ) ?: '/' ) : '/';
	if ( 'home' === $type || '/bangalore/' === $path ) {
		$keys = array_keys( HH_CLINICS_SCHEMA );
	} elseif ( 'branch' === $type ) {
		$keys = [ str_contains( $path, 'jayanagar' ) ? 'jayanagar' : ( str_contains( $path, 'btm' ) ? 'btm' : 'jpnagar' ) ];
	} else {
		return;
	}
	$graph = array_map( 'hh_clinic_node', $keys );
	if ( 'branch' === $type ) {
		$graph[0]['mainEntityOfPage'] = [ '@id' => get_permalink() ]; // the page is about this clinic
	}
	echo '<script type="application/ld+json" class="hh-clinic-schema">' . wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $graph ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 30 );
