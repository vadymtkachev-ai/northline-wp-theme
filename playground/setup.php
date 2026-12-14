<?php
/**
 * Demo content for WordPress Playground.
 * Runs once from blueprint.json after the theme and Secure Custom Fields are installed.
 */

require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

const NORTHLINE_DEMO_DIR = '/wordpress/northline-demo';

/**
 * Copy a local file into the Media Library and return the attachment ID.
 */
function northline_demo_import_image( string $file ): int {
	$tmp = wp_tempnam( basename( $file ) );
	copy( NORTHLINE_DEMO_DIR . '/' . $file, $tmp );

	$id = media_handle_sideload( [ 'name' => $file, 'tmp_name' => $tmp ], 0 );

	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Load an exported "wp option list --format=json" file into the options table.
 */
function northline_demo_import_options( string $file ): void {
	$rows = json_decode( (string) file_get_contents( NORTHLINE_DEMO_DIR . '/' . $file ), true ) ?: [];

	foreach ( $rows as $row ) {
		// Values like Link fields are exported as serialized strings
		update_option( $row['option_name'], maybe_unserialize( $row['option_value'] ) );
	}
}

/**
 * Create a nav menu from [ title => url ] pairs and return its ID.
 */
function northline_demo_create_menu( string $name, array $items ): int {
	$menu_id = wp_create_nav_menu( $name );

	foreach ( $items as $title => $url ) {
		wp_update_nav_menu_item( $menu_id, 0, [
			'menu-item-title'  => $title,
			'menu-item-url'    => $url,
			'menu-item-type'   => 'custom',
			'menu-item-status' => 'publish',
		] );
	}

	return (int) $menu_id;
}

// 1. General settings
update_option( 'blogname', 'NorthLine Freight' );
update_option( 'blogdescription', 'Asset-based trucking across the lower 48' );
update_option( 'timezone_string', 'America/New_York' );
update_option( 'permalink_structure', '/%postname%/' );

// 2. Images
$hero_image   = northline_demo_import_image( 'truck.webp' );
$social_image = northline_demo_import_image( 'northline-social.jpg' );
$site_icon    = northline_demo_import_image( 'northline-site-icon.png' );

update_option( 'site_icon', $site_icon );

// 3. Theme Settings (values + SCF field references), then the image that has a new ID here
northline_demo_import_options( 'options.json' );
northline_demo_import_options( 'options-refs.json' );
update_option( 'options_seo_og_image', $social_image );

// 4. Pages
$home_content = (string) file_get_contents( NORTHLINE_DEMO_DIR . '/home.html' );
$home_content = str_replace( '"%HERO_IMAGE%"', (string) $hero_image, $home_content );

// Root-relative button links ("/#quote") would point outside the Playground site, make them absolute
$home_content = str_replace( '"url":"/', '"url":"' . home_url( '/' ), $home_content );

$home_id = wp_insert_post( [
	'post_type'    => 'page',
	'post_status'  => 'publish',
	'post_title'   => 'Home',
	'post_content' => wp_slash( $home_content ), // wp_insert_post() unslashes, keep JSON escapes intact
] );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );

// WordPress creates a draft Privacy Policy page on install
$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
if ( $privacy_id ) {
	wp_update_post( [ 'ID' => $privacy_id, 'post_status' => 'publish' ] );
}

// 5. Menus
$home = home_url( '/' );

$primary = northline_demo_create_menu( 'Primary', [
	'Services'     => $home . '#services',
	'Why Us'       => $home . '#why',
	'Testimonials' => $home . '#testimonials',
	'Contact'      => $home . '#quote',
] );

$services = northline_demo_create_menu( 'Services', [
	'Full Truckload' => $home . '#services',
	'LTL Shipping'   => $home . '#services',
	'Refrigerated'   => $home . '#services',
	'Expedited'      => $home . '#services',
] );

$company = northline_demo_create_menu( 'Company', [
	'About Us'                => $home . '#why',
	'Careers & Driving Jobs'  => $home . '#quote',
	'Shipper Portal'          => $home . '#quote',
	'Privacy Policy'          => $privacy_id ? get_permalink( $privacy_id ) : $home,
] );

set_theme_mod( 'nav_menu_locations', [
	'primary'         => $primary,
	'footer_services' => $services,
	'footer_company'  => $company,
] );

// 6. Playground cannot send email: report success so the quote form demo works
wp_mkdir_p( WPMU_PLUGIN_DIR );
file_put_contents(
	WPMU_PLUGIN_DIR . '/northline-demo-mail.php',
	"<?php\n// Demo only: pretend every email was sent\nadd_filter( 'pre_wp_mail', '__return_true' );\n"
);

flush_rewrite_rules();
