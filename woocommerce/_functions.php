<?php

// add_action( 'wp_enqueue_scripts', 'main_scripts' );
// function main_scripts() {
//     wp_dequeue_script('parent_theme_script_handle');
//     wp_enqueue_script( 'scriptJS', get_bloginfo( 'stylesheet_directory' ) . '/js/script.min.js', array( 'jquery' ), '1.5' );
// }

require_once( 'script/google-analytics.php' );
add_action('wp_footer', 'lm_google_analytics');

// define the woocommerce_shop_loop_item_title callback 
function add_doc_woocommerce_after_shop_loop_item_title() { 
    the_content();
}; 
         
add_action( 'woocommerce_after_shop_loop_item_title', 'add_doc_woocommerce_after_shop_loop_item_title', 1 ); 

/**
 * Set a minimum order amount for checkout
 */
//add_action( 'woocommerce_checkout_process', 'lm_minimum_order_amount' );
//add_action( 'woocommerce_before_cart' , 'lm_minimum_order_amount' );
 
function lm_minimum_order_amount() {
	// !! Other part of the fix in: woocommerce/cart/cart-totals.php:105 !!
    $lm_minimum = 6;
    $catsArray = [];
    $bagInBoxID = 25;
    if( ICL_LANGUAGE_CODE == 'en' ) {
        $bagInBoxID = 43;
    }
    $confezID = 35;
    if( ICL_LANGUAGE_CODE == 'en' ) {
        $confezID = 34;
    }
    $bagInBoxSostID = 64;
    // if( ICL_LANGUAGE_CODE == 'en' ) {
    //     $bagInBoxSostID = 65;
    // }
    $boxCount = 0;
    $lm_bottlesCount = 0;
    wc_clear_notices();

    if( is_cart() ) {
        foreach ( WC()->cart->get_cart() as $cart_item ) {
            $categoryID = 0;
            if( $cart_item['data']->get_parent_id() != 0 ) {
                $categoryID = wc_get_product( $cart_item['data']->get_parent_id() )->get_category_ids()[0];
            } else {
                // Check if category is already a key inside the arra
                $categoryID = $cart_item['data']->get_category_ids()[0];
            }

            var_dump($categoryID);

            if(count($cart_item['variation']) > 0 && $cart_item['variation']['attribute_bottiglia'] === '1,5L (Magnum)') {
            } else {

                if($categoryID != $confezID) {
                    if ($categoryID == $bagInBoxID || $categoryID == $bagInBoxSostID) {
                        $boxCount += $cart_item['quantity'];
                    } else {
                        $lm_bottlesCount += $cart_item['quantity'];
                    }
                }
            }
        }

        var_dump($lm_bottlesCount);
     
        if( ICL_LANGUAGE_CODE == 'en' ) {

            if( ($lm_bottlesCount < $lm_minimum || $lm_bottlesCount%6 != 0) && $lm_bottlesCount > 0 ) {
                wc_add_notice( sprintf( 'You need at least '. $lm_minimum .' bottles to proceed to checkout (or multiple of 6).<br>'), 'error' );
            } else if ( $boxCount < 2 && $lm_bottlesCount == 0 && $boxCount != 0 ) {
                wc_add_notice( sprintf( 'You need at least 2 bag-in-box to proceed to checkout.<br>'), 'error' );
            } 
        } else {
            if( ($lm_bottlesCount < $lm_minimum || $lm_bottlesCount%6 != 0) && $lm_bottlesCount > 0 ) {
                wc_add_notice( sprintf( 'È necessario che le bottiglie nel carrello siano almeno '. $lm_minimum .' o multipli di 6.<br>'), 'error' );
            } else if ( $boxCount < 2 && $lm_bottlesCount == 0 && $boxCount != 0 ) {
                wc_add_notice( sprintf( 'È necessario che i bag-in-box nel carrello siano almeno 2.<br>'), 'error' );
            } 
        }
        
        
    }

   
}

//remove_action( 'woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_button_view_cart', 10 );
//remove_action( 'woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_proceed_to_checkout', 20 );

