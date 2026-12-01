<?php
/**
 * Clinical review credit (SEO audit E-E-A-T finding: "no clinician writes or reviews any health content").
 * Every blog post and every service, therapy and symptom page names the clinician who reviewed it: in the byline,
 * in a reviewer box under the article (photo, role, link to the team page) and in the schema (WebPage reviewedBy).
 * Founder Dr Vinayak Jyoti reviews everything by default; Dr Iba K takes general physiotherapy, women's health and
 * healthy-ageing posts; Dr Baijnath Agrawal (Consultant Physician) takes nutrition and general-medical posts.
 * OWNER CHECK before launch: each clinician confirms they have read and agree with the pages credited to them.
 * The WordPress author field is left as it is; the visible author becomes "Healing Hands team".
 */

const HH_CLINICIANS = [
	'vinayak'  => [
		'name'  => 'Dr Vinayak Jyoti (PT)',
		'role'  => 'Founder and Clinical Director',
		'creds' => 'BPT · Certified Manual Therapist · Certified Dry Needling Therapist',
		'img'   => '/wp-content/uploads/2026/10/Dr-Vinayak-Jyoti-Director-of-Healing-Hands-Advanced-Physiotherapy-Clinic.jpg',
		'id'    => 'dr-vinayak-jyoti',
	],
	'iba'      => [
		'name'  => 'Dr Iba K',
		'role'  => 'Chief Physiotherapist & Operations Manager',
		'creds' => 'Consults at JP Nagar, Jayanagar and BTM Layout',
		'img'   => '/wp-content/uploads/2025/08/WhatsAppImage2025-08-15at8.46.30AM-ezgif.com-resize.jpg',
		'id'    => 'dr-iba-k',
	],
	'baijnath' => [
		'name'  => 'Dr Baijnath Agrawal',
		'role'  => 'Consultant Physician (Ayur)',
		'creds' => 'Ex Medical Officer RKMTBS, Ranchi',
		'img'   => '/wp-content/uploads/2021/11/Dr-Baijnath-Agrawal.webp',
		'id'    => 'dr-baijnath-agrawal',
	],
];

/** Which clinician reviewed this post or care page (null = not health content, e.g. About or a branch page). */
function hh_reviewer( $post = null ): ?array {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	if ( 'post' === $post->post_type ) {
		$slug = $post->post_name;
		$key  = match ( true ) {
			(bool) preg_match( '/healthy-food|cold-drinks|weight-loss|nutrition|black-fungus|cancer-day|food-safety|tobacco|quarantine|doctors-day/', $slug ) => 'baijnath',
			(bool) preg_match( '/period-cramps|^what-is-physiotherapy|signs-why-you-may-need|conditions-treated|remember-your-physiotherapy|physiotherapy-day|sleep-better|mental-health|osteoporosis|arthritis-day|joint-pain-management-in-winters|yoga-day|exercise-daily|10000-steps/', $slug ) => 'iba',
			default => 'vinayak',
		};
		return HH_CLINICIANS[ $key ];
	}
	$path = wp_make_link_relative( get_permalink( $post ) );
	return preg_match( '#^/(services|therapies|symptoms)/[^/]+/$#', $path ) ? HH_CLINICIANS['vinayak'] : null;
}

/** "Medically reviewed by" box under the article. */
function hh_reviewer_box( ?array $r ): string {
	if ( ! $r ) {
		return '';
	}
	return sprintf(
		'<aside aria-label="Medical review" class="hh-card mt-12 flex items-center gap-5 p-5"><img src="%s" alt="%s" width="72" height="72" loading="lazy" decoding="async" class="h-[72px] w-[72px] shrink-0 rounded-full object-cover object-top"><div><p class="text-[13px] font-semibold hh-muted">Medically reviewed by</p><p class="mt-0.5 font-serif text-[20px] leading-snug hh-ink"><a href="%s" class="hover:underline underline-offset-4">%s</a></p><p class="text-[14px] hh-muted">%s · %s</p></div></aside>',
		esc_url( $r['img'] ),
		esc_attr( $r['name'] ),
		esc_url( home_url( '/our-team/#' . $r['id'] ) ),
		esc_html( $r['name'] ),
		esc_html( $r['role'] ),
		esc_html( $r['creds'] )
	);
}

// Schema: the WebPage is reviewed by the clinician; a post's Article author is the clinic, not the marketing login.
add_filter( 'wpseo_schema_webpage', function ( $data ) {
	if ( is_singular() && ( $r = hh_reviewer() ) ) {
		$data['reviewedBy'] = [ '@type' => 'Person', 'name' => $r['name'], 'jobTitle' => $r['role'], 'url' => home_url( '/our-team/#' . $r['id'] ), 'image' => home_url( $r['img'] ), 'worksFor' => [ '@type' => 'MedicalClinic', 'name' => 'Healing Hands Advanced Physiotherapy Clinic' ] ];
	}
	return $data;
} );
add_filter( 'wpseo_schema_article', function ( $data ) {
	if ( is_singular( 'post' ) ) {
		$data['author'] = [ '@type' => 'Organization', 'name' => 'Healing Hands Advanced Physiotherapy Clinic', 'url' => home_url( '/' ) ];
	}
	return $data;
} );
