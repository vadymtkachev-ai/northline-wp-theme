<?php defined( 'ABSPATH' ) || exit;
/**
 * Basic SEO meta tags: description, Open Graph, Twitter Card.
 * Skipped entirely when an SEO plugin is active.
 */

function northline_has_seo_plugin(): bool {
	return defined( 'WPSEO_VERSION' )      // Yoast SEO
	       || defined( 'RANK_MATH_VERSION' )  // Rank Math
	       || defined( 'AIOSEO_VERSION' )     // All in One SEO
	       || defined( 'SEOPRESS_VERSION' );  // SEOPress
}

function northline_meta_description(): string {
	$seo         = northline_option( 'seo' );
	$description = '';

	if ( is_front_page() && ! empty( $seo['description'] ) ) {
		$description = $seo['description'];
	} elseif ( is_singular() && has_excerpt() ) {
		$description = get_the_excerpt();
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = wp_strip_all_tags( term_description() ); // Category/tag description from Posts → Categories
	} elseif ( is_singular() ) {
		$content     = wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content' ) ) );
		$description = wp_trim_words( $content, 30, '' );
	}

	if ( '' === trim( $description ) ) {
		$description = get_bloginfo( 'description' ); // Tagline as a last resort
	}

	// Collapse line breaks and repeated spaces into single spaces
	$description = trim( preg_replace( '/\s+/', ' ', $description ) );

	if ( mb_strlen( $description ) > 160 ) {
		$description = rtrim( mb_substr( $description, 0, 157 ) ) . '…';
	}

	return $description;
}

function northline_og_image(): string {
	if ( is_singular() && has_post_thumbnail() ) {
		return (string) get_the_post_thumbnail_url( null, 'large' );
	}

	$seo = northline_option( 'seo' );

	return ! empty( $seo['og_image'] )
		? (string) wp_get_attachment_image_url( (int) $seo['og_image'], 'full' )
		: '';
}

add_action( 'wp_head', 'northline_seo_meta', 1 );
function northline_seo_meta(): void {
	if ( northline_has_seo_plugin() ) {
		return;
	}

	$description = northline_meta_description();
	$image       = northline_og_image();
	$url         = is_singular() ? (string) wp_get_canonical_url() : '';

	$tags = [
		'description'    => $description,
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => $url,
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:locale'      => get_locale(),
		'og:image'       => $image,
		'twitter:card'   => $image ? 'summary_large_image' : 'summary',
	];

	foreach ( $tags as $key => $value ) {
		if ( '' === $value ) {
			continue;
		}

		// Open Graph uses "property", everything else uses "name"
		$attr = str_starts_with( $key, 'og:' ) ? 'property' : 'name';

		printf( '<meta %s="%s" content="%s">' . "\n", $attr, esc_attr( $key ), esc_attr( $value ) );
	}
}


add_action( 'wp_head', 'northline_schema', 2 );
function northline_schema(): void {
	if ( ! is_front_page() || northline_has_seo_plugin() ) {
		return;
	}

	$company  = northline_option( 'company' );
	$contacts = northline_option( 'contacts' );
	$social   = northline_option( 'social' );

	// Social profiles that are switched on
	$same_as = [];
	foreach ( $social['links'] ?? [] as $link ) {
		$url = is_array( $link['url'] ?? '' ) ? ( $link['url']['url'] ?? '' ) : ( $link['url'] ?? '' );

		if ( ! empty( $link['show'] ) && '' !== $url ) {
			$same_as[] = $url;
		}
	}

	$schema = [
		'@context'    => 'https://schema.org',
		'@type'       => 'LocalBusiness',
		'@id'         => home_url( '/#organization' ),
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'description' => $company['description'] ?? '',
		'telephone'   => $contacts['phone'] ?? '',
		'email'       => $contacts['email'] ?? '',
		'image'       => northline_og_image(),
		'logo'        => get_site_icon_url( 512 ),
		'address'     => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => $contacts['street'] ?? '',
			'addressLocality' => $contacts['city'] ?? '',
			'addressRegion'   => $contacts['state'] ?? '',
			'postalCode'      => $contacts['zip'] ?? '',
			'addressCountry'  => 'US',
		],
		'areaServed'  => [
			'@type' => 'Country',
			'name'  => 'United States',
		],
		'sameAs'      => $same_as,
	];

	$schema = northline_array_filter_recursive( $schema );

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
	);
}
