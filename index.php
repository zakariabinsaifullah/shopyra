<?php
/**
 * Root id to render content
 */

get_header();
?>

<div
	id="shopyra"
	data-home-url="<?php echo esc_url( home_url( '/' ) ); ?>"
	data-site-title="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
	data-site-tagline="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>"
	data-blog-url="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog' ) ); ?>"
	data-rest-url="<?php echo esc_url( rest_url() ); ?>"
></div>

<?php
get_footer();
