<?php
/**
 * Site content used by the theme.
 * RULE: all wording below is copied word for word from the original hhphysio.com
 * (reference copy: original-site/pages/home.md and original-site/site-wide.md).
 * Any deviation must be logged in REDESIGN-DIARY.md.
 * ponytail: plain PHP arrays; move to Customizer/ACF fields if non-developers need to edit them.
 */

const HH_PHONE         = '8884447808';
const HH_PHONE_DISPLAY = '888-444-7808';              // header style on original site
const HH_PHONE_FOOTER  = '+ (91) 888 - 444 -7808';    // footer style on original site
const HH_PHONE_ALT     = '8904159259';                // alternate number, confirmed by the clinic 29 Nov 2026
const HH_PHONE_ALT_DISPLAY = '890 415 9259';
const HH_EMAIL         = 'HealingHandsBLR@gmail.com';
const HH_WHATSAPP      = '918884447808';              // Click to Chat plugin setting
/**
 * Homepage trust row (value => label), shown before "Since 2017". Checked 1 Dec 2026: Google Maps shows 4.9 at all
 * three clinics with 431 (JP Nagar) + 231 (Jayanagar) + 353 (BTM) = 1,015 reviews; "12,000+ patients" is the owner's
 * About Us text. Re-check the review figures now and then.
 * */
const HH_TRUST = [
	'4.9★'    => 'Google rating at all three clinics',
	'1,000+'  => 'Google reviews from patients across Bangalore',
	'12,000+' => 'Patients helped back to work, sport and daily life',
];
const HH_BOOK_URL      = '/book-appointment/';        // original "Book Now" target
const HH_YOUTUBE_ID    = 'l7ARrWEA1jM';               // "Expert Physiotherapists" video
const HH_LOGO          = '/wp-content/uploads/2021/01/logo-straight-min-e1626264330426.png'; // original logo, 360x90
const HH_LOGO_ALT      = 'Healing Hands Advanced Physiotherapy Clinic';
const HH_ABOUT_SHORT   = 'Healing Hands Advanced Physiotherapy Clinic is one of the best physiotherapy clinic in Bangalore. We provide World–class Physical Therapy services at an affordable cost to make the world healthy and pain free.';

