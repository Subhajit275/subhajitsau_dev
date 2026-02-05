<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function gkp_default_network_settings() {
	return [
		'enabled'           => true,
		'ns_cloner'         => true,
		'placeholders'      => true,
		'enable_animations' => true,
		'default_template'  => 'clean',
	];
}

/* Silence Gravity Forms logging during automation */
add_filter( 'gform_enable_logging', '__return_false' );