function lm_woocommerce_widget_shopping_cart_button_view_cart() {
	$lm_minimum = 6;
	if ( WC()->cart->get_cart_contents_count() >= $lm_minimum ) {
		echo '<a href="' . esc_url( wc_get_cart_url() ) . '" class="button wc-forward">' . esc_html__( 'View cart', 'woocommerce' ) . '</a>';
	}
}
function lm_woocommerce_widget_shopping_cart_proceed_to_checkout() {
    $lm_minimum = 6;
    $catsArray = [];
    $bagInBoxID = 25;
    if( ICL_LANGUAGE_CODE == 'en' ) {
        $bagInBoxID = 43;
    }
    $confezID = 35;
    if( ICL_LANGUAGE_CODE == 'en' ) {
        $confezID = 34;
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
                if( $cart_item['data']->get_parent_id() != 0 ) {
                    $categoryID = wc_get_product( $cart_item['data']->get_parent_id() )->get_category_ids()[0];
                }

                if($categoryID != $confezID) {
                    if ($categoryID == $bagInBoxID || $categoryID == $bagInBoxSostID) {
                        $boxCount += $cart_item['quantity'];
                    } else {
                        $lm_bottlesCount += $cart_item['quantity'];
                    }
                }
            }
        }
        
        if( ICL_LANGUAGE_CODE == 'en' ) {
            // foreach( $catsArray as $key => $value ) {
                if( ($lm_bottlesCount < $lm_minimum || $lm_bottlesCount%6 != 0) && $lm_bottlesCount > 0 ) {
                    if( !is_cart() ){
                        echo '<div class="woocommerce-error" role="alert">
                        <span class="svg-icon icon-error size-normal message-icon"><svg role="img"> <use href="#error" xlink:href="#error"></use> </svg></span>	<ul class="error-message">
                                        <li>You need at least '. $lm_minimum .' bottles to proceed to checkout (or multiple of 6).<br><br></li>
                                </ul>
                        <span class="svg-icon icon-close size-normal close-message"><svg role="img"> <use href="#close" xlink:href="#close"></use> </svg></span></div>';
                    }
                    echo '<a href="'.get_home_url().'" class="button wc-forward" style="padding: 10px 0px">Torna allo Shop</a>';
                } else if ( $boxCount < 2 && $lm_bottlesCount == 0 && $boxCount != 0 ) {
                    if( !is_cart() ){
                        echo '<div class="woocommerce-error" role="alert">
                        <span class="svg-icon icon-error size-normal message-icon"><svg role="img"> <use href="#error" xlink:href="#error"></use> </svg></span>	<ul class="error-message">
                                        <li>You need at least 2 bag-in-box to proceed to checkout.<br></li>
                                </ul>
                        <span class="svg-icon icon-close size-normal close-message"><svg role="img"> <use href="#close" xlink:href="#close"></use> </svg></span></div>';
                    }
                    echo '<a href="'.get_home_url().'" class="button wc-forward" style="padding: 10px 0px">Torna allo Shop</a>';
                } else {
                    echo '<a href="' . esc_url( wc_get_checkout_url() ) . '" class="button checkout wc-forward">' . esc_html__( 'Checkout', 'woocommerce' ) . '</a>';
                }
            } else {
                if( ($lm_bottlesCount < $lm_minimum || $lm_bottlesCount%6 != 0) && $lm_bottlesCount > 0 ) {
                    if( !is_cart() ){
                        echo '<div class="woocommerce-error" role="alert">
                        <span class="svg-icon icon-error size-normal message-icon"><svg role="img"> <use href="#error" xlink:href="#error"></use> </svg></span>	<ul class="error-message">
                                        <li>È necessario che le bottiglie nel carrello siano almeno '. $lm_minimum .' o multipli di 6.<br><br></li>
                                </ul>
                        <span class="svg-icon icon-close size-normal close-message"><svg role="img"> <use href="#close" xlink:href="#close"></use> </svg></span></div>';
                    }
                    echo '<a href="'.get_home_url().'" class="button wc-forward" style="padding: 10px 0px">Torna allo Shop</a>';
                } else if ( $boxCount < 2 && $lm_bottlesCount == 0 && $boxCount != 0 ) {
                    if( !is_cart() ){
                        echo '<div class="woocommerce-error" role="alert">
                        <span class="svg-icon icon-error size-normal message-icon"><svg role="img"> <use href="#error" xlink:href="#error"></use> </svg></span>	<ul class="error-message">
                                        <li>È necessario che i bag-in-box nel carrello siano almeno 2.<br></li>
                                </ul>
                        <span class="svg-icon icon-close size-normal close-message"><svg role="img"> <use href="#close" xlink:href="#close"></use> </svg></span></div>';
                    }
                    echo '<a href="'.get_home_url().'" class="button wc-forward" style="padding: 10px 0px">Torna allo Shop</a>';
                } else {
                    echo '<a href="' . esc_url( wc_get_checkout_url() ) . '" class="button checkout wc-forward">' . esc_html__( 'Checkout', 'woocommerce' ) . '</a>';
                }
            }
        
   
    
}
//add_action( 'woocommerce_widget_shopping_cart_buttons', 'lm_woocommerce_widget_shopping_cart_button_view_cart', 10 );
//add_action( 'woocommerce_widget_shopping_cart_buttons', 'lm_woocommerce_widget_shopping_cart_proceed_to_checkout', 20 );




