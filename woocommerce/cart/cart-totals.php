<?php
/**
 * Cart totals
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-totals.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="cart_totals <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?>">

	<?php do_action( 'woocommerce_before_cart_totals' ); ?>

	<h2><?php esc_html_e( 'Cart totals', 'woocommerce' ); ?></h2>

	<table cellspacing="0" class="shop_table shop_table_responsive cart-subtotal-table">
		<tr class="cart-subtotal">
			<th><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></th>
			<td data-title="<?php esc_attr_e( 'Subtotal', 'woocommerce' ); ?>"><?php wc_cart_totals_subtotal_html(); ?></td>
		</tr>
	</table>

	<table cellspacing="0" class="shop_table shop_table_responsive">

		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<tr class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
				<th><?php wc_cart_totals_coupon_label( $coupon ); ?></th>
				<td data-title="<?php echo esc_attr( wc_cart_totals_coupon_label( $coupon, false ) ); ?>"><?php wc_cart_totals_coupon_html( $coupon ); ?></td>
			</tr>
		<?php endforeach; ?>

		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>

			<?php do_action( 'woocommerce_cart_totals_before_shipping' ); ?>

			<?php wc_cart_totals_shipping_html(); ?>

			<?php do_action( 'woocommerce_cart_totals_after_shipping' ); ?>

		<?php elseif ( WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' ) ) : ?>

			<tr class="shipping">
				<th><?php esc_html_e( 'Shipping', 'woocommerce' ); ?></th>
				<td data-title="<?php esc_attr_e( 'Shipping', 'woocommerce' ); ?>"><?php woocommerce_shipping_calculator(); ?></td>
			</tr>

		<?php endif; ?>

		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<tr class="fee">
				<th><?php echo esc_html( $fee->name ); ?></th>
				<td data-title="<?php echo esc_attr( $fee->name ); ?>"><?php wc_cart_totals_fee_html( $fee ); ?></td>
			</tr>
		<?php endforeach; ?>

		<?php
		if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) {
			$taxable_address = WC()->customer->get_taxable_address();
			$estimated_text  = '';

			if ( WC()->customer->is_customer_outside_base() && ! WC()->customer->has_calculated_shipping() ) {
				/* translators: %s location. */
				$estimated_text = sprintf( ' <small>' . esc_html__( '(estimated for %s)', 'woocommerce' ) . '</small>', WC()->countries->estimated_for_prefix( $taxable_address[0] ) . WC()->countries->countries[ $taxable_address[0] ] );
			}

			if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) {
				foreach ( WC()->cart->get_tax_totals() as $code => $tax ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					?>
					<tr class="tax-rate tax-rate-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
						<th><?php echo esc_html( $tax->label ) . $estimated_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
						<td data-title="<?php echo esc_attr( $tax->label ); ?>"><?php echo wp_kses_post( $tax->formatted_amount ); ?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr class="tax-total">
					<th><?php echo esc_html( WC()->countries->tax_or_vat() ) . $estimated_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<td data-title="<?php echo esc_attr( WC()->countries->tax_or_vat() ); ?>"><?php wc_cart_totals_taxes_total_html(); ?></td>
				</tr>
				<?php
			}
		}
		?>

	</table>

	<table cellspacing="0" class="shop_table shop_table_responsive order-total-table">
		<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>

		<tr class="order-total">
			<th><?php esc_html_e( 'Total', 'woocommerce' ); ?></th>
			<td data-title="<?php esc_attr_e( 'Total', 'woocommerce' ); ?>"><?php wc_cart_totals_order_total_html(); ?></td>
		</tr>

		<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>

	</table>

	<div class="wc-proceed-to-checkout">
		<?php 
			$lm_minimum = 6;
			$catsArray = [];
			$bagInBoxID = 25;
			if( ICL_LANGUAGE_CODE == 'en' ) {
				$bagInBoxID = 43;
			}
			$confezID = 80;
			if( ICL_LANGUAGE_CODE == 'en' ) {
				$confezID = 34;
			}
			$esperienzeID = 72;
			if( ICL_LANGUAGE_CODE == 'en' ) {
					$esperienzeID = 74;
			}
			$bagInBoxSostID = 64;
			// if( ICL_LANGUAGE_CODE == 'en' ) {
			//     $bagInBoxSostID = 65;
			// }
			$boxCount = 0;
			$lm_bottlesCount = 0;
			wc_clear_notices();
			
			foreach ( WC()->cart->get_cart() as $cart_item ) {
				$categoryID = 0;
				if( $cart_item['data']->get_parent_id() != 0 ) {
					$categoryID = wc_get_product( $cart_item['data']->get_parent_id() )->get_category_ids()[0];
				} else {
					// Check if category is already a key inside the arra
					$categoryID = $cart_item['data']->get_category_ids()[0];
				}
				
				if(count($cart_item['variation']) > 0 && $cart_item['variation']['attribute_bottiglia'] === '1,5L (Magnum)') {

				} else {
		
					if($categoryID != $confezID && $categoryID != $esperienzeID) {
						if ($categoryID == $bagInBoxID || $categoryID == $bagInBoxSostID) {
							$boxCount += $cart_item['quantity'];
						} else {
							$lm_bottlesCount += $cart_item['quantity'];
						}
					} 
				}
			}
			
			//var_dump($lm_bottlesCount);
    	?>

		<?php if( ($lm_bottlesCount < $lm_minimum || $lm_bottlesCount%6 != 0) && $lm_bottlesCount > 0 ) : ?>
			<?php 
				if( ICL_LANGUAGE_CODE == 'it' ) {
				 	wc_add_notice(sprintf( 'È necessario che le bottiglie nel carrello siano almeno '. $lm_minimum .' o multipli di 6.<br>'), 'error' );
				} else {
					wc_add_notice(sprintf( 'You need at least '. $lm_minimum .' bottles to proceed to checkout (or multiple of 6).<br>'), 'error' );
				} ?>
				<a href="<?php echo get_home_url(); ?>" class="button">Torna allo Shop</a>
		<?php elseif( $boxCount != 0 && $boxCount < 2 && $lm_bottlesCount == 0) : 
			if( ICL_LANGUAGE_CODE == 'it' ) {
				wc_add_notice( sprintf( 'È necessario che i bag-in-box nel carrello siano almeno 2.<br>'), 'error' );
			} else {
				wc_add_notice( sprintf( 'You need at least 2 bag-in-box to proceed to checkout...<br>'), 'error' );
			}
				?>
				<a href="<?php echo get_home_url(); ?>" class="button">Torna allo Shop</a>
		<?php else : ?>
			
			<?php do_action( 'woocommerce_proceed_to_checkout' ); ?>

		<?php endif; ?>
	</div>

	<?php do_action( 'woocommerce_after_cart_totals' ); ?>

</div>
