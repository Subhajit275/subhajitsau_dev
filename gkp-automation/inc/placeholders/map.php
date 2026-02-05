<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Placeholder → payload key mapping
 */
function gkp_placeholder_map() {

	return [
		'{{GKP_AUTHOR_NAME}}'     => 'author_name',
		'{{GKP_AUTHOR_TAGLINE}}'  => 'author_tagline',
		'{{GKP_BOOK_TITLE}}'      => 'book_title',
		'{{GKP_CONTACT_EMAIL}}'   => 'email',

		// Social placeholders
		'{{GKP_SOCIAL_INSTAGRAM}}' => 'social_instagram',
		'{{GKP_SOCIAL_FACEBOOK}}'  => 'social_facebook',
		'{{GKP_SOCIAL_TWITTER}}'   => 'social_twitter',
		'{{GKP_SOCIAL_LINKEDIN}}'  => 'social_linkedin',
		'{{GKP_SOCIAL_YOUTUBE}}'   => 'social_youtube',
		'{{GKP_SOCIAL_WEBSITE}}'   => 'social_website',
	];
}