/**
 * @snippet       Display Categories Under Product Name @ WooCommerce Cart
 * @how-to        Get CustomizeWoo.com FREE
 * @sourcecode    https://businessbloomer.com/?p=72844
 * @author        Rodolfo Melogli
 * @testedwith    WooCommerce 3.2.1
 */
 
add_filter( 'woocommerce_cart_item_name', 'lm_cart_item_category', 99, 3);
 
function lm_cart_item_category( $name, $cart_item, $cart_item_key ) {
 
    $product_item = $cart_item['data'];
     
    // make sure to get parent product if variation
    if ( $product_item->is_type( 'variation' ) ) {
    $product_item = wc_get_product( $product_item->get_parent_id() );
    } 
     
    $cat_ids = $product_item->get_category_ids();
     
    // if product has categories, concatenate cart item name with them
    if ( $cat_ids ) $name .= '</br>' . wc_get_product_category_list( $product_item->get_id(), ', ', '<span class="posted_in">' . _n( 'Categoria: ', 'Categorie:', count( $cat_ids ), 'woocommerce' ) . ' ', '</span>' );
     
    return $name;
 
}

/**
 * Override loop template and show quantities next to add to cart buttons
 */
//add_filter( 'woocommerce_loop_add_to_cart_link', 'lm_quantity_inputs_for_woocommerce_loop_add_to_cart_link', 10, 2 );
function lm_quantity_inputs_for_woocommerce_loop_add_to_cart_link( $html, $product ) {
	if ( !is_single() && $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() && ! $product->is_sold_individually() ) {
		$html = '<form class="cart" action="' . esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ) .'" method="post" enctype="multipart/form-data">';
		$html .= woocommerce_quantity_input(
			array(
				'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
				'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
				'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
      ), $product, false
		);
		$html .= '<button type="submit" name="add-to-cart" value="'. esc_attr( $product->get_id() ) . '" class="alt"><span class="svg-icon icon-shop-bag-5 size-normal shopping-cart-icon"><svg role="img"><use href="#shop-bag-5" xlink:href="#shop-bag-5"></use></svg></span></button>';
		$html .= '</form>';
	}

	return $html;
}


add_action( 'wp_enqueue_scripts', 'konte_child_enqueue_scripts', 20 );

function konte_child_enqueue_scripts() {

	//wp_enqueue_style( 'customCss' , get_stylesheet_directory_uri() . '/css/custom.css', array('konte-woocommerce'), '1.8', 'all' );

}


/* ---------------- Customizing checkout fields ---------------- */

// Hook in
add_filter( 'woocommerce_checkout_fields' , 'lm_custom_override_checkout_fields' );

