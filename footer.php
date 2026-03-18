<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Konte
 */

?>

</div><!-- .site-content-container -->

<?php do_action( 'konte_after_content_wrapper' ); ?>

</div><!-- #content -->

<?php do_action( 'konte_before_footer' ); ?>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
	<footer id="colophon" class="site-footer <?php echo esc_attr( implode( ' ', (array) apply_filters( 'konte_footer_class', array() ) ) ); ?>">

		<?php do_action( 'konte_footer' ) ?>

	</footer><!-- #colophon -->
<?php endif; ?>

<?php do_action( 'konte_after_footer' ); ?>

</div><!-- #page -->

<?php do_action( 'konte_after_site' ) ?>

<?php wp_footer(); ?>

<script type="text/javascript">
	// if(document.querySelector('.add-to-cart')) {
	// 	document.querySelectorAll('.add-to-cart').forEach(function(item){
	// 		item.addEventListener('click', function(){fbq('track', 'AddToCart');})
	// 	})
	// }
</script>

<script type="text/javascript">
_linkedin_partner_id = "2579833";
window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
window._linkedin_data_partner_ids.push(_linkedin_partner_id);
</script><script type="text/javascript">
(function(){var s = document.getElementsByTagName("script")[0];
var b = document.createElement("script");
b.type = "text/javascript";b.async = true;
b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
s.parentNode.insertBefore(b, s);})();
</script>
<noscript>
<img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=2579833&fmt=gif" />
</noscript>

</body>
</html>
