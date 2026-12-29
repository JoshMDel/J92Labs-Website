<?php
/**
 * The site's pages: where each one lives, and its title and description.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function j92_pages() {
	return array(
		'home'           => array(
			'name'        => 'Home',
			'title'       => 'SEO & Website Development Oudtshoorn | J92 Labs',
			'description' => 'J92 Labs builds fast, reliable websites for businesses in Oudtshoorn and provides SEO services that help improve visibility, traffic, and leads across the Eden Karoo region.',
		),
		'about-us'       => array(
			'name'        => 'About Us',
			'title'       => 'About Us | J92 Labs',
			'description' => 'J92 Labs is a digital marketing and website development business established in 2025, helping small businesses in the Central Karoo and Garden Route become digitally visible.',
		),
		'services'       => array(
			'name'        => 'Services',
			'title'       => 'Services & Pricing | J92 Labs',
			'description' => 'Website development, SEO, website audits and maintenance for small businesses in Oudtshoorn and the Eden Karoo region — with clear, upfront pricing.',
		),
		'blogs'          => array(
			'name'        => 'Blogs',
			'title'       => 'Blogs | J92 Labs',
			'description' => 'Insights on SEO, website development, and growing a small business online, from J92 Labs in Oudtshoorn.',
		),
		'contact_us'     => array(
			'name'        => 'Contact Us',
			'title'       => 'Contact Us | J92 Labs',
			'description' => 'Get in touch with J92 Labs for website development and SEO services in Oudtshoorn and the Eden Karoo region.',
		),
		'privacy-policy' => array(
			'name'        => 'Privacy Policy',
			'title'       => 'Privacy Policy | J92 Labs',
			'description' => "J92 Labs' privacy policy: what information we collect, how cookies and analytics are used on this site, and your rights under South Africa's POPIA.",
		),
	);
}