// Our hooked in function - $fields is passed via the filter!
function lm_custom_override_checkout_fields( $fields ) {
    
    $billing_fields = array();

    $default_iva = '';
    if ( is_user_logged_in() ) {
        $current_user = wp_get_current_user();
        $default_cf = get_user_meta($current_user->ID, 'C.F.', true);
        $default_iva = get_user_meta($current_user->ID, 'P.IVA', true);
    }
    foreach($fields['billing'] as $kbf => $vbf) {
        $billing_fields[$kbf] = $vbf;
        if($kbf == 'billing_company') {
            if( ICL_LANGUAGE_CODE == 'it' ) {
                
                $billing_fields['billing_CF'] = array(
                'label'     => __('C.F.', 'woocommerce'),
                'placeholder'   => _x('C.F.', 'placeholder', 'woocommerce'),
                'required'  => true,
                'class'     => array('form-row-wide'),
                'clear'     => false,
                'default'   => $default_cf
                );

                $billing_fields['billing_IVA'] = array(
                'label'     => __('P.IVA', 'woocommerce'),
                'placeholder'   => _x('P.IVA', 'placeholder', 'woocommerce'),
                'required'  => false,
                'class'     => array('form-row-wide'),
                'clear'     => false,
                'default'   => $default_iva
                );

                $billing_fields['billing_SDI'] = array(
                'label'     => __('Codice SDI', 'woocommerce'),
                'placeholder'   => _x('Codice SDI', 'placeholder', 'woocommerce'),
                'required'  => false,
                'class'     => array('form-row-wide'),
                'clear'     => true
                );
                
            }
        }
    }

    $fields['billing'] = $billing_fields;

    return $fields;
}

/**
 * Display field value on the order edit page
 */
 
add_action( 'woocommerce_admin_order_data_after_billing_address', 'lm_checkout_field_display_admin_order_meta', 10, 1 );

function lm_checkout_field_display_admin_order_meta($order){
    if( ICL_LANGUAGE_CODE == 'it' ) {
        echo '<p><strong>'.__('C.F.').':</strong> ' . get_post_meta( $order->get_id(), 'C.F.', true ) . '</p>';
        echo '<p><strong>'.__('P.IVA').':</strong> ' . get_post_meta( $order->get_id(), 'P.IVA', true ) . '</p>';
        echo '<p><strong>'.__('Codice SDI').':</strong> ' . get_post_meta( $order->get_id(), 'Codice SDI', true ) . '</p>';
    }
}

/**
 * Update the order meta with field value
 */
add_action( 'woocommerce_checkout_update_order_meta', 'lm_custom_checkout_field_update_order_meta' );

function lm_custom_checkout_field_update_order_meta( $order_id ) {
    if( ICL_LANGUAGE_CODE == 'it' ) {
        if ( ! empty( $_POST['billing_CF'] ) ) {
            update_post_meta( $order_id, 'C.F.', sanitize_text_field( $_POST['billing_CF'] ) );
        }

        if ( ! empty( $_POST['billing_IVA'] ) ) {
            update_post_meta( $order_id, 'P.IVA', sanitize_text_field( $_POST['billing_IVA'] ) );
        }

        if ( ! empty( $_POST['billing_SDI'] ) ) {
            update_post_meta( $order_id, 'Codice SDI', sanitize_text_field( $_POST['billing_SDI'] ) );
        }
    }
}

/* To use: 
1. Add this snippet to your theme's functions.php file
2. Change the meta key names in the snippet
3. Create a custom field in the order post - e.g. key = "Tracking Code" value = abcdefg
4. When next updating the status, or during any other event which emails the user, they will see this field in their email
*/
add_filter('woocommerce_email_order_meta_keys', 'lm_custom_order_meta_keys');

function lm_custom_order_meta_keys( $keys ) {
    if( ICL_LANGUAGE_CODE == 'it' ) {
        $keys = array('C.F.', 'P.IVA', 'Codice SDI'); // This will look for a custom field called 'C.F. o P.IVA' and add it to emails
    }   

    return $keys;
}

/**
 * Process the checkout
 */
add_action('woocommerce_checkout_process', 'lm_custom_checkout_field_process');

function lm_custom_checkout_field_process() {
    // Check if set, if its not set add an error.
    if ( strlen($_POST['billing_IVA']) > 0 ) {
    	if(! $_POST['billing_SDI']) {
      	wc_add_notice( __( 'Perfavore se hai inserito la P.Iva inserisci anche il codice destinatario SDI.' ), 'error' );
    	}
    }
}


