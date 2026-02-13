<?php
/**
 * Footer Template
 *
 * Outputs the site footer and required WordPress hooks.
 *
 * @package Gatekeeper_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<footer class="site-footer" role="contentinfo">
	<div class="container">
		<p>
			&copy; <?php echo esc_html( date( 'Y' ) ); ?>
			<?php bloginfo( 'name' ); ?> | 
            Powered by <a href="https://gatekeeperpress.com/" target="_blank" rel="noopener noreferrer">Gatekeeper Press</a>.
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
