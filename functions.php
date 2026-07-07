<?php
/**
 * Shopyra theme functions and definitions
 *
 * @package Shopyra
 */

/**
 * Theme setup: let WP manage the document <title> tag.
 *
 * Outputs the site title (and tagline on the front page) via wp_head(),
 * so header.php doesn't need a hardcoded <title>.
 */
function shopyra_theme_setup() {
	add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'shopyra_theme_setup' );

/**
 * Register the "About" textarea setting on Settings → General.
 */
function shopyra_register_about_setting() {
	register_setting(
		'general',
		'shopyra_about',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_textarea_field',
			'default'           => '',
		)
	);

	add_settings_field(
		'shopyra_about',
		__( 'About', 'shopyra' ),
		'shopyra_render_about_field',
		'general',
		'default',
		array( 'label_for' => 'shopyra_about' )
	);
}
add_action( 'admin_init', 'shopyra_register_about_setting' );

/**
 * Render the "About" textarea field.
 */
function shopyra_render_about_field() {
	?>
	<textarea
		name="shopyra_about"
		id="shopyra_about"
		rows="4"
		class="large-text"
		aria-describedby="shopyra-about-description"
	><?php echo esc_textarea( get_option( 'shopyra_about', '' ) ); ?></textarea>
	<p class="description" id="shopyra-about-description">
		<?php esc_html_e( 'A longer description of your store, shown in the site footer.', 'shopyra' ); ?>
	</p>
	<?php
}

/**
 * The Settings API only lets us append new fields to the end of the General
 * Settings page, so nudge the "About" row to sit right under Tagline.
 */
function shopyra_reposition_about_field( $hook_suffix ) {
	if ( 'options-general.php' !== $hook_suffix ) {
		return;
	}
	?>
	<script>
	document.addEventListener( 'DOMContentLoaded', function () {
		var aboutField = document.getElementById( 'shopyra_about' );
		var taglineField = document.getElementById( 'blogdescription' );

		if ( ! aboutField || ! taglineField ) {
			return;
		}

		var aboutRow = aboutField.closest( 'tr' );
		var taglineRow = taglineField.closest( 'tr' );

		if ( aboutRow && taglineRow && taglineRow.parentNode ) {
			taglineRow.parentNode.insertBefore( aboutRow, taglineRow.nextSibling );
		}
	} );
	</script>
	<?php
}
add_action( 'admin_footer-options-general.php', 'shopyra_reposition_about_field' );

/**
 * Register a public REST route exposing the "About" text.
 */
function shopyra_register_about_route() {
	register_rest_route(
		'shopyra/v1',
		'/about',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'shopyra_get_about',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'shopyra_register_about_route' );

/**
 * REST callback: return the "About" text.
 */
function shopyra_get_about() {
	return new WP_REST_Response( array( 'about' => get_option( 'shopyra_about', '' ) ), 200 );
}

/**
 * Register theme nav menus.
 */
function shopyra_register_menus() {
	register_nav_menus(
		array(
			'primary'        => __( 'Primary', 'shopyra' ),
			'footer-apps'    => __( 'Footer - Apps', 'shopyra' ),
			'footer-company' => __( 'Footer - Company', 'shopyra' ),
			'footer-support' => __( 'Footer - Support', 'shopyra' ),
		)
	);
}
add_action( 'after_setup_theme', 'shopyra_register_menus' );

/**
 * Register a public REST route exposing nav menu items by theme location.
 *
 * Core's /wp/v2/menu-items endpoint requires edit_theme_options, so it can't
 * be read by logged-out visitors. This route mirrors what wp_nav_menu()
 * would output, but as JSON for the frontend script to consume.
 */
function shopyra_register_menu_route() {
	register_rest_route(
		'shopyra/v1',
		'/menu/(?P<location>[a-zA-Z0-9_-]+)',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'shopyra_get_menu_items',
			'permission_callback' => '__return_true',
			'args'                => array(
				'location' => array(
					'required'          => true,
					'sanitize_callback' => 'sanitize_key',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'shopyra_register_menu_route' );

/**
 * REST callback: return menu items assigned to a theme location.
 */
function shopyra_get_menu_items( WP_REST_Request $request ) {
	$locations = get_nav_menu_locations();
	$location  = $request->get_param( 'location' );

	if ( empty( $locations[ $location ] ) ) {
		return new WP_REST_Response( array(), 200 );
	}

	$menu_items = wp_get_nav_menu_items( $locations[ $location ] );

	if ( ! $menu_items ) {
		return new WP_REST_Response( array(), 200 );
	}

	$items = array_map(
		function ( $item ) {
			return array(
				'id'      => $item->ID,
				'parent'  => (int) $item->menu_item_parent,
				'title'   => $item->title,
				'url'     => $item->url,
				'target'  => $item->target ? $item->target : '_self',
				'classes' => array_values( array_filter( $item->classes ) ),
			);
		},
		$menu_items
	);

	return new WP_REST_Response( $items, 200 );
}

/**
 * Enqueue frontend scripts and styles.
 */
function shopyra_enqueue_assets() {
	$asset_file = get_theme_file_path( 'build/index.asset.php' );

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'shopyra-frontend',
		get_theme_file_uri( 'build/index.js' ),
		$asset['dependencies'],
		$asset['version'],
		true
	);

	wp_enqueue_style(
		'shopyra-frontend',
		get_theme_file_uri( 'build/style-index.css' ),
		array(),
		$asset['version']
	);
}
add_action( 'wp_enqueue_scripts', 'shopyra_enqueue_assets' );

/**
 * Enqueue block editor only styles.
 */
function shopyra_enqueue_editor_assets() {
	$asset_file = get_theme_file_path( 'build/index.asset.php' );

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_style(
		'shopyra-editor',
		get_theme_file_uri( 'build/index.css' ),
		array(),
		$asset['version']
	);
}
add_action( 'enqueue_block_editor_assets', 'shopyra_enqueue_editor_assets' );
