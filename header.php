<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link    https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Konte
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="http://gmpg.org/xfn/11">

	<meta name="facebook-domain-verification" content="6px45yd7e5f2b01ncckkzhofrxydto" />

	<!-- Facebook Pixel Code -->
	<!-- <script>
	!function(f,b,e,v,n,t,s)
	{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
	n.callMethod.apply(n,arguments):n.queue.push(arguments)};
	if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
	n.queue=[];t=b.createElement(e);t.async=!0;
	t.src=v;s=b.getElementsByTagName(e)[0];
	s.parentNode.insertBefore(t,s)}(window,document,'script',
	'https://connect.facebook.net/en_US/fbevents.js');
	fbq('init', '546655666037093'); 
	fbq('track', 'PageView');
	// fbq('track', 'AddToCart');
	</script>
	<noscript>
	<img height="1" width="1" 
	src="https://www.facebook.com/tr?id=546655666037093&ev=PageView
	&noscript=1"/>
	</noscript> -->
	<!-- End Facebook Pixel Code -->

<?php if(apply_filters( 'wpml_current_language', null ) == 'it') : ?>
	<script type="text/javascript">
	var _iub = _iub || [];
	_iub.csConfiguration = {"countryDetection":true,"enableUspr":true,"invalidateConsentWithoutLog":true,"perPurposeConsent":true,"siteId":1754702,"whitelabel":false,"cookiePolicyId":36365658,"lang":"it", "banner":{ "acceptButtonDisplay":true,"closeButtonRejects":true,"customizeButtonDisplay":true,"explicitWithdrawal":true,"listPurposes":true,"position":"float-top-center","rejectButtonDisplay":true }};
	</script>
	<script type="text/javascript" src="//cdn.iubenda.com/cs/gpp/stub.js"></script>
	<script type="text/javascript" src="//cdn.iubenda.com/cs/iubenda_cs.js" charset="UTF-8" async></script>
<?php else : ?>
	<script type="text/javascript">
	var _iub = _iub || [];
	_iub.csConfiguration = {"countryDetection":true,"enableUspr":true,"invalidateConsentWithoutLog":true,"perPurposeConsent":true,"siteId":1754702,"whitelabel":false,"cookiePolicyId":73775832,"lang":"en", "banner":{ "acceptButtonDisplay":true,"closeButtonRejects":true,"customizeButtonDisplay":true,"explicitWithdrawal":true,"listPurposes":true,"position":"float-top-center","rejectButtonDisplay":true }};
	</script>
	<script type="text/javascript" src="//cdn.iubenda.com/cs/gpp/stub.js"></script>
	<script type="text/javascript" src="//cdn.iubenda.com/cs/iubenda_cs.js" charset="UTF-8" async></script>
<?php endif; ?>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<?php do_action( 'konte_before_site' ) ?>

<div id="page" class="site">

	<?php do_action( 'konte_before_header' ); ?>

	<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
		<header id="masthead" class="site-header <?php echo esc_attr( implode( ' ', (array) apply_filters( 'konte_header_class', array() ) ) ); ?>">

			<?php do_action( 'konte_header' ); ?>

		</header><!-- #masthead -->
	<?php endif; ?>

	<?php do_action( 'konte_after_header' ); ?>

	<div id="content" class="site-content">

		<?php do_action( 'konte_before_content_wrapper' ); ?>

		<div class="site-content-container <?php echo esc_attr( apply_filters( 'konte_content_container_class', 'container' ) ) ?>">