/**
 * display item category in admin Orders page
 */
function action_woocommerce_admin_order_item_headers(  ) 
{ ?>
 <th class="item sortable" colspan="2" data-sort="string-ins"><?php _e( 'Categoria', 'woocommerce' ); ?></th>
 <?php 
};
 
 
// define the woocommerce_admin_order_item_values callback
function action_woocommerce_admin_order_item_values( $_product, $item, $item_id ) 
{ ?>
 <td class="name" colspan="2" >
  <?php if(!empty($_product)) {
      $termsp = get_the_terms( $_product->get_id(), 'product_cat' );
      if(!empty($termsp)){
          foreach ($termsp as $term) {
                $_categoryid = $term->term_id;
                if( $term = get_term_by( 'id', $_categoryid, 'product_cat' ) ){
                echo $term->name;
                }
          }
        }
    }   ?>
 </td>
<?php
};
 
// add the action
add_action( 'woocommerce_admin_order_item_values', 'action_woocommerce_admin_order_item_values', 10, 3 );
add_action( 'woocommerce_admin_order_item_headers', 'action_woocommerce_admin_order_item_headers', 10, 0 );

/**
 * Add category name in WooCommerce order emails
 */
function lm_woocommerce_before_order_add_cat($name, $item){

   $product_id = $item['product_id'];

   $_product = wc_get_product( $product_id );
   $htmlStr = "";
   $cats = "";
   $terms = get_the_terms( $product_id, 'product_cat' );

   $count = 0;
   foreach ( $terms as $term) {
        $count++;

        if($count === 1) {
            $cats .= $term->name;
        } else {
            $cats .= ',' . $term->name;
        } 

   }

   //$cats = rtrim($cats,',');

   $htmlStr .= $_product->get_title();

   $htmlStr .= "<p>" . $cats . "</p>";

   return $htmlStr;
}

add_filter('woocommerce_order_item_name','lm_woocommerce_before_order_add_cat', 10, 2);


// /*
// * ADDING CUSTOM CHECKOUT FIELDS BY LANGUAGE
// * START --------
// */

// // Hook in
// add_filter( 'woocommerce_checkout_fields' , 'custom_override_checkout_fields' );

// // Our hooked in function - $fields is passed via the filter!
// function custom_override_checkout_fields( $fields ) {
//     // var_dump(ICL_LANGUAGE_CODE == 'it' );
//     if( ICL_LANGUAGE_CODE == 'it' ) {
//         $fields['billing']['billing_SDI'] = array(
//             'label'     => __('Codice SDI', 'woocommerce'),
//             'placeholder'   => _x('Codice SDI', 'placeholder', 'woocommerce'),
//             'required'  => false,
//             'class'     => array('form-row-wide'),
//             'clear'     => true
//         );

//         $fields['billing']['billing_IVA'] = array(
//             'label'     => __('Codice fiscale (o Partita IVA)', 'woocommerce'),
//             'placeholder'   => _x('CF / P.IVA', 'placeholder', 'woocommerce'),
//             'required'  => true,
//             'class'     => array('form-row-wide'),
//             'clear'     => true
//         );
//     }

//     return $fields;
// }

// /**
//  * Display field value on the order edit page
//  */
 
// add_action( 'woocommerce_admin_order_data_after_shipping_address', 'my_custom_checkout_field_display_admin_order_meta', 10, 1 );

// function my_custom_checkout_field_display_admin_order_meta($order){
//     if( ICL_LANGUAGE_CODE == 'it' ) {
//         echo '<p><strong>'.__('SDI').': </strong> ' . get_post_meta( $order->get_id(), '_billing_SDI', true ) . '</p>';
//         echo '<p><strong>'.__('CF / P.IVA').': </strong> ' . get_post_meta( $order->get_id(), '_billing_IVA', true ) . '</p>';
//     }
// }

// /*
// * ADDING CUSTOM CHECKOUT FIELDS BY LANGUAGE
// * END --------
// */


// require_once( 'script/google-analytics.php' );
// add_action('wp_footer', 'lm_google_analytics');

// ?>