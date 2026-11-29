<?php
/**
 * Structured data (plan Task 9; JSON-LD from hhphysio.com-audit/findings/schema.md).
 * - Yoast's Organization gets the phone numbers, email and founding year (2017, confirmed by the clinic 29 Nov 2026).
 * - One MedicalClinic per branch, linked to that Organization: all three on the homepage and /bangalore/,
 *   one on each branch page. Real addresses only; JP Nagar is the only branch with confirmed coordinates, and opening
 *   hours stay out until the clinic confirms them (docs/content/FACTS.md).
 * The old Kivihealth block that called every page "JP Nagar" was hard-coded in the Physio-qt theme, so it is gone.
 */

const HH_CLINICS_SCHEMA = [
	'btm'       => [ 'Healing Hands Advanced Physiotherapy Clinic, BTM Layout', '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/', 'No. 22, 7th Cross, 1st B Main Rd, near Canara Bank Colony, BTM 2nd Stage', '560076', null ],
	'jayanagar' => [ 'Healing Hands Advanced Physiotherapy Clinic, Jayanagar', '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/', '#54, 7th B Main Rd, Opp. Ganesha Temple, near Cauvery Emporium, Jayanagar 4th Block', '560011', null ],
	'jpnagar'   => [ 'Healing Hands Advanced Physiotherapy Clinic, JP Nagar', '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/', '64/2, Sarakki Main Rd, Sarakki Nagar 1st Phase, JP Nagar', '560078', [ 12.8978624, 77.5845084 ] ],
];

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
		'address'            => [ '@type' => 'PostalAddress', 'streetAddress' => $street, 'addressLocality' => 'Bengaluru', 'addressRegion' => 'Karnataka', 'postalCode' => $zip, 'addressCountry' => 'IN' ],
	];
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