/** Hero photo deck: the clinic's own photos (original uploads): [ file under uploads/, branch label, alt text ]. */
function hh_hero_photos() {
	return [
		[ '2021/07/BTM-Layout-Interior-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'BTM Layout', 'Reception at the Healing Hands BTM Layout clinic' ],
		[ '2021/07/Jayanagar-Branch-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'Jayanagar', 'Reception and waiting area at the Healing Hands Jayanagar clinic' ],
		[ '2022/08/JP-Nagar-New.jpg', 'JP Nagar', 'Exercise area at the Healing Hands JP Nagar clinic' ],
		[ '2021/07/Jayanagar-Branch-Exercise-Area-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'Jayanagar', 'Exercise area at the Healing Hands Jayanagar clinic' ],
		[ '2021/07/Healing-Hands-Advanced-Physiotherapy-Clinic-BTM-Branch.webp', 'BTM Layout', 'Gym equipment at the Healing Hands BTM Layout clinic' ],
		[ '2021/07/Jayanagar-Branch-Workout-Area-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'Jayanagar', 'Workout area at the Healing Hands Jayanagar clinic' ],
		[ '2021/07/BTM-Layout-interior-1-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'BTM Layout', 'Treatment floor at the Healing Hands BTM Layout clinic' ],
		[ '2021/07/JP-Nagar-Branch-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'JP Nagar', 'Consultation room at the Healing Hands JP Nagar clinic' ],
	];
}

/** A deck photo's URL, plus a srcset with WordPress's 768px copy when it exists. */
function hh_deck_src( $file ) {
	$url   = home_url( '/wp-content/uploads/' . $file );
	$small = preg_replace( '/(\.\w+)$/', '-768x576$1', $file );
	$set   = file_exists( WP_CONTENT_DIR . '/uploads/' . $small ) ? home_url( '/wp-content/uploads/' . $small ) . ' 768w, ' . $url . ' 1600w' : '';
	return [ 'src' => $url, 'srcset' => $set ];
}

/** Footer "Follow Us" icons, same order as the original footer. */
function hh_social() {
	return [
		'Facebook'  => 'https://www.facebook.com/HealinghandsBLR',
		'Instagram' => 'https://www.instagram.com/healing_hands_blr/',
		'X/Twitter' => 'https://twitter.com/HealingHandsBLR',
		'LinkedIn'  => 'https://www.linkedin.com/company/14509531/',
		'YouTube'   => 'https://www.youtube.com/channel/UCh7vzJNKB0SoPXJFN6RTOmw',
	];
}

/**
 * "We Provide Top Quality Physiotherapy Treatment" (original homepage): the 3 original paragraphs, shown as a scroll story.
 * 'title' is a phrase quoted from the paragraph itself (no new wording); photos are original uploads with their original alt text.
 */
function hh_about() {
	$u = '/wp-content/uploads/2021/07/';
	return [
		[
			'title' => 'World–class Physiotherapy services at an affordable cost',
			'text'  => 'Healing Hands Advanced Physiotherapy Clinic was founded by Dr. Vinayak Jyoti with a vision to provide World–class Physiotherapy services at an affordable cost. We are committed to provide excellent physio care by using the most advanced technologies in our ultra-modern clinics, coupled with highly skilled and experienced physiotherapists.',
			'img'   => $u . 'BTM-Layout-interior-1-Healing-Hands-Advanced-Physiotherapy-Clinic.webp',
			'alt'   => 'Healing Hands Advanced Physiotherapy Clinic - BTM Layout Branch',
		],
		[
			'title' => 'The treatment plan as per the patient needs',
			'text'  => 'Our team of best physiotherapists in Bangalore uses the most advanced and updated healing technologies to cure your pain, quickly and effectively. Our Therapists provide the treatment plan as per the patient needs and provide highest level of care.',
			'img'   => $u . 'Manual-Therapy-Healing-Hands-Advanced-Physiotherapy-Clinic-2.webp',
			'alt'   => 'Manual Therapy - Healing Hands Adv',
		],
		[
			'title' => 'Treat the entire root cause of your problem',
			'text'  => 'We completely assess and treat the entire root cause of your problem. This includes, but is not limited to, your work and home stressors, overall body condition, nourishment, hereditary and postural habits and patterns that are held in your muscles.',
			'img'   => $u . 'Therapeutic-Exercise-Healing-Hands-Advanced-Physiotherapy-Clinic.webp',
			'alt'   => 'Therapeutic Exercise - Healing Hands Advanced Physiotherapy Clinic',
		],
	];
}

/** "Services" (original homepage, same order, text, images and links). */
function hh_services() {
	return [
		[ 'title' => 'Orthopedic Physiotherapy', 'text' => 'Physiotherapy concerned with the treatment of injuries or disorders of the skeletal system and associated muscles, joints and ligaments.', 'url' => '/services/orthopedic-physiotherapy-bangalore/', 'img' => '/wp-content/uploads/2021/06/Musculoskeletal-Orthopaedic-Physiotherapy.webp', 'alt' => 'Musculoskeletal/ Orthopaedic Physiotherapy', 'icon' => 'airline_seat_legroom_reduced' ],
		[ 'title' => 'Neurological Physiotherapy', 'text' => 'Physiotherapy concerned with the treatment of patients with neurological conditions such as stroke, spinal cord injury, traumatic brain injury and Parkinson\'s disease.', 'url' => '/services/neurological-physiotherapy/', 'img' => '/wp-content/uploads/2023/02/Neurological-Physiotherapy.webp', 'alt' => 'Neurological Physiotherapy session by physiotherapist', 'icon' => 'psychology' ],
		[ 'title' => 'Physiotherapy At Home', 'text' => 'We specializes in providing home physiotherapy that helps you regain your strength, mobility & recover in the comfort & convenience of your own home.', 'url' => '/services/physiotherapy-at-home/', 'img' => '/wp-content/uploads/2021/06/Physiotherapy-at-home-Best-physiotherapy-clinic.webp', 'alt' => 'Physiotherapy at Home - Healing Hands Physiotherapy', 'icon' => 'home_health' ],
		[ 'title' => 'Sports Physiotherapy', 'text' => 'Physiotherapy that focuses on the prevention, treatment, and rehabilitation of injuries related to sports and exercise.', 'url' => '/services/sports-physiotherapy/', 'img' => '/wp-content/uploads/2021/06/Healing-Hands-Sports-Physiotherapy-best-physiotherapy-clinic-in-bangalore-e1622532660248.webp', 'alt' => 'Sports Physiotherapy by Healing Hands', 'icon' => 'sports_tennis' ],
	];
}

/** "Therapies" (original homepage). */
function hh_therapies() {
	return [
		'intro' => [
			'We provide wide range of Therapies and Treatments. You will be under good hands because all physiotherapists of our clinic are highly trained, experienced and certified. We make sure that you will receive the world-class physiotherapy treatment in Bangalore.',
			'Our Physiotherapists empower our client by providing them the best solution and by educating the client about their present conditions and how the particular therapy is going to help them in achieving the goal. We set the goals based on our client\'s needs and their overall condition.',
		],
		'items' => [
			[ 'Electrotherapy Modalities', '/wp-content/uploads/2021/07/Electrotherapy-Modalities-1.webp', 'Electrotherapy Modalities - Healing Hands Advanced Physiotherapy Clinic' ],
			[ 'Dry Needling', '/wp-content/uploads/2021/07/Dry-Needling-Healing-Hands-Advanced-Physiotherapy-Clinic-1.webp', 'Dry Needling - Healing Hands Advanced Physiotherapy Clinic' ],
			[ 'Cupping Therapy', '/wp-content/uploads/2021/07/Cupping-Therapy-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'Cupping Therapy - Healing Hands Advanced Physiotherapy Clinic' ],
			[ 'Manual Therapy', '/wp-content/uploads/2021/07/Manual-Therapy-Healing-Hands-Advanced-Physiotherapy-Clinic-2.webp', 'Manual Therapy - Healing Hands Adv' ],
			[ 'Therapeutic Exercise', '/wp-content/uploads/2021/07/Therapeutic-Exercise-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'Therapeutic Exercise - Healing Hands Advanced Physiotherapy Clinic' ],
			[ 'Kinesio Taping', '/wp-content/uploads/2021/07/Kinesio-Taping-Healing-Hands-Advanced-Physiotherapy-Clinic-2.webp', 'Kinesio Taping- Healing Hands Advanced Physiotherapy Clinic' ],
		],
	];
}

/** "Treatment by Symptoms" (original homepage). x/y = hotspot on the body diagram (viewBox 320×460). */
function hh_symptoms() {
	return [
		'back'   => [ 'label' => 'Back Pain', 'icon' => 'airline_seat_recline_extra', 'text' => 'Determining the cause behind back pain is not enough, as you need to focus on multiple treatments and therapies to produce better results.', 'url' => '/symptoms/back-pain/', 'x' => 160, 'y' => 205 ],
		'neck'   => [ 'label' => 'Neck Pain', 'icon' => 'accessibility_new', 'text' => 'The neck is made out of vertebrates that start from skull to upper torso. Cervical discs will absorb shocks between bones.', 'url' => '/symptoms/neck-pain/', 'x' => 160, 'y' => 80 ],
		'knee'   => [ 'label' => 'Knee Pain', 'icon' => 'directions_walk', 'text' => 'The knee joint is one of the largest joints of the human body. It will help you to walk, run or dance. Damage to any structure in the knee joint can impact normal movement.', 'url' => '/symptoms/knee-pain/', 'x' => 186, 'y' => 345 ],
		'muscle' => [ 'label' => 'Muscle Stiffness', 'icon' => 'self_improvement', 'text' => 'Muscle stiffness, also known as stiffness or tightness in the muscles. During muscle stiffness you will find it more difficult to move than you generally do after rest. In short stiff muscle impairs movement and flexibility.', 'url' => '/symptoms/muscle-stiffness/', 'x' => 104, 'y' => 150 ],
	];
}

/** "Why Us" (original homepage). */
function hh_why_us() {
	return [
		[ 'workspace_premium', 'Expert Physiotherapists', 'Our physiotherapists are highly trained & certified' ],
		[ 'bolt', 'Faster Recovery', 'Faster and long lasting recovery with Healing Hands' ],
		[ 'search_check', 'Accurate Diagnosis', 'Detailed assessment and accurate diagnosis' ],
		[ 'event_available', 'Hassle Free Appointments', 'Just select the date, time and fill up the form or simply call us' ],
		[ 'science', 'Evidence Based Treatment', 'Evidence based advanced treatment is done.' ],
		[ 'clean_hands', 'Hygienic Environment', 'We maintain safe and hygienic environment' ],
	];
}

/** "Our Team" (original homepage order). Client update 30 Nov 2026: Karthik → BTM, Iba at all 3 branches, Paul removed. */
function hh_doctors() {
	$u = '/wp-content/uploads/';
	return [
		[ 'Dr Vinayak Jyoti', '', $u . '2026/10/Dr-Vinayak-Jyoti-Director-of-Healing-Hands-Advanced-Physiotherapy-Clinic.jpg', 'Dr Vinayak Jyoti - Director of Healing Hands Advanced Physiotherapy Clinic' ],
		[ 'Dr Iba K.', 'Chief Physiotherapist & Operations Manager. Consults at JP Nagar, Jayanagar & BTM', $u . '2025/08/WhatsAppImage2025-08-15at8.46.30AM-ezgif.com-resize.jpg', 'Dr Iba - Chief Physiotherapist & Operations Manager' ],
		[ 'Dr Sreelakshmi Subash', 'Consultant Physiotherapist - JP Nagar Branch', $u . '2025/08/Dr-Sreelakshmi-Subash.jpg', 'Dr Sreelakshmi Subash - Consultant Physiotherapist JP Nagar Branch' ],
		[ 'Dr Divya Chandraprakash', 'Consultant Physiotherapist JP Nagar Branch', $u . '2025/11/DrDivyaChandraprakash-ezgif.com-resize.jpg', '' ],
		[ 'Dr Anindya Deb', 'Consultant Physiotherapist - BTM Branch', $u . '2025/03/Anindya-Deb-Consultant-Physiotherapist-JP-Nagar.webp', 'Dr Anindya Deb - Consultant Physiotherapist BTM Branch' ],
		[ 'Dr Mitali Baruah', 'Consultant Physiotherapist - Jayanagar Branch', $u . '2026/05/Dr-Mitali-Baruah.webp', 'Dr Mitali Baruah - Consultant Physiotherapist - Jayanagar Branch' ],
		[ 'Dr Samhitha P S', 'Consultant Physiotherapist - Jayanagar Branch', $u . '2025/08/Dr-Samitha-P-S.webp', 'Dr Samitha P S - Consultant Physiotherapist Jayanagar' ],
		[ 'Dr. KARTHIK VASAN', 'Consultant Physiotherapist - BTM Branch', $u . '2026/05/Dr.-KARTHIK-VASAN.webp', '' ],
		[ 'Dr. Jane Caryn Lobo', 'Consultant Physiotherapist - BTM Branch', $u . '2026/05/Dr.-Jane-Caryn-Lobo.webp', 'Dr. Jane Caryn Lobo - Consultant Physiotherapist - BTM Branch' ],
		[ 'Dr Baijnath Agrawal', 'Consultant Physician (Ayur). Ex Medical Officer RKMTBS, Ranchi', $u . '2021/11/Dr-Baijnath-Agrawal.webp', 'Dr Baijnath Agrawal - Consultant Physician (Ayur)' ],
	];
}

/**
 * "Physiotherapy in Bangalore" (original homepage: name, photo, link).
 * Addresses come from the original branch contact pages (original-site/pages/contact-us__*.md).
 */
function hh_branches() {
	return [
		'btm'       => [ 'name' => 'BTM Layout', 'icon' => 'apartment', 'page' => '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/', 'img' => '/wp-content/uploads/2021/07/BTM-Layout-Interior-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'alt' => 'Healing Hands Advanced Physiotherapy Clinic - BTM Layout, Bangalore', 'address' => [ 'No. 22, 7th cross, 1st B Main Rd,', 'near canara bank colony,', 'BTM 2nd Stage, Bengaluru,', 'Karnataka 560076' ] ],
		'jayanagar' => [ 'name' => 'Jayanagar', 'icon' => 'location_city', 'page' => '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/', 'img' => '/wp-content/uploads/2021/07/Jayanagar-Branch-Healing-Hands-Advanced-Physiotherapy-Clinic.webp', 'alt' => 'Healing Hands Advanced Physiotherapy Clinic - Jayanagar Branch, Bangalore', 'address' => [ '#54, 7th B Main Rd,', 'Opp. Ganesha Temple,', 'near cauvery emporium,', '4th Block, Jayanagar,', 'Bengaluru, Karnataka 560011' ] ],
		'jpnagar'   => [ 'name' => 'JP Nagar', 'icon' => 'nature_people', 'page' => '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/', 'img' => '/wp-content/uploads/2022/08/JP-Nagar-New.jpg', 'alt' => 'Exercise area of a Physiotherapy clinic', 'address' => [ '64/2, Sarakki Main Rd,', 'Sarakki Nagar, 1st Phase,', 'J. P. Nagar, Bengaluru,', 'Karnataka 560078' ] ],
	];
}

/** "Client Testimonials": the original shows three testimonial graphics; their wording (from the image alt text) is reproduced here. */
function hh_testimonials() {
	return [
		[ 'name' => 'Sheub Adnan', 'quote' => 'One of the Best Physiotherapy Clinic in Bangalore. My dad has osteoarthritis, he wasn’t able to walk properly or stand, within 20 days of physiotherapy at healing hands the pain was reduced to almost 60-70%.', 'img' => '/wp-content/uploads/2024/02/Sheub-Testimonial.png' ],
		[ 'name' => 'Jyoti', 'quote' => 'I was suffering from severe back pain but after visiting Healing Hands Advanced Physiotherapy Clinic in Bangalore, l am totally alright. All the doctors are so friendly and helpful. Excellent treatment.', 'img' => '/wp-content/uploads/2024/02/Jyoti-Testimonial.png' ],
		[ 'name' => 'Latha', 'quote' => 'Best physiotherapy in Bangalore.. My son who is suffering from muscular dystrophy has been getting treated at healing hands. I must say that we have chosen the best place for our son. I recommend this clinic to everyone', 'img' => '/wp-content/uploads/2024/02/Latha-Testimonial.png' ],
	];
}

/** Footer columns (original footer). */
function hh_footer_links() {
	return [
		'Find Us'      => [
			'Physiotherapy near me'                          => '/physiotherapy-near-me/',
			'Physiotherapist near me'                        => '/physiotherapist-near-me/',
			'Physiotherapy clinic near me'                   => '/physiotherapy-clinic-near-me/',
			'Non Surgical Knee Pain Treatment in Bangalore'  => 'https://thejointpro.com/',
		],
		'Our Branches' => [
			'JP Nagar, Bangalore'   => '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/',
			'Jayanagar, Bangalore'  => '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/',
			'BTM Layout, Bangalore' => '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/',
		],
	];
}

/**
 * Homepage hero (2 Dec 2026, owner-approved "A layout + B promise", diary 2 Dec): one H1 for everyone, then three
 * intent chips that switch the supporting line and the second button ([data-intents] in assets/js/main.js).
 * The first intent is the no-JS default. All three lines are in the HTML.
 */
const HH_HERO_H1 = [ 'Physiotherapy in Bangalore that gets you out of pain, and ', 'keeps you moving well', ' for life.' ];
const HH_HERO_INTENTS = [
	[ 'I’m in pain', 'We find what is causing the pain, explain it in plain words and start treatment on your first visit.', 'Find care for my problem', '#symptoms', 'compass' ],
	[ 'I’m recovering', 'After surgery, a fracture or an injury, we rebuild strength step by step and you move on only when you’re ready.', 'See the four phases', '#phases', 'activity' ],
	[ 'I want to move better', 'Stiff from the desk, training for something, or keen to stay steady as you age? We check how you move and build you a plan.', 'Meet BodyIQ, coming soon', '/bodyiq/', 'sparkles' ],
];

/**
 * BodyIQ (homepage teaser, template-parts/home/bodyiq.php). Wording describes the clinic's BodyIQ assessor app
 * (its steps, tests, result colours and re-test timing); health lines checked by Dr. Vinayak Jyoti, 2 Dec 2026.
 * While false: "coming soon", no price/date/booking, waitlist form only. Set true at launch (and see the diary's
 * launch checklist: /bodyiq/ page, Service schema, sitemap, llms.txt).
 */
const HH_BODYIQ_LIVE = false;
const HH_BODYIQ_HOME = false; // owner's request (2 Dec 2026): BodyIQ band hidden from the homepage for now; true brings it back (front-page.php)
const HH_BODYIQ_FORM = 'BodyIQ waitlist'; // CF7 form title (a copy of "Physiotherapy Near Me"); recreate on live at launch
function hh_bodyiq(): array {
	return [
		'h2'       => [ 'You check your sugar and your eyes. ', 'When did you last check how you move?' ],
		'lede'     => 'BodyIQ is a full movement check-up. In one visit a physiotherapist looks at how you stand, how freely your joints move, how you squat, bend and balance, and how strong and fit you are. Then you get a clear picture of where your body is doing well, what needs attention, and a plan to stay ahead of it.',
		'benefits' => [
			[ 'Spot problems early', 'A stiff ankle or weak hip often shows up as knee or back pain years later.' ],
			[ 'A colour for every area', 'Posture, mobility, movement, strength, fitness and balance, in plain words.' ],
			[ 'A plan you can start at home', 'Each finding comes with a short daily exercise to begin with.' ],
			[ 'Track it over the years', 'Re-test to see the change, the way you would with a blood test.' ],
		],
		'why'      => [
			'Strength, balance and fitness fade slowly, without pain, from our 30s onwards. Long desk days stiffen the neck, hips and upper back long before they ache. By the time something hurts, the cause has usually been there for years. BodyIQ is built to catch that early, while it is still easy to fix.',
			'Like a yearly health check, BodyIQ is most useful repeated. Your first visit sets your baseline. Every re-test shows what has improved and what to work on next, so you keep moving well at 30, 50 and 70.',
		],
		'journey'  => [
			[ 'Before your visit', [
				[ 'Book a BodyIQ visit', 'At one of our three clinics in South Bangalore.' ],
				[ 'Come as you are', 'Comfortable clothes. No referral, no pain needed.' ],
			] ],
			[ 'The visit', [
				[ 'A conversation', 'Past injuries, any pain, your workday, sleep, steps and stress.' ],
				[ 'A quick safety check', 'Blood pressure, heart rate, waist and height decide which fitness tests are safe today.' ],
				[ 'Posture and mobility', 'How you stand; neck, shoulders, upper back, hips and ankles on both sides.' ],
				[ 'Movement', 'Squat, bending, single-leg control and pushing. Good, faulty or painful.' ],
				[ 'Strength, fitness, balance', 'Grip, sit-to-stand, a step test and one-leg balance.' ],
			] ],
			[ 'After, the same day', [
				[ 'Your BodyIQ result', 'A colour for each area and your top findings, explained before you leave.' ],
				[ 'Your pathway', 'One of four next steps, below.' ],
				[ 'Re-test', 'See what changed, then set the next goal.' ],
			] ],
		],
		'paths'    => [
			[ 'g', 'Green', 'You are moving well. A stay-active plan keeps you there.', 'Re-test in 3 months' ],
			[ 'y', 'Yellow', 'Your body is compensating, nothing is injured. Smart Correct fixes the top findings.', '6–8 weeks, then re-test' ],
			[ 'r', 'Red', 'Your body isn’t handling load safely yet. Physio treatment comes first.', 'Re-test after 6 weeks' ],
			[ 'x', 'Doctor first', 'If a safety check flags something, we stop and refer you to a doctor.', 'Safety comes first' ],
		],
		'example'  => [
			'result'   => [ 'Yellow: compensating, nothing injured', 'Smart Correct, 6–8 weeks, then re-test' ],
			'areas'    => [ 'Posture' => 'g', 'Mobility' => 'y', 'Movement' => 'y', 'Strength' => 'g', 'Fitness' => 'g', 'Balance' => 'r' ],
			'findings' => [
				'Heels lift during the squat, a sign the ankles are not bending enough.',
				'Balance wobbles during the single-leg stand.',
				'The trunk leans sideways on one leg, a sign of weak hip and trunk control.',
			],
		],
	];
}

/** Homepage FAQ additions (2 Dec 2026), merged into home.json's list by template-parts/home/faq.php: [ position, q, a ]. */
const HH_FAQ_EXTRA = [
	[ 1, 'Do I need to be in pain to see a physiotherapist?', 'No. Many people come to us to improve their posture, ease stiffness from long desk days, prepare for a sport or stay strong and steady as they get older. We check how you move, find the weak links and give you a plan to stay ahead of problems.' ],
	[ 99, 'What is BodyIQ and when can I book it?', 'BodyIQ is a full movement check-up we are launching soon: posture, mobility, movement, strength, fitness and balance, with a clear result and a plan. It can’t be booked yet. [Join the waitlist](/bodyiq/#waitlist) and we’ll tell you first when it opens.' ],
];

/**
 * Review stars by reviewer (2 Dec 2026). Google reviews: the stars shown beside each one on the live pages
 * (original-site/pages/*.md). Testimonials: each testimonial post's own star_rating. A name not listed (Kiran Agrawal:
 * no rating anywhere) gets the "Verified" badge without stars; never guess one.
 */
const HH_REVIEW_STARS = [
	'Anand Davis' => 5, 'Anish Meduri' => 5, 'Ankur Kumar' => 5, 'Manoharan P' => 5, 'Niharika Maurya' => 5,
	'Ravindra Raghuwanshi' => 5, 'Robert Redford' => 5, 'sadiq SA' => 5, 'Sindhu Das' => 5,
	'Jyoti Bhaskar' => 5, 'Jyoti' => 5, 'Latha Ganesh' => 5, 'Latha' => 5, 'Mrs Ramya' => 5, 'Shueb Adnan' => 5, 'Sheub Adnan' => 5, 'Vivek Kumar' => 5,
];

/**
 * BodyIQ page (/bodyiq/, template-parts/page/bodyiq.php), 2 Dec 2026. Everything below describes what the clinic's
 * BodyIQ assessor app does (its areas, tests, purposes, home starters, safety rules and planned versions), in plain
 * words. Lines new since Dr. Vinayak Jyoti's check are listed in the diary for his review.
 */
function hh_bodyiq_page(): array {
	return [
		'areas'   => [
			[ 'Posture', 'How you stand', '#3D649F', [ 'Head and shoulders', 'Upper and lower back', 'Pelvis, knees and feet' ], 'An observation, not a verdict. It shows where load may be building, and on its own it counts for very little.' ],
			[ 'Mobility', 'How freely your joints move', '#2F6BD1', [ 'Neck turn', 'Overhead reach', 'Upper-back turn', 'Hip rotation', 'Ankle bend (knee to wall)' ], 'Measured on both sides. A stiff joint makes its neighbours work harder, which is often where pain starts.' ],
			[ 'Movement', 'How you squat, bend, step and push', '#0F52BA', [ 'Squat', 'Bending from the hips', 'Single-leg control', 'Push-up', 'Landing (athletes)' ], 'Each movement is marked good, faulty or painful. It shows whether you bend from the hips or the lower back, the movement behind most lifting strains.' ],
			[ 'Strength', 'How strong your muscles are', '#177A40', [ 'Grip strength', 'Five sit-to-stands', 'Push-ups', 'Single-leg heel raises', 'Side plank', 'Deep neck muscles' ], 'Grip strength reflects whole-body strength and is one of the best simple markers of healthy ageing.' ],
			[ 'Fitness', 'How well your heart and lungs cope', '#8F6406', [ '3-minute step test', '2-minute step in place (60+)' ], 'Aerobic fitness is one of the strongest markers of long-term health that you can change. We measure it by how fast your heart settles after a set effort.' ],
			[ 'Balance', 'How steady you are', '#B83A26', [ 'One-leg stand, each side', 'Heel-to-toe stand', 'Reach and walking, when needed' ], 'Balance fades quietly with age. It is what keeps you steady on stairs, uneven roads and getting out of a car.' ],
		],
		'habits'  => [ 'Your daily habits', 'Steps, protein, sleep and stress (a short, validated stress check). These decide how well your body recovers and how it holds up over the years.' ],
		'safety'  => [ 'Safety first', 'Blood pressure, resting heart rate, waist and height are checked before any fitness test. If blood pressure is 160/100 or higher, or your resting heart rate is above 100, the step test waits for another day. If anything needs a doctor, we stop and refer you.' ],
		'chain'   => [
			[ 'Stiff ankles', 'Knees and lower back', 'They absorb the load on stairs, squats and runs.' ],
			[ 'Stiff hips', 'Knees and lower back', 'They take the twist when the hip can’t rotate.' ],
			[ 'Stiff upper back', 'Neck and lower back', 'They twist instead when the upper back doesn’t turn.' ],
			[ 'Weak deep neck muscles', 'Neck and shoulders', 'They tire early on long screen days.' ],
			[ 'Weak calves', 'Achilles, ankles and knees', 'They get overloaded in walking, stairs and running.' ],
		],
		'starters' => [
			[ 'A stiff neck from screen work', 'Chin tucks and slow neck turns' ],
			[ 'Weak shoulder-blade control', 'Wall slides' ],
			[ 'Stiff ankles', 'Knee-to-wall rocks' ],
			[ 'Weak hip and trunk control', 'Glute bridges' ],
			[ 'Wobbly balance', 'One-leg stand at the kitchen counter' ],
			[ 'Long hours of sitting', 'Every 30–45 minutes, stand up, roll your shoulders and walk for a minute or two' ],
			[ 'Low fitness', 'An easy daily walk: 10 minutes a day, adding 2 minutes every few days' ],
		],
		'takeaway' => [ 'One colour for your overall result', 'A colour for each of the six areas', 'Your top findings, in plain words', 'A short home exercise for each finding', 'Your next step and your re-test date' ],
		'versions' => [
			[ 'Core', 'For most adults. All six areas.' ],
			[ 'Athlete', 'Adds landing and single-leg tests for people who run, jump or play.' ],
			[ 'Active 55+', 'A gentler fitness test and more balance checks.' ],
			[ 'Women', 'Shaped around women’s health and life stages.' ],
			[ 'Workplace', 'A short screening at workplace health camps.' ],
		],
		'faq'     => [
			[ 'Do I need to be in pain to have a BodyIQ check?', 'No. BodyIQ is built for people who feel fine and want to stay that way, as well as people who want to know why something keeps coming back.' ],
			[ 'Is BodyIQ a medical diagnosis?', 'No. It is a movement check-up by a physiotherapist. If something needs a doctor, such as very high blood pressure, we stop the check and refer you.' ],
			[ 'How is it different from a regular physiotherapy visit?', 'A regular visit focuses on a problem you already have. BodyIQ looks at your whole body, often before anything hurts, to find what is likely to cause trouble later.' ],
			[ 'What should I wear?', 'Comfortable clothes you can squat, bend and stretch in.' ],
			[ 'How often should I re-test?', 'It depends on your result: after 3 months if you are moving well, after your 6–8 week programme if you are compensating, or after 6 weeks of treatment if treatment comes first.' ],
			[ 'When can I book, and what will it cost?', 'BodyIQ is not open for booking yet. Dates and prices will be announced at launch. Join the waitlist and we’ll tell you first.' ],
		],
	];
}

/**
 * Hub index pages as grouped lists (owner chose option A, 2 Dec 2026; draft: claude.ai/artifact/6c2BxM5j5bAmwjaxLvH7kU).
 * Used by template-parts/page/hub.php for /services/, /therapies/ and /symptoms/. Per group: [ id, heading, one line, items ];
 * items map a child page's slug to [ short name, one plain sentence ]. Short names appear on these index pages only: each
 * page keeps its own title, H1 and description. The sentences are shortened from each page's own description (nothing new
 * claimed). A child page missing here still shows, in a last "More" group, so a new page is never hidden.
 */
const HH_HUBS = [
	'services'  => [
		[ 'in-pain', "If you're in pain or injured", 'Find the cause, ease it, and build strength so it stays away.', [
			'pain-management'                        => [ 'Pain Management', "Back, neck, shoulder, knee, nerve and joint pain that won't settle." ],
			'orthopedic-physiotherapy-bangalore'     => [ 'Orthopaedic Physiotherapy', 'Joint, muscle, ligament and spine problems: sprains, fractures, frozen shoulder.' ],
			'sports-physiotherapy'                   => [ 'Sports Physiotherapy', 'Treat the injury, rebuild strength and return to sport safely.' ],
		] ],
		[ 'surgery', 'After surgery, a stroke or a nerve condition', "Matched to your surgery and your doctor's advice.", [
			'pre-post-surgical-rehabilitation'       => [ 'Pre and Post Surgical Rehabilitation', 'Knee and hip replacement, ACL and meniscus repair, shoulder and spine surgery.' ],
			'neurological-physiotherapy'             => [ 'Neurological Physiotherapy', "After a stroke or spinal cord injury, and for Parkinson's, MS and Bell's palsy." ],
		] ],
		[ 'children-older-adults', 'For children and older adults', 'Care planned around age and stage of life.', [
			'pediatric-physiotherapy'                => [ 'Pediatric Physiotherapy', 'Babies, children and teens: developmental delay, cerebral palsy, sports injuries.' ],
			'geriatric-physiotherapy'                => [ 'Geriatric Physiotherapy', 'Arthritis, osteoporosis, balance and falls, rehab after joint replacement.' ],
			'balance-and-coordination-training'      => [ 'Balance and Coordination Training', 'For trips, falls and unsteadiness. Feel steady on stairs and uneven roads.' ],
		] ],
		[ 'staying-well', 'To stay strong and prevent problems', "For people who aren't in pain and want to stay that way.", [
			'strength-and-conditioning'              => [ 'Strength and Conditioning', 'Get stronger safely after an injury, before sport or surgery, and as you age.' ],
			'ergonomics-posture-correction'          => [ 'Ergonomics and Posture Correction', 'Ease neck and back pain from long laptop hours and set up your workspace.' ],
		] ],
		[ 'at-home', "If you can't come to us", 'A physiotherapist assesses, treats and plans with you at home.', [
			'physiotherapy-at-home-near-you-bangalore' => [ 'Physiotherapy at Home', 'After surgery, a stroke or a fall, or for older parents.' ],
		] ],
	],
	'therapies' => [
		[ 'hands-on', 'Hands-on care', "Your physiotherapist's hands, fine needles, cups or tape, to ease pain and stiffness.", [
			'manual-therapy'           => [ 'Manual Therapy', 'Joint mobilisation and soft-tissue release to ease pain and stiffness.' ],
			'sports-massage'           => [ 'Sports Massage', 'Ease tight, sore muscles and recover from training.' ],
			'dry-needling-therapy'     => [ 'Dry Needling', 'Fine needles release muscle knots (trigger points).' ],
			'cupping-therapy'          => [ 'Cupping Therapy', 'Suction cups lift tight muscle and fascia.' ],
			'kinesiology-taping'       => [ 'Kinesiology Taping', 'Stretchy tape supports joints and muscles while you keep moving.' ],
		] ],
		[ 'machines', 'Electrotherapy and machines', 'Painless treatments that ease pain so you can move, used alongside exercise.', [
			'electrotherapy-modalities' => [ 'Electrotherapy', 'TENS, IFT and muscle stimulation to ease pain and wake up weak muscles.' ],
			'therapeutic-ultrasound'   => [ 'Therapeutic Ultrasound', 'Sound waves warm and relax soft tissue.' ],
			'cold-laser-therapy'       => [ 'Cold Laser Therapy', 'A painless light treatment for joint, tendon and muscle pain.' ],
			'pemf-therapy'             => [ 'PEMF Therapy', 'A painless, non-invasive treatment for pain and swelling.' ],
		] ],
		[ 'exercise', 'Exercise', 'What makes the change last.', [
			'therapeutic-exercise'     => [ 'Therapeutic Exercise', 'Exercises chosen for you to restore movement, strength and balance.' ],
		] ],
	],
	'symptoms'  => [
		[ 'upper-body', 'Neck, shoulders and back', '', [
			'neck-pain'                   => [ 'Neck Pain', 'Stiff neck, tech neck, arm tingling and headaches from the neck.' ],
			'shoulder-pain'               => [ 'Shoulder Pain', 'Frozen shoulder, rotator cuff problems, trouble lifting and reaching.' ],
			'back-pain'                   => [ 'Back Pain', 'Causes, sciatica and when to worry.' ],
		] ],
		[ 'lower-body', 'Hips, knees and feet', '', [
			'hip-pain'                    => [ 'Hip Pain', 'Groin and outer hip pain; walking, sitting and stairs.' ],
			'knee-pain'                   => [ 'Knee Pain', "Osteoarthritis, meniscus and ligament injuries, runner's knee." ],
			'ankle-foot-pain'             => [ 'Ankle and Foot Pain', 'Sprains, heel pain and Achilles pain.' ],
		] ],
		[ 'everyday', 'From work, screens and posture', '', [
			'posture-related-pain'        => [ 'Posture-Related Pain', 'Neck, shoulder and back pain from sitting, screens and phones.' ],
			'work-related-pain'           => [ 'Work-Related Pain and Strain', 'From desk work, lifting, standing or driving.' ],
		] ],
		[ 'muscles-joints', 'Muscles and joints', '', [
			'muscle-joint-sports-injuries' => [ 'Muscle, Joint and Sports Injuries', 'Strains, sprains and joint injuries, and how to recover.' ],
			'muscle-stiffness'            => [ 'Muscle Stiffness', 'Why muscles feel tight and stiff, and how to ease it.' ],
			'post-surgery-pain-stiffness' => [ 'Post-Surgery Pain and Stiffness', 'After knee, hip, shoulder, spine and fracture surgery.' ],
		] ],
		[ 'nerves-balance', 'Nerves and balance', '', [
			'numbness-tingling-weakness'  => [ 'Numbness, Tingling and Weakness', 'In the arms or legs, and the warning signs that need a doctor.' ],
			'balance-walking-difficulties' => [ 'Balance and Walking Difficulties', 'Unsteady on your feet or afraid of falling.' ],
		] ],
	],
];
