<?php
/**
 * Header Template
 *
 * Outputs the document head and site header including branding
 * and primary navigation.
 *
 * @package Gatekeeper_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header" role="banner">
	<div class="container">

		<?php
		/**
		 * Site Branding
		 */
		if ( is_front_page() ) :
			?>
			<h1 class="site-title"><?php bloginfo( 'name' ); ?></h1>
		<?php else : ?>
			<p class="site-title"><?php bloginfo( 'name' ); ?></p>
		<?php endif; ?>

		<?php
		/**
		 * Primary Navigation
		 */
		wp_nav_menu(
			[
				'theme_location' => 'primary',
				'container'      => 'nav',
				'container_class'=> 'primary-navigation',
				'menu_class'     => 'primary-menu',
				'fallback_cb'    => false,
			]
		);
		?>

	</div>
</header>